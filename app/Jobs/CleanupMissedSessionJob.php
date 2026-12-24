<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\CallSession;
use App\Models\ChatSession;
use App\Services\CallService;
use App\Services\ChatService;
use App\Events\CallEnded;
use App\Events\ChatEnded;
use Illuminate\Support\Facades\Log;

class CleanupMissedSessionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $sessionId;
    protected $type; // 'call' or 'chat'

    public function __construct($sessionId, $type = 'call')
    {
        $this->sessionId = $sessionId;
        $this->type = $type;
    }

    public function handle()
    {
        if ($this->type === 'call') {
            $session = CallSession::find($this->sessionId);
            // Only act if the call is still unanswered ('initiated' or 'ringing')
            if ($session && in_array($session->status, ['initiated', 'ringing'], true)) {
                $callService = app(CallService::class);
                $result = $callService->missedCall($this->sessionId);

                // Guard against accept-vs-timeout race: only dismiss if missedCall actually transitioned to 'missed'
                if (!$result || $result->status !== 'missed') {
                    Log::info("CleanupMissedSessionJob skipped call {$this->sessionId}: status is " . ($result?->status ?? 'null'));
                    return;
                }

                // CallDismissed (not CallEnded) — this was a missed/timed-out ring
                try {
                    broadcast(new \App\Events\CallDismissed($result, null, 'timeout'));
                } catch (\Throwable $e) {
                    Log::warning("Failed to broadcast CallDismissed on timeout for session {$this->sessionId}: {$e->getMessage()}");
                }

                // Send synchronous DISMISS_CALL FCM push so background/killed CallKit clears immediately
                try {
                    $dismissPayload = \App\Services\Notification\PushNotificationPayload::forCallDismissed(
                        sessionId: (int) $result->id,
                        userId: 0,
                        reason: 'timeout'
                    );
                    \App\Services\NotificationService::sendToUser((int) $result->provider_id, $dismissPayload, saveInApp: false, sync: true);
                } catch (\Throwable $e) {
                    Log::warning("Failed to send DISMISS_CALL push on timeout for session {$this->sessionId}: {$e->getMessage()}");
                }

                // Close any orphaned PackageSubSession linked to this timed-out call.
                \App\Models\PackageSubSession::where('call_session_id', $this->sessionId)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now(), 'session_state' => 'terminated']);

                Log::info("Call session {$this->sessionId} timed out (missed). Orphaned PackageSubSession closed.");
            }
        } else {
            $session = ChatSession::find($this->sessionId);
            if ($session && $session->status === 'initiated') {
                $chatService = app(ChatService::class);
                $timedOutSession = $chatService->systemTimeoutChat($this->sessionId);
                broadcast(new \App\Events\ChatDismissed($timedOutSession, null, 'timeout'));
                broadcast(new \App\Events\ChatQueueUpdated($timedOutSession->provider_id, $timedOutSession, 'timeout'));

                // Close any orphaned PackageSubSession linked to this timed-out chat.
                // Prevents the user from being locked out of starting a new package session.
                // Note: systemTimeoutChat() above also performs this cleanup, but we guard
                // here as a double-safety net in case the session was not in 'initiated' state.
                \App\Models\PackageSubSession::where('chat_session_id', $this->sessionId)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now()]);

                Log::info("Chat session {$this->sessionId} timed out (missed). Orphaned PackageSubSession closed.");
            }
        }
    }
}
