<?php

namespace App\Services;

use App\Repositories\CallSessionRepository;
use App\Models\User;
use App\Jobs\CallBillingTickJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class CallService
{
    protected $callRepo;
    protected $walletService;
    protected $presenceService;
    protected $blockService;

    public function __construct(
        CallSessionRepository $callRepo,
        WalletService $walletService,
        PresenceService $presenceService,
        \App\Services\BlockService $blockService
    ) {
        $this->callRepo = $callRepo;
        $this->walletService = $walletService;
        $this->presenceService = $presenceService;
        $this->blockService = $blockService;
    }

    public function getSession($sessionId)
    {
        return $this->callRepo->findById($sessionId);
    }

    /**
     * Phase 5B: Server-side gate deciding whether a 1-to-1 call may use LiveKit SFU.
     */
    public function shouldUseLiveKitForCall(int $consumerId, int $providerId, bool $clientSupportsLiveKit): bool
    {
        if (!$clientSupportsLiveKit || !config('livekit.one_to_one_enabled', false)) {
            return false;
        }
        $pilotIds = config('livekit.one_to_one_pilot_user_ids', []);
        if (!empty($pilotIds)) {
            return in_array($consumerId, $pilotIds, true) || in_array($providerId, $pilotIds, true);
        }
        return true;
    }

    /**
     * Best-effort cleanup of a LiveKit 1-to-1 call room after DB transaction commits.
     */
    public function scheduleLiveKitRoomCleanup(?string $roomName): void
    {
        if (!$roomName) {
            return;
        }
        DB::afterCommit(function () use ($roomName) {
            try {
                app(LiveKitService::class)->deleteRoom($roomName);
            } catch (\Throwable $e) {
                Log::warning('LiveKit 1-to-1 room cleanup failed', [
                    'room' => $roomName,
                    'error' => $e->getMessage(),
                ]);
            }
        });
    }

    /**
     * Initiate a call session with rate validation and balance check.
     */
    public function initiateCall($consumerId, $providerId, bool $isPackageCall = false, ?int $liveSessionId = null, ?int $subSessionId = null, ?int $packagePurchaseId = null, ?string $consumerSdp = null)
    {
        return DB::transaction(function () use ($consumerId, $providerId, $isPackageCall, $liveSessionId, $subSessionId, $packagePurchaseId, $consumerSdp) {
            try {
                if ($this->blockService->isBlockedBidirectional((int) $consumerId, (int) $providerId)) {
                    throw new Exception("You cannot initiate a call with this user because of block status.");
                }

                $provider = User::with('astrologer')->lockForUpdate()->findOrFail($providerId);
                $astrologer = $provider->astrologer;
                if (!$astrologer || !$astrologer->is_call_enabled) {
                    throw new Exception("Astrologer is not available for calls.");
                }

                if ($liveSessionId) {
                    $liveSession = \App\Models\LiveSession::where('id', $liveSessionId)
                        ->where('astrologer_id', $astrologer->id)
                        ->where('status', 'ongoing')
                        ->first();
                    if (!$liveSession) {
                        throw new Exception("Invalid or ended live session.");
                    }
                }

                $pricingCalculator = app(\App\Services\PricingCalculatorService::class);
                $pricing = $pricingCalculator->calculate($astrologer, 'call');
                $rate = (float) $pricing['customer_rate'];

                // Check if consumer is currently in an active prepaid package session with this astrologer
                $activePackageSubSession = null;
                if ($subSessionId) {
                    $activePackageSubSession = \App\Models\PackageSubSession::where('id', $subSessionId)
                        ->whereNull('ended_at')
                        ->whereHas('purchase', function ($q) use ($consumerId, $providerId) {
                            $q->where('user_id', $consumerId)
                              ->where('astrologer_id', $providerId)
                              ->where('status', 'active');
                        })
                        ->first();
                }
                if (!$activePackageSubSession) {
                    $activePackageSubSession = \App\Models\PackageSubSession::whereHas('purchase', function($q) use ($consumerId, $providerId) {
                        $q->where('user_id', $consumerId)
                          ->where('astrologer_id', $providerId)
                          ->where('status', 'active');
                    })->whereNull('ended_at')->first();
                }

                // Only fetch active package purchase if explicitly requested as a package call
                $activePurchase = null;
                if ($packagePurchaseId) {
                    $activePurchase = \App\Models\PackagePurchase::where('id', $packagePurchaseId)
                        ->where('user_id', $consumerId)
                        ->where('astrologer_id', $providerId)
                        ->where('status', 'active')
                        ->where('remaining_duration', '>', 0)
                        ->first();
                }
                if (!$activePurchase && $isPackageCall) {
                    $activePurchase = \App\Models\PackagePurchase::where('user_id', $consumerId)
                        ->where('astrologer_id', $providerId)
                        ->where('status', 'active')
                        ->where('remaining_duration', '>', 0)
                        ->first();
                }

                $hasActivePackage = !$liveSessionId && (!is_null($activePackageSubSession) || ($isPackageCall && !is_null($activePurchase)));

                // Dynamic busy status check
                $isChatBusy = \App\Models\ChatSession::where('provider_id', $providerId)
                    ->whereIn('status', ['initiated', 'waiting', 'accepted', 'ongoing'])
                    ->exists();
                $isCallBusy = \App\Models\CallSession::where('provider_id', $providerId)
                    ->whereIn('status', ['initiated', 'ringing', 'accepted', 'ongoing'])
                    ->exists();

                // Check if astrologer is currently live streaming
                $isAstrologerLive = false;
                $astro = \App\Models\Astrologer::where('user_id', $providerId)->first();
                if ($astro) {
                    $isAstrologerLive = \App\Models\LiveSession::where('astrologer_id', $astro->id)
                        ->where('status', 'ongoing')
                        ->exists();
                }

                // If this is a live session call and astrologer is already on a call, reject with clear message
                if ($liveSessionId && $isCallBusy) {
                    throw new Exception("Astrologer is currently on a call with another viewer. Please wait until the call finishes.");
                }

                // If this is an outside normal call but astrologer is live streaming, reject with clear message
                if (!$liveSessionId && $isAstrologerLive) {
                    throw new Exception("Astrologer is currently live streaming. Please join the live stream to connect.");
                }
                // Cross-channel waiting queue check: considers BOTH chat and call waiting rows
                $hasWaitingQueue = \App\Models\CallSession::where('provider_id', $providerId)
                    ->where('status', 'waiting')
                    ->exists()
                    || \App\Models\ChatSession::where('provider_id', $providerId)
                    ->where('status', 'waiting')
                    ->exists();
                $isBusy = $isChatBusy || $isCallBusy || $hasWaitingQueue;

                // Dynamic check for consumer (bypassed if switching within an active package session)
                if (!$hasActivePackage) {
                    $isConsumerChatBusy = \App\Models\ChatSession::where('consumer_id', $consumerId)
                        ->whereIn('status', ['accepted', 'ongoing'])
                        ->exists();
                    $isConsumerCallBusy = \App\Models\CallSession::where('consumer_id', $consumerId)
                        ->whereIn('status', ['ringing', 'accepted', 'ongoing'])
                        ->exists();
                    if ($isConsumerChatBusy || $isConsumerCallBusy) {
                        throw new Exception("You are already in an active session.");
                    }

                    // Idempotency: If the same consumer already initiated a call with this same provider within the last 10 seconds, return it
                    $recentSameCall = \App\Models\CallSession::where('consumer_id', $consumerId)
                        ->where('provider_id', $providerId)
                        ->whereIn('status', ['initiated', 'ringing', 'waiting'])
                        ->where('created_at', '>=', now()->subSeconds(10))
                        ->latest('id')
                        ->first();
                    if ($recentSameCall) {
                        return $recentSameCall;
                    }

                    // Prevent duplicate pending or waiting requests
                    $existingChatPending = \App\Models\ChatSession::where('consumer_id', $consumerId)
                        ->whereIn('status', ['initiated', 'waiting'])
                        ->exists();
                    $existingCallPending = \App\Models\CallSession::where('consumer_id', $consumerId)
                        ->whereIn('status', ['initiated', 'ringing', 'waiting'])
                        ->exists();
                    if ($existingChatPending || $existingCallPending) {
                        throw new Exception("You already have a pending or waiting request.");
                    }
                }

                // Check minimum balance (5 minutes minimum to start)
                $balance = $this->walletService->getBalance($consumerId);

                if (!$hasActivePackage && $balance < $rate * 5) {
                    throw new Exception("Insufficient balance. You need minimum " . ($rate * 5) . " in your wallet to start this call.");
                }

                $status = ($isBusy && !$hasActivePackage) ? 'waiting' : 'initiated';
                $effectiveRate = $hasActivePackage ? 0.00 : $rate;
                $sessionType = $liveSessionId ? 'live' : ($hasActivePackage ? 'prepaid' : 'normal');

                $createData = [
                    'consumer_id'     => $consumerId,
                    'provider_id'     => $providerId,
                    'session_type'    => $sessionType,
                    'live_session_id' => $liveSessionId,
                    'call_type'       => 'audio',
                    'status'          => $status,
                    'rate_per_minute' => $effectiveRate,
                ];
                if ($consumerSdp !== null && $consumerSdp !== '') {
                    $createData['consumer_sdp'] = $consumerSdp;
                }
                $session = $this->callRepo->create($createData);

                // Auto-link or create PackageSubSession for prepaid package call
                if ($hasActivePackage) {
                    if ($activePackageSubSession) {
                        $activePackageSubSession->update([
                            'call_session_id' => $session->id,
                            'call_status'     => 'ringing',
                            'mode'            => 'call',
                        ]);
                    } elseif ($activePurchase) {
                        \App\Models\PackageSubSession::create([
                            'package_purchase_id' => $activePurchase->id,
                            'mode'                => 'call',
                            'call_session_id'     => $session->id,
                            'call_status'         => 'ringing',
                            'started_at'          => null,
                            'ended_at'            => null,
                            'duration_used'       => 0,
                        ]);
                    }
                }

                if ($status === 'initiated') {
                    // Unified 45s ringing timeout on dedicated 'calls' queue after DB commit
                    \App\Jobs\CleanupMissedSessionJob::dispatch($session->id, 'call')
                        ->delay(now()->addSeconds(45))
                        ->onQueue('calls')
                        ->afterCommit();
                }

                return $session;

            } catch (Exception $e) {
                Log::error("Call Initiation Failed: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }
    
    /**
     * Accept an initiated call and mark participants as busy.
     */
    public function acceptCall($sessionId, $providerId, ?string $providerSdp = null)
    {
        return DB::transaction(function () use ($sessionId, $providerId, $providerSdp) {
            try {
                // Lock the session row FIRST (prevents deadlock with missedCall/endCall/rejectCall)
                $session = \App\Models\CallSession::where('id', $sessionId)->lockForUpdate()->first();

                // Idempotent: If already accepted by this provider and currently ongoing, return gracefully
                if ($session && $session->provider_id == $providerId && in_array($session->status, ['accepted', 'ongoing'])) {
                    $session->setAttribute('_just_accepted', false);
                    return $session;
                }

                if (!$session || $session->provider_id != $providerId || !in_array($session->status, ['initiated', 'ringing', 'waiting'])) {
                    throw new Exception("The call session is no longer valid or has been cancelled.");
                }

                // Now lock provider row to prevent concurrent accepts
                $provider = User::where('id', $providerId)->lockForUpdate()->first();

                // Check dynamic busy check under lock to prevent double booking
                $isChatBusy = \App\Models\ChatSession::where('provider_id', $providerId)
                    ->whereIn('status', ['accepted', 'ongoing'])
                    ->exists();
                $isCallBusy = \App\Models\CallSession::where('provider_id', $providerId)
                    ->whereIn('status', ['ringing', 'accepted', 'ongoing'])
                    ->where('id', '!=', $sessionId)
                    ->exists();
                
                // If this is a package session, we allow the in-session channel transition
                $isPrepaid = $session->isPrepaid()
                    || $session->session_type === 'prepaid'
                    || \App\Models\PackageSubSession::where('call_session_id', $sessionId)->exists()
                    || (float) $session->rate_per_minute <= 0
                    || \App\Models\PackageSubSession::whereHas('purchase', function ($q) use ($session) {
                        $q->where('user_id', $session->consumer_id)
                          ->where('astrologer_id', $session->provider_id)
                          ->where('status', 'active');
                    })->whereNull('ended_at')->exists();

                if (!$isPrepaid && ($isChatBusy || $isCallBusy)) {
                    throw new Exception("You are already in an active session.");
                }
                
                // Atomically update participants (and persist answer SDP inside the lock)
                $updateData = [
                    'status' => 'ongoing',
                    'started_at' => now(),
                    'last_billed_at' => now()
                ];
                if ($providerSdp !== null && $providerSdp !== '') {
                    $updateData['provider_sdp'] = $providerSdp;
                }
                if ($isPrepaid) {
                    $updateData['rate_per_minute'] = 0.00;
                    $updateData['session_type'] = 'prepaid';
                }
                $this->callRepo->update($sessionId, $updateData);
                
                $this->presenceService->setBusy($session->consumer_id, $sessionId);
                $this->presenceService->setBusy($providerId, $sessionId);
                
                // Start billing ticker ONLY if consumer does NOT have an active prepaid package for this astrologer.
                if ($isPrepaid) {
                    $subSession = \App\Models\PackageSubSession::where('call_session_id', $sessionId)->first();
                    if ($subSession && is_null($subSession->started_at)) {
                        app(\App\Services\SessionTimerService::class)->activateSubSessionTimer($subSession->id);
                    }
                } else {
                    CallBillingTickJob::dispatch($sessionId)->delay(now()->addMinute());
                }
                
                $session->refresh();
                $session->setAttribute('_just_accepted', true);
                return $session;

            } catch (Exception $e) {
                Log::error("Call Acceptance Failed: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * Reject an initiated or waiting call request.
     */
    public function rejectCall($sessionId, $providerId)
    {
        return DB::transaction(function () use ($sessionId, $providerId) {
            try {
                $session = \App\Models\CallSession::where('id', $sessionId)->lockForUpdate()->first();
                if (!$session) {
                    throw new Exception("Call session not found.");
                }

                if ($session->provider_id != $providerId) {
                    throw new Exception("You are not authorized to reject this call.");
                }

                // Idempotent: If already rejected, return gracefully
                if ($session->status === 'rejected') {
                    return $session;
                }

                if (!in_array($session->status, ['initiated', 'ringing', 'waiting'])) {
                    throw new Exception("Only initiated, ringing, or waiting calls can be rejected.");
                }

                $this->callRepo->update($sessionId, [
                    'status' => 'rejected',
                    'ended_at' => now(),
                ]);

                // Reset presence status for both users (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);

                // If this is a live session call, notify viewers in the room that on-air call is free
                if ($session->live_session_id || $session->isLive()) {
                    try {
                        broadcast(new \App\Events\LiveSessionCallStatusUpdated((int) $session->live_session_id, [
                            'live_session_id' => (int) $session->live_session_id,
                            'is_on_call'      => false,
                            'call_session_id' => null,
                            'user'            => null,
                        ]));
                    } catch (\Throwable $e) {
                        Log::warning("Failed to broadcast LiveSessionCallStatusUpdated on rejectCall: " . $e->getMessage());
                    }
                }

                \App\Services\AstrologerService::flushCatalogCache();

                // Close any orphaned PackageSubSession linked to this rejected call.
                \App\Models\PackageSubSession::where('call_session_id', $sessionId)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now()]);

                $session->refresh();
                $this->scheduleLiveKitRoomCleanup($session->livekit_room ?? null);
                return $session;

            } catch (Exception $e) {
                Log::error("Rejecting Call Failed: session " . $sessionId . " error: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * End a call session and calculate final costs.
     */
    public function endCall($sessionId, $userId = null)
    {
        return DB::transaction(function () use ($sessionId, $userId) {
            try {
                $session = \App\Models\CallSession::where('id', $sessionId)->lockForUpdate()->first();
                
                if (!$session) {
                    return null;
                }

                // Security check: Only participants can inspect or end the call (unless userId is null, e.g., from a Job)
                if ($userId && $session->consumer_id != $userId && $session->provider_id != $userId) {
                    throw new Exception("You are not authorized to end this call.");
                }

                if (!in_array($session->status, ['initiated', 'ringing', 'accepted', 'ongoing'])) {
                    return $session;
                }

                // Lock wallets in consistent order (MIN user_id first) to prevent AB-BA deadlock
                $consumerId = $session->consumer_id;
                $providerId = $session->provider_id;
                if ($consumerId < $providerId) {
                    $consumerWallet = \App\Models\Wallet::where('user_id', $consumerId)->lockForUpdate()->first();
                    $providerWallet = \App\Models\Wallet::where('user_id', $providerId)->lockForUpdate()->first();
                } else {
                    $providerWallet = \App\Models\Wallet::where('user_id', $providerId)->lockForUpdate()->first();
                    $consumerWallet = \App\Models\Wallet::where('user_id', $consumerId)->lockForUpdate()->first();
                }

                $endTime = now();
                $durationSeconds = $session->started_at ? $session->started_at->diffInSeconds($endTime) : 0;
                
                // Skip charging if this is a prepaid package session or rate is 0.00
                $isPackageSession = $session->isPrepaid()
                    || $session->session_type === 'prepaid'
                    || \App\Models\PackageSubSession::where('call_session_id', $sessionId)->exists()
                    || (float) $session->rate_per_minute <= 0
                    || \App\Models\PackageSubSession::whereHas('purchase', function($q) use ($session) {
                        $q->where('user_id', $session->consumer_id)
                          ->where('astrologer_id', $session->provider_id)
                          ->where('status', 'active');
                    })->whereNull('ended_at')->exists();

                if (!$isPackageSession) {
                    $linkedSubSession = \App\Models\PackageSubSession::whereHas('purchase', function($q) use ($session) {
                        $q->where('user_id', $session->consumer_id)
                          ->where('astrologer_id', $session->provider_id)
                          ->where('status', 'active');
                    })->whereNull('ended_at')->first();

                    if ($linkedSubSession) {
                        $isPackageSession = true;
                        $linkedSubSession->update([
                            'call_session_id' => $sessionId,
                            'call_status'     => 'disconnected',
                        ]);
                    }
                }

                if ($isPackageSession) {
                    $session->update([
                        'rate_per_minute' => 0.00,
                        'session_type'    => 'prepaid',
                    ]);
                }

                $finalCost = $isPackageSession ? 0.00 : $this->calculateCost($durationSeconds, $session->rate_per_minute);
                
                // Calculate unbilled amount
                $alreadyBilled = $session->total_cost ?? 0;
                $unbilledBalance = $finalCost - $alreadyBilled;

                $chargeAmount = 0.00;
                if ($unbilledBalance > 0 && $consumerWallet) {
                    $chargeAmount = min($unbilledBalance, $consumerWallet->balance);
                    if ($chargeAmount > 0) {
                        $this->walletService->debitBalanceOnly($session->consumer_id, $chargeAmount);
                        
                        // Calculate astrologer share based on active offer or global fallback
                        $provider = \App\Models\User::with('astrologer')->findOrFail($providerId);
                        $pricingCalculator = app(\App\Services\PricingCalculatorService::class);
                        $pricing = $pricingCalculator->calculate($provider->astrologer, 'call');
                        $astrologerSharePct = (float) $pricing['astrologer_share_percentage'];
                        $creditAmount = round(($chargeAmount * $astrologerSharePct) / 100, 2);

                        $this->walletService->creditBalanceOnly($session->provider_id, $creditAmount);
                    }
                }

                $totalCost = $alreadyBilled + $chargeAmount;

                $totalCreditAmount = 0.00;
                $adminCommissionAmount = 0.00;

                // Create consolidated transaction records for the entire session at once!
                if ($totalCost > 0) {
                    $this->walletService->logDebitOnly($session->consumer_id, $totalCost, 'call_deduction', 'App\Models\CallSession', $session->id);
                    
                    $provider = \App\Models\User::with('astrologer')->findOrFail($providerId);
                    $pricingCalculator = app(\App\Services\PricingCalculatorService::class);
                    $pricing = $pricingCalculator->calculate($provider->astrologer, 'call');
                    $astrologerSharePct = (float) $pricing['astrologer_share_percentage'];
                    $totalCreditAmount = round(($totalCost * $astrologerSharePct) / 100, 2);
                    $adminCommissionAmount = round($totalCost - $totalCreditAmount, 2);

                    $this->walletService->logCreditOnly($session->provider_id, $totalCreditAmount, 'call_credit', 'App\Models\CallSession', $session->id);
                }

                // Update package sub-session if this is a prepaid package session
                if ($isPackageSession) {
                    $subSession = \App\Models\PackageSubSession::where(function ($q) use ($sessionId) {
                            $q->where('call_session_id', $sessionId)
                              ->orWhere('chat_session_id', $sessionId);
                        })
                        ->whereNull('ended_at')
                        ->first();

                    if ($subSession) {
                        $purchase = \App\Models\PackagePurchase::where('id', $subSession->package_purchase_id)
                            ->lockForUpdate()
                            ->first();
                        if ($purchase) {
                            $startRef = $subSession->started_at ?? $session->started_at;
                            $totalElapsed = $startRef ? (int) $startRef->diffInSeconds($endTime) : $durationSeconds;
                            $durationUsed = (int) min($totalElapsed, $purchase->remaining_duration);
                            
                            $subSession->update([
                                'ended_at'      => $endTime,
                                'duration_used' => $durationUsed,
                                'session_state' => 'terminated',
                                'call_status'   => 'disconnected',
                                'chat_status'   => 'closed',
                            ]);
                            
                            $purchase->remaining_duration = max(0, (int) ($purchase->remaining_duration - $durationUsed));
                            if ($purchase->remaining_duration <= 0) {
                                $purchase->status = 'exhausted';
                            }
                            $purchase->save();
                            
                            // Broadcast termination state to both sides
                            broadcast(new \App\Events\PackageSessionStateUpdated($subSession->toBannerArray($purchase->remaining_duration), $purchase->user_id, $purchase->astrologer_id));
                            
                            // Broadcast termination if exhausted
                            if ($purchase->status === 'exhausted') {
                                broadcast(new \App\Events\PackageSessionTerminated($purchase, "Your package session has exhausted all remaining balance.", 'call'));
                            }
                        }
                    }
                }

                $sessionUpdateData = [
                    'status' => 'completed',
                    'ended_at' => $endTime,
                    'duration_seconds' => $durationSeconds,
                    'total_cost' => $totalCost,
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('call_sessions', 'astrologer_earning')) {
                    $sessionUpdateData['astrologer_earning'] = $totalCreditAmount;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('call_sessions', 'admin_commission')) {
                    $sessionUpdateData['admin_commission'] = $adminCommissionAmount;
                }

                $this->callRepo->update($sessionId, $sessionUpdateData);

                // Clean up any stale or hanging call sessions between these two users so they never auto-reopen/ring
                \App\Models\CallSession::where('consumer_id', $session->consumer_id)
                    ->where('provider_id', $session->provider_id)
                    ->whereIn('status', ['initiated', 'ringing', 'waiting', 'accepted', 'ongoing'])
                    ->where('id', '!=', $sessionId)
                    ->update([
                        'status'   => 'cancelled',
                        'ended_at' => $endTime,
                    ]);

                // Also clean up any lingering chat sessions between these two users
                \App\Models\ChatSession::where('consumer_id', $session->consumer_id)
                    ->where('provider_id', $session->provider_id)
                    ->whereIn('status', ['initiated', 'waiting', 'accepted', 'ongoing', 'active'])
                    ->update([
                        'status'   => 'completed',
                        'ended_at' => $endTime,
                    ]);

                // Reset presence status for both users (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);

                // If this is a live session call, notify viewers in the room that on-air call is free
                if ($session->live_session_id || $session->isLive()) {
                    try {
                        broadcast(new \App\Events\LiveSessionCallStatusUpdated((int) $session->live_session_id, [
                            'live_session_id' => (int) $session->live_session_id,
                            'is_on_call'      => false,
                            'call_session_id' => null,
                            'user'            => null,
                            'started_at'      => null,
                        ]));
                    } catch (\Throwable $e) {
                        Log::warning("Failed to broadcast LiveSessionCallStatusUpdated on endCall: " . $e->getMessage());
                    }
                }

                \App\Services\AstrologerService::flushCatalogCache();

                $session->refresh();
                $this->scheduleLiveKitRoomCleanup($session->livekit_room ?? null);

                return $session;

            } catch (Exception $e) {
                Log::error("Ending Call Failed: session " . $sessionId . " error: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    public function calculateCost($durationSeconds, $rate)
    {
        $activeMinutes = ceil($durationSeconds / 60);
        return $activeMinutes * $rate;
    }

    /**
     * Mark a call as missed (timed-out without being answered).
     * Called by CleanupMissedSessionJob instead of endCall().
     * No billing occurs for missed calls.
     */
    public function missedCall($sessionId)
    {
        return DB::transaction(function () use ($sessionId) {
            try {
                $session = \App\Models\CallSession::where('id', $sessionId)
                    ->lockForUpdate()
                    ->first();

                // Only act if still unanswered ('initiated' or 'ringing')
                if (!$session || !in_array($session->status, ['initiated', 'ringing'], true)) {
                    return $session;
                }

                $this->callRepo->update($sessionId, [
                    'status'   => 'missed',
                    'ended_at' => now(),
                ]);

                // Free presence safely (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);

                // If this is a live session call, notify viewers in the room that on-air call is free
                if ($session->live_session_id || $session->isLive()) {
                    try {
                        broadcast(new \App\Events\LiveSessionCallStatusUpdated((int) $session->live_session_id, [
                            'live_session_id' => (int) $session->live_session_id,
                            'is_on_call'      => false,
                            'call_session_id' => null,
                            'user'            => null,
                        ]));
                    } catch (\Throwable $e) {
                        Log::warning("Failed to broadcast LiveSessionCallStatusUpdated on missedCall: " . $e->getMessage());
                    }
                }

                \App\Services\AstrologerService::flushCatalogCache();

                $session->refresh();
                $this->scheduleLiveKitRoomCleanup($session->livekit_room ?? null);
                return $session;

            } catch (Exception $e) {
                Log::error("Marking call as missed failed: session {$sessionId} — " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * Cancel a pending/waiting call request initiated by the consumer.
     * Only the consumer who created the session may cancel it.
     */
    public function cancelCall($sessionId, $consumerId)
    {
        return DB::transaction(function () use ($sessionId, $consumerId) {
            try {
                $session = \App\Models\CallSession::where('id', $sessionId)
                    ->lockForUpdate()
                    ->first();

                if (!$session) {
                    throw new Exception('Call session not found.');
                }

                if ($session->consumer_id != $consumerId) {
                    throw new Exception('You are not authorized to cancel this call.');
                }

                if (!in_array($session->status, ['initiated', 'ringing', 'waiting'])) {
                    // Gracefully return if session was already cancelled/missed/ended (handles timeout & manual cancel concurrency)
                    if (in_array($session->status, ['missed', 'rejected', 'completed', 'cancelled'])) {
                        $session->setAttribute('_just_cancelled', false);
                        return $session;
                    }
                    throw new Exception('Only ringing or waiting calls can be cancelled.');
                }

                $this->callRepo->update($sessionId, [
                    'status'   => 'cancelled',
                    'ended_at' => now(),
                ]);

                // Reset presence for both parties safely (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);

                // If this is a live session call, notify viewers in the room that on-air call is free
                if ($session->live_session_id || $session->isLive()) {
                    try {
                        broadcast(new \App\Events\LiveSessionCallStatusUpdated((int) $session->live_session_id, [
                            'live_session_id' => (int) $session->live_session_id,
                            'is_on_call'      => false,
                            'call_session_id' => null,
                            'user'            => null,
                        ]));
                    } catch (\Throwable $e) {
                        Log::warning("Failed to broadcast LiveSessionCallStatusUpdated on cancelCall: " . $e->getMessage());
                    }
                }

                \App\Services\AstrologerService::flushCatalogCache();

                // Close any orphaned PackageSubSession linked to this cancelled call
                \App\Models\PackageSubSession::where('call_session_id', $sessionId)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now(), 'session_state' => 'terminated']);

                $session->refresh();
                $session->setAttribute('_just_cancelled', true);
                $this->scheduleLiveKitRoomCleanup($session->livekit_room ?? null);
                return $session;

            } catch (Exception $e) {
                Log::error("Cancelling call failed: session {$sessionId} — " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * Clean up abandoned or hanging call sessions (e.g. app kill / network drop).
     */
    public function cleanupAbandonedSessions(): int
    {
        $now = now();
        $cleaned = 0;

        // 1. Unified timeout: 45 seconds for initiated/ringing, 90 seconds for waiting queue
        $staleRingingIds = \App\Models\CallSession::where(function ($q) use ($now) {
                $q->whereIn('status', ['initiated', 'ringing'])
                  ->where('created_at', '<', $now->copy()->subSeconds(45));
            })
            ->orWhere(function ($q) use ($now) {
                $q->where('status', 'waiting')
                  ->where('created_at', '<', $now->copy()->subSeconds(90));
            })
            ->pluck('id');

        foreach ($staleRingingIds as $sessionId) {
            try {
                $timedOutSession = DB::transaction(function () use ($sessionId, $now) {
                    $session = \App\Models\CallSession::where('id', $sessionId)
                        ->lockForUpdate()
                        ->first();

                    if (!$session || !in_array($session->status, ['initiated', 'ringing', 'waiting'], true)) {
                        return null;
                    }

                    $cutoff = ($session->status === 'waiting')
                        ? $now->copy()->subSeconds(90)
                        : $now->copy()->subSeconds(45);
                    if ($session->created_at && $session->created_at->greaterThanOrEqualTo($cutoff)) {
                        return null;
                    }

                    $session->update([
                        'status'   => 'missed',
                        'ended_at' => $now,
                    ]);

                    \App\Models\PackageSubSession::where('call_session_id', $session->id)
                        ->whereNull('ended_at')
                        ->update(['ended_at' => $now, 'session_state' => 'terminated']);

                    $this->presenceService->syncPresence((int) $session->consumer_id);
                    $this->presenceService->syncPresence((int) $session->provider_id);

                    return $session->fresh();
                }, 3);

                if (!$timedOutSession) {
                    continue;
                }

                if ($timedOutSession->live_session_id || $timedOutSession->isLive()) {
                    try {
                        broadcast(new \App\Events\LiveSessionCallStatusUpdated((int) $timedOutSession->live_session_id, [
                            'live_session_id' => (int) $timedOutSession->live_session_id,
                            'is_on_call'      => false,
                            'call_session_id' => null,
                            'user'            => null,
                        ]));
                    } catch (\Throwable $e) {}
                }

                \App\Services\AstrologerService::flushCatalogCache();

                broadcast(new \App\Events\CallDismissed($timedOutSession, null, 'timeout'));

                // Send synchronous DISMISS_CALL FCM push so background/killed CallKit clears immediately
                try {
                    $dismissPayload = \App\Services\Notification\PushNotificationPayload::forCallDismissed(
                        sessionId: (int) $timedOutSession->id,
                        userId: 0,
                        reason: 'timeout'
                    );
                    \App\Services\NotificationService::sendToUser((int) $timedOutSession->provider_id, $dismissPayload, saveInApp: false, sync: true);
                } catch (\Throwable $e) {
                    Log::warning("Failed to send DISMISS_CALL push on timeout for session {$timedOutSession->id}: {$e->getMessage()}");
                }

                $cleaned++;
            } catch (\Exception $e) {
                Log::error("Error cleaning up stale ringing session {$sessionId}: {$e->getMessage()}");
            }
        }

        // 2. Ongoing normal calls where updated_at is older than 3 hours (zombie protection; skip prepaid)
        $staleOngoing = \App\Models\CallSession::where('status', 'ongoing')
            ->where(function ($q) {
                $q->whereNull('session_type')
                  ->orWhere('session_type', '!=', 'prepaid');
            })
            ->where('updated_at', '<', $now->copy()->subHours(3))
            ->get();

        foreach ($staleOngoing as $session) {
            try {
                $this->endCall($session->id, null);
                broadcast(new \App\Events\CallEnded($session, null));
                $cleaned++;
            } catch (\Exception $e) {
                Log::error("Error terminating zombie ongoing session {$session->id}: {$e->getMessage()}");
            }
        }

        return $cleaned;
    }
}

