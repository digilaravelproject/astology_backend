<?php

namespace App\Services\Seo;

use App\Models\SeoPanchangCache;
use App\Models\SeoPanchangCity;
use App\Services\AstrologyEngine\AstrologyEngineManager;
use Illuminate\Support\Facades\Cache;

class PanchangCacheService
{
    public function __construct(protected AstrologyEngineManager $engine) {}

    public function getForCityAndDate(SeoPanchangCity $city, string $date, string $locale = 'en'): array
    {
        $cacheKey = "seo:panchang:{$city->id}:{$date}:{$locale}";
        $store = Cache::store(config('seo.cache_store', 'seo_failover'));

        // L1 Cache (Redis / seo_failover)
        try {
            $cached = $store->get($cacheKey);
            if (is_array($cached)) {
                return $cached;
            }
        } catch (\Throwable $e) {
        }

        // L2 Cache (MySQL seo_panchang_cache)
        $dbRow = SeoPanchangCache::where('city_id', $city->id)
            ->whereDate('date', $date)
            ->where('language_code', $locale)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->first();

        if ($dbRow && is_array($dbRow->payload_json)) {
            try {
                $store->put($cacheKey, $dbRow->payload_json, 43200);
            } catch (\Throwable $e) {
            }
            return $dbRow->payload_json;
        }

        // L3 Live AstrologyEngine (Prokerala or NullMockEngine)
        $data = $this->engine->driver()->getPanchang(
            (float) $city->latitude,
            (float) $city->longitude,
            $city->timezone ?: 'Asia/Kolkata',
            $date,
            $locale
        );

        if (!empty($data['success'])) {
            SeoPanchangCache::updateOrCreate(
                ['city_id' => $city->id, 'date' => $date, 'language_code' => $locale],
                [
                    'payload_json' => $data,
                    'source' => $data['source'] ?? 'mock',
                    'fetched_at' => now(),
                    'expires_at' => now()->addHours(24),
                ]
            );
            try {
                $store->put($cacheKey, $data, 43200);
            } catch (\Throwable $e) {
            }
        }

        return $data;
    }
}
