<?php

namespace App\Services\Seo;

use App\Models\SeoPage;
use App\Models\SeoSetting;
use Illuminate\Support\Facades\Cache;

class SitemapGeneratorService
{
    public const GROUPS = [
        'pages' => ['hub', 'tool', 'static', 'blog_hub', 'year_hub', 'resource', 'kundli', 'matchmaking'],
        'calculators' => ['calculator'],
        'panchang' => ['panchang'],
        'horoscope' => ['horoscope'],
        'astrologers' => ['astrologer_category'],
        'reference' => ['nakshatra', 'zodiac'],
    ];

    public function buildIndexXml(): string
    {
        if (\App\Http\Middleware\ApplyNoIndexHeader::isGlobalNoIndex()) {
            return '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></sitemapindex>';
        }

        $baseUrl = rtrim((string) SeoSetting::getValue('canonical_base_url', config('seo.canonical_url', config('app.url'))), '/');
        $now = now()->toAtomString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (array_keys(self::GROUPS) as $group) {
            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>{$baseUrl}/sitemaps/{$group}.xml</loc>\n";
            $xml .= "    <lastmod>{$now}</lastmod>\n";
            $xml .= "  </sitemap>\n";
        }
        $xml .= '</sitemapindex>';

        return $xml;
    }

    public function buildGroupXml(string $group): string
    {
        if (!isset(self::GROUPS[$group])) {
            return '';
        }

        if (\App\Http\Middleware\ApplyNoIndexHeader::isGlobalNoIndex()) {
            return '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>';
        }

        $baseUrl = rtrim((string) SeoSetting::getValue('canonical_base_url', config('seo.canonical_url', config('app.url'))), '/');
        $types = self::GROUPS[$group];

        $pages = SeoPage::with(['translations.language'])
            ->where('is_active', true)
            ->where('is_in_sitemap', true)
            ->where('robots', 'not like', '%noindex%')
            ->whereIn('page_type', $types)
            ->orderBy('sort_order')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        if ($group === 'pages') {
            $xml .= "  <url>\n    <loc>{$baseUrl}/</loc>\n    <changefreq>daily</changefreq>\n    <priority>1.0</priority>\n  </url>\n";
        }

        foreach ($pages as $page) {
            $published = $page->translations->where('status', 'published');
            foreach ($published as $t) {
                if (!$t->language || !$t->language->is_active) {
                    continue;
                }
                $loc = htmlspecialchars($baseUrl . '/' . ltrim($t->full_path, '/'), ENT_XML1);
                $lastmod = ($t->updated_at ?? now())->toAtomString();
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$loc}</loc>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>{$page->sitemap_changefreq}</changefreq>\n";
                $xml .= "    <priority>" . number_format((float) $page->sitemap_priority, 1) . "</priority>\n";
                $xml .= "  </url>\n";
            }
        }

        $xml .= '</urlset>';
        return $xml;
    }

    public function getCachedIndexXml(): string
    {
        try {
            return Cache::store(config('seo.cache_store', 'seo_failover'))
                ->remember('seo:sitemap:index', 3600, fn () => $this->buildIndexXml());
        } catch (\Throwable $e) {
            return $this->buildIndexXml();
        }
    }
}
