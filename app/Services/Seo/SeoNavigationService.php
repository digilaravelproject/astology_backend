<?php

namespace App\Services\Seo;

use App\Models\Language;
use App\Models\SeoNavigationMenu;
use Illuminate\Support\Facades\Cache;

class SeoNavigationService
{
    public function getMenusForLocale(string $localeCode = 'en'): array
    {
        $localeCode = strtolower($localeCode);
        $store = Cache::store(config('seo.cache_store', 'seo_failover'));

        try {
            return $store->remember("seo:nav:v2:{$localeCode}", 1800, fn () => $this->buildMenus($localeCode));
        } catch (\Throwable $e) {
            return $this->buildMenus($localeCode);
        }
    }

    protected function buildMenus(string $localeCode): array
    {
        $lang = Language::whereRaw('LOWER(code) = ?', [$localeCode])->first();
        $langId = $lang?->id ?? 0;

        $menus = SeoNavigationMenu::with([
            'rootItems.page.translations',
            'rootItems.children.page.translations',
        ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $result = ['header' => [], 'footer' => []];

        foreach ($menus as $menu) {
            $items = [];
            foreach ($menu->rootItems as $item) {
                $children = [];
                foreach ($item->children as $child) {
                    $url = $this->resolveUrl($child, $langId);
                    if ($url !== null) {
                        $children[] = [
                            'label' => $child->getLabelForLocale($localeCode),
                            'url' => $url,
                            'badge' => $child->badge_text,
                            'icon' => $child->icon,
                            'new_tab' => $child->open_in_new_tab,
                        ];
                    }
                }
                $url = $this->resolveUrl($item, $langId);
                $items[] = [
                    'label' => $item->getLabelForLocale($localeCode),
                    'url' => $url ?? '#',
                    'badge' => $item->badge_text,
                    'icon' => $item->icon,
                    'new_tab' => $item->open_in_new_tab,
                    'children' => $children,
                ];
            }

            if ($menu->location === 'header') {
                // Enforce the exact 10 canonical Panchang dropdown links & order
                $canonicalPanchangChildren = [
                    ['label' => 'Today Panchang', 'url' => '/panchang/today-panchang', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Rahu Kaal', 'url' => '/panchang/rahu-kaal', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Choghadiya', 'url' => '/panchang/choghadiya', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Tithi', 'url' => '/panchang/tithi', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Vaar', 'url' => '/panchang/vaar', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Hora', 'url' => '/panchang/hora', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Karana', 'url' => '/panchang/karana', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Tomorrow Panchang', 'url' => '/panchang/tomorrow-panchang', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Shubh Muhurat', 'url' => '/shubh-muhurat', 'badge' => null, 'icon' => null, 'new_tab' => false],
                    ['label' => 'Numerology Introduction', 'url' => '/numerology-introduction', 'badge' => null, 'icon' => null, 'new_tab' => false],
                ];
                foreach ($items as &$navItem) {
                    if (strcasecmp(trim((string) ($navItem['label'] ?? '')), 'Panchang') === 0) {
                        $navItem['url'] = '/panchang/today-panchang';
                        $navItem['children'] = $canonicalPanchangChildren;
                    }
                }
                unset($navItem);
                $result['header'] = $items;
            } elseif ($menu->location === 'footer') {
                $result['footer'][] = [
                    'code' => $menu->code,
                    'heading' => $menu->getLabelForLocale($localeCode),
                    'items' => $items,
                ];
            }
        }

        return $result;
    }

    protected function resolveUrl($item, int $langId): ?string
    {
        if (!empty($item->external_url)) {
            return $item->external_url;
        }
        if ($item->page && $item->page->is_active) {
            $best = $item->page->getBestTranslation($langId);
            if ($best['translation']) {
                return '/' . ltrim($best['translation']->full_path, '/');
            }
        }
        return null;
    }
}
