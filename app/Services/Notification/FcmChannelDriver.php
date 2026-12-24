<?php

namespace App\Services\Notification;

use App\Models\AdminFcmSetting;
use App\Models\User;
use App\Models\UserDevice;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;
use Throwable;

class FcmChannelDriver
{
    protected ?AdminFcmSetting $setting = null;
    protected ?array $serviceAccount = null;

    public function __construct()
    {
        $this->setting = AdminFcmSetting::current();
    }

    /**
     * Check if FCM is fully configured and enabled.
     */
    public function isConfigured(): bool
    {
        if (!$this->setting || !$this->setting->is_active) {
            return false;
        }

        $filePath = $this->getServiceAccountPath();
        return !empty($filePath) && file_exists($filePath);
    }

    /**
     * Get the absolute path to the Firebase Service Account JSON file.
     */
    public function getServiceAccountPath(): ?string
    {
        if (!$this->setting || empty($this->setting->service_account_json_path)) {
            $defaultPath = storage_path('app/firebase/service-account.json');
            return file_exists($defaultPath) ? $defaultPath : null;
        }

        $path = $this->setting->service_account_json_path;
        if (file_exists($path)) {
            return $path;
        }

        $storagePath = storage_path($path);
        if (file_exists($storagePath)) {
            return $storagePath;
        }

        $appPath = storage_path('app/' . ltrim($path, '/\\'));
        if (file_exists($appPath)) {
            return $appPath;
        }

        return null;
    }

    /**
     * Load and parse service account credentials.
     */
    protected function getServiceAccount(): ?array
    {
        if ($this->serviceAccount !== null) {
            return $this->serviceAccount;
        }

        $path = $this->getServiceAccountPath();
        if (!$path || !file_exists($path)) {
            return null;
        }

        try {
            $content = file_get_contents($path);
            $json = json_decode($content, true);
            if (!is_array($json) || empty($json['private_key']) || empty($json['client_email'])) {
                Log::warning('FCM: Service account JSON is missing client_email or private_key.');
                return null;
            }
            $this->serviceAccount = $json;
            return $this->serviceAccount;
        } catch (Exception $e) {
            Log::error('FCM: Error reading service account file: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get the Google Project ID from settings or JSON.
     */
    public function getProjectId(): ?string
    {
        if (!empty($this->setting?->project_id)) {
            return $this->setting->project_id;
        }

        $sa = $this->getServiceAccount();
        return $sa['project_id'] ?? null;
    }

    /**
     * Generate or retrieve cached Google OAuth2 Access Token.
     */
    public function getAccessToken(): ?string
    {
        $cacheKey = 'fcm_oauth2_access_token';
        
        $cachedToken = Cache::get($cacheKey);
        if ($cachedToken) {
            return $cachedToken;
        }

        $sa = $this->getServiceAccount();
        if (!$sa) {
            return null;
        }

        try {
            $now = time();
            $jwtPayload = [
                'iss'   => $sa['client_email'],
                'sub'   => $sa['client_email'],
                'aud'   => 'https://oauth2.googleapis.com/token',
                'iat'   => $now,
                'exp'   => $now + 3600,
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            ];

            $jwt = JWT::encode($jwtPayload, $sa['private_key'], 'RS256');

            $response = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $accessToken = $data['access_token'] ?? null;
                $expiresIn = (int) ($data['expires_in'] ?? 3600);

                if ($accessToken) {
                    // Cache for slightly less than expiration (50 minutes)
                    Cache::put($cacheKey, $accessToken, max(60, $expiresIn - 600));
                    return $accessToken;
                }
            }

            Log::error('FCM: Failed to obtain Google OAuth2 token: ' . $response->body());
            return null;
        } catch (Exception $e) {
            Log::error('FCM OAuth2 Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send push notification to a single FCM device token.
     *
     * @param string $deviceToken
     * @param PushNotificationPayload $payload
     * @return array ['success' => bool, 'message_id' => ?string, 'error' => ?string, 'unregistered' => bool]
     */
    public function sendToToken(string $deviceToken, PushNotificationPayload $payload): array
    {
        $token = trim($deviceToken);
        if (empty($token)) {
            return ['success' => false, 'error' => 'Device token is empty', 'unregistered' => false];
        }

        if (!$this->isConfigured()) {
            return ['success' => false, 'error' => 'FCM is not configured or disabled', 'unregistered' => false];
        }

        $projectId = $this->getProjectId();
        if (!$projectId) {
            return ['success' => false, 'error' => 'Firebase Project ID is missing', 'unregistered' => false];
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Unable to obtain Google OAuth2 token', 'unregistered' => false];
        }

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
        $messageBody = $this->buildMessagePayload($token, $payload);

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json; UTF-8',
            ])->timeout(10)->post($url, ['message' => $messageBody]);

            if ($response->successful()) {
                $resData = $response->json();
                Log::info("FCM Sent Successfully to token [" . substr($token, 0, 15) . "...]", [
                    'type'       => $payload->type,
                    'title'      => $payload->title,
                    'message_id' => $resData['name'] ?? null,
                ]);
                return [
                    'success'      => true,
                    'message_id'   => $resData['name'] ?? null,
                    'error'        => null,
                    'unregistered' => false,
                ];
            }

            $statusCode = $response->status();
            $errorJson = $response->json();
            $errorCode = $errorJson['error']['details'][0]['errorCode'] ?? $errorJson['error']['status'] ?? 'UNKNOWN_ERROR';
            $errorMessage = $errorJson['error']['message'] ?? $response->body();

            // Detect dead or unregistered tokens for automatic cleanup (do NOT deactivate on INVALID_ARGUMENT payload issues)
            $isUnregistered = in_array($errorCode, [
                'UNREGISTERED',
                'NOT_FOUND',
            ]) || str_contains($errorMessage, 'registration-token-not-registered')
               || str_contains($errorMessage, 'Requested entity was not found');

            if ($isUnregistered) {
                $this->handleDeadToken($token);
            }

            Log::warning("FCM Send Failed [{$statusCode} - {$errorCode}]: {$errorMessage}");

            return [
                'success'      => false,
                'message_id'   => null,
                'error'        => "{$errorCode}: {$errorMessage}",
                'unregistered' => $isUnregistered,
            ];

        } catch (Exception $e) {
            Log::error('FCM Send Exception: ' . $e->getMessage());
            return [
                'success'      => false,
                'message_id'   => null,
                'error'        => $e->getMessage(),
                'unregistered' => false,
            ];
        }
    }

    /**
     * Send push notification to multiple device tokens using high-throughput HTTP connection pooling.
     * Replaces serialized synchronous loops with concurrent parallel dispatching.
     *
     * @param array $deviceTokens
     * @param PushNotificationPayload $payload
     * @param int $concurrency Number of concurrent parallel requests per pool batch (default 30)
     * @return array
     */
    public function sendToTokens(array $deviceTokens, PushNotificationPayload $payload, int $concurrency = 30): array
    {
        $uniqueTokens = array_values(array_unique(array_filter($deviceTokens)));
        $results = [
            'total'      => count($uniqueTokens),
            'successful' => 0,
            'failed'     => 0,
            'details'    => [],
        ];

        if (empty($uniqueTokens)) {
            return $results;
        }

        if (!$this->isConfigured()) {
            foreach ($uniqueTokens as $token) {
                $results['failed']++;
                $results['details'][$token] = [
                    'success'      => false,
                    'error'        => 'FCM is not configured or disabled',
                    'unregistered' => false,
                ];
            }
            return $results;
        }

        $projectId = $this->getProjectId();
        $accessToken = $this->getAccessToken();
        if (!$projectId || !$accessToken) {
            foreach ($uniqueTokens as $token) {
                $results['failed']++;
                $results['details'][$token] = [
                    'success'      => false,
                    'error'        => 'FCM credentials missing or invalid',
                    'unregistered' => false,
                ];
            }
            return $results;
        }

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        // Dispatch in concurrent parallel chunks
        $chunks = array_chunk($uniqueTokens, max(1, $concurrency));
        foreach ($chunks as $chunk) {
            try {
                $responses = Http::pool(function ($pool) use ($chunk, $payload, $url, $accessToken) {
                    foreach ($chunk as $token) {
                        $body = $this->buildMessagePayload($token, $payload);
                        $pool->as($token)->withHeaders([
                            'Authorization' => "Bearer {$accessToken}",
                            'Content-Type'  => 'application/json; UTF-8',
                        ])->timeout(10)->post($url, ['message' => $body]);
                    }
                });

                foreach ($chunk as $token) {
                    $response = $responses[$token] ?? null;

                    if ($response instanceof \Illuminate\Http\Client\Response && $response->successful()) {
                        $resData = $response->json();
                        $results['successful']++;
                        $results['details'][$token] = [
                            'success'      => true,
                            'message_id'   => $resData['name'] ?? null,
                            'error'        => null,
                            'unregistered' => false,
                        ];
                    } else {
                        $results['failed']++;
                        $statusCode = $response instanceof \Illuminate\Http\Client\Response ? $response->status() : 0;
                        $errorJson = $response instanceof \Illuminate\Http\Client\Response ? $response->json() : [];
                        $errorCode = $errorJson['error']['details'][0]['errorCode'] ?? $errorJson['error']['status'] ?? 'HTTP_FAIL';
                        $errorMessage = $errorJson['error']['message'] ?? ($response instanceof Throwable ? $response->getMessage() : 'Unknown network failure');

                        $isUnregistered = in_array($errorCode, [
                            'UNREGISTERED',
                            'NOT_FOUND',
                        ]) || str_contains($errorMessage, 'registration-token-not-registered')
                           || str_contains($errorMessage, 'Requested entity was not found');

                        if ($isUnregistered) {
                            $this->handleDeadToken($token);
                        }

                        $results['details'][$token] = [
                            'success'      => false,
                            'message_id'   => null,
                            'error'        => "{$errorCode}: {$errorMessage}",
                            'unregistered' => $isUnregistered,
                        ];
                    }
                }
            } catch (Throwable $e) {
                Log::error("FCM Connection Pool Exception: " . $e->getMessage());
                // Mark remaining tokens in this chunk as failed
                foreach ($chunk as $token) {
                    if (!isset($results['details'][$token])) {
                        $results['failed']++;
                        $results['details'][$token] = [
                            'success'      => false,
                            'message_id'   => null,
                            'error'        => $e->getMessage(),
                            'unregistered' => false,
                        ];
                    }
                }
            }
        }

        return $results;
    }

    /**
     * Build standard FCM HTTP v1 Message Payload structure.
     * Complies strictly with RFC 7540 and official Google FCM specifications.
     */
    protected function buildMessagePayload(string $deviceToken, PushNotificationPayload $payload): array
    {
        $channelId = $payload->channelId ?: match ($payload->type) {
            'call' => $this->setting?->call_channel_id ?? 'call_channel',
            'chat' => $this->setting?->chat_channel_id ?? 'chat_channel',
            'live_stream', 'live' => $this->setting?->live_channel_id ?? 'live_session_channel',
            default => $this->setting?->default_channel_id ?? 'astology_notifications',
        };

        // Determine Sound configuration dynamically based on Admin FCM Settings
        $isSoundEnabled = match ($payload->type) {
            'chat' => (bool) ($this->setting?->chat_message_sound ?? false),
            'session_request', 'chat_request', 'call_request', 'CHAT_REQUEST', 'CALL_REQUEST' => (bool) ($this->setting?->chat_request_sound ?? true),
            'call' => (bool) ($this->setting?->call_sound ?? true),
            'live_stream', 'live' => (bool) ($this->setting?->live_stream_sound ?? true),
            default => true,
        };

        if ($payload->sound === 'silent') {
            $isSoundEnabled = false;
        }

        $sound = !empty($payload->sound) && $payload->sound !== 'default' && $payload->sound !== 'silent'
            ? $payload->sound
            : ($this->setting?->default_sound ?? 'default');

        // Extract strictly string-sanitized data map
        $dataMap = $payload->getSanitizedData($isSoundEnabled, $sound);

        $message = [
            'token' => $deviceToken,
            'data'  => $dataMap,
        ];

        // If NOT data-only, attach standard notification block for OS system tray
        if (!$payload->isDataOnly) {
            $message['notification'] = [
                'title' => $payload->title,
                'body'  => $payload->body,
            ];
            if ($payload->imageUrl) {
                $message['notification']['image'] = $payload->imageUrl;
            }
        }

        // Android configuration (unified 45s TTL for call control + distinct collapse_key for RING vs DISMISS)
        $isCallControl = in_array($payload->action, ['RING', 'DISMISS_CALL'], true)
            || in_array($payload->type, ['call', 'call_dismissed'], true);
        $isCallRelated = $isCallControl || ($payload->entityType === 'call');
        $ttl = $isCallControl ? '45s' : '86400s';

        $androidConfig = [
            'priority' => 'HIGH',
            'ttl'      => $ttl,
        ];
        if ($isCallRelated && !empty($payload->entityId)) {
            $collapsePrefix = $isCallControl ? 'call_ctrl' : 'call_info';
            $androidConfig['collapse_key'] = "{$collapsePrefix}_{$payload->entityId}";
        }
        $message['android'] = $androidConfig;

        if (!$payload->isDataOnly) {
            $androidNotif = [
                'notification_priority'   => 'PRIORITY_HIGH',
                'default_vibrate_timings' => $isSoundEnabled,
                'visibility'              => 'PUBLIC',
            ];

            if (!empty($payload->clickAction)) {
                $androidNotif['click_action'] = $payload->clickAction;
            }

            if ($channelId) {
                $androidNotif['channel_id'] = $channelId;
            }

            if ($isSoundEnabled) {
                if ($sound === 'default') {
                    $androidNotif['default_sound'] = true;
                } else {
                    $androidNotif['sound'] = $sound;
                }
            }

            if ($payload->imageUrl) {
                $androidNotif['image'] = $payload->imageUrl;
            }

            $message['android']['notification'] = $androidNotif;
        }

        // Apple APNs configuration
        $apsPayload = [
            'content-available' => 1,
            'mutable-content'   => 1,
            'badge'             => 1,
        ];

        if (!$payload->isDataOnly) {
            $apsPayload['alert'] = [
                'title' => $payload->title,
                'body'  => $payload->body,
            ];
        }

        if ($isSoundEnabled) {
            $apsPayload['sound'] = $sound === 'default' ? 'default' : "{$sound}.caf";
        }

        // Apple APNs: background push-type MUST use priority 5 (priority 10 is rejected by APNs).
        $apnsHeaders = [
            'apns-priority'  => $payload->isDataOnly ? '5' : '10',
            'apns-push-type' => $payload->isDataOnly ? 'background' : 'alert',
        ];
        if ($isCallControl) {
            $apnsHeaders['apns-expiration'] = (string) (time() + 45);
        }
        if ($isCallRelated && !empty($payload->entityId)) {
            $collapsePrefix = $isCallControl ? 'call_ctrl' : 'call_info';
            $apnsHeaders['apns-collapse-id'] = "{$collapsePrefix}_{$payload->entityId}";
        }

        $message['apns'] = [
            'headers' => $apnsHeaders,
            'payload' => [
                'aps' => $apsPayload,
            ],
        ];

        // Webpush configuration
        $webpushNotif = [
            'title' => $payload->title,
            'body'  => $payload->body,
            'icon'  => $payload->imageUrl ?? '/logo.png',
            'badge' => '/favicon.ico',
        ];

        if ($payload->imageUrl) {
            $webpushNotif['image'] = $payload->imageUrl;
        }

        $message['webpush'] = [
            'headers' => [
                'Urgency' => ($payload->priority === 'high' || $payload->type === 'call') ? 'high' : 'normal',
            ],
            'notification' => $webpushNotif,
            'fcm_options' => [
                'link' => $payload->customData['click_action'] ?? $payload->clickAction ?? '/',
            ],
        ];

        return $message;
    }

    /**
     * Automatically mark dead token as inactive in database and clear legacy mirror.
     */
    protected function handleDeadToken(string $token): void
    {
        try {
            // 1. Deactivate in user_devices table
            UserDevice::where('fcm_token', $token)->update(['is_active' => false]);

            // 2. Clear legacy mirror in users table to prevent zombie retries
            User::where('fcm_token', $token)->update(['fcm_token' => null]);

            Log::info("FCM: Marked dead token as inactive in devices and cleared legacy user mirror: " . substr($token, 0, 15) . "...");
        } catch (Exception $e) {
            Log::error("FCM: Failed to deactivate dead token: " . $e->getMessage());
        }
    }

    /**
     * Test connection against Firebase & Google APIs.
     */
    public function testConnection(): array
    {
        $path = $this->getServiceAccountPath();
        if (!$path || !file_exists($path)) {
            return [
                'success' => false,
                'message' => 'Service account JSON file not found on server.',
                'details' => ['path' => $path],
            ];
        }

        $sa = $this->getServiceAccount();
        if (!$sa) {
            return [
                'success' => false,
                'message' => 'Invalid or unreadable Service Account JSON file.',
                'details' => ['path' => $path],
            ];
        }

        $start = microtime(true);
        $token = $this->getAccessToken();
        $duration = round((microtime(true) - $start) * 1000, 2);

        if (!$token) {
            return [
                'success' => false,
                'message' => 'Authentication failed. Could not exchange JWT for Google OAuth2 token.',
                'details' => [
                    'client_email' => $sa['client_email'] ?? 'unknown',
                    'project_id'   => $sa['project_id'] ?? 'unknown',
                    'duration_ms'  => $duration,
                ],
            ];
        }

        return [
            'success' => true,
            'message' => 'Successfully authenticated with Google OAuth2 & Firebase HTTP v1 API!',
            'details' => [
                'project_id'   => $this->getProjectId(),
                'client_email' => $sa['client_email'] ?? null,
                'duration_ms'  => $duration,
                'file_path'    => $path,
            ],
        ];
    }
}
