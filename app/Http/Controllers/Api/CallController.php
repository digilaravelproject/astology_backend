<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CallService;
use App\Helpers\ApiResponse;
use App\Events\CallInitiated;
use App\Events\CallAccepted;
use App\Events\CallEnded;
use App\Events\CallDismissed;
use App\Events\IceCandidateSent;
use App\Events\WebRtcSdpUpdated;
use App\Events\LiveSessionCallStatusUpdated;
use App\Models\CallSession;
use App\Models\IceCandidate;
use App\Jobs\CallBillingTickJob;
use Exception;

class CallController extends Controller
{
    protected $callService;

    public function __construct(CallService $callService)
    {
        $this->callService = $callService;
    }

    // ─────────────────────────────────────────────────────────
    // INITIATE
    // ─────────────────────────────────────────────────────────

    public function initiateCall(Request $request)
    {
        $allowNullableOffer = $request->boolean('supports_livekit') && config('livekit.one_to_one_enabled', false);
        $request->validate([
            'provider_id'         => 'required|exists:users,id',
            'offer'               => $allowNullableOffer ? 'nullable|string' : 'required|string',
            'supports_livekit'    => 'nullable|boolean',
            'live_session_id'     => 'nullable|integer|exists:live_sessions,id',
            'is_package_session'  => 'nullable|boolean',
            'is_package'          => 'nullable|boolean',
            'sub_session_id'      => 'nullable|integer',
            'package_id'          => 'nullable|integer',
            'package_purchase_id' => 'nullable|integer',
        ]);

        try {
            $consumer = $request->user();
            $consumerId = $consumer->id;
            $isPackageCall = $request->boolean('is_package_session')
                || $request->boolean('is_package')
                || $request->filled('sub_session_id')
                || $request->filled('package_id')
                || $request->filled('package_purchase_id');

            $session = $this->callService->initiateCall(
                $consumerId,
                $request->provider_id,
                $isPackageCall,
                $request->live_session_id,
                $request->input('sub_session_id'),
                $request->input('package_purchase_id'),
                $request->offer
            );
            $wasNewlyCreated = (bool) $session->wasRecentlyCreated;
            $session->load(['consumer', 'provider']);

            if ($request->filled('sub_session_id') && $wasNewlyCreated) {
                $sub = \App\Models\PackageSubSession::where('id', $request->sub_session_id)
                    ->whereHas('purchase', function ($q) use ($consumerId, $request) {
                        $q->where('user_id', $consumerId)
                          ->where('astrologer_id', $request->provider_id)
                          ->where('status', 'active');
                    })
                    ->first();
                if ($sub) {
                    $sub->update([
                        'call_session_id' => $session->id,
                        'call_status'     => 'ringing',
                        'mode'            => 'call',
                    ]);
                }
            }

            $subSession = \App\Models\PackageSubSession::where('call_session_id', $session->id)->first();
            $isPackage = $session->session_type === 'prepaid' || !is_null($subSession);

            // Phase 5B: Opt-in 1-to-1 LiveKit SFU room creation outside DB transaction (auto-fallback to P2P on error)
            $liveKitPayload = null;
            $hasTransportCols = \Illuminate\Support\Facades\Schema::hasColumn('call_sessions', 'transport')
                && \Illuminate\Support\Facades\Schema::hasColumn('call_sessions', 'livekit_room');
            if ($hasTransportCols && $this->callService->shouldUseLiveKitForCall(
                (int) $consumerId,
                (int) $request->provider_id,
                $request->boolean('supports_livekit')
            )) {
                try {
                    $lkService = app(\App\Services\LiveKitService::class);
                    $roomName = "call_{$session->id}";
                    $lkService->createRoom($roomName, emptyTimeout: 60, maxParticipants: 2);
                    $session->update([
                        'transport' => 'livekit',
                        'livekit_room' => $roomName,
                    ]);
                    $liveKitPayload = [
                        'ws_url' => $lkService->getWsUrl(),
                        'room_name' => $roomName,
                        'token' => $lkService->generateToken($roomName, "user_{$consumerId}", canPublish: true, canSubscribe: true),
                    ];
                } catch (\Throwable $lkEx) {
                    \Illuminate\Support\Facades\Log::warning('LiveKit 1-to-1 room creation failed; falling back to P2P', [
                        'session_id' => $session->id,
                        'error' => $lkEx->getMessage(),
                    ]);
                }
            }

            // Avoid duplicate CallInitiated + FCM RING push on 10s idempotent retries
            if ($wasNewlyCreated) {
                try {
                    broadcast(new CallInitiated($session, [
                        'id'                  => (int) $consumer->id,
                        'name'                => $consumer->name,
                        'phone'               => $consumer->phone,
                        'gender'              => $consumer->gender,
                        'date_of_birth'       => $consumer->date_of_birth ? ($consumer->date_of_birth instanceof \Carbon\Carbon ? $consumer->date_of_birth->toISOString() : $consumer->date_of_birth) : null,
                        'time_of_birth'       => $consumer->time_of_birth,
                        'place_of_birth'      => $consumer->place_of_birth,
                        'latitude'            => $consumer->latitude ? (float) $consumer->latitude : null,
                        'longitude'           => $consumer->longitude ? (float) $consumer->longitude : null,
                        'city'                => $consumer->city,
                        'country'             => $consumer->country,
                        'languages'           => $consumer->languages ?? [],
                        'profile_photo'       => $consumer->profile_photo,
                        'profile_photo_url'   => \App\Helpers\MediaHelper::getUrl($consumer->profile_photo),
                        'profile_completed'   => (bool) $consumer->profile_completed,
                        'offer'               => $request->offer,
                        'is_package'          => $isPackage,
                        'sub_session_id'      => $subSession?->id,
                    ]));
                } catch (\Throwable $bcEx) {
                    \Illuminate\Support\Facades\Log::warning('CallInitiated broadcast failed post-commit', [
                        'session_id' => $session->id,
                        'error'      => $bcEx->getMessage(),
                    ]);
                }
            }

            return ApiResponse::success([
                'session'        => $session,
                'transport'      => $session->transport ?? 'p2p',
                'livekit'        => $liveKitPayload,
                'sub_session'    => $subSession,
                'is_package'     => $isPackage,
                'sub_session_id' => $subSession?->id,
            ], 'Call initiated successfully');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // ACCEPT
    // ─────────────────────────────────────────────────────────

    public function acceptCall(Request $request, $sessionId)
    {
        $existingSession = $this->callService->getSession($sessionId);
        $isLiveKitSession = $existingSession && ($existingSession->transport ?? 'p2p') === 'livekit';
        $request->validate([
            'answer' => $isLiveKitSession ? 'nullable|string' : 'required|string',
        ]);

        try {
            $providerId = $request->user()->id;
            $session    = $this->callService->acceptCall($sessionId, $providerId, $request->answer);
            $justAccepted = (bool) ($session->getAttribute('_just_accepted') ?? false);
            $session->offsetUnset('_just_accepted');

            // Ensure answer attribute matches persisted SDP without overwriting outside lock on duplicate retries
            $session->answer = $session->provider_sdp ?: $request->answer;

            $liveKitPayload = null;
            if (($session->transport ?? 'p2p') === 'livekit' && !empty($session->livekit_room)) {
                $lkService = app(\App\Services\LiveKitService::class);
                $liveKitPayload = [
                    'ws_url' => $lkService->getWsUrl(),
                    'room_name' => $session->livekit_room,
                    'token' => $lkService->generateToken($session->livekit_room, "user_{$providerId}", canPublish: true, canSubscribe: true),
                ];
            }

            if ($justAccepted) {
                try {
                    broadcast(new CallAccepted($session));
                } catch (\Throwable $bcEx) {
                    \Illuminate\Support\Facades\Log::warning('CallAccepted broadcast failed post-commit', [
                        'session_id' => $session->id,
                        'error'      => $bcEx->getMessage(),
                    ]);
                }

                // If this is a live session call, notify all viewers in the room that the astrologer is on call
                if ($session->live_session_id || $session->isLive()) {
                    $session->loadMissing('consumer');
                    $consumerUser = $session->consumer;
                    try {
                        broadcast(new LiveSessionCallStatusUpdated((int) $session->live_session_id, [
                            'live_session_id' => (int) $session->live_session_id,
                            'is_on_call'      => true,
                            'call_session_id' => (int) $session->id,
                            'user'            => $consumerUser ? [
                                'id'                => (int) $consumerUser->id,
                                'name'              => (string) $consumerUser->name,
                                'profile_photo_url' => \App\Helpers\MediaHelper::getUrl($consumerUser->profile_photo),
                            ] : null,
                            'started_at'      => $session->started_at ? $session->started_at->toISOString() : now()->toISOString(),
                        ]));
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to broadcast LiveSessionCallStatusUpdated on acceptCall', [
                            'live_session_id' => $session->live_session_id,
                            'error'           => $e->getMessage(),
                        ]);
                    }
                }
            }

            // Attach ordered ICE candidates missed during background/killed state
            $iceCandidates = \App\Models\IceCandidate::where('call_session_id', $session->id)
                                                               ->where('receiver_id', $providerId)
                                                               ->orderBy('id')
                                                               ->limit(200)
                                                               ->get();
            $session->setAttribute('ice_candidates', $iceCandidates);

            return ApiResponse::success([
                'session'   => $session,
                'transport' => $session->transport ?? 'p2p',
                'livekit'   => $liveKitPayload,
            ], 'Call accepted successfully');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // REJECT  (astrologer refuses the incoming call)
    // Fix: was incorrectly firing CallEnded — now fires CallDismissed
    // ─────────────────────────────────────────────────────────

    public function rejectCall(Request $request, $sessionId)
    {
        try {
            $providerId = $request->user()->id;
            $session    = $this->callService->rejectCall($sessionId, $providerId);

            // CallDismissed broadcasts to BOTH channels so the user's ring screen closes
            // (LiveSessionCallStatusUpdated is already broadcast inside CallService::rejectCall)
            broadcast(new CallDismissed($session, $providerId, 'rejected'));

            return ApiResponse::success(null, 'Call rejected');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // CANCEL  (user withdraws their own call request)
    // ─────────────────────────────────────────────────────────

    public function cancelCall(Request $request, $sessionId)
    {
        try {
            $consumerId = $request->user()->id;
            $session    = $this->callService->cancelCall($sessionId, $consumerId);
            $justCancelled = (bool) ($session->getAttribute('_just_cancelled') ?? false);
            $session->offsetUnset('_just_cancelled');

            // Only broadcast CallDismissed + DISMISS_CALL when the cancel actually transitioned the call
            // (never send cancel pushes for an already completed/billed call).
            if ($justCancelled) {
                broadcast(new CallDismissed($session, $consumerId, 'cancelled'));

                try {
                    $dismissPayload = \App\Services\Notification\PushNotificationPayload::forCallDismissed(
                        sessionId: (int) $session->id,
                        userId: (int) $consumerId,
                        reason: 'cancelled'
                    );
                    \App\Services\NotificationService::sendToUser((int) $session->provider_id, $dismissPayload, saveInApp: false, sync: true);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Failed to send synchronous DISMISS_CALL FCM push: {$e->getMessage()}");
                }
            }

            return ApiResponse::success(null, 'Call cancelled successfully');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // END  (either party ends an active call)
    // ─────────────────────────────────────────────────────────

    public function endCall(Request $request, $sessionId)
    {
        try {
            $userId = $request->user()->id;
            $session = $this->callService->endCall($sessionId, $userId);
            if (!$session) {
                return ApiResponse::error('Call session not found', 404);
            }
            // Derive ringing vs ongoing from the locked persisted session row (avoids stale pre-lock read race)
            $wasRinging = is_null($session->started_at) && (int) ($session->duration_seconds ?? 0) === 0;

            if ($wasRinging) {
                // If caller hung up before astrologer answered, dismiss the incoming call screen
                try {
                    broadcast(new CallDismissed($session, $userId, 'cancelled'));
                } catch (\Throwable $bcEx) {
                    \Illuminate\Support\Facades\Log::warning("CallDismissed broadcast failed on endCall: {$bcEx->getMessage()}");
                }

                try {
                    $dismissPayload = \App\Services\Notification\PushNotificationPayload::forCallDismissed(
                        sessionId: (int) $session->id,
                        userId: (int) $userId,
                        reason: 'cancelled'
                    );
                    $targetRecipient = ((int) $userId === (int) $session->consumer_id) ? (int) $session->provider_id : (int) $session->consumer_id;
                    \App\Services\NotificationService::sendToUser($targetRecipient, $dismissPayload, saveInApp: false, sync: true);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Failed to send synchronous DISMISS_CALL FCM push on endCall: {$e->getMessage()}");
                }
            } else {
                // Notify participants their call has ended
                try {
                    broadcast(new CallEnded($session, $userId));
                } catch (\Throwable $bcEx) {
                    \Illuminate\Support\Facades\Log::warning("CallEnded broadcast failed on endCall: {$bcEx->getMessage()}");
                }
            }

            $durationSeconds = (int) ($session->duration_seconds ?? 0);
            $totalCost = (float) ($session->total_cost ?? 0.00);

            $isPrepaid = $session->isPrepaid();
            $packageRemainingSeconds = null;
            if ($isPrepaid) {
                $sub = \App\Models\PackageSubSession::where('call_session_id', $session->id)->with('purchase')->first();
                $packageRemainingSeconds = $sub?->purchase?->remaining_duration;
            }

            // Calculate astrologer share
            $pricingCalculator = app(\App\Services\PricingCalculatorService::class);
            $pricing = $session->provider?->astrologer ? $pricingCalculator->calculate($session->provider->astrologer, 'call') : [];
            $astrologerSharePct = (float) ($pricing['astrologer_share_percentage'] ?? 80.00);
            $astrologerEarning = isset($session->astrologer_earning) ? (float) $session->astrologer_earning : round(($totalCost * $astrologerSharePct) / 100, 2);

            $billingDetails = [
                'session_type'              => $session->session_type ?? ($isPrepaid ? 'prepaid' : 'normal'),
                'duration_seconds'          => $durationSeconds,
                'package_remaining_seconds' => $packageRemainingSeconds,
                'user_details' => [
                    'duration_seconds' => $durationSeconds,
                    'amount_deducted'  => (float) $totalCost,
                ],
                'astrologer_details' => [
                    'duration_seconds' => $durationSeconds,
                    'amount_added'     => (float) $astrologerEarning,
                ],
            ];

            return ApiResponse::success([
                'session' => $session,
                'billing' => $billingDetails,
            ], 'Call ended successfully');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 403);
        }
    }

    // ─────────────────────────────────────────────────────────
    // REMOTE MIC MUTE SIGNALING (idempotent)
    // ─────────────────────────────────────────────────────────

    public function mediaStatus(Request $request, $sessionId)
    {
        $request->validate([
            'is_muted' => 'nullable|boolean',
            'type'     => 'nullable|in:audio',
            'status'   => 'nullable|in:on,off',
        ]);

        try {
            $userId  = $request->user()->id;
            $session = $this->callService->getSession($sessionId);

            if (!$session) {
                return ApiResponse::error('Call session not found', 404);
            }

            if ((int) $session->consumer_id === (int) $userId) {
                $role = 'consumer';
            } elseif ((int) $session->provider_id === (int) $userId) {
                $role = 'provider';
            } else {
                return ApiResponse::error('Unauthorized participation in this session', 403);
            }

            // Support both { is_muted: bool } and LiveSession pattern { type: 'audio', status: 'on'|'off' }
            if ($request->has('is_muted')) {
                $isMuted = (bool) $request->boolean('is_muted');
            } elseif ($request->filled('status')) {
                $isMuted = $request->input('status') === 'off';
            } else {
                return ApiResponse::error('Provide either is_muted or status (on|off)', 422);
            }

            $updatedAt = now()->utc()->toIso8601String();

            try {
                broadcast(new \App\Events\CallMediaStatusUpdated((int) $session->id, $role, $isMuted, $updatedAt))->toOthers();
            } catch (\Throwable $bcEx) {
                \Illuminate\Support\Facades\Log::warning('CallMediaStatusUpdated broadcast failed', [
                    'session_id' => $sessionId,
                    'error'      => $bcEx->getMessage(),
                ]);
            }

            return ApiResponse::success([
                'session_id' => (int) $session->id,
                'role'       => $role,
                'is_muted'   => $isMuted,
                'updated_at' => $updatedAt,
            ], 'Media status updated');
        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // ICE CANDIDATE RELAY
    // ─────────────────────────────────────────────────────────

    public function sendIceCandidate(Request $request, $sessionId)
    {
        $request->validate([
            'candidate' => 'required|string|max:4096',
        ]);

        try {
            $userId  = $request->user()->id;
            $session = $this->callService->getSession($sessionId);

            if (!$session || !in_array($session->status, ['initiated', 'ringing', 'accepted', 'ongoing'])) {
                return ApiResponse::error('Invalid or expired session', 400);
            }

            // Security: only actual participants may relay ICE candidates
            if ($session->consumer_id == $userId) {
                $receiverId = $session->provider_id;
            } elseif ($session->provider_id == $userId) {
                $receiverId = $session->consumer_id;
            } else {
                return ApiResponse::error('Unauthorized participation in this session', 403);
            }

            $iceRow = IceCandidate::create([
                'call_session_id' => $sessionId,
                'sender_id'       => $userId,
                'receiver_id'     => $receiverId,
                'candidate'       => $request->candidate,
            ]);

            $broadcastOk = true;
            try {
                broadcast(new IceCandidateSent($session, $request->candidate, $receiverId, $userId, $iceRow->id))->toOthers();
            } catch (\Throwable $bcEx) {
                $broadcastOk = false;
                \Illuminate\Support\Facades\Log::warning('IceCandidateSent broadcast failed', [
                    'session_id' => $sessionId,
                    'error'      => $bcEx->getMessage(),
                ]);
            }

            $candStr = (string) $request->candidate;
            $candType = preg_match('/\btyp\s+(host|srflx|prflx|relay)\b/i', $candStr, $mType) ? strtolower($mType[1]) : 'unknown';
            $candProto = preg_match('/\bcandidate:\S+\s+\d+\s+(udp|tcp)\b/i', $candStr, $mProto) ? strtolower($mProto[1]) : 'unknown';

            \Illuminate\Support\Facades\Log::info('ICE candidate relayed', [
                'session_id'     => (int) $sessionId,
                'ice_row_id'     => (int) $iceRow->id,
                'sender_id'      => (int) $userId,
                'sender_role'    => $session->consumer_id == $userId ? 'consumer' : 'provider',
                'receiver_id'    => (int) $receiverId,
                'candidate_type' => $candType,
                'protocol'       => $candProto,
                'broadcast_ok'   => $broadcastOk,
            ]);

            return ApiResponse::success(['seq' => (int) $iceRow->id], 'Candidate sent');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // UPDATE SDP (mid-call SDP re-exchange for reconnect)
    // ─────────────────────────────────────────────────────────

    public function updateSdp(Request $request, $sessionId)
    {
        $request->validate([
            'sdp'  => 'required|string|max:32768',
            'type' => 'required|in:offer,answer',
        ]);

        try {
            $userId = $request->user()->id;
            static $hasSdpMetaCols = null;
            if ($hasSdpMetaCols === null) {
                $hasSdpMetaCols = \Illuminate\Support\Facades\Schema::hasColumn('call_sessions', 'sdp_type')
                    && \Illuminate\Support\Facades\Schema::hasColumn('call_sessions', 'sdp_version');
            }

            $result = \Illuminate\Support\Facades\DB::transaction(function () use ($sessionId, $userId, $request, $hasSdpMetaCols) {
                $session = CallSession::where('id', $sessionId)->lockForUpdate()->first();
                if (!$session || !in_array($session->status, ['accepted', 'ongoing'])) {
                    return ['error' => 'Session is not active', 'code' => 400];
                }
                if ($session->consumer_id != $userId && $session->provider_id != $userId) {
                    return ['error' => 'Unauthorized', 'code' => 403];
                }

                $column = ($userId == $session->consumer_id) ? 'consumer_sdp' : 'provider_sdp';
                $updateData = [$column => $request->sdp];
                $version = null;
                if ($hasSdpMetaCols) {
                    $version = ((int) ($session->sdp_version ?? 0)) + 1;
                    $updateData['sdp_type'] = $request->type;
                    $updateData['sdp_version'] = $version;
                }
                $session->update($updateData);

                return ['session' => $session, 'version' => $version];
            }, 3);

            if (isset($result['error'])) {
                return ApiResponse::error($result['error'], $result['code']);
            }

            $session = $result['session'];
            $version = $result['version'];

            // Relay to the other peer (toOthers prevents self-echo when X-Socket-ID is sent)
            try {
                broadcast(new WebRtcSdpUpdated($session, $request->sdp, $userId, $request->type, $version))->toOthers();
            } catch (\Throwable $bcEx) {
                \Illuminate\Support\Facades\Log::warning('WebRtcSdpUpdated broadcast failed', [
                    'session_id' => $sessionId,
                    'error'      => $bcEx->getMessage(),
                ]);
            }

            return ApiResponse::success([
                'type'    => $request->type,
                'version' => $version,
            ], 'SDP updated successfully');
        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // SESSION LIVENESS CHECK (used by mobile ColdStartDetector)
    // ─────────────────────────────────────────────────────────

    public function getCallStatus(Request $request, $sessionId)
    {
        try {
            $userId = (int) $request->user()->id;
            $session = CallSession::select([
                'id', 'consumer_id', 'provider_id', 'status', 'call_type',
                'transport', 'livekit_room', 'started_at', 'ended_at',
                'duration_seconds', 'sdp_type', 'sdp_version', 'created_at',
            ])->find($sessionId);

            if (!$session) {
                return ApiResponse::error('Call session not found', 404);
            }
            if ((int) $session->consumer_id !== $userId && (int) $session->provider_id !== $userId) {
                return ApiResponse::error('Unauthorized', 403);
            }

            $activeStatuses = ['initiated', 'ringing', 'waiting', 'accepted', 'ongoing'];

            return ApiResponse::success([
                'session_id'       => (int) $session->id,
                'status'           => (string) $session->status,
                'is_active'        => in_array($session->status, $activeStatuses, true),
                'transport'        => (string) ($session->transport ?? 'p2p'),
                'livekit_room'     => $session->livekit_room,
                'has_offer'        => !empty(CallSession::where('id', $session->id)->value('consumer_sdp')),
                'sdp_version'      => (int) ($session->sdp_version ?? 0),
                'started_at'       => $session->started_at?->toIso8601String(),
                'ended_at'         => $session->ended_at?->toIso8601String(),
                'duration_seconds' => (int) ($session->duration_seconds ?? 0),
                'server_time'      => now()->toIso8601String(),
            ], 'Call status fetched');
        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // PENDING CALLS (for astrologer to see unanswered rings on reconnect)
    // ─────────────────────────────────────────────────────────

    public function pending(Request $request)
    {
        try {
            $userId = $request->user()->id;

            $sessions = CallSession::with([
                'consumer:id,name,phone,gender,date_of_birth,time_of_birth,place_of_birth,latitude,longitude,city,country,languages,profile_photo,profile_completed',
            ])
            ->where('provider_id', $userId)
            ->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->whereIn('status', ['initiated', 'ringing'])
                       ->where('created_at', '>=', now()->subSeconds(45));
                })->orWhere(function ($q2) {
                    $q2->where('status', 'waiting')
                       ->where('created_at', '>=', now()->subSeconds(90));
                });
            })
            ->latest('id')
            ->get()
            ->map(function ($session) {
                $consumer = $session->consumer;
                $caller = $consumer ? [
                    'id'                  => (int) $consumer->id,
                    'name'                => $consumer->name,
                    'phone'               => $consumer->phone,
                    'gender'              => $consumer->gender,
                    'date_of_birth'       => $consumer->date_of_birth ? ($consumer->date_of_birth instanceof \Carbon\Carbon ? $consumer->date_of_birth->toISOString() : $consumer->date_of_birth) : null,
                    'time_of_birth'       => $consumer->time_of_birth,
                    'place_of_birth'      => $consumer->place_of_birth,
                    'latitude'            => $consumer->latitude ? (float) $consumer->latitude : null,
                    'longitude'           => $consumer->longitude ? (float) $consumer->longitude : null,
                    'city'                => $consumer->city,
                    'country'             => $consumer->country,
                    'languages'           => $consumer->languages ?? [],
                    'profile_photo'       => $consumer->profile_photo,
                    'profile_photo_url'   => \App\Helpers\MediaHelper::getUrl($consumer->profile_photo),
                    'profile_completed'   => (bool) $consumer->profile_completed,
                ] : null;

                return [
                    'id'           => (int) $session->id,
                    'status'       => $session->status,
                    'transport'    => $session->transport ?? 'p2p',
                    'livekit_room' => $session->livekit_room,
                    'offer'        => $session->consumer_sdp,
                    'caller'      => $caller,
                    'consumer'    => $caller,
                    'created_at'  => $session->created_at?->toISOString(),
                    'expires_at'  => $session->created_at ? $session->created_at->addSeconds(45)->toISOString() : null,
                ];
            });

            return ApiResponse::success([
                'pending_calls' => $sessions->values(),
                'total'         => $sessions->count(),
            ], 'Pending calls retrieved successfully');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // GET CURRENT ACTIVE CALL SESSION (for app resume / reconnect)
    // ─────────────────────────────────────────────────────────

    public function getCurrentSession(Request $request)
    {
        try {
            $userId = $request->user()->id;

            $session = CallSession::with([
                'consumer:id,name,phone,gender,date_of_birth,time_of_birth,place_of_birth,latitude,longitude,city,country,languages,profile_photo,profile_completed',
                'provider:id,name,profile_photo',
                'provider.astrologer:user_id,call_rate_per_minute',
            ])
            ->where(function ($q) use ($userId) {
                $q->where('consumer_id', $userId)
                  ->orWhere('provider_id', $userId);
            })
            ->whereIn('status', ['initiated', 'ringing', 'accepted', 'waiting', 'ongoing'])
            ->orderByRaw("CASE WHEN status IN ('ongoing', 'accepted') THEN 1 WHEN status IN ('initiated', 'ringing', 'waiting') THEN 2 ELSE 3 END")
            ->latest('id')
            ->first();

            if (!$session) {
                return ApiResponse::success(null, 'No active call session found');
            }

            $isPrepaid = false;
            $remainingDurationSeconds = null;
            $packageInfo = null;

            if ($session->consumer) {
                $session->consumer->profile_photo_url = \App\Helpers\MediaHelper::getUrl($session->consumer->profile_photo);
            }
            if ($session->provider) {
                $session->provider->profile_photo_url = \App\Helpers\MediaHelper::getUrl($session->provider->profile_photo);
            }

            $subSession = \App\Models\PackageSubSession::where('call_session_id', $session->id)
                ->whereNull('ended_at')
                ->first();

            if ($subSession) {
                $isPrepaid = true;
                $purchase = $subSession->purchase;
                if ($purchase) {
                    $remainingDurationSeconds = (int) $purchase->remaining_duration;
                    if ($subSession->started_at) {
                        $elapsed = now()->diffInSeconds($subSession->started_at);
                        $remainingDurationSeconds = max(0, $remainingDurationSeconds - (int) $elapsed);
                    }
                }

                $packageInfo = [
                    'package_purchase_id'        => (int) $subSession->package_purchase_id,
                    'package_sub_session_id'     => (int) $subSession->id,
                    'remaining_duration_seconds' => $remainingDurationSeconds,
                ];
            }

            $session->billing_mode       = $isPrepaid ? 'prepaid' : 'normal';
            $session->is_normal          = !$isPrepaid;
            $session->is_prepaid         = $isPrepaid;
            $session->is_package_session = $isPrepaid;
            $session->package_info       = $packageInfo;

            // Fetch ordered ICE candidates for the current user (supports optional ?after_id= cursor)
            $afterId = (int) $request->query('after_id', 0);
            $iceQuery = \App\Models\IceCandidate::where('call_session_id', $session->id)
                ->where('receiver_id', $userId);
            if ($afterId > 0) {
                $iceQuery->where('id', '>', $afterId);
            }
            $iceCandidates = $iceQuery->orderBy('id')->limit(200)->get();
            $session->setAttribute('ice_candidates', $iceCandidates);

            $liveKitPayload = null;
            if (($session->transport ?? 'p2p') === 'livekit' && !empty($session->livekit_room)) {
                $lkService = app(\App\Services\LiveKitService::class);
                $liveKitPayload = [
                    'ws_url' => $lkService->getWsUrl(),
                    'room_name' => $session->livekit_room,
                    'token' => $lkService->generateToken($session->livekit_room, "user_{$userId}", canPublish: true, canSubscribe: true),
                ];
            }

            return ApiResponse::success(
                [
                    'session'                    => $session,
                    'transport'                  => $session->transport ?? 'p2p',
                    'livekit'                    => $liveKitPayload,
                    'billing_mode'               => $isPrepaid ? 'prepaid' : 'normal',
                    'is_normal'                  => !$isPrepaid,
                    'is_prepaid'                 => $isPrepaid,
                    'is_package_session'         => $isPrepaid,
                    'session_type'               => $session->session_type ?? 'call',
                    'package_info'               => $packageInfo,
                    'remaining_duration_seconds' => $remainingDurationSeconds,
                ],
                'Current active call session retrieved successfully'
            );

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // USER (CONSUMER) CALL HISTORY
    // ─────────────────────────────────────────────────────────

    public function getUserSessions(Request $request)
    {
        try {
            $userId  = $request->user()->id;
            $perPage = min((int) $request->query('per_page', 15), 50);

            $sessions = CallSession::with([
                'provider:id,name,profile_photo',
                'provider.astrologer:user_id,call_rate_per_minute',
            ])
            ->where('consumer_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

            return ApiResponse::success($sessions, 'Call sessions retrieved successfully');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // ASTROLOGER (PROVIDER) CALL HISTORY
    // ─────────────────────────────────────────────────────────

    public function getAstrologerSessions(Request $request)
    {
        try {
            $userId  = $request->user()->id;
            $perPage = min((int) $request->query('per_page', 15), 50);

            $sessions = CallSession::with([
                'consumer:id,name,profile_photo,gender,date_of_birth,time_of_birth,place_of_birth,latitude,longitude',
            ])
            ->where('provider_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

            $consumerIds = $sessions->pluck('consumer_id')->unique()->toArray();
            $assistanceSessions = \App\Models\ChatAssistanceSession::where(function($query) use ($userId, $consumerIds) {
                    $query->where('provider_id', $userId)
                          ->whereIn('consumer_id', $consumerIds);
                })
                ->orWhere(function($query) use ($userId, $consumerIds) {
                    $query->where('consumer_id', $userId)
                          ->whereIn('provider_id', $consumerIds);
                })
                ->get()
                ->mapWithKeys(function ($session) use ($userId) {
                    $otherId = ($session->consumer_id == $userId) ? $session->provider_id : $session->consumer_id;
                    return [$otherId => $session->id];
                });

            $sessions->getCollection()->transform(function ($session) use ($assistanceSessions) {
                $assistanceSessionId = $assistanceSessions[$session->consumer_id] ?? null;
                $session->chat_assistance_session_id = $assistanceSessionId;
                if ($session->consumer) {
                    $session->consumer->chat_assistance_session_id = $assistanceSessionId;
                }
                $session->astrologer_earning = (float) $session->astrologer_earning;
                return $session;
            });

            return ApiResponse::success($sessions, 'Call sessions retrieved successfully');

        } catch (Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }
}
