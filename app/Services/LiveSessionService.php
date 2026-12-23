<?php

namespace App\Services;

use App\Models\LiveSession;
use App\Models\LiveSessionParticipant;
use App\Models\LiveComment;
use App\Models\User;
use App\Events\NewLiveComment;
use App\Events\ViewerCountUpdated;
use App\Events\LiveSessionStarted;
use App\Events\LiveSessionEnded;
use App\Events\ActiveLiveSessionsUpdated;
use App\Events\AstrologerMediaStatusChanged;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Services\ContentSanitizerService;

class LiveSessionService
{
    public function __construct(
        protected LiveKitService $liveKit,
    ) {}

    public function getActiveSessions(): Collection
    {
        return LiveSession::with('astrologer.user:id,name,profile_photo')
            ->where('status', 'ongoing')
            ->where('session_type', 'public')
            ->latest('id')
            ->get()
            ->unique('astrologer_id')
            ->map(fn($session) => $this->formatSessionListItem($session));
    }

    public function getSessionDetail(int $id): array
    {
        $session = LiveSession::with([
            'astrologer.user:id,name,gender,profile_photo',
            'astrologer.skill',
        ])->findOrFail($id);

        return $this->formatSessionDetail($session);
    }

    public function generateWatchToken(int $id, $user): array
    {
        $session = LiveSession::findOrFail($id);

        if ($session->status !== 'ongoing') {
            throw new \RuntimeException('Live session is not currently active');
        }

        if (!$session->is_broadcasting || !$session->room_uuid) {
            throw new \RuntimeException('Broadcast has not started yet');
        }

        $identity = 'user_' . $user->id;

        LiveSessionParticipant::updateOrCreate(
            [
                'live_session_id' => $session->id,
                'user_id' => $user->id,
                'role' => 'viewer',
            ],
            [
                'livekit_identity' => $identity,
            ]
        );

        $token = $this->liveKit->generateToken(
            $session->room_uuid,
            $identity,
            canPublish: false,
            canSubscribe: true
        );

        return [
            'livekit_ws_url' => $this->liveKit->getWsUrl(),
            'room_uuid' => $session->room_uuid,
            'token' => $token,
        ];
    }

    public function joinSession(int $id, $user): array
    {
        $session = LiveSession::with([
            'astrologer.user:id,name,gender,profile_photo',
            'astrologer.skill',
        ])->findOrFail($id);

        if ($session->status !== 'ongoing') {
            throw new \RuntimeException('Live session is not currently active');
        }

        $participant = LiveSessionParticipant::where('live_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereNull('left_at')
            ->first();

        $shouldIncrement = false;

        if (!$participant) {
            $participant = LiveSessionParticipant::updateOrCreate(
                ['live_session_id' => $session->id, 'user_id' => $user->id, 'role' => 'viewer'],
                ['joined_at' => now(), 'left_at' => null]
            );
            $shouldIncrement = true;
        } elseif (!$participant->joined_at) {
            $participant->update(['joined_at' => now()]);
            $shouldIncrement = true;
        }

        if ($shouldIncrement) {
            $session->increment('viewer_count');
            $session->refresh();
        }

        try {
            broadcast(new ViewerCountUpdated($session->id, $session->viewer_count, 'joined', [
                'user_id'     => $user->id,
                'user_name'   => $user->name,
                'user_avatar' => \App\Helpers\MediaHelper::getUrl($user->profile_photo),
                'joined_at'   => now()->toISOString(),
            ]));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to broadcast viewer count on join', ['error' => $e->getMessage()]);
        }

        $lastComments = LiveComment::with('user:id,name,profile_photo')
            ->where('live_session_id', $session->id)
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn($comment) => [
                'id' => $comment->id,
                'user_id' => $comment->user_id,
                'user_name' => $comment->user->name ?? 'Unknown',
                'user_avatar' => $comment->user->profile_photo
                    ? \App\Helpers\MediaHelper::getUrl($comment->user->profile_photo)
                    : null,
                'message' => $comment->message,
                'created_at' => $comment->created_at->toISOString(),
            ]);

        return [
            'session' => $this->formatSessionDetail($session),
            'last_comments' => $lastComments->values(),
        ];
    }

    public function leaveSession(int $id, $user): void
    {
        $session = LiveSession::findOrFail($id);

        $participant = LiveSessionParticipant::where('live_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereNull('left_at')
            ->first();

        if ($participant) {
            $participant->update(['left_at' => now()]);

            if ($session->viewer_count > 0) {
                $session->decrement('viewer_count');
                $session->refresh();
            }
        }

        try {
            broadcast(new ViewerCountUpdated($session->id, $session->viewer_count, 'left', [
                'user_id'     => $user->id,
                'user_name'   => $user->name,
                'user_avatar' => \App\Helpers\MediaHelper::getUrl($user->profile_photo),
                'left_at'     => now()->toISOString(),
            ]));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to broadcast viewer count on leave', ['error' => $e->getMessage()]);
        }
    }

    public function addComment(int $sessionId, $user, string $message): array
    {
        $session = LiveSession::findOrFail($sessionId);

        if ($session->status !== 'ongoing') {
            throw new \RuntimeException('Live session is not currently active');
        }

        $sanitizedMessage = ContentSanitizerService::sanitize($message);

        $comment = LiveComment::create([
            'live_session_id' => $session->id,
            'user_id' => $user->id,
            'message' => $sanitizedMessage,
        ]);

        try {
            broadcast(new NewLiveComment($session->id, [
                'id'          => $comment->id,
                'user_id'     => $user->id,
                'user_name'   => $user->name,
                'name'        => $user->name,
                'sender_name' => $user->name,
                'user_avatar' => \App\Helpers\MediaHelper::getUrl($user->profile_photo),
                'message'     => $comment->message,
                'created_at'  => $comment->created_at->toISOString(),
            ]));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to broadcast comment', ['error' => $e->getMessage()]);
        }

        return [
            'id'          => $comment->id,
            'user_id'     => $user->id,
            'user_name'   => 'You',
            'name'        => 'You',
            'sender_name' => $user->name,
            'is_self'     => true,
            'user_avatar' => $user->profile_photo ? \App\Helpers\MediaHelper::getUrl($user->profile_photo) : null,
            'message'     => $comment->message,
            'created_at'  => $comment->created_at->toISOString(),
        ];
    }

    public function getComments(int $sessionId, int $perPage = 50, string $order = 'asc', ?int $currentUserId = null): array
    {
        $session = LiveSession::findOrFail($sessionId);

        $sortDirection = strtolower($order) === 'desc' ? 'desc' : 'asc';

        $comments = LiveComment::with('user:id,name,profile_photo')
            ->where('live_session_id', $session->id)
            ->orderBy('id', $sortDirection)
            ->paginate($perPage);

        // Fetch gifts lookup for matching gift comments and attaching gift photo
        $allGifts = \App\Models\Gift::all();
        $giftsLookup = [];
        foreach ($allGifts as $g) {
            $giftsLookup[strtoupper(trim($g->title))] = [
                'id'       => $g->id,
                'title'    => $g->title,
                'icon_url' => $g->icon_url,
            ];
        }

        $data = $comments->map(function ($comment) use ($currentUserId, $giftsLookup) {
            $isSelf = $currentUserId && ((int) $comment->user_id === (int) $currentUserId);
            $rawName = $comment->user->name ?? 'Unknown';
            $displayName = $isSelf ? 'You' : $rawName;

            // Detect if this comment corresponds to a gift
            $rawMessage = $comment->message ?? '';
            $matchedGift = null;

            foreach ($giftsLookup as $titleUpper => $giftData) {
                if (stripos($rawMessage, $titleUpper) !== false) {
                    $matchedGift = $giftData;
                    break;
                }
            }

            // Strip legacy [Gift: ...] prefix if stored in database
            $cleanedMessage = preg_replace('/^\[Gift:\s*[^\]]+\]\s*/i', '', $rawMessage);
            // Strip celebration popper / party emojis (🎉, 🎊, 🎁, etc.)
            $cleanedMessage = trim(preg_replace('/[\x{1F389}\x{1F38A}\x{1F388}\x{1F381}]/u', '', $cleanedMessage));

            if ($matchedGift && stripos($cleanedMessage, 'Sent a') === 0) {
                $cleanedMessage = "Sent a {$matchedGift['title']}";
            } elseif (empty($cleanedMessage)) {
                $cleanedMessage = $matchedGift ? "Sent a {$matchedGift['title']}" : 'Sent a gift';
            }

            return [
                'id'          => $comment->id,
                'user_id'     => $comment->user_id,
                'user_name'   => $displayName,
                'name'        => $displayName,
                'sender_name' => $rawName,
                'is_self'     => (bool) $isSelf,
                'user_avatar' => $comment->user->profile_photo ? \App\Helpers\MediaHelper::getUrl($comment->user->profile_photo) : null,
                'message'     => $cleanedMessage,
                'is_gift'     => !is_null($matchedGift),
                'gift'        => $matchedGift,
                'gift_icon'   => $matchedGift['icon_url'] ?? null,
                'gift_photo'  => $matchedGift['icon_url'] ?? null,
                'created_at'  => $comment->created_at->toISOString(),
            ];
        });

        return [
            'data' => $data->values(),
            'pagination' => [
                'current_page' => $comments->currentPage(),
                'total_pages' => $comments->lastPage(),
                'per_page' => $comments->perPage(),
                'total' => $comments->total(),
            ],
        ];
    }

    // ─────────────────────────────────────────────────────────
    // Astrologer-side methods
    // ─────────────────────────────────────────────────────────

    /**
     * Create a new live session for an astrologer.
     */
    public function createSession(int $astrologerId, array $data): array
    {
        $isInstant = filter_var($data['is_instant'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $liveSessionData = [
            'astrologer_id' => $astrologerId,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'scheduled_at' => $isInstant ? now() : $data['scheduled_at'],
            'session_type' => $data['session_type'],
            'status' => $isInstant ? 'ongoing' : 'upcoming',
            'duration_minutes' => $data['duration_minutes'] ?? 60,
            'max_participants' => $data['max_participants'] ?? 100,
            'is_camera_on' => $isInstant ? true : false,
            'is_audio_on' => $isInstant ? true : false,
        ];

        if ($isInstant) {
            // Idempotency: If astrologer tapped "Go Live" twice in rapid succession (within 5s), return existing session
            $recentOngoing = LiveSession::where('astrologer_id', $astrologerId)
                ->where('status', 'ongoing')
                ->where('created_at', '>=', now()->subSeconds(5))
                ->latest('id')
                ->first();
            if ($recentOngoing) {
                return $this->formatSession($recentOngoing);
            }

            // Auto-complete any previous ongoing session of this astrologer to prevent duplicate active cards
            LiveSession::where('astrologer_id', $astrologerId)
                ->where('status', 'ongoing')
                ->update([
                    'status' => 'completed',
                    'is_broadcasting' => false,
                    'is_camera_on' => false,
                    'is_audio_on' => false,
                    'current_participants' => 0,
                    'viewer_count' => 0,
                ]);
        }

        $liveSession = LiveSession::create($liveSessionData);

        if ($isInstant) {
            $astrologerUserId = \App\Models\Astrologer::where('id', $astrologerId)->value('user_id');
            if ($astrologerUserId) {
                try {
                    app(\App\Services\PresenceService::class)->setBusy($astrologerUserId, $liveSession->id, 'live');
                } catch (\Throwable $e) {
                    Log::error('Failed to set astrologer busy in createSession (instant)', ['error' => $e->getMessage()]);
                }
            }
            \App\Services\AstrologerService::flushCatalogCache();
        } else {
            try {
                \App\Jobs\SendLiveSessionNotificationJob::dispatch($liveSession->id, 'scheduled');
            } catch (\Exception $e) {
                Log::error('Failed to dispatch scheduled live notification job', ['error' => $e->getMessage()]);
            }
        }

        return $this->formatSession($liveSession);
    }

    /**
     * Get paginated sessions for an astrologer with optional filtering.
     */
    public function getAstrologerSessions(int $astrologerId, string $filter = 'all', int $perPage = 15): array
    {
        if ($filter === 'upcoming') {
            $sessions = LiveSession::where('astrologer_id', $astrologerId)
                ->upcoming()
                ->paginate($perPage);

            return [
                'data' => $sessions->map(fn($s) => $this->formatSession($s))->values(),
                'pagination' => [
                    'current_page' => $sessions->currentPage(),
                    'total_pages' => $sessions->lastPage(),
                    'per_page' => $sessions->perPage(),
                    'total' => $sessions->total(),
                ],
            ];
        }

        if ($filter === 'completed') {
            $sessions = LiveSession::where('astrologer_id', $astrologerId)
                ->completed()
                ->paginate($perPage);

            return [
                'data' => $sessions->map(fn($s) => $this->formatSession($s))->values(),
                'pagination' => [
                    'current_page' => $sessions->currentPage(),
                    'total_pages' => $sessions->lastPage(),
                    'per_page' => $sessions->perPage(),
                    'total' => $sessions->total(),
                ],
            ];
        }

        // Return all, separated by status
        $upcoming = LiveSession::where('astrologer_id', $astrologerId)
            ->upcoming()
            ->get()
            ->map(fn($s) => $this->formatSession($s));

        $completedQuery = LiveSession::where('astrologer_id', $astrologerId)
            ->completed()
            ->paginate($perPage);

        return [
            'upcoming' => [
                'data' => $upcoming->values(),
                'total' => $upcoming->count(),
            ],
            'completed' => [
                'data' => $completedQuery->map(fn($s) => $this->formatSession($s))->values(),
                'pagination' => [
                    'current_page' => $completedQuery->currentPage(),
                    'total_pages' => $completedQuery->lastPage(),
                    'per_page' => $completedQuery->perPage(),
                    'total' => $completedQuery->total(),
                ],
            ],
        ];
    }

    /**
     * Get a specific session by ID for an astrologer.
     */
    public function getAstrologerSession(int $astrologerId, int $sessionId): array
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        return $this->formatSession($liveSession);
    }

    /**
     * Update an existing session.
     */
    public function updateSession(int $astrologerId, int $sessionId, array $data): array
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        if ($liveSession->scheduled_at < now() && array_key_exists('scheduled_at', $data)) {
            throw new \Exception('Cannot update scheduled time for past sessions');
        }

        $allowedFields = [
            'title', 'description', 'scheduled_at', 'session_type',
            'status', 'duration_minutes', 'max_participants',
        ];

        $updateData = array_intersect_key($data, array_flip($allowedFields));

        $liveSession->update($updateData);

        return $this->formatSession($liveSession);
    }

    /**
     * Delete a session.
     */
    public function deleteSession(int $astrologerId, int $sessionId): string
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        if ($liveSession->status === 'ongoing') {
            throw new \Exception('Cannot delete an ongoing live session');
        }

        $title = $liveSession->title;
        $liveSession->delete();

        return $title;
    }

    /**
     * Start an upcoming session (go live).
     */
    public function startSession(int $astrologerId, int $sessionId): array
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        // Idempotency: If session is already ongoing, return it gracefully
        if ($liveSession->status === 'ongoing') {
            return $this->formatSession($liveSession);
        }

        if ($liveSession->status !== 'upcoming') {
            throw new \Exception('Only upcoming sessions can be started');
        }

        // Auto-complete any other ongoing sessions for this astrologer
        LiveSession::where('astrologer_id', $astrologerId)
            ->where('status', 'ongoing')
            ->where('id', '!=', $sessionId)
            ->update([
                'status' => 'completed',
                'is_broadcasting' => false,
                'is_camera_on' => false,
                'is_audio_on' => false,
                'current_participants' => 0,
                'viewer_count' => 0,
            ]);

        $liveSession->update([
            'status' => 'ongoing',
        ]);

        $freshSession = $liveSession->fresh(['astrologer.user']);

        // Mark astrologer as busy (live session started)
        try {
            $astrologerUserId = $freshSession->astrologer?->user_id;
            if ($astrologerUserId) {
                app(\App\Services\PresenceService::class)->setBusy($astrologerUserId, $liveSession->id, 'live');
            }
        } catch (\Throwable $e) {
            Log::error('Failed to set astrologer busy on startSession', ['error' => $e->getMessage()]);
        }

        try {
            $this->broadcastActiveSessionsUpdate('started', $freshSession);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast ActiveLiveSessionsUpdated on start', ['error' => $e->getMessage()]);
        }

        if (!$freshSession->is_live_notified) {
            $cooldownKey = "astro_live_notif_cooldown_{$astrologerId}";
            if (Cache::has($cooldownKey)) {
                Log::info("LiveSessionService: Live notification suppressed by 10-minute cooldown for Astrologer #{$astrologerId} in startSession.");
                $freshSession->update(['is_live_notified' => true]);
            } else {
                try {
                    \App\Jobs\SendLiveSessionNotificationJob::dispatch($freshSession->id, 'live');
                } catch (\Exception $e) {
                    Log::error('Failed to dispatch live notification job on startSession', ['error' => $e->getMessage()]);
                }
            }
        }

        return $this->formatSession($freshSession);
    }

    /**
     * Stop an ongoing session (end stream).
     */
    public function stopSession(int $astrologerId, int $sessionId): array
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        // Idempotent: If already completed/stopped, return existing session gracefully
        if ($liveSession->status === 'completed') {
            return $this->formatSession($liveSession);
        }

        if ($liveSession->status !== 'ongoing') {
            throw new \Exception('Only ongoing sessions can be stopped');
        }

        $existingRoomUuid = $liveSession->room_uuid;
        if ($existingRoomUuid) {
            try {
                $this->liveKit->deleteRoom($existingRoomUuid);
            } catch (\Exception $e) {
                Log::error('Failed to delete LiveKit room during stop', [
                    'room' => $existingRoomUuid,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Gracefully terminate any ongoing/ringing call session linked to this live session
        $activeCall = \App\Models\CallSession::where('live_session_id', $liveSession->id)
            ->whereIn('status', ['initiated', 'ringing', 'accepted', 'ongoing'])
            ->first();
        if ($activeCall) {
            try {
                $wasRinging = in_array($activeCall->status, ['initiated', 'ringing', 'waiting'], true);
                $hostUserId = $liveSession->astrologer?->user_id;
                $endedCall = app(\App\Services\CallService::class)->endCall($activeCall->id, $hostUserId);
                if ($endedCall) {
                    if ($wasRinging || !$endedCall->started_at) {
                        broadcast(new \App\Events\CallDismissed($endedCall, $hostUserId, 'cancelled'));
                    } else {
                        broadcast(new \App\Events\CallEnded($endedCall, $hostUserId));
                    }
                }
            } catch (\Throwable $e) {
                Log::error('Failed to end active live call on stopSession', [
                    'call_session_id' => $activeCall->id,
                    'error'           => $e->getMessage(),
                ]);
            }
        }

        try {
            broadcast(new AstrologerMediaStatusChanged(
                $liveSession->id,
                ['live_session_id' => $liveSession->id, 'user_id' => $liveSession->astrologer?->user_id, 'type' => 'camera', 'status' => 'off']
            ));
            broadcast(new AstrologerMediaStatusChanged(
                $liveSession->id,
                ['live_session_id' => $liveSession->id, 'user_id' => $liveSession->astrologer?->user_id, 'type' => 'audio', 'status' => 'off']
            ));
        } catch (\Exception $e) {
            Log::error('Failed to broadcast media status on session end', ['error' => $e->getMessage()]);
        }

        $liveSession->update([
            'status' => 'completed',
            'is_broadcasting' => false,
            'is_camera_on' => false,
            'is_audio_on' => false,
            'room_uuid' => null,
        ]);

        $freshSession = $liveSession->fresh();

        try {
            broadcast(new LiveSessionEnded($freshSession));
            $this->broadcastActiveSessionsUpdate('ended', $freshSession);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast LiveSessionEnded', ['error' => $e->getMessage()]);
        }

        // Sync astrologer presence now that live session ended (checks for other active sessions)
        try {
            $astrologerUserId = $liveSession->astrologer?->user_id ?? \App\Models\Astrologer::where('id', $astrologerId)->value('user_id');
            if ($astrologerUserId) {
                app(\App\Services\PresenceService::class)->syncPresence($astrologerUserId);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to sync astrologer presence on stopSession', ['error' => $e->getMessage()]);
        }
        \App\Services\AstrologerService::flushCatalogCache();

        return $this->formatSession($freshSession);
    }

    /**
     * Get the currently ongoing session for an astrologer.
     */
    public function getCurrentSession(int $astrologerId): ?array
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('status', 'ongoing')
            ->first();

        if (!$liveSession) {
            return null;
        }

        return $this->formatSession($liveSession);
    }

    /**
     * Start LiveKit broadcast for an ongoing session.
     */
    public function startBroadcast(int $astrologerId, int $sessionId): array
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        if ($liveSession->status !== 'ongoing') {
            throw new \Exception('Only ongoing sessions can start broadcasting');
        }

        if ($liveSession->room_uuid && $liveSession->is_broadcasting) {
            $astrologerUserId = $liveSession->astrologer?->user_id ?? \App\Models\Astrologer::where('id', $astrologerId)->value('user_id');
            if ($astrologerUserId) {
                try {
                    app(\App\Services\PresenceService::class)->setBusy($astrologerUserId, $liveSession->id, 'live');
                } catch (\Throwable $e) {
                    Log::error('Failed to set astrologer busy in startBroadcast (already active)', ['error' => $e->getMessage()]);
                }
            }
            \App\Services\AstrologerService::flushCatalogCache();

            $token = $this->liveKit->generateToken(
                $liveSession->room_uuid,
                'astro_' . $astrologerUserId,
                canPublish: true
            );

            return [
                'already_active' => true,
                'data' => [
                    'livekit_ws_url' => $this->liveKit->getWsUrl(),
                    'room_uuid' => $liveSession->room_uuid,
                    'token' => $token,
                ],
            ];
        }

        $roomName = 'live_' . $liveSession->id;

        try {
            $this->liveKit->createRoom($roomName);
        } catch (\RuntimeException $e) {
            throw new \RuntimeException($e->getMessage());
        }

        $liveSession->update([
            'room_uuid' => $roomName,
            'is_broadcasting' => true,
            'is_camera_on' => true,
            'is_audio_on' => true,
        ]);

        // Use the astrologer's user_id from the session relation or fallback to query
        $astrologerUserId = $liveSession->astrologer?->user_id ?? \App\Models\Astrologer::where('id', $astrologerId)->value('user_id');

        LiveSessionParticipant::updateOrCreate(
            [
                'live_session_id' => $liveSession->id,
                'user_id' => $astrologerUserId,
                'role' => 'astrologer',
            ],
            [
                'livekit_identity' => 'astro_' . $astrologerUserId,
                'joined_at' => now(),
                'left_at' => null,
            ]
        );

        $token = $this->liveKit->generateToken(
            $roomName,
            'astro_' . $astrologerUserId,
            canPublish: true
        );

        try {
            $freshBroadcastSession = $liveSession->fresh();
            $this->broadcastActiveSessionsUpdate('started', $freshBroadcastSession);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast ActiveLiveSessionsUpdated on startBroadcast', ['error' => $e->getMessage()]);
        }

        // Mark astrologer busy when broadcast starts
        try {
            if ($astrologerUserId) {
                app(\App\Services\PresenceService::class)->setBusy($astrologerUserId, $liveSession->id, 'live');
            }
        } catch (\Throwable $e) {
            Log::error('Failed to set astrologer busy on startBroadcast', ['error' => $e->getMessage()]);
        }
        \App\Services\AstrologerService::flushCatalogCache();

        if (!$liveSession->is_live_notified) {
            $cooldownKey = "astro_live_notif_cooldown_{$astrologerId}";
            if (Cache::has($cooldownKey)) {
                Log::info("LiveSessionService: Live notification suppressed by 10-minute cooldown for Astrologer #{$astrologerId} in startBroadcast.");
                $liveSession->update(['is_live_notified' => true]);
            } else {
                try {
                    \App\Jobs\SendLiveSessionNotificationJob::dispatch($liveSession->id, 'live');
                } catch (\Exception $e) {
                    Log::error('Failed to dispatch live notification job on startBroadcast', ['error' => $e->getMessage()]);
                }
            }
        }

        return [
            'already_active' => false,
            'data' => [
                'livekit_ws_url' => $this->liveKit->getWsUrl(),
                'room_uuid' => $roomName,
                'token' => $token,
            ],
        ];
    }

    /**
     * Stop LiveKit broadcast without ending the session.
     */
    public function stopBroadcast(int $astrologerId, int $sessionId): void
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        if (!$liveSession->is_broadcasting || !$liveSession->room_uuid) {
            // Already stopped or not broadcasting, treat as success (idempotent)
            return;
        }

        try {
            $this->liveKit->deleteRoom($liveSession->room_uuid);
        } catch (\Exception $e) {
            Log::error('Failed to delete LiveKit room', ['room' => $liveSession->room_uuid, 'error' => $e->getMessage()]);
        }

        LiveSessionParticipant::where('live_session_id', $liveSession->id)
            ->whereNull('left_at')
            ->update(['left_at' => now()]);

        $liveSession->update([
            'is_broadcasting' => false,
            'is_camera_on' => false,
            'is_audio_on' => false,
            'room_uuid' => null,
        ]);

        try {
            broadcast(new AstrologerMediaStatusChanged(
                $liveSession->id,
                ['live_session_id' => $liveSession->id, 'user_id' => $liveSession->astrologer?->user_id, 'type' => 'camera', 'status' => 'off']
            ));
            broadcast(new AstrologerMediaStatusChanged(
                $liveSession->id,
                ['live_session_id' => $liveSession->id, 'user_id' => $liveSession->astrologer?->user_id, 'type' => 'audio', 'status' => 'off']
            ));
        } catch (\Exception $e) {
            Log::error('Failed to broadcast media status on broadcast stop', ['error' => $e->getMessage()]);
        }

        // Sync astrologer presence on broadcast stop
        try {
            $astrologerUserId = $liveSession->astrologer?->user_id ?? \App\Models\Astrologer::where('id', $astrologerId)->value('user_id');
            if ($astrologerUserId) {
                app(\App\Services\PresenceService::class)->syncPresence($astrologerUserId);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to sync astrologer presence on stopBroadcast', ['error' => $e->getMessage()]);
        }
        \App\Services\AstrologerService::flushCatalogCache();
    }

    /**
     * Update astrologer media status (camera/audio on/off).
     */
    public function updateMediaStatus(int $astrologerId, int $sessionId, string $type, string $status): array
    {
        $liveSession = LiveSession::where('astrologer_id', $astrologerId)
            ->where('id', $sessionId)
            ->first();

        if (!$liveSession) {
            throw new \Exception('Live session not found');
        }

        if (!$liveSession->is_broadcasting) {
            throw new \Exception('No active broadcast');
        }

        $boolStatus = $status === 'on';

        if ($type === 'camera') {
            $liveSession->update(['is_camera_on' => $boolStatus]);
        } elseif ($type === 'audio') {
            $liveSession->update(['is_audio_on' => $boolStatus]);
        }

        try {
            broadcast(new AstrologerMediaStatusChanged(
                $liveSession->id,
                [
                    'live_session_id' => $liveSession->id,
                    'user_id' => $liveSession->astrologer?->user_id,
                    'type' => $type,
                    'status' => $status,
                ]
            ));
        } catch (\Exception $e) {
            Log::error('Failed to broadcast media status', ['error' => $e->getMessage()]);
        }

        $fresh = $liveSession->fresh();

        return [
            'live_session_id' => $fresh->id,
            'is_camera_on' => $fresh->is_camera_on,
            'is_audio_on' => $fresh->is_audio_on,
        ];
    }

    /**
     * Send notification to eligible followers when astrologer goes live or schedules a session.
     */
    private function notifyAllUsersAboutLive(LiveSession $liveSession, string $type = 'live'): void
    {
        if ($type === 'live') {
            if ($liveSession->is_live_notified) {
                return;
            }
            $cooldownKey = "astro_live_notif_cooldown_{$liveSession->astrologer_id}";
            if (Cache::has($cooldownKey)) {
                Log::info("LiveSessionService: Live notification suppressed by 10-minute cooldown for Astrologer #{$liveSession->astrologer_id} in notifyAllUsersAboutLive.");
                $liveSession->update(['is_live_notified' => true]);
                return;
            }
        }

        try {
            \App\Jobs\SendLiveSessionNotificationJob::dispatch($liveSession->id, $type);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch live notifications job: ' . $e->getMessage());
        }
    }

    /**
     * Format live session response for astrologer.
     */
    private function formatSession(LiveSession $session): array
    {
        return [
            'id' => $session->id,
            'astrologer_id' => $session->astrologer_id,
            'title' => $session->title,
            'description' => $session->description,
            'scheduled_at' => $session->scheduled_at->format('Y-m-d H:i:s'),
            'scheduled_date' => $session->scheduled_at->format('Y-m-d'),
            'scheduled_time' => $session->scheduled_at->format('H:i:s'),
            'session_type' => $session->session_type,
            'status' => $session->status,
            'is_broadcasting' => (bool) $session->is_broadcasting,
            'is_camera_on' => (bool) ($session->is_camera_on ?? true),
            'is_audio_on' => (bool) ($session->is_audio_on ?? true),
            'duration_minutes' => $session->duration_minutes,
            'max_participants' => $session->max_participants,
            'current_participants' => $session->current_participants,
            'viewer_count' => $session->viewer_count,
            'created_at' => $session->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $session->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    private function formatSessionListItem(LiveSession $session): array
    {
        $astrologer = $session->astrologer;
        $astrologerUser = $astrologer?->user;

        $photoUrl = $astrologer?->profile_photo_url ?? $astrologerUser?->profile_photo_url;
        $rawPhoto = $astrologer?->profile_photo ?? $astrologerUser?->profile_photo;

        return [
            'id' => $session->id,
            'title' => $session->title,
            'astrologer' => $astrologer ? [
                'id' => (int) $astrologer->id,
                'astrologer_id' => (int) $astrologer->id,
                'user_id' => (int) $astrologer->user_id,
                'name' => (string) ($astrologerUser?->name ?? 'Astrologer'),
                'profile_photo' => $rawPhoto ? \App\Helpers\MediaHelper::getUrl($rawPhoto) : null,
                'profile_photo_url' => $photoUrl,
            ] : null,
            'is_broadcasting' => $session->is_broadcasting,
            'is_camera_on' => $session->is_camera_on ?? false,
            'is_audio_on' => $session->is_audio_on ?? false,
            'viewer_count' => $session->viewer_count,
        ];
    }

    private function formatSessionDetail(LiveSession $session): array
    {
        $astrologer = $session->astrologer;
        $astrologerUser = $astrologer?->user;

        $photoUrl = $astrologer?->profile_photo_url ?? $astrologerUser?->profile_photo_url;
        $rawPhoto = $astrologer?->profile_photo ?? $astrologerUser?->profile_photo;

        // Check if astrologer is currently engaged in an active call for this live session
        $activeCall = \App\Models\CallSession::with('consumer:id,name,profile_photo')
            ->where('live_session_id', $session->id)
            ->whereIn('status', ['accepted', 'ongoing'])
            ->latest('id')
            ->first();

        return [
            'id' => $session->id,
            'title' => $session->title,
            'description' => $session->description,
            'session_type' => $session->session_type,
            'status' => $session->status,
            'is_broadcasting' => $session->is_broadcasting,
            'is_camera_on' => $session->is_camera_on ?? false,
            'is_audio_on' => $session->is_audio_on ?? false,
            'is_on_call' => (bool) $activeCall,
            'active_call' => $activeCall ? [
                'call_session_id' => (int) $activeCall->id,
                'status'          => $activeCall->status,
                'user'            => $activeCall->consumer ? [
                    'id'                => (int) $activeCall->consumer->id,
                    'name'              => (string) $activeCall->consumer->name,
                    'profile_photo_url' => \App\Helpers\MediaHelper::getUrl($activeCall->consumer->profile_photo),
                ] : null,
                'started_at'      => $activeCall->started_at ? $activeCall->started_at->toISOString() : null,
            ] : null,
            'viewer_count' => $session->viewer_count,
            'astrologer' => $astrologer ? [
                'id' => (int) $astrologer->id,
                'astrologer_id' => (int) $astrologer->id,
                'user_id' => (int) $astrologer->user_id,
                'name' => (string) ($astrologerUser?->name ?? 'Astrologer'),
                'profile_photo' => $rawPhoto ? \App\Helpers\MediaHelper::getUrl($rawPhoto) : null,
                'profile_photo_url' => $photoUrl,
                'gender' => $astrologerUser?->gender,
                'years_of_experience' => (string) ($astrologer->years_of_experience ?? '0'),
                'experience' => (int) ($astrologer->years_of_experience ?? 0),
                'areas_of_expertise' => $astrologer->areas_of_expertise ?? [],
                'skills' => $astrologer->relationLoaded('skill') && $astrologer->skill ? $astrologer->skill->pluck('name')->toArray() : [],
                'languages' => $astrologer->languages ?? [],
                'avg_rating' => (float) ($astrologer->avg_rating ?? 0.0),
                'bio' => $astrologer->bio,
                'date_of_birth' => $astrologer->date_of_birth?->format('Y-m-d'),
            ] : null,
        ];
    }

    /**
     * Retrieve current call status for a live session.
     */
    public function getCallStatus(int $sessionId): array
    {
        $session = LiveSession::findOrFail($sessionId);

        $activeCall = \App\Models\CallSession::with('consumer:id,name,profile_photo')
            ->where('live_session_id', $session->id)
            ->whereIn('status', ['accepted', 'ongoing'])
            ->latest('id')
            ->first();

        return [
            'live_session_id' => (int) $session->id,
            'is_on_call'      => (bool) $activeCall,
            'active_call'     => $activeCall ? [
                'call_session_id' => (int) $activeCall->id,
                'status'          => $activeCall->status,
                'user'            => $activeCall->consumer ? [
                    'id'                => (int) $activeCall->consumer->id,
                    'name'              => (string) $activeCall->consumer->name,
                    'profile_photo_url' => \App\Helpers\MediaHelper::getUrl($activeCall->consumer->profile_photo),
                ] : null,
                'started_at'      => $activeCall->started_at ? $activeCall->started_at->toISOString() : null,
            ] : null,
        ];
    }

    /**
     * Broadcast the updated list of currently active live sessions.
     */
    public function broadcastActiveSessionsUpdate(string $action, ?LiveSession $session = null): void
    {
        try {
            $activeSessions = $this->getActiveSessions()->values()->toArray();
            $sessionData = $session ? $this->formatSessionListItem($session) : null;

            broadcast(new ActiveLiveSessionsUpdated($action, $activeSessions, $sessionData));
        } catch (\Exception $e) {
            Log::error('Failed to broadcast ActiveLiveSessionsUpdated', [
                'action' => $action,
                'error'  => $e->getMessage(),
            ]);
        }
    }

    /**
     * Forcefully terminate all currently ongoing live sessions and broadcast updates.
     */
    public function terminateAllOngoingSessions(): int
    {
        $ongoing = LiveSession::where('status', 'ongoing')->get();
        $count = $ongoing->count();

        foreach ($ongoing as $session) {
            $session->update([
                'status'          => 'completed',
                'is_broadcasting' => false,
                'is_camera_on'    => false,
                'is_audio_on'     => false,
                'room_uuid'       => null,
            ]);

            LiveSessionParticipant::where('live_session_id', $session->id)
                ->whereNull('left_at')
                ->update(['left_at' => now()]);

            try {
                broadcast(new LiveSessionEnded($session));
            } catch (\Throwable $e) {
                // Ignore room broadcast failure
            }
        }

        try {
            $this->broadcastActiveSessionsUpdate('ended');
        } catch (\Throwable $e) {
            // Ignore list broadcast failure
        }

        return $count;
    }
}
