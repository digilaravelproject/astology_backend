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

        if (! $forceRefresh) {
            // L1 Cache (Redis / seo_failover)
            try {
                $cached = $store->get($cacheKey);
                if (is_array($cached) && ! empty($cached['success'])) {
                    return $cached;
                }
            } catch (\Throwable) {
            }

            // L2 Cache (MySQL seo_panchang_cache)
            $dbRow = SeoPanchangCache::where('city_id', $city->id)
                ->whereDate('date', $safeDate)
                ->where('language_code', $safeLocale)
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->first();

            if ($dbRow && is_array($dbRow->payload_json) && ! empty($dbRow->payload_json['success'])) {
                $l1Ttl = $this->computeL1Ttl($dbRow->payload_json, $safeDate, $city->timezone ?: 'Asia/Kolkata');
                try {
                    $store->put($cacheKey, $dbRow->payload_json, $l1Ttl);
                } catch (\Throwable) {
                }

                return $dbRow->payload_json;
            }
        }

        // L3 Hybrid Fetch (Live API primary -> LocalPanchangCalculator fallback)
        $tz = $city->timezone ?: 'Asia/Kolkata';
        $data = $this->fetchHybrid(
            (float) $city->latitude,
            (float) $city->longitude,
            $tz,
            $safeDate,
            $safeLocale
        );

        if (! empty($data['success'])) {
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
            if (is_array($cached) && ! empty($cached['success'])) {
                return $cached;
            }
        } catch (\Throwable) {
        }

        $data = $this->fetchHybrid($rLat, $rLng, $safeTz, $safeDate, $safeLocale);

        if (! empty($data['success'])) {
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
}
