<?php

namespace App\Listeners;

use App\Events\CallInitiated;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendCallPushNotificationListener
{
    /**
     * Handle incoming call initiation synchronously for zero queue latency (sub-2s ring).
     */
    public function handle(CallInitiated $event): void
    {
        try {
            // Re-query DB so a cancelled/accepted call never fires a stale RING push
            $freshSession = \App\Models\CallSession::find($event->session->id);
            if (!$freshSession || $freshSession->status !== 'initiated') {
                return;
            }
            $session = $freshSession;

            $receiverUserId = (int) $session->provider_id;
            $callerUserId = (int) $session->consumer_id;

            $callerName = $event->callerData['name'] ?? null;
            $callerAvatar = $event->callerData['profile_photo_url']
                ?? $event->callerData['profile_photo']
                ?? null;

            if (!$callerName) {
                $caller = User::find($callerUserId);
                $callerName = $caller?->name ?? 'A user';
                $callerAvatar = $caller?->profile_photo_url;
            }

            $callType = $session->call_type ?? 'audio';

            NotificationService::sendCallNotification(
                receiverUserId: $receiverUserId,
                callerUserId: $callerUserId,
                callerName: $callerName,
                callerAvatar: $callerAvatar,
                sessionId: (int) $session->id,
                callType: $callType,
                extra: [
                    'session_type'    => (string) ($session->session_type ?? 'normal'),
                    'rate_per_minute' => (string) ($session->rate_per_minute ?? 0),
                    'transport'       => (string) ($session->transport ?? 'p2p'),
                    'room_name'       => (string) ($session->livekit_room ?? ''),
                ]
            );

        } catch (Throwable $e) {
            Log::error('SendCallPushNotificationListener error: ' . $e->getMessage());
        }
    }
}
