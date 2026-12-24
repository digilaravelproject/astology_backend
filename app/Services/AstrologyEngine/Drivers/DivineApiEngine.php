<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine\Drivers;

use App\Services\AstrologyEngine\Contracts\AstrologyEngineInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class DivineApiEngine implements AstrologyEngineInterface
{
    public function getDriverName(): string
    {
        return 'divineapi';
    }

    public function getPanchang(float $lat, float $lng, string $timezone, string $date, string $locale = 'en'): array
    {
        $token = (string) config('seo.divineapi.auth_token', '');
        $apiKey = (string) config('seo.divineapi.api_key', '');
        $baseUrl = rtrim((string) config('seo.divineapi.base_url', 'https://astroapi-1.divineapi.com'), '/');

        if ($token === '' || $apiKey === '') {
            return [
                'success' => false,
                'source' => 'divineapi',
                'is_mock' => false,
                'error' => 'DivineAPI credentials are not configured in .env (DIVINEAPI_AUTH_TOKEN / DIVINEAPI_API_KEY).',
            ];
        }

        try {
            $dt = Carbon::parse($date, $timezone ?: 'Asia/Kolkata');
            $tzoneOffset = $dt->utcOffset() / 60;
            $lan = match (strtolower($locale)) {
                'mr' => 'ma',
                'hi' => 'hi',
                'kn' => 'kn',
                default => 'en',
            };

            $response = Http::withToken($token)
                ->timeout(8)
                ->retry(2, 200)
                ->asMultipart()
                ->post("{$baseUrl}/indian-api/v2/find-panchang", [
                    ['name' => 'api_key', 'contents' => $apiKey],
                    ['name' => 'day', 'contents' => $dt->format('d')],
                    ['name' => 'month', 'contents' => $dt->format('m')],
                    ['name' => 'year', 'contents' => $dt->format('Y')],
                    ['name' => 'lat', 'contents' => (string) $lat],
                    ['name' => 'lon', 'contents' => (string) $lng],
                    ['name' => 'tzone', 'contents' => (string) $tzoneOffset],
                    ['name' => 'lan', 'contents' => $lan],
                ]);

            if (! $response->successful()) {
                Log::warning('DivineAPI panchang request failed', ['status' => $response->status()]);
                return [
                    'success' => false,
                    'source' => 'divineapi',
                    'is_mock' => false,
                    'error' => 'Unable to fetch Panchang from DivineAPI right now.',
                ];
            }

            $json = $response->json() ?? [];
            $data = $json['data'] ?? $json;

            return [
                'success' => true,
                'source' => 'divineapi',
                'is_mock' => false,
                'date' => $dt->toDateString(),
                'timezone' => $timezone,
                'tithi' => $data['tithi']['details']['tithi_name'] ?? ($data['tithi'] ?? '—'),
                'nakshatra' => $data['nakshatra']['details']['nak_name'] ?? ($data['nakshatra'] ?? '—'),
                'yoga' => $data['yoga']['details']['yoga_name'] ?? ($data['yoga'] ?? '—'),
                'karana' => $data['karana']['details']['karan_name'] ?? ($data['karana'] ?? '—'),
                'vaar' => $dt->format('l'),
                'sunrise' => $data['sunrise'] ?? '—',
                'sunset' => $data['sunset'] ?? '—',
                'rahu_kaal' => $data['rahukaal'] ?? ($data['rahu_kaal'] ?? '—'),
                'abhijit_muhurat' => $data['abhijit_muhurat'] ?? '—',
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            Log::warning('DivineAPI panchang exception', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'source' => 'divineapi',
                'is_mock' => false,
                'error' => 'DivineAPI connection error.',
            ];
        }
    }

    public function getKundli(array $birthData, string $locale = 'en'): array
    {
        return $this->notConfigured('Kundli endpoint on DivineAPI requires your subscribed plan endpoint.');
    }

    public function getKundliMatching(array $maleData, array $femaleData, string $locale = 'en'): array
    {
        return $this->notConfigured('Kundli Matching endpoint on DivineAPI requires your subscribed plan endpoint.');
    }

    public function getDailyHoroscope(string $sign, string $date, string $locale = 'en'): array
    {
        return $this->notConfigured('Daily Horoscope endpoint on DivineAPI requires your subscribed plan endpoint.');
    }

    public function getPlanetaryTransits(string $date, string $locale = 'en'): array
    {
        return $this->notConfigured('Planetary Transits endpoint on DivineAPI requires your subscribed plan endpoint.');
    }

    private function notConfigured(string $message): array
    {
        return [
            'success' => false,
            'source' => 'divineapi',
            'is_mock' => false,
            'error' => $message,
        ];
    }
}
