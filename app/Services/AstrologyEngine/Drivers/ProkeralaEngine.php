<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine\Drivers;

use App\Services\AstrologyEngine\Contracts\AstrologyEngineInterface;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

final class ProkeralaEngine implements AstrologyEngineInterface
{
    private const TOKEN_CACHE_KEY = 'astrology_engine:prokerala:oauth_token';

    public function getDriverName(): string
    {
        return 'prokerala';
    }

    public function getPanchang(
        float $lat,
        float $lng,
        string $timezone,
        string $date,
        string $locale = 'en'
    ): array {
        $datetime = $this->formatIsoDateTime($date, '06:00:00', $timezone);

        return $this->request('/v2/astrology/panchang/advanced', [
            'ayanamsa' => (int) config('seo.prokerala.ayanamsa', 1),
            'coordinates' => "{$lat},{$lng}",
            'datetime' => $datetime,
            'la' => $locale,
        ]);
    }

    public function getKundli(array $birthData, string $locale = 'en'): array
    {
        $lat = (float) ($birthData['lat'] ?? $birthData['latitude'] ?? 28.6139);
        $lng = (float) ($birthData['lng'] ?? $birthData['longitude'] ?? 77.2090);
        $timezone = (string) ($birthData['timezone'] ?? 'Asia/Kolkata');
        $date = (string) ($birthData['date'] ?? ($birthData['birth_date'] ?? date('Y-m-d')));
        $time = (string) ($birthData['time'] ?? ($birthData['birth_time'] ?? '12:00:00'));

        return $this->request('/v2/astrology/kundli/advanced', [
            'ayanamsa' => (int) config('seo.prokerala.ayanamsa', 1),
            'coordinates' => "{$lat},{$lng}",
            'datetime' => $this->formatIsoDateTime($date, $time, $timezone),
            'la' => $locale,
        ]);
    }

    public function getKundliMatching(
        array $maleData,
        array $femaleData,
        string $locale = 'en'
    ): array {
        $maleLat = (float) ($maleData['lat'] ?? $maleData['latitude'] ?? 28.6139);
        $maleLng = (float) ($maleData['lng'] ?? $maleData['longitude'] ?? 77.2090);
        $maleTz = (string) ($maleData['timezone'] ?? 'Asia/Kolkata');
        $maleDate = (string) ($maleData['date'] ?? ($maleData['birth_date'] ?? date('Y-m-d')));
        $maleTime = (string) ($maleData['time'] ?? ($maleData['birth_time'] ?? '12:00:00'));

        $femaleLat = (float) ($femaleData['lat'] ?? $femaleData['latitude'] ?? 19.0760);
        $femaleLng = (float) ($femaleData['lng'] ?? $femaleData['longitude'] ?? 72.8777);
        $femaleTz = (string) ($femaleData['timezone'] ?? 'Asia/Kolkata');
        $femaleDate = (string) ($femaleData['date'] ?? ($femaleData['birth_date'] ?? date('Y-m-d')));
        $femaleTime = (string) ($femaleData['time'] ?? ($femaleData['birth_time'] ?? '12:00:00'));

        return $this->request('/v2/astrology/kundli-matching/advanced', [
            'ayanamsa' => (int) config('seo.prokerala.ayanamsa', 1),
            'boy_coordinates' => "{$maleLat},{$maleLng}",
            'boy_dob' => $this->formatIsoDateTime($maleDate, $maleTime, $maleTz),
            'girl_coordinates' => "{$femaleLat},{$femaleLng}",
            'girl_dob' => $this->formatIsoDateTime($femaleDate, $femaleTime, $femaleTz),
            'la' => $locale,
        ]);
    }

    public function getDailyHoroscope(
        string $sign,
        string $date,
        string $locale = 'en'
    ): array {
        return $this->request('/v2/horoscope/daily', [
            'sign' => strtolower(trim($sign)),
            'datetime' => $this->formatIsoDateTime($date, '00:00:00', 'UTC'),
            'la' => $locale,
        ]);
    }

    public function getPlanetaryTransits(string $date, string $locale = 'en'): array
    {
        return $this->request('/v2/astrology/planet-position', [
            'ayanamsa' => (int) config('seo.prokerala.ayanamsa', 1),
            'coordinates' => '28.6139,77.2090',
            'datetime' => $this->formatIsoDateTime($date, '00:00:00', 'UTC'),
            'la' => $locale,
        ]);
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function request(string $endpoint, array $query): array
    {
        $token = $this->getAccessToken();
        if ($token === null) {
            return $this->errorResponse('Prokerala API credentials are missing or authentication failed.');
        }

        $baseUrl = rtrim((string) config('seo.prokerala.base_url', 'https://api.prokerala.com'), '/');

        try {
            $response = Http::timeout(8)
                ->retry(2, 200)
                ->withToken($token)
                ->acceptJson()
                ->get($baseUrl . $endpoint, $query);

            if (! $response->successful()) {
                Log::warning('Prokerala API request failed', [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                ]);

                return $this->errorResponse('Prokerala API request failed with HTTP ' . $response->status() . '.');
            }

            $payload = $response->json();

            return [
                'success' => true,
                'is_mock' => false,
                'source' => 'prokerala',
                'data' => is_array($payload) ? ($payload['data'] ?? $payload) : [],
            ];
        } catch (Throwable $e) {
            Log::warning('Prokerala API exception', [
                'endpoint' => $endpoint,
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return $this->errorResponse('Prokerala API request encountered an error.');
        }
    }

    private function getAccessToken(): ?string
    {
        $clientId = (string) config('seo.prokerala.client_id', '');
        $clientSecret = (string) config('seo.prokerala.client_secret', '');

        if ($clientId === '' || $clientSecret === '') {
            Log::warning('Prokerala API credentials are not configured.');

            return null;
        }

        $storeName = (string) config('seo.cache_store', 'seo_failover');
        $cache = $this->cacheStore($storeName);

        $cached = $cache->get(self::TOKEN_CACHE_KEY);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $tokenUrl = (string) config('seo.prokerala.token_url', 'https://api.prokerala.com/token');

        try {
            $response = Http::timeout(8)
                ->retry(2, 200)
                ->asForm()
                ->acceptJson()
                ->post($tokenUrl, [
                    'grant_type' => 'client_credentials',
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                ]);

            if (! $response->successful()) {
                Log::warning('Prokerala OAuth token fetch failed', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            $accessToken = $response->json('access_token');
            $expiresIn = (int) $response->json('expires_in', 3600);

            if (! is_string($accessToken) || $accessToken === '') {
                Log::warning('Prokerala OAuth response missing access token.');

                return null;
            }

            $ttl = max(60, $expiresIn - 120);
            $cache->put(self::TOKEN_CACHE_KEY, $accessToken, $ttl);

            return $accessToken;
        } catch (Throwable $e) {
            Log::warning('Prokerala OAuth token request exception', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * @return \Illuminate\Contracts\Cache\Repository
     */
    private function cacheStore(string $storeName)
    {
        try {
            return Cache::store($storeName);
        } catch (Throwable) {
            return Cache::store();
        }
    }

    private function formatIsoDateTime(string $date, string $time, string $timezone): string
    {
        try {
            $tz = new DateTimeZone($timezone !== '' ? $timezone : 'UTC');
            $dt = new DateTimeImmutable(trim($date) . ' ' . trim($time), $tz);

            return $dt->format(DATE_ATOM);
        } catch (Throwable) {
            return (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format(DATE_ATOM);
        }
    }

    /**
     * @return array{success: false, error: string, source: string}
     */
    private function errorResponse(string $message): array
    {
        return [
            'success' => false,
            'error' => $message,
            'source' => 'prokerala',
        ];
    }
}
