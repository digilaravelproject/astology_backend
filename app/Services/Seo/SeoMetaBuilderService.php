<?php

namespace App\Services\Seo;

use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use App\Models\SeoSetting;

class SeoMetaBuilderService
{
    public function build(SeoPage $page, SeoPageTranslation $translation, string $canonicalPath, bool $isFallback = false): array
    {
        $baseUrl = rtrim((string) SeoSetting::getValue('canonical_base_url', config('seo.canonical_url', config('app.url'))), '/');
        $siteName = SeoSetting::getValue('site_name', config('app.name', 'Surya Path Kundli'));
        $defaultOgImage = SeoSetting::getValue('default_og_image', $baseUrl . '/images/logo.png');

        $canonicalUrl = str_starts_with($canonicalPath, 'http')
            ? $canonicalPath
            : $baseUrl . '/' . ltrim($canonicalPath, '/');

        // Build reciprocal hreflang alternates only for published translations
        // AND build language_urls for the header language switcher so switching language stays on the SAME page!
        $hreflangs = [];
        $languageUrls = [];
        $defaultCode = strtolower($page->defaultLanguage?->code ?? 'en');
        $defaultTranslation = $page->translations->firstWhere('language_id', $page->default_language_id)
            ?? $page->translations->first();
        $defaultPath = ltrim((string) ($defaultTranslation?->full_path ?? $canonicalPath), '/');
        $xDefaultUrl = null;

        foreach ($page->translations as $t) {
            if ($t->status !== 'published' || !$t->language || !$t->language->is_active) {
                continue;
            }
            $code = strtolower($t->language->code);
            $hreflangCode = match ($code) {
                'en' => 'en-IN',
                'hi' => 'hi-IN',
                'mr' => 'mr-IN',
                'kn' => 'kn-IN',
                default => $code,
            };
            $relative = '/' . ltrim($t->full_path, '/');
            $url = $baseUrl . $relative;
            $hreflangs[$hreflangCode] = $url;
            $languageUrls[$code] = url($relative);
            if ($code === $defaultCode) {
                $xDefaultUrl = $url;
            }
        }

        // For active languages without a published translation yet, stay on the SAME page via /{code}/{default_path}
        foreach (['en', 'hi', 'mr', 'kn'] as $langCode) {
            if (!isset($languageUrls[$langCode])) {
                $languageUrls[$langCode] = $langCode === $defaultCode
                    ? url('/' . $defaultPath)
                    : url('/' . $langCode . '/' . $defaultPath);
            }
        }

        if ($xDefaultUrl) {
            $hreflangs['x-default'] = $xDefaultUrl;
        }

        // Dynamic date substitution for daily pages (e.g. {date} token)
        $todayFormatted = now('Asia/Kolkata')->format('d F, Y');
        $title = str_replace('{date}', $todayFormatted, $translation->meta_title ?: $translation->title);
        $description = str_replace('{date}', $todayFormatted, $translation->meta_description ?: strip_tags((string) $translation->intro_html));

        return [
            'title' => trim($title),
            'description' => trim(mb_substr($description, 0, 160)),
            'canonical' => $canonicalUrl,
            'robots' => $isFallback ? 'noindex,follow' : ($page->robots ?: 'index,follow'),
            'site_name' => $siteName,
            'og_image' => $defaultOgImage,
            'hreflangs' => $hreflangs,
            'language_urls' => $languageUrls,
            'is_fallback' => $isFallback,
        ];
    }
}
