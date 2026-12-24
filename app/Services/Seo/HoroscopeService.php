<?php

namespace App\Services\Seo;

use App\Models\Language;
use App\Models\SeoHoroscopeEntry;
use App\Services\AstrologyEngine\AstrologyEngineManager;
use Illuminate\Support\Facades\Cache;

class HoroscopeService
{
    public const SIGNS = [
        'aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo',
        'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces',
    ];

    public function __construct(protected AstrologyEngineManager $engine) {}

    public function getEntry(string $sign, string $period = 'daily', string $category = 'general', string $localeCode = 'en', ?string $periodKey = null): array
    {
        $sign = strtolower($sign);
        $now = now('Asia/Kolkata');
        $periodKey ??= match ($period) {
            'tomorrow' => $now->copy()->addDay()->toDateString(),
            'yesterday' => $now->copy()->subDay()->toDateString(),
            'weekly' => $now->format('o-\\WW'),
            'monthly' => $now->format('Y-m'),
            'yearly' => $now->format('Y'),
            default => $now->toDateString(),
        };

        $cacheKey = "seo:horoscope:{$sign}:{$period}:{$category}:{$periodKey}:{$localeCode}";
        $store = Cache::store(config('seo.cache_store', 'seo_failover'));

        try {
            $cached = $store->get($cacheKey);
            if (is_array($cached)) {
                return $cached;
            }
        } catch (\Throwable $e) {
        }

        $lang = Language::whereRaw('LOWER(code) = ?', [strtolower($localeCode)])->first();
        $defaultLang = Language::whereRaw('LOWER(code) = ?', ['en'])->first() ?? $lang;

        // Rolling date logic: for daily/tomorrow/yesterday, look up by calendar date (period_key)
        // so an entry added for 25 Dec automatically moves from Tomorrow -> Today -> Yesterday!
        $isRollingDay = in_array($period, ['daily', 'tomorrow', 'yesterday'], true);
        $findEntry = function (int $langId) use ($sign, $period, $category, $periodKey, $isRollingDay) {
            $query = SeoHoroscopeEntry::where('sign', $sign)
                ->where('category', $category)
                ->where('period_key', $periodKey)
                ->where('language_id', $langId)
                ->where('is_published', true);

            if ($isRollingDay) {
                $candidates = $query->whereIn('period', ['daily', 'tomorrow', 'yesterday'])->get();
                return $candidates->firstWhere('period', $period)
                    ?? $candidates->firstWhere('period', 'daily')
                    ?? $candidates->first();
            }

            return $query->where('period', $period)->first();
        };

        // Try exact locale entry first, then English fallback
        $entry = $lang ? $findEntry($lang->id) : null;
        if (!$entry && $defaultLang && (!$lang || $defaultLang->id !== $lang->id)) {
            $entry = $findEntry($defaultLang->id);
        }

        if ($entry) {
            $result = [
                'success' => true,
                'sign' => $sign,
                'period' => $period,
                'category' => $category,
                'period_key' => $periodKey,
                'headline' => $entry->headline,
                'content' => $entry->content_json,
                'source' => $entry->source,
                'is_mock' => false,
            ];
        } else {
            $result = $this->engine->driver()->getDailyHoroscope($sign, $periodKey, $localeCode);
            $result['period'] = $period;
            $result['category'] = $category;
            $result['period_key'] = $periodKey;
        }

        try {
            $store->put($cacheKey, $result, 3600);
        } catch (\Throwable $e) {
        }

        return $result;
    }

    public function getAllSigns(string $period = 'daily', string $category = 'general', string $localeCode = 'en'): array
    {
        $items = [];
        foreach (self::SIGNS as $sign) {
            $items[$sign] = $this->getEntry($sign, $period, $category, $localeCode);
        }
        return $items;
    }
}
