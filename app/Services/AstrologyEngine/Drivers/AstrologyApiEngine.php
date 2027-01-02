<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine\Drivers;

use App\Models\SeoSetting;
use App\Services\AstrologyEngine\Contracts\AstrologyEngineInterface;
use App\Services\Calculators\LocalPanchangCalculator;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * AstrologyAPI (json.astrologyapi.com) driver using HTTP Basic Auth
 * (server-side only — never expose credentials to client/mobile apps).
 *
 * Hybrid behavior: if AstrologyAPI omits Choghadiya, Hora, or Gowri slots,
 * LocalPanchangCalculator enriches them seamlessly from the day's sunrise/sunset.
 */
final class AstrologyApiEngine implements AstrologyEngineInterface
{
    public function getDriverName(): string
    {
        return 'astrologyapi';
    }

    /**
     * Resolve credentials: DB SeoSetting first, then config('seo.astrologyapi.*').
     *
     * @return array{user_id: string, api_key: string, access_token: string, base_url: string}
     */
    public static function resolveCredentials(): array
    {
        $userId = '';
        $apiKey = '';
        $accessToken = '';
        $baseUrl = '';

        try {
            $userId = trim((string) (SeoSetting::getValue('astrologyapi_user_id') ?? ''));
            $apiKey = trim((string) (SeoSetting::getDecryptedValue('astrologyapi_api_key') ?? ''));
            $accessToken = trim((string) (SeoSetting::getDecryptedValue('astrologyapi_access_token') ?? ''));
            $baseUrl = trim((string) (SeoSetting::getValue('astrologyapi_base_url') ?? ''));
        } catch (\Throwable) {
            // Fall through to config() when DB is unavailable
        }

        if ($userId === '') {
            $userId = trim((string) config('seo.astrologyapi.user_id', ''));
        }
        if ($apiKey === '') {
            $apiKey = trim((string) config('seo.astrologyapi.api_key', ''));
        }
        if ($accessToken === '') {
            $accessToken = trim((string) config('seo.astrologyapi.access_token', ''));
        }
        if ($baseUrl === '') {
            $baseUrl = trim((string) config('seo.astrologyapi.base_url', 'https://json.astrologyapi.com'));
        }

        return [
            'user_id' => $userId,
            'api_key' => $apiKey,
            'access_token' => $accessToken,
            'base_url' => rtrim($baseUrl, '/'),
        ];
    }

    public function getPanchang(
        float $lat,
        float $lng,
        string $timezone,
        string $date,
        string $locale = 'en'
    ): array {
        $creds = self::resolveCredentials();

        if ($creds['user_id'] === '' || $creds['api_key'] === '') {
            return [
                'success' => false,
                'source' => 'astrologyapi',
                'is_mock' => false,
                'error' => 'AstrologyAPI credentials are not configured.',
            ];
        }

        $safeTz = $this->safeTimezone($timezone);
        $dt = $this->parseDate($date, $safeTz);
        $tzoneOffset = round($dt->utcOffset() / 60.0, 2);
        $acceptLang = match (strtolower($locale)) {
            'hi' => 'hi',
            'mr' => 'mr',
            'kn' => 'kn',
            default => 'en',
        };

        $payload = [
            'day' => (int) $dt->format('j'),
            'month' => (int) $dt->format('n'),
            'year' => (int) $dt->format('Y'),
            'hour' => 6,
            'min' => 0,
            'lat' => $lat,
            'lon' => $lng,
            'tzone' => $tzoneOffset,
        ];

        $endpoints = ['/v1/advanced_panchang', '/v1/basic_panchang'];
        $apiData = null;
        $usedEndpoint = null;

        foreach ($endpoints as $endpoint) {
            try {
                $response = Http::withBasicAuth($creds['user_id'], $creds['api_key'])
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'Accept-Language' => $acceptLang,
                    ])
                    ->timeout(8)
                    ->retry(1, 200)
                    ->post($creds['base_url'] . $endpoint, $payload);

                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json) && ! empty($json) && ! isset($json['error'])) {
                        $apiData = $json;
                        $usedEndpoint = $endpoint;
                        break;
                    }
                }

                Log::warning('AstrologyAPI panchang non-success response', [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                ]);

                // Retry with basic_panchang only on 403/404; bail out on auth/rate errors
                if (! in_array($response->status(), [403, 404], true)) {
                    break;
                }
            } catch (\Throwable $e) {
                Log::warning('AstrologyAPI panchang request exception', [
                    'endpoint' => $endpoint,
                    'message' => $e->getMessage(),
                ]);
                break;
            }
        }

        if (! is_array($apiData)) {
            return [
                'success' => false,
                'source' => 'astrologyapi',
                'is_mock' => false,
                'error' => 'Unable to fetch Panchang from AstrologyAPI right now.',
            ];
        }

        // Compute local ephemeris baseline to fill any fields omitted by AstrologyAPI
        $localCalc = new LocalPanchangCalculator();
        $localBase = $localCalc->calculate($lat, $lng, $safeTz, $dt->toDateString(), $locale, false);
        $localData = $localBase['data'] ?? [];

        $sunrise = $this->cleanTime($apiData['sunrise'] ?? null) ?? ($localData['sunrise'] ?? '06:00');
        $sunset = $this->cleanTime($apiData['sunset'] ?? null) ?? ($localData['sunset'] ?? '18:00');

        $tithiDetails = is_array($apiData['tithi']['details'] ?? null) ? $apiData['tithi']['details'] : [];
        $tithiEnd = $this->formatEndTime($apiData['tithi']['end_time'] ?? null, $dt->toDateString());

        $nakDetails = is_array($apiData['nakshatra']['details'] ?? null) ? $apiData['nakshatra']['details'] : [];
        $nakEnd = $this->formatEndTime($apiData['nakshatra']['end_time'] ?? null, $dt->toDateString());

        $yogaDetails = is_array($apiData['yog']['details'] ?? null)
            ? $apiData['yog']['details']
            : (is_array($apiData['yoga']['details'] ?? null) ? $apiData['yoga']['details'] : []);
        $yogaEnd = $this->formatEndTime($apiData['yog']['end_time'] ?? ($apiData['yoga']['end_time'] ?? null), $dt->toDateString());

        $karanaDetails = is_array($apiData['karan']['details'] ?? null)
            ? $apiData['karan']['details']
            : (is_array($apiData['karana']['details'] ?? null) ? $apiData['karana']['details'] : []);
        $karanaEnd = $this->formatEndTime($apiData['karan']['end_time'] ?? ($apiData['karana']['end_time'] ?? null), $dt->toDateString());

        $rahuKaal = $this->normalizeWindow($apiData['rahukaal'] ?? null) ?? ($localData['rahu_kaal'] ?? ['start' => '—', 'end' => '—']);
        $gulikaKaal = $this->normalizeWindow($apiData['guliKaal'] ?? ($apiData['gulika_kaal'] ?? null)) ?? ($localData['gulika_kaal'] ?? ['start' => '—', 'end' => '—']);
        $yamagandaKaal = $this->normalizeWindow($apiData['yamghant_kaal'] ?? ($apiData['yamaganda_kaal'] ?? null)) ?? ($localData['yamaganda_kaal'] ?? ['start' => '—', 'end' => '—']);
        $abhijit = $this->normalizeWindow($apiData['abhijit_muhurta'] ?? ($apiData['abhijit_muhurat'] ?? null)) ?? ($localData['abhijit_muhurat'] ?? ['start' => '—', 'end' => '—']);

        $paksha = (string) ($apiData['paksha'] ?? ($localData['paksha'] ?? 'Shukla Paksha'));

        return [
            'success' => true,
            'is_mock' => false,
            'is_fallback' => false,
            'source' => 'astrologyapi',
            'endpoint' => $usedEndpoint,
            'locale' => $locale,
            'date' => $dt->toDateString(),
            'timezone' => $safeTz,
            'coordinates' => [
                'latitude' => $lat,
                'longitude' => $lng,
            ],
            'data' => [
                'weekday' => (string) ($apiData['day'] ?? $dt->format('l')),
                'vaar' => (string) ($apiData['day'] ?? $dt->format('l')),
                'vaar_lord' => (string) ($localData['vaar_lord'] ?? ''),
                'vaar_deity' => (string) ($localData['vaar_deity'] ?? ''),
                'sunrise' => $sunrise,
                'sunset' => $sunset,
                'moonrise' => $this->cleanTime($apiData['moonrise'] ?? null) ?? ($localData['moonrise'] ?? '—'),
                'moonset' => $this->cleanTime($apiData['moonset'] ?? null) ?? ($localData['moonset'] ?? '—'),
                'paksha' => $paksha,
                'tithi' => [
                    'name' => (string) ($tithiDetails['tithi_name'] ?? ($apiData['tithi'] ?? ($localData['tithi']['name'] ?? '—'))),
                    'number' => $tithiDetails['tithi_number'] ?? ($localData['tithi']['number'] ?? null),
                    'paksha' => $paksha,
                    'ends_at' => $tithiEnd ?? ($localData['tithi']['ends_at'] ?? null),
                ],
                'nakshatra' => [
                    'name' => (string) ($nakDetails['nak_name'] ?? ($apiData['nakshatra'] ?? ($localData['nakshatra']['name'] ?? '—'))),
                    'lord' => $nakDetails['ruler'] ?? ($localData['nakshatra']['lord'] ?? null),
                    'pada' => $localData['nakshatra']['pada'] ?? null,
                    'ends_at' => $nakEnd ?? ($localData['nakshatra']['ends_at'] ?? null),
                ],
                'yoga' => [
                    'name' => (string) ($yogaDetails['yog_name'] ?? ($apiData['yog'] ?? ($apiData['yoga'] ?? ($localData['yoga']['name'] ?? '—')))),
                    'ends_at' => $yogaEnd ?? ($localData['yoga']['ends_at'] ?? null),
                ],
                'karana' => [
                    'name' => (string) ($karanaDetails['karan_name'] ?? ($apiData['karan'] ?? ($apiData['karana'] ?? ($localData['karana']['name'] ?? '—')))),
                    'next' => $localData['karana']['next'] ?? null,
                    'ends_at' => $karanaEnd ?? ($localData['karana']['ends_at'] ?? null),
                ],
                'abhijit_muhurat' => $abhijit,
                'rahu_kaal' => $rahuKaal,
                'gulika_kaal' => $gulikaKaal,
                'yamaganda_kaal' => $yamagandaKaal,
                'choghadiya' => $localCalc->buildChoghadiyaFromTimes($dt->toDateString(), $safeTz, $sunrise, $sunset),
                'hora' => $localCalc->buildHoraFromTimes($dt->toDateString(), $safeTz, $sunrise, $sunset),
                'gowri_panchangam' => $localCalc->buildGowriFromTimes($dt->toDateString(), $safeTz, $sunrise, $sunset),
            ],
            'disclaimer' => 'Live Panchang data powered by AstrologyAPI with astronomical enrichment.',
        ];
    }

    public function getKundli(array $birthData, string $locale = 'en'): array
    {
        return [
            'success' => false,
            'source' => 'astrologyapi',
            'is_mock' => false,
            'error' => 'AstrologyAPI Kundli integration is scheduled for the next phase.',
        ];
    }

    public function getKundliMatching(array $maleData, array $femaleData, string $locale = 'en'): array
    {
        return [
            'success' => false,
            'source' => 'astrologyapi',
            'is_mock' => false,
            'error' => 'AstrologyAPI Kundli Matching integration is scheduled for the next phase.',
        ];
    }

    public function getDailyHoroscope(string $sign, string $date, string $locale = 'en'): array
    {
        return [
            'success' => false,
            'source' => 'astrologyapi',
            'is_mock' => false,
            'error' => 'AstrologyAPI Daily Horoscope integration is scheduled for the next phase.',
        ];
    }

    public function getPlanetaryTransits(string $date, string $locale = 'en'): array
    {
        return [
            'success' => false,
            'source' => 'astrologyapi',
            'is_mock' => false,
            'error' => 'AstrologyAPI Planetary Transits integration is scheduled for the next phase.',
        ];
    }

    private function safeTimezone(string $timezone): string
    {
        $tz = trim($timezone);
        if ($tz === '') {
            return 'Asia/Kolkata';
        }
        try {
            new \DateTimeZone($tz);

            return $tz;
        } catch (\Throwable) {
            return 'Asia/Kolkata';
        }
    }

    private function parseDate(string $date, string $tz): CarbonImmutable
    {
        try {
            return CarbonImmutable::parse($date, $tz)->startOfDay();
        } catch (\Throwable) {
            return CarbonImmutable::now($tz)->startOfDay();
        }
    }

    private function cleanTime(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }
        if (preg_match('/(\d{1,2}):(\d{2})(?::\d{2})?(?:\s*(AM|PM))?/i', $value, $m)) {
            $h = (int) $m[1];
            $min = (int) $m[2];
            if (! empty($m[3])) {
                $ap = strtoupper($m[3]);
                if ($ap === 'PM' && $h < 12) {
                    $h += 12;
                } elseif ($ap === 'AM' && $h === 12) {
                    $h = 0;
                }
            }
            if ($h >= 0 && $h <= 23 && $min >= 0 && $min <= 59) {
                return sprintf('%02d:%02d', $h, $min);
            }
        }

        return null;
    }

    /**
     * @return array{start: string, end: string}|null
     */
    private function normalizeWindow(mixed $value): ?array
    {
        if (is_array($value) && isset($value['start'], $value['end'])) {
            $start = $this->cleanTime((string) $value['start']);
            $end = $this->cleanTime((string) $value['end']);
            if ($start && $end) {
                return ['start' => $start, 'end' => $end];
            }
        }

        if (is_string($value) && trim($value) !== '') {
            if (preg_match('/^(.+?)\s*(?:-|–|—|to)\s*(.+)$/iu', trim($value), $m)) {
                $start = $this->cleanTime($m[1]);
                $end = $this->cleanTime($m[2]);
                if ($start && $end) {
                    return ['start' => $start, 'end' => $end];
                }
            }
        }

        return null;
    }

    private function formatEndTime(mixed $endTime, string $date): ?string
    {
        if (! is_array($endTime)) {
            return null;
        }
        if (isset($endTime['hour'], $endTime['minute'])) {
            return sprintf('%s %02d:%02d', $date, (int) $endTime['hour'], (int) $endTime['minute']);
        }

        return null;
    }
}
