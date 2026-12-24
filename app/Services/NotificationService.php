<?php

namespace App\Services;

use App\Jobs\SendPushNotificationJob;
use App\Models\AppNotification;
use App\Models\BroadcastNotification;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\Notification\PushNotificationPayload;
use Illuminate\Support\Facades\Log;
use Exception;

class NotificationService
{
    /**
     * Send push notification and save in-app notification for a single user.
     *
     * @param int $userId
     * @param PushNotificationPayload $payload
     * @param bool $saveInApp
     * @return AppNotification|null
     */
    public static function sendToUser(int $userId, PushNotificationPayload $payload, bool $saveInApp = true, bool $sync = false): ?AppNotification
    {
        $appNotification = null;

        if ($saveInApp && !$payload->isDataOnly) {
            try {
                $appNotification = AppNotification::create([
                    'user_id' => $userId,
                    'title'   => $payload->title,
                    'body'    => $payload->body,
                    'meta'    => array_merge($payload->customData, [
                        'type'         => $payload->type,
                        'reference_id' => $payload->referenceId,
                        'image_url'    => $payload->imageUrl,
                        'click_action' => $payload->clickAction,
                    ]),
                    'is_read' => false,
                ]);
            } catch (Exception $e) {
                Log::error("NotificationService: Failed to save in-app notification: " . $e->getMessage());
            }
        }

        // Fetch active FCM / PushKit VoIP tokens for this user
        $hasVoipCol = \Illuminate\Support\Facades\Schema::hasColumn('user_devices', 'voip_token');
        $columns = ['id', 'device_model', 'device_type', 'fcm_token'];
        if ($hasVoipCol) {
            $columns[] = 'voip_token';
            $columns[] = 'apns_env';
        }
        $devices = UserDevice::forUser($userId)
            ->active()
            ->get($columns);

        // Phase 5C: Route incoming RING data-only pushes on iOS devices with a PushKit voip_token via APNs VoIP
        // (NEVER route 'call_dismissed' or non-RING pushes over PushKit — iOS terminates the app if no CallKit call is reported).
        $voipSentFcmTokens = [];
        if ($hasVoipCol && $payload->type === 'call' && ($payload->action === 'RING') && $payload->isDataOnly) {
            $apnsDriver = app(\App\Services\Notification\ApnsVoipDriver::class);
            foreach ($devices as $d) {
                if ($d->device_type === 'ios' && !empty($d->voip_token)) {
                    $sent = $apnsDriver->sendIncomingCall($d, $payload);
                    if ($sent && !empty($d->fcm_token)) {
                        $voipSentFcmTokens[] = $d->fcm_token;
                    }
                }
            }
        }

        $tokens = $devices->pluck('fcm_token')
            ->filter()
            ->reject(fn($t) => in_array($t, $voipSentFcmTokens, true))
            ->unique()
            ->values()
            ->toArray();

        // If user has legacy fcm_token on users table and no active device registered yet (and VoIP didn't deliver), fallback to it
        if (empty($tokens) && empty($voipSentFcmTokens)) {
            $user = User::find($userId);
            if ($user && !empty($user->fcm_token)) {
                $tokens = [$user->fcm_token];
                Log::info("NotificationService: Using legacy users.fcm_token for User ID [{$userId}]", [
                    'token_preview' => substr($user->fcm_token, 0, 12) . '...',
                    'title'         => $payload->title,
                    'type'          => $payload->type,
                ]);
            }
        } else {
            Log::info("NotificationService: Dispatching push for User ID [{$userId}]", [
                'active_devices_count' => $devices->count(),
                'active_devices'       => $devices->map(fn($d) => ['id' => $d->id, 'model' => $d->device_model, 'type' => $d->device_type, 'token_preview' => substr((string) $d->fcm_token, 0, 12) . '...'])->toArray(),
                'title'                => $payload->title,
                'type'                 => $payload->type,
            ]);
        }

        if (!empty($tokens)) {
            // For calls and dismissals, dispatch synchronously to eliminate queue worker latency
            if ($sync || in_array($payload->type, ['call', 'call_dismissed'])) {
                try {
                    SendPushNotificationJob::dispatchSync($tokens, $payload);
                } catch (\Throwable $e) {
                    Log::error("NotificationService: Synchronous dispatch failed: {$e->getMessage()}. Falling back to async queue.");
                    SendPushNotificationJob::dispatch($tokens, $payload)->onQueue('calls');
                }
            } else {
                SendPushNotificationJob::dispatch($tokens, $payload);
            }
        } else {
            Log::warning("NotificationService: No active FCM tokens found for User ID [{$userId}]. Push skipped.");
        }

        return $appNotification;
    }

    /**
     * Send push notification to multiple users.
     *
     * @param array $userIds
     * @param PushNotificationPayload $payload
     * @param bool $saveInApp
     */
    public static function sendToUsers(array $userIds, PushNotificationPayload $payload, bool $saveInApp = true): void
    {
        $userIds = array_unique(array_filter($userIds));
        if (empty($userIds)) {
            return;
        }

        // Bulk insert in-app notifications if needed
        if ($saveInApp && !$payload->isDataOnly) {
            $now = now();
            $records = [];
            $metaJson = json_encode(array_merge($payload->customData, [
                'type'         => $payload->type,
                'reference_id' => $payload->referenceId,
                'image_url'    => $payload->imageUrl,
                'click_action' => $payload->clickAction,
            ]));

            foreach ($userIds as $uid) {
                $records[] = [
                    'user_id'    => $uid,
                    'title'      => $payload->title,
                    'body'       => $payload->body,
                    'meta'       => $metaJson,
                    'is_read'    => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            try {
                // Chunk to prevent MySQL placeholder overflow
                foreach (array_chunk($records, 500) as $chunk) {
                    AppNotification::insert($chunk);
                }
            } catch (Exception $e) {
                Log::error("NotificationService: Bulk in-app insert error: " . $e->getMessage());
            }
        }

        // Fetch all active tokens from user_devices
        $tokens = UserDevice::whereIn('user_id', $userIds)
            ->active()
            ->pluck('fcm_token')
            ->filter()
            ->unique()
            ->toArray();

        // Fallback to legacy fcm_token on users table if any
        try {
            $legacyTokens = User::whereIn('id', $userIds)
                ->whereNotNull('fcm_token')
                ->where('fcm_token', '!=', '')
                ->pluck('fcm_token')
                ->filter()
                ->unique()
                ->toArray();
            $tokens = array_values(array_unique(array_filter(array_merge($tokens, $legacyTokens))));
        } catch (\Throwable $e) {
            $tokens = array_values(array_unique(array_filter($tokens)));
        }

        // Dispatch in staggered chunks with jitter (200 tokens per chunk)
        if (!empty($tokens)) {
            $chunks = array_chunk($tokens, 200);
            foreach ($chunks as $index => $tokenChunk) {
                // Stagger by 1s per chunk with small random jitter
                $delaySeconds = $index * 1;
                if ($delaySeconds > 0) {
                    SendPushNotificationJob::dispatch($tokenChunk, $payload)
                        ->delay(now()->addSeconds($delaySeconds));
                } else {
                    SendPushNotificationJob::dispatch($tokenChunk, $payload);
                }
            }
        }
    }

    /**
     * Send high-priority Incoming Call wake-up notification to recipient (Astrologer or User).
     */
    public static function sendCallNotification(
        int $receiverUserId,
        int $callerUserId,
        string $callerName,
        ?string $callerAvatar = null,
        int $sessionId = 0,
        string $callType = 'audio',
        array $extra = []
    ): void {
        $payload = PushNotificationPayload::forCall(
            sessionId: $sessionId,
            callerId: $callerUserId,
            callerName: $callerName,
            callerAvatar: $callerAvatar,
            callType: $callType,
            extra: $extra
        );

        // Call alert is data-only (wake-up alert) so saveInApp is false. Dispatched synchronously for zero delay.
        self::sendToUser($receiverUserId, $payload, saveInApp: false, sync: true);
    }

    /**
     * Send Chat message notification to recipient.
     */
    public static function sendChatMessageNotification(
        int $receiverUserId,
        int $senderUserId,
        string $senderName,
        string $messagePreview,
        int $sessionId = 0,
        ?string $senderAvatar = null,
        array $extra = []
    ): void {
        $payload = PushNotificationPayload::forChat(
            sessionId: $sessionId,
            senderId: $senderUserId,
            senderName: $senderName,
            messagePreview: $messagePreview,
            senderAvatar: $senderAvatar,
            extra: $extra
        );

        self::sendToUser($receiverUserId, $payload, saveInApp: true);
    }

    /**
     * Dispatch an Admin Broadcast campaign.
     */
    public static function sendBroadcast(BroadcastNotification $broadcast): void
    {
        $broadcast->update(['status' => 'processing']);

        $query = User::query();

        if ($broadcast->target_type === 'users') {
            $query->where('user_type', 'user');
        } elseif ($broadcast->target_type === 'astrologers') {
            $query->where('user_type', 'astrologer');
        } elseif ($broadcast->target_type === 'single_user' && $broadcast->target_user_id) {
            $query->where('id', $broadcast->target_user_id);
        }

        $userIds = $query->pluck('id')->toArray();
        $totalRecipients = count($userIds);

        $broadcast->update(['total_recipients' => $totalRecipients]);

        if ($totalRecipients === 0) {
            $broadcast->update(['status' => 'completed', 'successful_count' => 0, 'failed_count' => 0]);
            return;
        }

        $payload = new PushNotificationPayload(
            title: $broadcast->title,
            body: $broadcast->body,
            type: 'promo',
            imageUrl: $broadcast->image_url,
            clickAction: $broadcast->click_action ?? 'FLUTTER_NOTIFICATION_CLICK',
            customData: $broadcast->data_payload ?? []
        );

        // Bulk insert in-app notifications
        $now = now();
        $records = [];
        $metaJson = json_encode(array_merge($payload->customData, [
            'type'         => 'promo',
            'broadcast_id' => $broadcast->id,
            'image_url'    => $broadcast->image_url,
            'click_action' => $broadcast->clickAction,
        ]));

        foreach ($userIds as $uid) {
            $records[] = [
                'user_id'    => $uid,
                'title'      => $broadcast->title,
                'body'       => $broadcast->body,
                'meta'       => $metaJson,
                'is_read'    => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($records, 500) as $chunk) {
            AppNotification::insert($chunk);
        }

        // Fetch tokens and dispatch
        $tokens = UserDevice::whereIn('user_id', $userIds)
            ->active()
            ->pluck('fcm_token')
            ->filter()
            ->unique()
            ->toArray();

        if (empty($tokens)) {
            $broadcast->update(['status' => 'completed', 'successful_count' => 0, 'failed_count' => 0]);
            return;
        }

        $tokenChunks = array_chunk($tokens, 200);
        foreach ($tokenChunks as $index => $tokenChunk) {
            $delaySeconds = $index * 1;
            if ($delaySeconds > 0) {
                SendPushNotificationJob::dispatch($tokenChunk, $payload, $broadcast->id)
                    ->delay(now()->addSeconds($delaySeconds));
            } else {
                SendPushNotificationJob::dispatch($tokenChunk, $payload, $broadcast->id);
            }
        }
    }
}
