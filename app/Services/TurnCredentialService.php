<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class TurnCredentialService
{
    protected const DEFAULT_TTL = 86400;

    /**
     * Build ICE servers with unique per-user/session HMAC ephemeral TURN credentials
     * (never globally cached across users).
     */
    public function getIceServers(?int $userId = null): array
    {
        return $this->buildIceServers($userId);
    }

    protected function buildIceServers(?int $userId = null): array
    {
        $iceServers = [
            [
                'urls' => [
                    'stun:stun.l.google.com:19302',
                    'stun:stun1.l.google.com:19302',
                ],
            ],
        ];

        $turnUrl = config('services.turn.server_url');

        if (!$turnUrl) {
            return $iceServers;
        }

        $ttl = (int) config('services.turn.ttl', self::DEFAULT_TTL);
        $secret = config('services.turn.secret');
        $username = config('services.turn.username');
        $credential = config('services.turn.credential');

        $cleanUrl = preg_replace('/\?transport=.*$/', '', $turnUrl);

        // 1. Prefer dynamic HMAC ephemeral auth whenever a shared secret is configured
        if ($secret) {
            $iceServers[] = $this->buildTimeLimitedTurnServer($cleanUrl, $secret, $ttl, $userId);
            $iceServers[] = $this->buildTimeLimitedTurnServer($cleanUrl . '?transport=tcp', $secret, $ttl, $userId);
        } elseif ($username && $credential) {
            // 2. Fallback to static user auth only if no HMAC secret is configured
            $iceServers[] = [
                'urls'       => $cleanUrl,
                'username'   => $username,
                'credential' => $credential,
            ];
            $iceServers[] = [
                'urls'       => $cleanUrl . '?transport=tcp',
                'username'   => $username,
                'credential' => $credential,
            ];
        }

        // 3. Optional TLS fallback (TURNS over TCP 443)
        $turnsUrl = config('services.turn.turns_server_url');
        if ($turnsUrl) {
            $cleanTurns = preg_replace('/\?transport=.*$/', '', $turnsUrl);
            if ($secret) {
                $iceServers[] = $this->buildTimeLimitedTurnServer($cleanTurns . '?transport=tcp', $secret, $ttl, $userId);
            } elseif ($username && $credential) {
                $iceServers[] = [
                    'urls'       => $cleanTurns . '?transport=tcp',
                    'username'   => $username,
                    'credential' => $credential,
                ];
            }
        }

        return $iceServers;
    }

    protected function buildTimeLimitedTurnServer(string $url, string $secret, int $ttl, ?int $userId = null): array
    {
        $expires = now()->addSeconds($ttl)->unix();

        $nonce = str_replace(['+', '/', '='], '', base64_encode(random_bytes(12)));
        $identity = $userId ? "u{$userId}_{$nonce}" : $nonce;

        $username = "{$expires}:{$identity}";

        $credential = base64_encode(
            hash_hmac('sha1', $username, $secret, binary: true)
        );

        return [
            'urls'       => $url,
            'username'   => $username,
            'credential' => $credential,
        ];
    }
}
