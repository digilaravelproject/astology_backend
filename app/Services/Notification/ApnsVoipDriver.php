<?php

namespace App\Services\Notification;

use App\Models\UserDevice;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Phase 5C: Apple PushKit VoIP push driver using APNs HTTP/2 + ES256 (.p8) token auth.
 *
 * Uses installed `firebase/php-jwt` + PHP cURL HTTP/2 (zero new Composer dependencies).
 * IMPORTANT: Only send incoming `call` alerts as `apns-push-type: voip`. NEVER send
 * `call_dismissed`, cancel, or chat pushes over PushKit (iOS terminates the app if
 * a VoIP push does not report an incoming CallKit call).
 */
class ApnsVoipDriver
{
    private const JWT_CACHE_KEY = 'apns_voip_provider_jwt';

    public function isConfigured(): bool
    {
        $keyId = (string) config('services.apns.key_id', '');
        $teamId = (string) config('services.apns.team_id', '');
        $bundleId = (string) config('services.apns.bundle_id', '');
        $keyPath = (string) config('services.apns.private_key_path', '');

        return $keyId !== '' && $teamId !== '' && $bundleId !== '' && $keyPath !== '' && is_readable($keyPath);
    }

    public function sendIncomingCall(UserDevice $device, PushNotificationPayload $payload): bool
    {
        $voipToken = (string) ($device->voip_token ?? '');
        if ($voipToken === '') {
            return false;
        }
        if (!$this->isConfigured()) {
            Log::warning('ApnsVoipDriver skipped: APNs env configuration missing');
            return false;
        }

        $jwt = $this->getProviderJwt();
        if (!$jwt) {
            return false;
        }

        $bundleId = (string) config('services.apns.bundle_id');
        $isProd = ($device->apns_env ?? '') === 'sandbox'
            ? false
            : (($device->apns_env ?? '') === 'production' ? true : (bool) config('services.apns.production', true));
        $host = $isProd ? 'https://api.push.apple.com' : 'https://api.sandbox.push.apple.com';
        $url = "{$host}/3/device/" . trim($voipToken);

        $sessionId = (string) ($payload->referenceId ?? $payload->customData['session_id'] ?? '0');
        $body = json_encode([
            'aps' => [
                'content-available' => 1,
            ],
            'type' => 'call',
            'session_id' => $sessionId,
            'caller_id' => (string) ($payload->customData['caller_id'] ?? ''),
            'caller_name' => (string) ($payload->customData['caller_name'] ?? $payload->title),
            'caller_avatar' => (string) ($payload->customData['caller_avatar'] ?? ''),
            'call_type' => (string) ($payload->customData['call_type'] ?? 'audio'),
            'transport' => (string) ($payload->customData['transport'] ?? 'p2p'),
            'room_name' => (string) ($payload->customData['room_name'] ?? ''),
        ]);

        $maskedToken = $this->maskToken($voipToken);
        $headers = [
            "authorization: bearer {$jwt}",
            'apns-push-type: voip',
            'apns-priority: 10',
            "apns-topic: {$bundleId}.voip",
            'apns-expiration: ' . (time() + 45),
            "apns-collapse-id: call_{$sessionId}",
            'content-type: application/json',
        ];

        $ch = curl_init($url);
        if ($ch === false) {
            Log::error('ApnsVoipDriver: curl_init failed');
            return false;
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2_0,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
        ]);

        $responseBody = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr !== '') {
            Log::warning('ApnsVoipDriver cURL error', [
                'device_id' => $device->id,
                'token_preview' => $maskedToken,
                'error' => $curlErr,
            ]);
            return false;
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            Log::info('ApnsVoipDriver push sent', [
                'device_id' => $device->id,
                'token_preview' => $maskedToken,
                'env' => $isProd ? 'production' : 'sandbox',
            ]);
            return true;
        }

        $reason = '';
        if (is_string($responseBody) && $responseBody !== '') {
            $decoded = json_decode($responseBody, true);
            $reason = (string) ($decoded['reason'] ?? '');
        }

        Log::warning('ApnsVoipDriver push failed', [
            'device_id' => $device->id,
            'token_preview' => $maskedToken,
            'http_code' => $httpCode,
            'reason' => $reason,
        ]);

        // Clear dead VoIP token so we fall back cleanly to FCM until iOS refreshes it
        if ($httpCode === 410 || in_array($reason, ['BadDeviceToken', 'Unregistered'], true)) {
            $device->update(['voip_token' => null]);
        }

        return false;
    }

    private function getProviderJwt(): ?string
    {
        return Cache::remember(self::JWT_CACHE_KEY, now()->addMinutes(50), function () {
            $keyId = (string) config('services.apns.key_id');
            $teamId = (string) config('services.apns.team_id');
            $keyPath = (string) config('services.apns.private_key_path');

            $privateKey = @file_get_contents($keyPath);
            if ($privateKey === false || trim($privateKey) === '') {
                Log::error('ApnsVoipDriver: unable to read APNs .p8 key file');
                return null;
            }

            try {
                return JWT::encode(
                    ['iss' => $teamId, 'iat' => time()],
                    $privateKey,
                    'ES256',
                    $keyId
                );
            } catch (\Throwable $e) {
                Log::error('ApnsVoipDriver: JWT signing failed', ['error' => $e->getMessage()]);
                return null;
            }
        });
    }

    private function maskToken(string $token): string
    {
        if (strlen($token) <= 12) {
            return '***';
        }
        return substr($token, 0, 6) . '...' . substr($token, -4);
    }
}
