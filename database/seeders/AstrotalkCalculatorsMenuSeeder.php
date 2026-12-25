<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\SeoNavigationItem;
use App\Models\SeoNavigationMenu;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class AstrotalkCalculatorsMenuSeeder extends Seeder
{
    public function run(): void
    {
        $lang = Language::whereRaw('LOWER(code) = ?', ['en'])->first();
        if (!$lang) {
            return;
        }

        // Ensure missing Transit Chart Calculator page exists
        $transitPage = SeoPage::firstOrCreate(
            ['page_key' => 'calc.transit-chart'],
            [
                'page_type' => 'calculator',
                'template_view' => 'seo.templates.calculator',
                'service_handler' => 'transit-chart',
                'default_language_id' => $lang->id,
                'is_active' => true,
                'is_in_sitemap' => true,
                'priority' => 'P2',
                'config_json' => ['handler' => 'transit-chart'],
            ]
        );
        SeoPageTranslation::updateOrCreate(
            ['seo_page_id' => $transitPage->id, 'language_id' => $lang->id],
            [
                'slug' => 'transit-chart-calculator',
                'full_path' => 'transit-chart-calculator',
                'title' => 'Transit Chart Calculator',
                'h1' => 'Transit Chart Calculator',
                'subtitle' => 'Check major planetary transits (Jupiter, Saturn, Rahu–Ketu) relative to your Vedic Moon Sign.',
                'meta_title' => 'Transit Chart Calculator | Surya Path Kundli',
                'meta_description' => 'Check current planetary transits relative to your Moon sign with our free Vedic Transit Chart Calculator.',
            ]
        );

        // Exact 25 Astrotalk calculators in exact order — NO extras!
        $exactItems = [
            ['Love Calculator',                      '/love-calculator'],
            ['Atmakaraka & Darakaraka Calculator',   '/atmakaraka-darakaraka-calculator'],
            ['Numerology Calculator',                '/numerology/name-numerology-calculator'],
            ['Sun Sign Calculator',                  '/sun-sign-calculator'],
            ['Rising Sign Calculator',               '/ascendant-calculator'],
            ['Rashi Calculator',                     '/rashi-calculator'],
            ['Dasha Calculator',                     '/dasha-calculator'],
            ['Nakshatra Calculator',                 '/nakshatra-calculator'],
            ['Mangal Dosha Calculator',              '/mangal-dosh-calculator'],
            ['Shani Sade Sati Calculator',           '/sade-sati-calculator'],
            ['Moon Phase Calculator',                '/moon-phase-calculator'],
            ['Birth/Natal Chart Calculator',         '/birth-natal-chart-calculator'],
            ['Flames Calculator',                    '/flames-calculator'],
            ['Lucky Vehicle Number Calculator',      '/numerology/vehicle-number-calculator'],
            ['Friendship Calculator',                '/friendship-calculator'],
            ['Kaal Sarp Dosh Calculator',            '/kaal-sarp-dosh-calculator'],
            ['Ishta Devata Calculator',              '/ishta-devata-calculator'],
            ['Lo Shu Grid Calculator',               '/numerology/lo-shu-grid-calculator'],
            ['Transit Chart Calculator',             '/transit-chart-calculator'],
            ['Name Compatibility Calculator',        '/name-compatibility-calculator'],
            ['Mulank Calculator',                    '/numerology/mulank-calculator'],
            ['Destiny Number Calculator',            '/numerology/destiny-number-calculator'],
            ['Age Calculator',                       '/age-calculator'],
            ['Mobile Number Numerology Calculator',  '/numerology/mobile-number-calculator'],
            ['Lucky Name Numerology Calculator',     '/numerology/lucky-name-calculator'],
        ];

        $menu = SeoNavigationMenu::where('location', 'header')->first() ?? SeoNavigationMenu::first();
        if (!$menu) {
            return;
        }

        $calcParent = SeoNavigationItem::where('menu_id', $menu->id)
            ->whereNull('parent_id')
            ->where('label_json', 'like', '%Calculator%')
            ->first();

        if (!$calcParent) {
            $calcParent = SeoNavigationItem::create([
                'menu_id' => $menu->id,
                'parent_id' => null,
                'label_json' => ['en' => 'Calculators'],
                'sort_order' => 5,
                'is_active' => true,
            ]);
        }

        // Remove ALL old/extra items under Calculators dropdown
        SeoNavigationItem::where('menu_id', $menu->id)
            ->where('parent_id', $calcParent->id)
            ->delete();

        // Insert exact 25 items in exact Astrotalk sequence
        foreach ($exactItems as $idx => [$label, $url]) {
            SeoNavigationItem::create([
                'menu_id' => $menu->id,
                'parent_id' => $calcParent->id,
                'seo_page_id' => null,
                'external_url' => $url,
                'label_json' => ['en' => $label],
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]);
        }

        try {
            Cache::store(config('seo.cache_store', 'seo_failover'))->flush();
        } catch (\Throwable) {
        }
        try {
            Cache::flush();
        } catch (\Throwable) {
        }

        $this->command?->info('Synced Calculators dropdown to exact 25 Astrotalk items (extras removed).');
    }
}
