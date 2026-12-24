<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Log;
use Throwable;

class PresenceService
{
    protected $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    /**
     * Mark a user online, detect active session engagement, and broadcast availability.
     */
    public function setOnline($userId)
    {
        try {
            $user = \App\Models\User::find($userId);
            if (!$user) {
                Log::warning("PresenceService::setOnline - User #{$userId} not found");
                return false;
            }

            // Check active Live session (ongoing)
            $astro = \App\Models\Astrologer::where('user_id', $userId)->first();
            $activeLive = null;
            if ($astro) {
                $activeLive = \App\Models\LiveSession::where('astrologer_id', $astro->id)
                    ->where('status', 'ongoing')
                    ->first();
            }

            // Check if user is currently engaged in an active chat or call session
            $activeChat = \App\Models\ChatSession::where(function ($query) use ($userId) {
                    $query->where('consumer_id', $userId)
                          ->orWhere('provider_id', $userId);
                })
                ->whereIn('status', ['initiated', 'waiting', 'accepted', 'ongoing'])
                ->latest('id')
                ->first();

            $activeCall = \App\Models\CallSession::where(function ($query) use ($userId) {
                    $query->where('consumer_id', $userId)
                          ->orWhere('provider_id', $userId);
                })
                ->whereIn('status', ['initiated', 'ringing', 'waiting', 'accepted', 'ongoing'])
                ->latest('id')
                ->first();

            $isBusy = ($activeLive || $activeChat || $activeCall) ? true : false;
            $sessionId = $activeLive ? $activeLive->id : ($activeCall ? $activeCall->id : ($activeChat ? $activeChat->id : null));
            $sessionType = $activeLive ? 'live' : ($activeCall ? 'call' : ($activeChat ? 'chat' : null));

            $wasOnline = (bool) $user->is_online;
            $wasBusy = (bool) $user->is_busy;

            $result = $this->userRepo->updatePresence($userId, true, $isBusy, $sessionId);

            // Only broadcast if status changed (e.g. was offline or busy shifted)
            if (!$wasOnline || ($wasBusy !== $isBusy)) {
                $this->broadcastAstrologerAvailability($userId, true, $isBusy, $sessionId, $sessionType);
            }

            return $result;
        } catch (Throwable $e) {
            Log::error("PresenceService::setOnline failed for user #{$userId}: " . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Mark a user offline and broadcast updated availability.
     */
    public function setOffline($userId)
    {
        try {
            $result = $this->userRepo->updatePresence($userId, false, false, null);
            $this->broadcastAstrologerAvailability($userId, false, false, null);
            return $result;
        } catch (Throwable $e) {
            Log::error("PresenceService::setOffline failed for user #{$userId}: " . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Mark an astrologer busy during an ongoing session.
     */
    public function setBusy($userId, $sessionId, ?string $sessionType = null)
    {
        try {
            $result = $this->userRepo->updatePresence($userId, true, true, $sessionId);
            $this->broadcastAstrologerAvailability($userId, true, true, $sessionId, $sessionType);
            return $result;
        } catch (Throwable $e) {
            Log::error("PresenceService::setBusy failed for user #{$userId}: " . $e->getMessage(), [
                'session_id' => $sessionId,
                'session_type' => $sessionType,
                'exception' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Synchronize and verify actual presence and busy state across all session types.
     * Prevents blind/premature free state if user/astrologer is still engaged in Live, Call, or Chat.
     */
    public function syncPresence(int $userId): bool
    {
        try {
            $astro = \App\Models\Astrologer::where('user_id', $userId)->first();
            $isOnline = $astro ? (bool) ($astro->is_online || $astro->is_chat_enabled || $astro->is_call_enabled || $astro->is_video_call_enabled) : true;

            // 1. Check active Live session (ongoing)
            $activeLive = null;
            if ($astro) {
                $activeLive = \App\Models\LiveSession::where('astrologer_id', $astro->id)
                    ->where('status', 'ongoing')
                    ->first();
            }

            // 2. Check active Call session (initiated, ringing, accepted, ongoing)
            $activeCall = \App\Models\CallSession::where(function ($query) use ($userId) {
                    $query->where('consumer_id', $userId)
                          ->orWhere('provider_id', $userId);
                })
                ->whereIn('status', ['initiated', 'ringing', 'waiting', 'accepted', 'ongoing'])
                ->latest('id')
                ->first();

            // 3. Check active Chat session (initiated, waiting, accepted, ongoing)
            $activeChat = \App\Models\ChatSession::where(function ($query) use ($userId) {
                    $query->where('consumer_id', $userId)
                          ->orWhere('provider_id', $userId);
                })
                ->whereIn('status', ['initiated', 'waiting', 'accepted', 'ongoing'])
                ->latest('id')
                ->first();

            // Priority: Live > Call > Chat
            $isBusy = ($activeLive || $activeCall || $activeChat) ? true : false;
            $sessionId = $activeLive ? $activeLive->id : ($activeCall ? $activeCall->id : ($activeChat ? $activeChat->id : null));
            $sessionType = $activeLive ? 'live' : ($activeCall ? 'call' : ($activeChat ? 'chat' : null));

            $result = $this->userRepo->updatePresence($userId, $isOnline, $isBusy, $sessionId);
            $this->broadcastAstrologerAvailability($userId, $isOnline, $isBusy, $sessionId, $sessionType);

            // Invalidate astrologers catalog cache
            \App\Services\AstrologerService::flushCatalogCache();

            return (bool) $result;
        } catch (Throwable $e) {
            Log::error("PresenceService::syncPresence failed for user #{$userId}: " . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Mark an astrologer free after session completion, with smart validation.
     * Validates that no other session (Live, Call, Chat) is active before releasing busy flag.
     */
    public function setFree($userId)
    {
        return $this->syncPresence((int) $userId);
    }

    /**
     * Broadcast real-time availability update ("Engaged", "Online", "Offline") for astrologers.
     */
    public function broadcastAstrologerAvailability(int $userId, bool $isOnline, bool $isBusy, ?int $sessionId = null, ?string $sessionType = null): void
    {
        try {
            $astro = \App\Models\Astrologer::where('user_id', $userId)->first();
            if ($astro) {
                $isChatEnabled = (bool) ($astro->is_chat_enabled ?? $astro->chat_enabled ?? false);
                $isCallEnabled = (bool) ($astro->is_call_enabled ?? $astro->call_enabled ?? false);
                $isVideoCallEnabled = (bool) ($astro->is_video_call_enabled ?? $astro->video_call_enabled ?? false);

                broadcast(new \App\Events\AstrologerAvailabilityUpdated(
                    $userId,
                    $isOnline,
                    $isBusy,
                    $sessionId,
                    $sessionType,
                    $astro->id,
                    $isChatEnabled,
                    $isCallEnabled,
                    $isVideoCallEnabled
                ));

                // Invalidate astrologers catalog cache so next request gets updated online list instantly
                \App\Services\AstrologerService::flushCatalogCache();
            }
        } catch (Throwable $e) {
            Log::warning("Broadcasting AstrologerAvailabilityUpdated failed for user #{$userId}: " . $e->getMessage());
        }
    }

    /**
     * Handle automated presence telemetry when a member disconnects/leaves presence-room channel.
     * Safely updates presence status without mutating active transactional call/chat sessions.
     */
    public function handleMemberLeft($event)
    {
        try {
            $userId = $event->user->id ?? null;
            if (!$userId) {
                return;
            }

            Log::info("Presence member left event received for user #{$userId}");
            $this->setOffline($userId);
        } catch (Throwable $e) {
            Log::error("PresenceService::handleMemberLeft exception: " . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
            ]);
        }
    }
}
