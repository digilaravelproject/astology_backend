<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine\Drivers;

use App\Services\AstrologyEngine\Contracts\AstrologyEngineInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class PanchangClickEngine implements AstrologyEngineInterface
{
    public function getDriverName(): string
    {
        return 'panchangclick';
    }

    public function getPanchang(float $lat, float $lng, string $timezone, string $date, string $locale = 'en'): array
    {
        $apiKey = (string) config('seo.panchangclick.api_key', '');
        $baseUrl = rtrim((string) config('seo.panchangclick.base_url', ''), '/');
        $endpoint = '/' . ltrim((string) config('seo.panchangclick.endpoint_panchang', 'panchang'), '/');

        if ($apiKey === '' || $baseUrl === '') {
            return [
                'success' => false,
                'source' => 'panchangclick',
                'is_mock' => false,
                'error' => 'Panchang.click credentials are not configured in .env (PANCHANG_CLICK_BASE_URL / PANCHANG_CLICK_API_KEY).',
            ];
        }

        try {
            $dt = Carbon::parse($date, $timezone ?: 'Asia/Kolkata');
            $response = Http::withHeaders(['X-API-Key' => $apiKey])
                ->timeout(8)
                ->retry(2, 200)
                ->get("{$baseUrl}{$endpoint}", [
                    'date' => $dt->toDateString(),
                    'lat' => $lat,
                    'lon' => $lng,
                    'tz' => $timezone,
                    'lang' => $locale,
                ]);

            if (! $response->successful()) {
                Log::warning('Panchang.click request failed', ['status' => $response->status()]);
                return [
                    'success' => false,
                    'source' => 'panchangclick',
                    'is_mock' => false,
                    'error' => 'Unable to fetch Panchang from Panchang.click right now.',
                ];
            }

            $data = $response->json() ?? [];
            return [
                'success' => true,
                'source' => 'panchangclick',
                'is_mock' => false,
                'date' => $dt->toDateString(),
                'timezone' => $timezone,
                'tithi' => $data['tithi'] ?? '—',
                'nakshatra' => $data['nakshatra'] ?? '—',
                'yoga' => $data['yoga'] ?? '—',
                'karana' => $data['karana'] ?? ($data['karan'] ?? '—'),
                'vaar' => $data['vaar'] ?? $dt->format('l'),
                'sunrise' => $data['sunrise'] ?? '—',
                'sunset' => $data['sunset'] ?? '—',
                'rahu_kaal' => $data['rahukaalam'] ?? ($data['rahu_kaal'] ?? '—'),
                'abhijit_muhurat' => $data['abhijit_muhurat'] ?? '—',
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            Log::warning('Panchang.click exception', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'source' => 'panchangclick',
                'is_mock' => false,
                'error' => 'Panchang.click connection error.',
            ];
        }
    }

    public function getKundli(array $birthData, string $locale = 'en'): array
    {
        return ['success' => false, 'source' => 'panchangclick', 'is_mock' => false, 'error' => 'Panchang.click focuses on Panchang; use Prokerala or DivineAPI for Kundli.'];
    }

    public function getKundliMatching(array $maleData, array $femaleData, string $locale = 'en'): array
    {
        return ['success' => false, 'source' => 'panchangclick', 'is_mock' => false, 'error' => 'Panchang.click focuses on Panchang; use Prokerala or DivineAPI for Matching.'];
    }

    public function getDailyHoroscope(string $sign, string $date, string $locale = 'en'): array
    {
        return ['success' => false, 'source' => 'panchangclick', 'is_mock' => false, 'error' => 'Use Admin editorial Horoscope entries or Prokerala/DivineAPI.'];
    }

    public function getPlanetaryTransits(string $date, string $locale = 'en'): array
    {
        return ['success' => false, 'source' => 'panchangclick', 'is_mock' => false, 'error' => 'Use Prokerala/DivineAPI for planetary transits.'];
    }
}
