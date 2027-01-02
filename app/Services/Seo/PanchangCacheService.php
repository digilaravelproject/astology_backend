<?php

namespace App\Services\Seo;

use App\Models\SeoPanchangCache;
use App\Models\SeoPanchangCity;
use App\Services\AstrologyEngine\AstrologyEngineManager;
use App\Services\Calculators\LocalPanchangCalculator;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

class PanchangCacheService
{
    public const TTL_PAST_SECONDS = 2592000;      // 30 days
    public const TTL_LIVE_SECONDS = 86400;        // 24 hours
    public const TTL_L1_LIVE_SECONDS = 43200;     // 12 hours
    public const TTL_FALLBACK_SECONDS = 900;      // 15 minutes

    public function __construct(
        protected AstrologyEngineManager $engine,
        protected ?LocalPanchangCalculator $localCalculator = null
    ) {
        $this->localCalculator = $localCalculator ?? new LocalPanchangCalculator();
    }

    public function getForCityAndDate(
        SeoPanchangCity $city,
        string $date,
        string $locale = 'en',
        bool $forceRefresh = false
    ): array {
        $safeDate = $this->normalizeDate($date, $city->timezone ?: 'Asia/Kolkata');
        $safeLocale = $this->normalizeLocale($locale);
        $cacheKey = "seo:panchang:{$city->id}:{$safeDate}:{$safeLocale}";
        $store = Cache::store(config('seo.cache_store', 'seo_failover'));
        $lat = (float) $city->latitude;
        $lng = (float) $city->longitude;

        if (! $forceRefresh) {
            // L1 Cache (Redis / seo_failover) — NEVER return mock/stale fake rows
            try {
                $cached = $store->get($cacheKey);
                if (! $this->isMockOrInvalidPayload($cached)) {
                    return $this->enrichPanchangPayload($cached, $safeDate, $city->timezone ?: 'Asia/Kolkata', $lat, $lng);
                }
            } catch (\Throwable) {
            }

            // L2 Cache (MySQL seo_panchang_cache) — NEVER return mock rows
            $dbRow = SeoPanchangCache::where('city_id', $city->id)
                ->whereDate('date', $safeDate)
                ->where('language_code', $safeLocale)
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->first();

            if ($dbRow && ! $this->isMockOrInvalidPayload($dbRow->payload_json, $dbRow->source)) {
                $enriched = $this->enrichPanchangPayload($dbRow->payload_json, $safeDate, $city->timezone ?: 'Asia/Kolkata', $lat, $lng);
                $l1Ttl = $this->computeL1Ttl($enriched, $safeDate, $city->timezone ?: 'Asia/Kolkata');
                try {
                    $store->put($cacheKey, $enriched, $l1Ttl);
                } catch (\Throwable) {
                }

                return $enriched;
            }
        }

        // L3 Hybrid Fetch (Live API primary -> LocalPanchangCalculator fallback)
        $tz = $city->timezone ?: 'Asia/Kolkata';
        $data = $this->fetchHybrid(
            $lat,
            $lng,
            $tz,
            $safeDate,
            $safeLocale
        );

        if (! empty($data['success'])) {
            $data = $this->enrichPanchangPayload($data, $safeDate, $tz, $lat, $lng);
            $ttlSeconds = $this->computeL2Ttl($data, $safeDate, $tz);
            $l1Ttl = $this->computeL1Ttl($data, $safeDate, $tz);

            try {
                SeoPanchangCache::updateOrCreate(
                    ['city_id' => $city->id, 'date' => $safeDate, 'language_code' => $safeLocale],
                    [
                        'payload_json' => $data,
                        'source' => $data['source'] ?? 'local_ephemeris',
                        'fetched_at' => now(),
                        'expires_at' => now()->addSeconds($ttlSeconds),
                    ]
                );
            } catch (\Throwable) {
            }

            try {
                $store->put($cacheKey, $data, $l1Ttl);
            } catch (\Throwable) {
            }
        }

        return $data;
    }

    /**
     * Coordinate-based cached lookup for mobile app GPS requests.
     * Rounds lat/lng to 2 decimals (~1.1 km) to maximize cache hit ratio.
     *
     * @return array<string, mixed>
     */
    public function getForCoordinates(
        float $lat,
        float $lng,
        string $timezone = 'Asia/Kolkata',
        string $date = '',
        string $locale = 'en'
    ): array {
        $safeTz = $timezone !== '' ? $timezone : 'Asia/Kolkata';
        $safeDate = $this->normalizeDate($date, $safeTz);
        $safeLocale = $this->normalizeLocale($locale);
        $rLat = round($lat, 2);
        $rLng = round($lng, 2);
        $cacheKey = "seo:panchang:geo:{$rLat}:{$rLng}:{$safeTz}:{$safeDate}:{$safeLocale}";
        $store = Cache::store(config('seo.cache_store', 'seo_failover'));

        try {
            $cached = $store->get($cacheKey);
            if (! $this->isMockOrInvalidPayload($cached)) {
                return $this->enrichPanchangPayload($cached, $safeDate, $safeTz, $rLat, $rLng);
            }
        } catch (\Throwable) {
        }

        $data = $this->fetchHybrid($rLat, $rLng, $safeTz, $safeDate, $safeLocale);

        if (! empty($data['success'])) {
            $data = $this->enrichPanchangPayload($data, $safeDate, $safeTz, $rLat, $rLng);
            $ttl = $this->computeL1Ttl($data, $safeDate, $safeTz);
            try {
                $store->put($cacheKey, $data, $ttl);
            } catch (\Throwable) {
            }
        }

        return $data;
    }

    /**
     * Try configured live engine driver first; fall back seamlessly to
     * pure-PHP LocalPanchangCalculator when unconfigured or on API failure.
     *
     * @return array<string, mixed>
     */
    protected function fetchHybrid(
        float $lat,
        float $lng,
        string $timezone,
        string $date,
        string $locale
    ): array {
        $resolvedDriver = $this->engine->resolveDriverName();
        $liveAttempted = false;

        if ($resolvedDriver !== 'null') {
            $liveAttempted = true;
            try {
                $result = $this->engine->driver($resolvedDriver)->getPanchang(
                    $lat,
                    $lng,
                    $timezone,
                    $date,
                    $locale
                );

                if (! empty($result['success']) && empty($result['is_mock'])) {
                    return $result;
                }
            } catch (\Throwable) {
                // Fall through to local astronomical ephemeris
            }
        }

        // Pure-PHP Jean Meeus fallback (real astronomy, never fake random mock data)
        return $this->localCalculator->calculate(
            $lat,
            $lng,
            $timezone,
            $date,
            $locale,
            isFallback: $liveAttempted
        );
    }

    protected function isMockOrInvalidPayload(mixed $payload, ?string $dbSource = null): bool
    {
        if (! is_array($payload) || empty($payload['success'])) {
            return true;
        }
        $nested = is_array($payload['data'] ?? null) ? $payload['data'] : [];
        if (! empty($payload['is_mock']) || ! empty($nested['is_mock'])) {
            return true;
        }
        $src = strtolower(trim((string) ($payload['source'] ?? '')));
        if ($src === 'mock' || $src === 'null' || $src === 'fake') {
            return true;
        }
        $nestedSrc = strtolower(trim((string) ($nested['source'] ?? '')));
        if ($nestedSrc === 'mock' || $nestedSrc === 'null' || $nestedSrc === 'fake') {
            return true;
        }
        if ($dbSource !== null) {
            $dbSrc = strtolower(trim($dbSource));
            if ($dbSrc === 'mock' || $dbSrc === 'null' || $dbSrc === 'fake') {
                return true;
            }
        }

        return false;
    }

    protected function computeL2Ttl(array $data, string $date, string $timezone = 'Asia/Kolkata'): int
    {
        if (! empty($data['is_fallback']) || ! empty($data['is_mock']) || ($data['source'] ?? '') === 'mock') {
            return self::TTL_FALLBACK_SECONDS;
        }

        $today = CarbonImmutable::now($this->safeTimezone($timezone))->toDateString();
        if ($date < $today) {
            return self::TTL_PAST_SECONDS;
        }

        return self::TTL_LIVE_SECONDS;
    }

    protected function computeL1Ttl(array $data, string $date, string $timezone = 'Asia/Kolkata'): int
    {
        if (! empty($data['is_fallback']) || ! empty($data['is_mock']) || ($data['source'] ?? '') === 'mock') {
            return self::TTL_FALLBACK_SECONDS;
        }

        $today = CarbonImmutable::now($this->safeTimezone($timezone))->toDateString();
        if ($date < $today) {
            return self::TTL_LIVE_SECONDS; // keep historical entries hot in L1 for 24h
        }

        return self::TTL_L1_LIVE_SECONDS;
    }

    protected function safeTimezone(string $timezone): string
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

    protected function normalizeDate(string $date, string $timezone): string
    {
        try {
            if (trim($date) === '') {
                return CarbonImmutable::now($timezone)->toDateString();
            }

            return CarbonImmutable::parse($date, $timezone)->toDateString();
        } catch (\Throwable) {
            return CarbonImmutable::now('Asia/Kolkata')->toDateString();
        }
    }

    protected function normalizeLocale(string $locale): string
    {
        $loc = strtolower(trim($locale));

        return in_array($loc, ['en', 'hi', 'mr', 'kn'], true) ? $loc : 'en';
    }

    /**
     * Guarantee Choghadiya (8+8), Hora (12+12), Gowri (8+8), and weekday-accurate
     * Rahu/Gulika/Yamaganda Kaal even when a live API or older cache omits them.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function enrichPanchangPayload(
        array $payload,
        string $date,
        string $timezone,
        float $lat = 28.6139,
        float $lng = 77.2090
    ): array {
        if (empty($payload['success'])) {
            return $payload;
        }

        $safeTz = $this->safeTimezone($timezone);
        $localDate = CarbonImmutable::parse($this->normalizeDate($date, $safeTz), $safeTz)->startOfDay();
        $weekdayIdx = $localDate->dayOfWeek; // 0=Sun..6=Sat
        $weekdayName = $localDate->format('l');

        $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
        // Support flat driver payloads (e.g. PanchangClickEngine)
        foreach (['tithi', 'nakshatra', 'yoga', 'karana', 'vaar', 'sunrise', 'sunset', 'rahu_kaal', 'abhijit_muhurat'] as $flatKey) {
            if (! isset($data[$flatKey]) && isset($payload[$flatKey])) {
                $data[$flatKey] = $payload[$flatKey];
            }
        }

        // Fill missing ends_at (tithi/nakshatra/yoga/karana), karana.next, and extended Vedic fields from LocalPanchangCalculator
        $limbs = ['tithi', 'nakshatra', 'yoga', 'karana'];
        $extendedKeys = [
            'next_sunrise', 'shaka_samvat', 'vikram_samvat', 'samvatsara', 'ritu',
            'maasa_amanta', 'maasa_purnimanta', 'disha_shool', 'moon_sign', 'sun_sign',
            'brahma_muhurat', 'kulika_kaal', 'yamaghanta', 'kaalvela_ardhayaam', 'kantaka_mrityu',
            'planetary_positions', 'lagna_chart_houses', 'tarabalam', 'chandrabalam', 'do_ghati_muhurta',
        ];
        $needsLimbEnrich = false;
        foreach ($limbs as $limb) {
            $val = $data[$limb] ?? null;
            if (! is_array($val)) {
                $needsLimbEnrich = true;
                break;
            }
            $endsAt = trim((string) ($val['ends_at'] ?? ''));
            if ($endsAt === '' || $endsAt === '—') {
                $needsLimbEnrich = true;
                break;
            }
            if ($limb === 'karana') {
                $nextKarana = trim((string) ($val['next'] ?? ''));
                if ($nextKarana === '' || $nextKarana === '—') {
                    $needsLimbEnrich = true;
                    break;
                }
            }
        }
        if (! $needsLimbEnrich) {
            foreach ($extendedKeys as $extKey) {
                if (empty($data[$extKey])) {
                    $needsLimbEnrich = true;
                    break;
                }
            }
        }

        if ($needsLimbEnrich) {
            try {
                $coordLat = (float) ($payload['coordinates']['latitude'] ?? $lat);
                $coordLng = (float) ($payload['coordinates']['longitude'] ?? $lng);
                $localCalc = $this->localCalculator->calculate($coordLat, $coordLng, $safeTz, $localDate->toDateString(), 'en');
                $localData = is_array($localCalc['data'] ?? null) ? $localCalc['data'] : [];

                foreach ($extendedKeys as $extKey) {
                    if (empty($data[$extKey]) && isset($localData[$extKey])) {
                        $data[$extKey] = $localData[$extKey];
                    }
                }

                foreach ($limbs as $limb) {
                    $existing = $data[$limb] ?? null;
                    $fallbackLimb = is_array($localData[$limb] ?? null) ? $localData[$limb] : [];

                    if (is_string($existing) && trim($existing) !== '') {
                        $existing = ['name' => trim($existing)];
                    } elseif (! is_array($existing)) {
                        $existing = [];
                    }

                    if (empty($existing['name']) && ! empty($fallbackLimb['name'])) {
                        $existing['name'] = $fallbackLimb['name'];
                    }

                    $endsAt = trim((string) ($existing['ends_at'] ?? ''));
                    if (($endsAt === '' || $endsAt === '—') && ! empty($fallbackLimb['ends_at'])) {
                        $existing['ends_at'] = $fallbackLimb['ends_at'];
                    }

                    if ($limb === 'karana') {
                        $nextVal = trim((string) ($existing['next'] ?? ''));
                        if ($nextVal === '' || $nextVal === '—') {
                            $existingName = trim((string) ($existing['name'] ?? ''));
                            $fallbackName = trim((string) ($fallbackLimb['name'] ?? ''));
                            if ($existingName !== '' && $fallbackName !== '' && strcasecmp($existingName, $fallbackName) === 0 && ! empty($fallbackLimb['next'])) {
                                $existing['next'] = $fallbackLimb['next'];
                            } else {
                                $derivedNext = $this->deriveNextKarana($existingName);
                                if ($derivedNext !== null) {
                                    $existing['next'] = $derivedNext;
                                } elseif (! empty($fallbackLimb['next']) && strcasecmp($existingName, (string) $fallbackLimb['next']) !== 0) {
                                    $existing['next'] = $fallbackLimb['next'];
                                }
                            }
                        }
                    } elseif ($limb === 'tithi') {
                        if (empty($existing['paksha']) && ! empty($fallbackLimb['paksha'])) {
                            $existing['paksha'] = $fallbackLimb['paksha'];
                        }
                    } elseif ($limb === 'nakshatra') {
                        if (empty($existing['lord']) && ! empty($fallbackLimb['lord'])) {
                            $existing['lord'] = $fallbackLimb['lord'];
                        }
                        if (empty($existing['pada']) && ! empty($fallbackLimb['pada'])) {
                            $existing['pada'] = $fallbackLimb['pada'];
                        }
                    }

                    if (! empty($existing)) {
                        $data[$limb] = $existing;
                    }
                }
            } catch (\Throwable) {
                // Keep existing payload values intact on unexpected calculator error
            }
        }

        $sunriseStr = $this->extractTimeString($data['sunrise'] ?? null, '06:00');
        $sunsetStr = $this->extractTimeString($data['sunset'] ?? null, '18:00');

        if (empty($data['choghadiya']['day']) || empty($data['choghadiya']['night'])) {
            $data['choghadiya'] = $this->localCalculator->buildChoghadiyaFromTimes(
                $localDate->toDateString(),
                $safeTz,
                $sunriseStr,
                $sunsetStr
            );
        }

        if (empty($data['hora']['day']) || empty($data['hora']['night'])) {
            $data['hora'] = $this->localCalculator->buildHoraFromTimes(
                $localDate->toDateString(),
                $safeTz,
                $sunriseStr,
                $sunsetStr
            );
        }

        if (empty($data['gowri_panchangam']['day']) || empty($data['gowri_panchangam']['night'])) {
            $data['gowri_panchangam'] = $this->localCalculator->buildGowriFromTimes(
                $localDate->toDateString(),
                $safeTz,
                $sunriseStr,
                $sunsetStr
            );
        }

        // Enforce weekday-accurate Rahu/Gulika/Yamaganda Kaal slots from sunrise/sunset
        $weekdayLords = [0 => 'Sun', 1 => 'Moon', 2 => 'Mars', 3 => 'Mercury', 4 => 'Jupiter', 5 => 'Venus', 6 => 'Saturn'];
        $weekdayDeities = [
            0 => 'Surya Dev',
            1 => 'Lord Shiva / Chandra',
            2 => 'Lord Hanuman / Kartikeya',
            3 => 'Lord Ganesha / Vishnu',
            4 => 'Lord Brihaspati / Vishnu',
            5 => 'Goddess Lakshmi / Durga',
            6 => 'Lord Shani / Hanuman',
        ];
        $data['weekday'] = $weekdayName;
        $data['vaar'] = $weekdayName;
        $data['vaar_lord'] = ! empty($data['vaar_lord']) ? $data['vaar_lord'] : ($weekdayLords[$weekdayIdx] ?? 'Sun');
        $data['vaar_deity'] = ! empty($data['vaar_deity']) ? $data['vaar_deity'] : ($weekdayDeities[$weekdayIdx] ?? 'Surya Dev');

        $sunrise = $this->parseLocalTime($localDate, $sunriseStr, $safeTz, '06:00');
        $sunset = $this->parseLocalTime($localDate, $sunsetStr, $safeTz, '18:00');
        if ($sunset->lte($sunrise)) {
            $sunrise = CarbonImmutable::create($localDate->year, $localDate->month, $localDate->day, 6, 0, 0, $safeTz);
            $sunset = CarbonImmutable::create($localDate->year, $localDate->month, $localDate->day, 18, 0, 0, $safeTz);
        }
        $partSec = max(1800.0, ($sunset->getTimestamp() - $sunrise->getTimestamp()) / 8.0);
        $rahuSlots = [7, 1, 6, 4, 5, 3, 2];
        $gulikaSlots = [6, 5, 4, 3, 2, 1, 0];
        $yamaSlots = [4, 3, 2, 1, 0, 6, 5];

        $data['rahu_kaal'] = $this->ensureWeekdaySlot($data['rahu_kaal'] ?? null, $sunrise, $partSec, $rahuSlots[$weekdayIdx], $localDate, $safeTz);
        $data['gulika_kaal'] = $this->ensureWeekdaySlot($data['gulika_kaal'] ?? null, $sunrise, $partSec, $gulikaSlots[$weekdayIdx], $localDate, $safeTz);
        $data['yamaganda_kaal'] = $this->ensureWeekdaySlot($data['yamaganda_kaal'] ?? null, $sunrise, $partSec, $yamaSlots[$weekdayIdx], $localDate, $safeTz);

        $payload['date'] = $localDate->toDateString();
        $payload['data'] = $data;

        return $payload;
    }

    /**
     * Keep existing valid slot if it aligns within 45 min of the weekday's astronomical slot;
     * otherwise compute exact slot from sunrise/sunset and the date's actual weekday.
     *
     * @return array{start: string, end: string}
     */
    protected function ensureWeekdaySlot(
        mixed $existing,
        CarbonImmutable $sunrise,
        float $partSec,
        int $slotIdx,
        CarbonImmutable $localDate,
        string $safeTz
    ): array {
        $expectedStart = $sunrise->addSeconds((int) round($slotIdx * $partSec));
        $expectedEnd = $sunrise->addSeconds((int) round(($slotIdx + 1) * $partSec));
        $expected = [
            'start' => $expectedStart->format('H:i'),
            'end' => $expectedEnd->format('H:i'),
        ];

        $startRaw = null;
        $endRaw = null;
        if (is_array($existing) && isset($existing['start'], $existing['end'])) {
            $startRaw = (string) $existing['start'];
            $endRaw = (string) $existing['end'];
        } elseif (is_string($existing) && str_contains($existing, '-')) {
            $parts = preg_split('/\s*[-–→]\s*/u', trim($existing));
            if (is_array($parts) && count($parts) >= 2) {
                $startRaw = $parts[0];
                $endRaw = $parts[1];
            }
        }

        if ($startRaw === null || $endRaw === null || trim($startRaw) === '' || trim($startRaw) === '—') {
            return $expected;
        }

        $actualStart = $this->parseLocalTime($localDate, $startRaw, $safeTz, $expected['start']);
        $actualEnd = $this->parseLocalTime($localDate, $endRaw, $safeTz, $expected['end']);
        if (abs($actualStart->getTimestamp() - $expectedStart->getTimestamp()) > 2700) {
            return $expected;
        }

        return [
            'start' => $actualStart->format('H:i'),
            'end' => $actualEnd->format('H:i'),
        ];
    }

    protected function extractTimeString(mixed $value, string $fallback): string
    {
        if (is_string($value) && preg_match('/\d{1,2}:\d{2}/', $value)) {
            return $value;
        }

        return $fallback;
    }

    protected function parseLocalTime(
        CarbonImmutable $date,
        string $timeStr,
        string $tz,
        string $fallback
    ): CarbonImmutable {
        if (preg_match('/(\d{1,2}):(\d{2})(?:\s*(AM|PM))?/i', trim($timeStr), $m)) {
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

            return CarbonImmutable::create($date->year, $date->month, $date->day, max(0, min(23, $h)), max(0, min(59, $min)), 0, $tz);
        }

        [$fh, $fm] = explode(':', $fallback);

        return CarbonImmutable::create($date->year, $date->month, $date->day, (int) $fh, (int) $fm, 0, $tz);
    }

    /**
     * Derive the canonical next Vedic Karana from a given Karana name.
     */
    protected function deriveNextKarana(string $karanaName): ?string
    {
        $normalized = strtolower(trim($karanaName));
        if ($normalized === '') {
            return null;
        }

        $nextMap = [
            'kimstughna' => 'Bava',
            'bava' => 'Balava',
            'balava' => 'Kaulava',
            'kaulava' => 'Taitila',
            'taitila' => 'Gara',
            'gara' => 'Vanija',
            'vanija' => 'Vishti',
            'vishti' => 'Bava',
            'bhadra' => 'Bava',
            'shakuni' => 'Chatushpada',
            'chatushpada' => 'Naga',
            'naga' => 'Kimstughna',
        ];

        return $nextMap[$normalized] ?? null;
    }
}
