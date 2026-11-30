<?php

namespace App\Services;

use App\Repositories\ChatSessionRepository;
use App\Models\User;
use App\Jobs\ChatBillingTickJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ChatService
{
    protected $chatRepo;
    protected $walletService;
    protected $presenceService;
    protected $pricingCalculator;
    protected $blockService;
    protected $chatHistoryService;

    public function __construct(
        ChatSessionRepository $chatRepo,
        WalletService $walletService,
        PresenceService $presenceService,
        \App\Services\PricingCalculatorService $pricingCalculator,
        \App\Services\BlockService $blockService,
        ?\App\Services\ChatHistoryService $chatHistoryService = null
    ) {
        $this->chatRepo = $chatRepo;
        $this->walletService = $walletService;
        $this->presenceService = $presenceService;
        $this->pricingCalculator = $pricingCalculator;
        $this->blockService = $blockService;
        $this->chatHistoryService = $chatHistoryService ?? app(\App\Services\ChatHistoryService::class);
    }

    public function getSession($sessionId)
    {
        return $this->chatRepo->findById($sessionId);
    }

    /**
     * Initiate a chat session with rate validation and balance check.
     */
    public function initiateChat($consumerId, $providerId, $question = null, bool $isPackageChat = false)
    {
        return DB::transaction(function () use ($consumerId, $providerId, $question, $isPackageChat) {
            try {
                if ($this->blockService->isBlockedBidirectional((int) $consumerId, (int) $providerId)) {
                    throw new Exception("You cannot initiate a chat with this user because of block status.");
                }

                $provider = User::with('astrologer')->lockForUpdate()->findOrFail($providerId);
                
                $astrologer = $provider->astrologer;
                if (!$astrologer || !$astrologer->is_chat_enabled) {
                    throw new Exception("Astrologer is not available for chat.");
                }

                $pricing = $this->pricingCalculator->calculate($astrologer, 'chat');
                $rate = (float) $pricing['customer_rate'];

                // Check if consumer is currently in an active prepaid package session with this astrologer
                $activePackageSubSession = \App\Models\PackageSubSession::whereHas('purchase', function($q) use ($consumerId, $providerId) {
                    $q->where('user_id', $consumerId)
                      ->where('astrologer_id', $providerId)
                      ->where('status', 'active');
                })->whereNull('ended_at')->first();

                // Only fetch active package purchase if explicitly requested as a package chat
                $activePurchase = null;
                if ($isPackageChat) {
                    $activePurchase = \App\Models\PackagePurchase::where('user_id', $consumerId)
                        ->where('astrologer_id', $providerId)
                        ->where('status', 'active')
                        ->where('remaining_duration', '>', 0)
                        ->first();
                }

                $hasActivePackage = ($isPackageChat || !is_null($activePackageSubSession));

                // Check if astrologer is currently live streaming
                $isAstrologerLive = false;
                $astro = \App\Models\Astrologer::where('user_id', $providerId)->first();
                if ($astro) {
                    $isAstrologerLive = \App\Models\LiveSession::where('astrologer_id', $astro->id)
                        ->where('status', 'ongoing')
                        ->exists();
                }

                if ($isAstrologerLive) {
                    throw new Exception("Astrologer is currently live streaming and unavailable for 1-on-1 chat.");
                }

                // Dynamic busy status check
                $isChatBusy = \App\Models\ChatSession::where('provider_id', $providerId)
                    ->whereIn('status', ['initiated', 'waiting', 'accepted', 'ongoing'])
                    ->exists();
                $isCallBusy = \App\Models\CallSession::where('provider_id', $providerId)
                    ->whereIn('status', ['initiated', 'ringing', 'accepted', 'ongoing'])
                    ->exists();
                // Cross-channel waiting queue check: considers BOTH chat and call waiting rows
                $hasWaitingQueue = \App\Models\ChatSession::where('provider_id', $providerId)
                    ->where('status', 'waiting')
                    ->exists()
                    || \App\Models\CallSession::where('provider_id', $providerId)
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

                    // Idempotency: If the same consumer already initiated a chat with this same provider within the last 10 seconds, return it
                    $recentSameChat = \App\Models\ChatSession::where('consumer_id', $consumerId)
                        ->where('provider_id', $providerId)
                        ->whereIn('status', ['initiated', 'waiting'])
                        ->where('created_at', '>=', now()->subSeconds(10))
                        ->latest('id')
                        ->first();
                    if ($recentSameChat) {
                        return $recentSameChat;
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
                
                $balance = $this->walletService->getBalance($consumerId);

                if (!$hasActivePackage && $balance < $rate * 5) {
                    throw new Exception("Insufficient balance. Minimum 5 minutes required (" . ($rate * 5) . ").");
                }

                $status = ($isBusy && !$hasActivePackage) ? 'waiting' : 'initiated';
                $effectiveRate = $hasActivePackage ? 0.00 : $rate;

                $session = $this->chatRepo->create([
                    'consumer_id'     => $consumerId,
                    'provider_id'     => $providerId,
                    'session_type'    => $hasActivePackage ? 'prepaid' : 'normal',
                    'status'          => $status,
                    'rate_per_minute' => $effectiveRate,
                    'question'        => $question,
                ]);

                // Auto-link or create PackageSubSession for prepaid package chat
                if ($hasActivePackage) {
                    if ($activePackageSubSession) {
                        $activePackageSubSession->update([
                            'chat_session_id' => $session->id,
                            'chat_status'     => ($status === 'ongoing' ? 'active' : 'idle'),
                            'mode'            => 'chat',
                        ]);
                    } elseif ($activePurchase) {
                        \App\Models\PackageSubSession::create([
                            'package_purchase_id' => $activePurchase->id,
                            'mode'                => 'chat',
                            'chat_session_id'     => $session->id,
                            'chat_status'         => ($status === 'ongoing' ? 'active' : 'idle'),
                            'started_at'          => null,
                            'ended_at'            => null,
                            'duration_used'       => 0,
                        ]);
                    }
                }
                
                if ($status === 'initiated') {
                    // Dispatch timeout cleanup (60 seconds ringing timeout)
                    \App\Jobs\CleanupMissedSessionJob::dispatch($session->id, 'chat')->delay(now()->addSeconds(60));
                }

                return $session;

            } catch (Exception $e) {
                Log::error("Chat Initiation Failed: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }
    
    /**
     * Accept an initiated chat and mark participants as busy.
     */
    public function acceptChat($sessionId, $providerId)
    {
        return DB::transaction(function () use ($sessionId, $providerId) {
            try {
                // Lock provider row to prevent concurrent accepts
                $provider = User::where('id', $providerId)->lockForUpdate()->first();

                $session = \App\Models\ChatSession::where('id', $sessionId)->lockForUpdate()->first();

                // Idempotent: If already accepted by this provider and currently ongoing, return gracefully
                if ($session && $session->provider_id == $providerId && in_array($session->status, ['accepted', 'ongoing'])) {
                    return $session;
                }

                if (!$session || $session->provider_id != $providerId || !in_array($session->status, ['initiated', 'waiting'])) {
                    throw new Exception("Chat cannot be accepted. Session might have expired.");
                }

                if ($session->status === 'waiting') {
                    $oldestWaitingSessionId = \App\Models\ChatSession::where('provider_id', $providerId)
                        ->where('status', 'waiting')
                        ->orderBy('created_at', 'asc')
                        ->orderBy('id', 'asc')
                        ->value('id');

                    if ((int) $oldestWaitingSessionId !== (int) $session->id) {
                        throw new Exception("Please accept the oldest waiting chat request first.");
                    }
                }

                // Check dynamic busy check under lock to prevent double booking
                $isChatBusy = \App\Models\ChatSession::where('provider_id', $providerId)
                    ->whereIn('status', ['accepted', 'ongoing'])
                    ->where('id', '!=', $sessionId)
                    ->exists();
                $isCallBusy = \App\Models\CallSession::where('provider_id', $providerId)
                    ->whereIn('status', ['ringing', 'accepted', 'ongoing'])
                    ->exists();

                // If this is a package session, allow in-session channel transition
                $isPrepaid = $session->isPrepaid()
                    || \App\Models\PackageSubSession::where('chat_session_id', $sessionId)->exists()
                    || (float) $session->rate_per_minute <= 0;

                if (!$isPrepaid && ($isChatBusy || $isCallBusy)) {
                    throw new Exception("You are already in an active session.");
                }
                
                $this->chatRepo->update($sessionId, [
                    'status' => 'ongoing',
                    'started_at' => now(),
                    'accepted_at' => now(),
                    'last_billed_at' => now()
                ]);
                
                $this->presenceService->setBusy($session->consumer_id, $sessionId);
                $this->presenceService->setBusy($providerId, $sessionId);

                // Fetch latest consumer profile details
                $consumer = User::findOrFail($session->consumer_id);

                $systemMessage = null;
                // Format & store consumer birth details ONLY if not already sent to this astrologer in the last 24 hours
                if ($this->shouldSendBirthDetails($session->consumer_id, $session->provider_id)) {
                    $detailsMsg = $this->formatUserDetailsMessage($consumer, $session);
                    $systemMessage = \App\Models\Message::create([
                        'chat_session_id' => $session->id,
                        'sender_id' => $session->consumer_id,
                        'receiver_id' => $session->provider_id,
                        'message' => $detailsMsg,
                        'type' => 'system',
                    ]);
                }

                // Check for astrologer's active default message
                $defaultMessage = \App\Models\AstrologerDefaultMessage::where('astrologer_id', $providerId)
                    ->where('is_default', true)
                    ->first();

                $textMsg = null;
                if ($defaultMessage) {
                    $personalizedMsg = $this->personalizeDefaultMessage($defaultMessage->content, $consumer, $provider, $session);
                    
                    // Store personalized default message
                    $textMsg = \App\Models\Message::create([
                        'chat_session_id' => $session->id,
                        'sender_id' => $session->provider_id,
                        'receiver_id' => $session->consumer_id,
                        'message' => $personalizedMsg,
                        'type' => 'text',
                    ]);

                }
                
                // Start billing ticker ONLY if consumer does NOT have an active prepaid package for this astrologer.
                if ($isPrepaid) {
                    $subSession = \App\Models\PackageSubSession::where('chat_session_id', $sessionId)->first();
                    if ($subSession) {
                        $subSession->update(['chat_status' => 'active']);
                        if (is_null($subSession->started_at)) {
                            app(\App\Services\SessionTimerService::class)->activateSubSessionTimer($subSession->id);
                        }
                    }
                } else {
                    ChatBillingTickJob::dispatch($sessionId)->delay(now()->addMinute());
                }
                
                $session->refresh();
                $session->setRelation('consumer', $consumer);
                $session->setRelation('provider', $provider->loadMissing('astrologer'));

                return [
                    'session' => $session,
                    'system_message' => $systemMessage,
                    'default_message' => $textMsg,
                ];

            } catch (Exception $e) {
                Log::error("Chat Acceptance Failed: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * Check if user birth details have already been sent to this astrologer within the last 24 hours.
     */
    private function shouldSendBirthDetails($consumerId, $providerId): bool
    {
        $recentSessionIds = \App\Models\ChatSession::where(function ($q) use ($consumerId, $providerId) {
                $q->where('consumer_id', $consumerId)->where('provider_id', $providerId);
            })
            ->where('created_at', '>=', now()->subHours(24))
            ->pluck('id');

        if ($recentSessionIds->isNotEmpty()) {
            $alreadySent = \App\Models\Message::whereIn('chat_session_id', $recentSessionIds)
                ->where('sender_id', $consumerId)
                ->where('receiver_id', $providerId)
                ->where('type', 'system')
                ->where(function ($q) {
                    $q->where('message', 'like', '%Birth Details%')
                      ->orWhere('message', 'like', '%Kundli & Consultation Details%');
                })
                ->where('created_at', '>=', now()->subHours(24))
                ->exists();

            if ($alreadySent) {
                return false;
            }
        }

        return true;
    }

    private function formatUserDetailsMessage($consumer, $session)
    {
        $lines = ["Birth Details:"];
        $lines[] = "- Name: " . ($consumer->name ?? 'N/A');
        
        $dob = $consumer->date_of_birth;
        $lines[] = "- Date of Birth: " . ($dob ? ($dob instanceof \Carbon\Carbon ? $dob->format('Y-m-d') : $dob) : 'N/A');
        
        $tob = $consumer->time_of_birth;
        $lines[] = "- Time of Birth: " . ($tob ? ($tob instanceof \Carbon\Carbon ? $tob->format('H:i') : $tob) : 'N/A');
        
        $lines[] = "- Place of Birth: " . ($consumer->place_of_birth ?? 'N/A');
        if (isset($consumer->latitude) || isset($consumer->longitude)) {
            $lines[] = "- Latitude: " . ($consumer->latitude ?? 'N/A');
            $lines[] = "- Longitude: " . ($consumer->longitude ?? 'N/A');
        }
        $lines[] = "- Gender: " . ($consumer->gender ?? 'N/A');
        
        if (isset($consumer->relationship_status)) {
            $lines[] = "- Relationship Status: " . ($consumer->relationship_status ?? 'N/A');
        }
        if (isset($consumer->occupation)) {
            $lines[] = "- Occupation: " . ($consumer->occupation ?? 'N/A');
        }
        if ($session->question) {
            $lines[] = "- Question: " . $session->question;
        }
        
        return implode("\n", $lines);
    }

    private function personalizeDefaultMessage($content, $consumer, $provider, $session)
    {
        $dob = $consumer->date_of_birth;
        $dobStr = $dob ? ($dob instanceof \Carbon\Carbon ? $dob->format('Y-m-d') : $dob) : 'N/A';

        $tob = $consumer->time_of_birth;
        $tobStr = $tob ? ($tob instanceof \Carbon\Carbon ? $tob->format('H:i') : $tob) : 'N/A';

        $replacements = [
            '{{user_name}}' => $consumer->name ?? 'User',
            '{{astrologer_name}}' => $provider->name ?? 'Astrologer',
            '{{gender}}' => $consumer->gender ?? 'N/A',
            '{{dob}}' => $dobStr,
            '{{tob}}' => $tobStr,
            '{{pob}}' => $consumer->place_of_birth ?? 'N/A',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    /**
     * Reject an initiated chat request.
     */
    public function rejectChat($sessionId, $providerId)
    {
        return DB::transaction(function () use ($sessionId, $providerId) {
            try {
                $session = \App\Models\ChatSession::where('id', $sessionId)->lockForUpdate()->first();
                if (!$session) {
                    throw new Exception("Chat session not found.");
                }

                if ($session->provider_id != $providerId) {
                    throw new Exception("You are not authorized to reject this chat.");
                }

                // Idempotent: If already rejected, return gracefully
                if ($session->status === 'rejected') {
                    return $session;
                }

                if (!in_array($session->status, ['initiated', 'waiting'])) {
                    throw new Exception("Only initiated or waiting chats can be rejected.");
                }

                $this->chatRepo->update($sessionId, [
                    'status' => 'rejected',
                    'ended_at' => now(),
                ]);

                // Reset presence status for both users (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);

                \App\Services\AstrologerService::flushCatalogCache();

                // Close any orphaned PackageSubSession linked to this rejected chat.
                \App\Models\PackageSubSession::where('chat_session_id', $sessionId)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now()]);

                $session->refresh();
                return $session;

            } catch (Exception $e) {
                Log::error("Rejecting Chat Failed: session " . $sessionId . " error: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * End a chat session and calculate final costs.
     */
    public function endChat($sessionId, $userId = null)
    {
        return DB::transaction(function () use ($sessionId, $userId) {
            try {
                $session = \App\Models\ChatSession::where('id', $sessionId)->lockForUpdate()->first();
                if (!$session || !in_array($session->status, ['initiated', 'waiting', 'accepted', 'ongoing', 'active'])) {
                    return $session;
                }

                // Security check: Only participants (or system) can end the chat
                if ($userId && $session->consumer_id != $userId && $session->provider_id != $userId) {
                    throw new Exception("You are not authorized to end this chat.");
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
                $durationSeconds = $session->started_at ? (int) $session->started_at->diffInSeconds($endTime) : 0;
                
                // Skip charging if this is a prepaid package session or rate is 0.00
                $isPackageSession = $session->isPrepaid()
                    || \App\Models\PackageSubSession::where('chat_session_id', $sessionId)->exists()
                    || (float) $session->rate_per_minute <= 0;

                if (!$isPackageSession) {
                    $linkedSubSession = \App\Models\PackageSubSession::whereHas('purchase', function($q) use ($session) {
                        $q->where('user_id', $session->consumer_id)
                          ->where('astrologer_id', $session->provider_id)
                          ->where('status', 'active');
                    })->whereNull('ended_at')->first();

                    if ($linkedSubSession) {
                        $isPackageSession = true;
                        $linkedSubSession->update([
                            'chat_session_id' => $sessionId,
                            'chat_status'     => 'closed',
                        ]);
                    }
                }

                $finalCost = $isPackageSession ? 0.00 : (ceil($durationSeconds / 60) * $session->rate_per_minute);
                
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
                        $pricing = $pricingCalculator->calculate($provider->astrologer, 'chat');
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
                    $this->walletService->logDebitOnly($session->consumer_id, $totalCost, 'chat_deduction', 'App\Models\ChatSession', $session->id);
                    
                    $provider = \App\Models\User::with('astrologer')->findOrFail($providerId);
                    $pricingCalculator = app(\App\Services\PricingCalculatorService::class);
                    $pricing = $pricingCalculator->calculate($provider->astrologer, 'chat');
                    $astrologerSharePct = (float) $pricing['astrologer_share_percentage'];
                    $totalCreditAmount = round(($totalCost * $astrologerSharePct) / 100, 2);
                    $adminCommissionAmount = round($totalCost - $totalCreditAmount, 2);

                    $this->walletService->logCreditOnly($session->provider_id, $totalCreditAmount, 'chat_credit', 'App\Models\ChatSession', $session->id);
                }

                // Update package sub-session if this is a prepaid package session
                if ($isPackageSession) {
                    $subSession = \App\Models\PackageSubSession::where(function ($q) use ($sessionId) {
                            $q->where('chat_session_id', $sessionId)
                              ->orWhere('call_session_id', $sessionId);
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
                                'ended_at' => $endTime,
                                'duration_used' => $durationUsed,
                                'session_state' => 'terminated',
                                'chat_status' => 'closed',
                                'call_status' => 'disconnected',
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
                                broadcast(new \App\Events\PackageSessionTerminated($purchase, "Your package session has exhausted all remaining balance.", 'chat'));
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
                if (\Illuminate\Support\Facades\Schema::hasColumn('chat_sessions', 'astrologer_earning')) {
                    $sessionUpdateData['astrologer_earning'] = $totalCreditAmount;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('chat_sessions', 'admin_commission')) {
                    $sessionUpdateData['admin_commission'] = $adminCommissionAmount;
                }

                $this->chatRepo->update($sessionId, $sessionUpdateData);

                // Clean up any stale or hanging chat sessions between these two users so they never auto-reopen
                \App\Models\ChatSession::where('consumer_id', $session->consumer_id)
                    ->where('provider_id', $session->provider_id)
                    ->whereIn('status', ['initiated', 'waiting', 'accepted', 'ongoing', 'active'])
                    ->where('id', '!=', $sessionId)
                    ->update([
                        'status'   => 'cancelled',
                        'ended_at' => $endTime,
                    ]);

                // Also clean up any lingering active call session between these two users
                \App\Models\CallSession::where('consumer_id', $session->consumer_id)
                    ->where('provider_id', $session->provider_id)
                    ->whereIn('status', ['initiated', 'ringing', 'accepted', 'ongoing'])
                    ->update([
                        'status'   => 'completed',
                        'ended_at' => $endTime,
                    ]);

                // Reset presence safely for both users (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);
                
                \App\Services\AstrologerService::flushCatalogCache();

                $session->refresh();
                return $session;

            } catch (Exception $e) {
                Log::error("Ending Chat Failed: session " . $sessionId . " error: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * Retrieve chat history for a session with pagination and ownership check.
     */
    public function getMessagesForSession($sessionId, $userId, $perPage = 30)
    {
        return $this->chatHistoryService->getMessagesForSession((int) $sessionId, (int) $userId, (int) $perPage);
    }

    public function getMessages($sessionId)
    {
        $session = \App\Models\ChatSession::findOrFail($sessionId);
        return $this->chatHistoryService->getMessagesForSession((int) $sessionId, (int) $session->consumer_id);
    }

    /**
     * Retrieve all chat sessions for a user with pagination.
     */
    public function getSessions($userId)
    {
        return $this->chatRepo->getSessionsByUserId($userId);
    }

    public function getUserSessions($userId, $perPage = 15)
    {
        return $this->chatRepo->getUserSessions($userId, $perPage);
    }

    public function getAstrologerSessions($userId, $perPage = 15)
    {
        return $this->chatRepo->getAstrologerSessions($userId, $perPage);
    }

    /**
     * Get the current active session (initiated, waiting, accepted or ongoing) for a user.
     */
    public function getActiveSession($userId)
    {
        $session = \App\Models\ChatSession::with(['consumer', 'provider.astrologer', 'latestMessage'])
            ->where(function ($query) use ($userId) {
                $query->where('consumer_id', $userId)
                      ->orWhere('provider_id', $userId);
            })
            ->whereIn('status', ['initiated', 'waiting', 'accepted', 'ongoing', 'active'])
            ->orderByRaw("CASE WHEN status IN ('ongoing', 'active', 'accepted') THEN 1 WHEN status IN ('initiated', 'waiting') THEN 2 ELSE 3 END")
            ->latest('id')
            ->first();

        if ($session) {
            if ($session->consumer) {
                $session->consumer->profile_photo_url = \App\Helpers\MediaHelper::getUrl($session->consumer->profile_photo);
            }
            if ($session->provider) {
                $session->provider->profile_photo_url = \App\Helpers\MediaHelper::getUrl($session->provider->profile_photo);
            }
        }

        return $session;
    }

    /**
     * Cancel/dismiss an initiated chat session by the consumer.
     */
    public function cancelChat($sessionId, $userId)
    {
        return DB::transaction(function () use ($sessionId, $userId) {
            try {
                $session = \App\Models\ChatSession::where('id', $sessionId)->lockForUpdate()->first();
                if (!$session) {
                    throw new Exception("Chat session not found.");
                }

                // Security: Only the consumer can cancel their own initiated chat
                if ($session->consumer_id != $userId) {
                    throw new Exception("You are not authorized to cancel this chat.", 403);
                }

                // Idempotent: If already cancelled, rejected or completed, return gracefully
                if (in_array($session->status, ['cancelled', 'rejected', 'completed'])) {
                    return $session;
                }

                if (!in_array($session->status, ['initiated', 'waiting'])) {
                    throw new Exception("Only initiated or waiting chats can be cancelled.");
                }

                $this->chatRepo->update($sessionId, [
                    'status' => 'cancelled',
                    'ended_at' => now(),
                ]);

                // Reset busy status for both consumer and provider safely (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);

                \App\Services\AstrologerService::flushCatalogCache();

                // Close any orphaned PackageSubSession linked to this cancelled chat
                \App\Models\PackageSubSession::where('chat_session_id', $sessionId)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now(), 'session_state' => 'terminated']);

                $session->refresh();
                return $session;

            } catch (Exception $e) {
                Log::error("Cancelling Chat Failed: session " . $sessionId . " error: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }

    /**
     * Automatically timeout/dismiss an initiated chat session by the system.
     */
    public function systemTimeoutChat($sessionId)
    {
        return DB::transaction(function () use ($sessionId) {
            try {
                $session = $this->chatRepo->findById($sessionId);
                if (!$session) {
                    throw new Exception("Chat session not found.");
                }

                if ($session->status !== 'initiated') {
                    return $session; // Already accepted or cancelled
                }

                $this->chatRepo->update($sessionId, [
                    'status' => 'cancelled',
                    'ended_at' => now(),
                ]);

                // Reset busy status for both consumer and provider safely (checks if other sessions like Live stream are active)
                $this->presenceService->syncPresence((int) $session->consumer_id);
                $this->presenceService->syncPresence((int) $session->provider_id);

                \App\Services\AstrologerService::flushCatalogCache();

                // Close any orphaned PackageSubSession linked to this timed-out chat.
                // This prevents the user from being locked out of starting new package sessions.
                \App\Models\PackageSubSession::where('chat_session_id', $sessionId)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now()]);

                $session->refresh();
                return $session;

            } catch (Exception $e) {
                Log::error("System Timing Out Chat Failed: session " . $sessionId . " error: " . $e->getMessage());
                throw $e;
            }
        }, 3);
    }
}
