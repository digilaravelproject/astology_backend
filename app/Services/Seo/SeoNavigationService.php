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
            return $store->remember("seo:nav:{$localeCode}", 1800, fn () => $this->buildMenus($localeCode));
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
