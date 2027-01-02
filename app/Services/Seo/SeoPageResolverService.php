<?php

namespace App\Services\Seo;

use App\Models\Language;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use App\Models\SeoRedirect;

class SeoPageResolverService
{
    /**
     * Resolve a requested URI path into either:
     * - ['type' => 'redirect', 'to' => '/new', 'status' => 301]
     * - ['type' => 'page', 'page' => SeoPage, 'translation' => SeoPageTranslation, 'locale' => Language, 'is_fallback' => bool, 'canonical_path' => string]
     * - null (not handled by SEO CMS)
     */
    public function resolve(string $path, bool $skipRedirects = false): ?array
    {
        $normalized = trim(strtolower($path), '/');

        // 1. Check redirects first (301/302/410) unless caller is serving a canonical alias directly
        if (!$skipRedirects) {
            $redirect = SeoRedirect::where('from_path', $normalized)
                ->where('is_active', true)
                ->first();

            if ($redirect) {
                $redirect->increment('hits');
                return [
                    'type' => 'redirect',
                    'to' => $redirect->to_path,
                    'status' => $redirect->status_code,
                ];
            }
        }

        // 2. Direct match on full_path (published translation on active page)
        $translation = SeoPageTranslation::with([
            'page.translations.language',
            'page.defaultLanguage',
            'page.author',
            'page.reviewer',
            'page.parent.translations',
            'language',
        ])
            ->where('full_path', $normalized)
            ->where('status', 'published')
            ->first();

        if ($translation && $translation->page && $translation->page->is_active) {
            return [
                'type' => 'page',
                'page' => $translation->page,
                'translation' => $translation,
                'locale' => $translation->language,
                'is_fallback' => false,
                'canonical_path' => $translation->canonical_override
                    ? trim($translation->canonical_override, '/')
                    : $translation->full_path,
            ];
        }

        // 3. Language-prefixed fallback: e.g. /mr/panchang/today -> fallback to default EN content with canonical -> EN
        $segments = explode('/', $normalized);
        if (count($segments) >= 2 && strlen($segments[0]) === 2) {
            $localeCode = $segments[0];
            $basePath = implode('/', array_slice($segments, 1));
            $requestedLang = Language::whereRaw('LOWER(code) = ?', [$localeCode])
                ->where('is_active', true)
                ->first();

            if ($requestedLang) {
                $defaultTranslation = SeoPageTranslation::with([
                    'page.translations.language',
                    'page.defaultLanguage',
                    'page.author',
                    'page.reviewer',
                    'page.parent.translations',
                    'language',
                ])
                    ->where('full_path', $basePath)
                    ->where('status', 'published')
                    ->first();

                if ($defaultTranslation && $defaultTranslation->page && $defaultTranslation->page->is_active) {
                    $best = $defaultTranslation->page->getBestTranslation($requestedLang->id);
                    $chosen = $best['translation'];
                    $sourceTranslation = $defaultTranslation->page->defaultTranslation() ?? $defaultTranslation;

                    return [
                        'type' => 'page',
                        'page' => $defaultTranslation->page,
                        'translation' => $chosen,
                        'locale' => $requestedLang,
                        'is_fallback' => $best['is_fallback'],
                        'canonical_path' => $best['is_fallback']
                            ? $sourceTranslation->full_path
                            : ($chosen->canonical_override ? trim($chosen->canonical_override, '/') : $chosen->full_path),
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Build breadcrumb trail from parent hierarchy.
     */
    public function buildBreadcrumbs(SeoPage $page, int $languageId): array
    {
        $items = [];
        $current = $page;
        $guard = 0;

        while ($current && $guard < 6) {
            $best = $current->getBestTranslation($languageId);
            if ($best['translation']) {
                $rawName = $best['translation']->h1 ?: $best['translation']->title;
                $cleanName = trim((string) preg_replace('/\s+/', ' ', str_replace('{date}', '', $rawName)));
                array_unshift($items, [
                    'name' => $cleanName,
                    'url' => '/' . ltrim($best['translation']->full_path, '/'),
                ]);
            }
            $current = $current->parent;
            $guard++;
        }

        array_unshift($items, [
            'name' => 'Home',
            'url' => '/',
        ]);

        return $items;
    }
}
