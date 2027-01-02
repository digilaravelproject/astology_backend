<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\SeoAstrologerTaxonomy;
use App\Models\SeoAuthor;
use App\Models\SeoNavigationItem;
use App\Models\SeoNavigationMenu;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use App\Models\SeoPanchangCity;
use App\Models\SeoSetting;
use Illuminate\Database\Seeder;

class SeoMasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure EN, HI, MR, KN languages exist (reuse existing table safely)
        $langs = [];
        foreach ([
            ['code' => 'en', 'name' => 'English'],
            ['code' => 'hi', 'name' => 'Hindi'],
            ['code' => 'mr', 'name' => 'Marathi'],
            ['code' => 'kn', 'name' => 'Kannada'],
        ] as $l) {
            $langs[$l['code']] = Language::firstOrCreate(
                ['code' => $l['code']],
                ['name' => $l['name'], 'is_active' => true]
            );
        }
        $enId = $langs['en']->id;
        $allLangIds = array_values(array_map(fn ($m) => $m->id, $langs));

        // 2. Default Global SEO Settings
        $settings = [
            ['key' => 'canonical_base_url', 'value' => 'https://suryapathkundli.com', 'group' => 'general', 'description' => 'Preferred canonical non-www base URL'],
            ['key' => 'site_name', 'value' => 'Surya Path Kundli', 'group' => 'general', 'description' => 'Brand name for titles & schema'],
            ['key' => 'android_app_url', 'value' => '', 'group' => 'apps', 'description' => 'Verified Google Play Store URL (SP-003)'],
            ['key' => 'ios_app_url', 'value' => '', 'group' => 'apps', 'description' => 'Verified Apple App Store URL (SP-003)'],
            ['key' => 'verified_astrologers_count', 'value' => '', 'group' => 'trust', 'description' => 'Audited astrologer count (SP-004)'],
            ['key' => 'verified_consultations_count', 'value' => '', 'group' => 'trust', 'description' => 'Audited completed consultations (SP-004)'],
            ['key' => 'astrology_engine_driver', 'value' => 'null', 'group' => 'engine', 'description' => 'Active astrology engine: null or prokerala'],
            ['key' => 'ai_crawler_policy', 'value' => 'allow_search', 'group' => 'robots', 'description' => 'AI crawler policy: allow_search / allow_all / block_training'],
        ];
        foreach ($settings as $s) {
            SeoSetting::firstOrCreate(['key' => $s['key']], $s);
        }

        // 3. Default E-E-A-T Author & Reviewer (editable in Admin)
        $writer = SeoAuthor::firstOrCreate(
            ['slug' => 'surya-path-editorial'],
            [
                'name' => 'Surya Path Editorial Team',
                'role' => 'writer',
                'credentials' => 'Vedic Astrology Research & Editorial Desk',
                'bio_json' => ['en' => 'Editorial team producing reviewed astrology, Panchang, and Kundli guides.'],
                'is_active' => true,
            ]
        );
        $reviewer = SeoAuthor::firstOrCreate(
            ['slug' => 'chief-astrology-reviewer'],
            [
                'name' => 'Chief Astrology Reviewer',
                'role' => 'reviewer',
                'credentials' => 'Update with verified SME credentials in Admin',
                'bio_json' => ['en' => 'Subject matter expert reviewing traditional Jyotish methodology and interpretations.'],
                'is_active' => true,
            ]
        );

        // 4. 25 Panchang Cities (exact match to Excel PANCHANG tab + AstroTalk)
        $cities = [
            ['Mumbai', 'mumbai', 'Maharashtra', 19.0760, 72.8777],
            ['Kolkata', 'kolkata', 'West Bengal', 22.5726, 88.3639],
            ['Pune', 'pune', 'Maharashtra', 18.5204, 73.8567],
            ['Delhi', 'delhi', 'Delhi', 28.6139, 77.2090],
            ['Ahmedabad', 'ahmedabad', 'Gujarat', 23.0225, 72.5714],
            ['Jaipur', 'jaipur', 'Rajasthan', 26.9124, 75.7873],
            ['Surat', 'surat', 'Gujarat', 21.1702, 72.8311],
            ['Patna', 'patna', 'Bihar', 25.5941, 85.1376],
            ['Varanasi', 'varanasi', 'Uttar Pradesh', 25.3176, 82.9739],
            ['Lucknow', 'lucknow', 'Uttar Pradesh', 26.8467, 80.9462],
            ['Hyderabad', 'hyderabad', 'Telangana', 17.3850, 78.4867],
            ['Ujjain', 'ujjain', 'Madhya Pradesh', 23.1765, 75.7885],
            ['Bhubaneswar', 'bhubaneswar', 'Odisha', 20.2961, 85.8245],
            ['Guwahati', 'guwahati', 'Assam', 26.1445, 91.7362],
            ['Jammu', 'jammu', 'Jammu and Kashmir', 32.7266, 74.8570],
            ['Vadodara', 'vadodara', 'Gujarat', 22.3072, 73.1812],
            ['Chandigarh', 'chandigarh', 'Chandigarh', 30.7333, 76.7794],
            ['Indore', 'indore', 'Madhya Pradesh', 22.7196, 75.8577],
            ['Ranchi', 'ranchi', 'Jharkhand', 23.3441, 85.3096],
            ['Rajkot', 'rajkot', 'Gujarat', 22.3039, 70.8022],
            ['Nagpur', 'nagpur', 'Maharashtra', 21.1458, 79.0882],
            ['Bhopal', 'bhopal', 'Madhya Pradesh', 23.2599, 77.4126],
            ['Ludhiana', 'ludhiana', 'Punjab', 30.9010, 75.8573],
            ['Kanpur', 'kanpur', 'Uttar Pradesh', 26.4499, 80.3319],
            ['Odisha', 'odisha', 'Odisha', 20.9517, 85.0985],
        ];
        foreach ($cities as $i => [$name, $slug, $state, $lat, $lng]) {
            SeoPanchangCity::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'state' => $state,
                    'country' => 'India',
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'timezone' => 'Asia/Kolkata',
                    'is_pilot' => in_array($slug, ['mumbai', 'pune', 'delhi'], true),
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]
            );
        }

        // Helper to seed a page + default EN translation (+ optional localized translations)
        $pages = [];
        $makePage = function (
            string $key,
            string $type,
            string $path,
            string $title,
            string $priority = 'P1',
            string $template = 'seo.templates.page',
            ?string $handler = null,
            ?int $parentId = null,
            array $config = [],
            array $schemas = ['Organization', 'BreadcrumbList'],
            array $extraTrans = [],
            bool $inSitemap = true,
            string $robots = 'index,follow',
            string $changefreq = 'weekly',
            float $sitemapPrio = 0.7
        ) use (&$pages, $enId, $allLangIds, $langs, $writer, $reviewer): SeoPage {
            $page = SeoPage::firstOrCreate(
                ['page_key' => $key],
                [
                    'page_type' => $type,
                    'template_view' => $template,
                    'service_handler' => $handler,
                    'parent_id' => $parentId,
                    'default_language_id' => $enId,
                    'enabled_language_ids' => $allLangIds,
                    'priority' => $priority,
                    'robots' => $robots,
                    'is_in_sitemap' => $inSitemap,
                    'sitemap_priority' => $sitemapPrio,
                    'sitemap_changefreq' => $changefreq,
                    'is_active' => true,
                    'author_id' => $writer->id,
                    'reviewer_id' => $reviewer->id,
                    'schema_types' => $schemas,
                    'config_json' => $config,
                    'sort_order' => count($pages) + 1,
                ]
            );

            $slug = basename($path);
            SeoPageTranslation::firstOrCreate(
                ['seo_page_id' => $page->id, 'language_id' => $enId],
                [
                    'slug' => $slug,
                    'full_path' => trim(strtolower($path), '/'),
                    'title' => $title,
                    'h1' => $title,
                    'meta_title' => "{$title} | Surya Path Kundli",
                    'meta_description' => "Explore {$title} on Surya Path Kundli with clear traditional guidance and instant online tools.",
                    'intro_html' => "<p>{$title} — traditional Vedic astrology guidance presented clearly for everyday decisions.</p>",
                    'faqs_json' => [],
                    'status' => 'published',
                ]
            );

            foreach ($extraTrans as $code => $tr) {
                if (!isset($langs[$code])) {
                    continue;
                }
                SeoPageTranslation::firstOrCreate(
                    ['seo_page_id' => $page->id, 'language_id' => $langs[$code]->id],
                    [
                        'slug' => basename($tr['path']),
                        'full_path' => trim(strtolower($tr['path']), '/'),
                        'title' => $tr['title'],
                        'h1' => $tr['title'],
                        'meta_title' => "{$tr['title']} | Surya Path Kundli",
                        'meta_description' => $tr['desc'] ?? $tr['title'],
                        'intro_html' => "<p>{$tr['title']}</p>",
                        'status' => 'published',
                    ]
                );
            }

            $pages[$key] = $page;
            return $page;
        };

        // 5. Core Commercial & Consultation Pages
        $onlineHub = $makePage('commercial.online', 'hub', 'online-astrology', 'Online Astrology Consultation', 'P1', 'seo.templates.astrologers', null, null, ['mode' => 'all'], ['Organization', 'BreadcrumbList', 'WebApplication'], [], true, 'index,follow', 'daily', 0.9);
        $makePage('consult.chat', 'astrologer_category', 'chat-with-astrologer', 'Chat with Astrologer', 'P1', 'seo.templates.astrologers', null, $onlineHub->id, ['mode' => 'chat'], ['Organization', 'BreadcrumbList'], ['hi' => ['path' => 'hi/chat-with-astrologer', 'title' => 'ज्योतिषी से चैट करें'], 'mr' => ['path' => 'mr/chat-with-astrologer', 'title' => 'ज्योतिषाशी चॅट करा']], true, 'index,follow', 'daily', 0.9);
        $makePage('consult.talk', 'astrologer_category', 'talk-to-astrologer', 'Talk to Astrologer', 'P1', 'seo.templates.astrologers', null, $onlineHub->id, ['mode' => 'call'], ['Organization', 'BreadcrumbList'], ['hi' => ['path' => 'hi/talk-to-astrologer', 'title' => 'ज्योतिषी से बात करें'], 'mr' => ['path' => 'mr/talk-to-astrologer', 'title' => 'ऑनलाइन ज्योतिष सल्ला']], true, 'index,follow', 'daily', 0.9);
        $makePage('consult.free-chat', 'astrologer_category', 'free-astrology-chat', 'Free Astrology Chat', 'P1', 'seo.templates.astrologers', null, $onlineHub->id, ['mode' => 'free_chat']);
        $makePage('consult.directory', 'astrologer_category', 'astrologers', 'Astrologer Directory', 'P1', 'seo.templates.astrologers', null, $onlineHub->id, ['mode' => 'all']);
        $makePage('consult.app', 'static', 'astrology-app', 'Astrology App', 'P1', 'seo.templates.page', null, null, [], ['Organization', 'MobileApplication', 'BreadcrumbList']);
        $makePage('consult.offer', 'static', 'consultation-offer', 'First Consultation Offer', 'P1');
        $makePage('consult.pricing', 'static', 'pricing', 'Pricing Policy', 'P1');
        $makePage('consult.reviews', 'static', 'reviews', 'Customer Reviews', 'P1');
        $makePage('consult.verify', 'static', 'astrologer-verification', 'Astrologer Verification Process', 'P1');
        $makePage('consult.signup', 'static', 'astrologer-signup', 'Astrologer Registration', 'P1');

        // 20 Astrologer Specialty SEO Pages + Language/City
        $specialties = [
            'love-astrologer' => 'Love Astrologer',
            'marriage-astrologer' => 'Marriage Astrologer',
            'career-astrologer' => 'Career Astrologer',
            'finance-astrologer' => 'Finance & Business Astrologer',
            'health-astrologer' => 'Health & Family Astrologer',
            'business-astrologer' => 'Business Astrologer',
            'female-astrologer' => 'Female Astrologers',
            'vedic-astrologer' => 'Vedic Astrologer Online',
            'numerology' => 'Numerology Consultation',
            'vastu' => 'Vastu Consultation',
            'tarot-reading' => 'Tarot Reading Online',
            'kp-astrology' => 'KP Astrology Experts',
            'lal-kitab-astrology' => 'Lal Kitab Astrologer',
            'nadi-astrology' => 'Nadi Astrology',
            'palmistry' => 'Palmistry Experts',
            'prashana-astrology' => 'Prashna Astrology',
            'psychic-reader' => 'Psychic Reader',
            'feng-shui-consultant' => 'Feng Shui Consultant',
            'fortune-astrologer' => 'Fortune Astrologer',
            'reiki-master' => 'Reiki Master',
        ];
        foreach ($specialties as $slug => $label) {
            $sp = $makePage("astrologer.{$slug}", 'astrologer_category', "astrologer/{$slug}", $label, 'P1', 'seo.templates.astrologers', null, $pages['consult.directory']->id, ['specialty' => $slug]);
            SeoAstrologerTaxonomy::firstOrCreate(
                ['slug' => $slug],
                ['type' => 'specialty', 'name' => $label, 'filter_criteria_json' => ['specialty' => $slug], 'seo_page_id' => $sp->id, 'is_active' => true]
            );
        }
        foreach (['hindi' => 'Hindi Speaking Astrologers', 'marathi' => 'Marathi Speaking Astrologers', 'mumbai' => 'Astrologers in Mumbai'] as $slug => $label) {
            $sp = $makePage("astrologers.{$slug}", 'astrologer_category', "astrologers/{$slug}", $label, 'P2', 'seo.templates.astrologers', null, $pages['consult.directory']->id, ['filter' => $slug]);
            SeoAstrologerTaxonomy::firstOrCreate(
                ['slug' => $slug],
                ['type' => $slug === 'mumbai' ? 'city' : 'language', 'name' => $label, 'filter_criteria_json' => [$slug === 'mumbai' ? 'city' : 'language' => $slug], 'seo_page_id' => $sp->id, 'is_active' => true]
            );
        }

        // 6. Panchang Silo (EN / HI / MR / KN + 25 Cities + Elements)
        $panchangHub = $makePage('panchang.hub', 'panchang', 'panchang', 'Hindu Panchang', 'P1', 'seo.templates.panchang', 'panchang', null, ['mode' => 'today', 'city' => 'mumbai'], ['Organization', 'BreadcrumbList', 'WebApplication'], [
            'hi' => ['path' => 'hi/panchang', 'title' => 'पंचांग'],
            'mr' => ['path' => 'mr/panchang', 'title' => 'पंचांग'],
            'kn' => ['path' => 'kn/panchang', 'title' => 'ಪಂಚಾಂಗ'],
        ], true, 'index,follow', 'daily', 0.9);
        $panchangToday = $makePage('panchang.today', 'panchang', 'panchang/today', 'Today Panchang {date}', 'P1', 'seo.templates.panchang', 'panchang', $panchangHub->id, ['mode' => 'today', 'city' => 'mumbai'], ['Organization', 'BreadcrumbList', 'WebApplication'], [
            'hi' => ['path' => 'hi/panchang/aaj-ka-panchang', 'title' => 'आज का पंचांग {date}'],
            'mr' => ['path' => 'mr/panchang/aajche-panchang', 'title' => 'आजचे पंचांग {date}'],
            'kn' => ['path' => 'kn/panchang/indina-panchanga', 'title' => 'ಇಂದಿನ ಪಂಚಾಂಗ {date}'],
        ], true, 'index,follow', 'daily', 1.0);
        $makePage('panchang.tomorrow', 'panchang', 'panchang/tomorrow', 'Tomorrow Panchang', 'P1', 'seo.templates.panchang', 'panchang', $panchangHub->id, ['mode' => 'tomorrow', 'city' => 'mumbai'], ['Organization', 'BreadcrumbList', 'WebApplication'], [
            'hi' => ['path' => 'hi/panchang/kal-ka-panchang', 'title' => 'कल का पंचांग'],
            'mr' => ['path' => 'mr/panchang/udya-che-panchang', 'title' => 'उद्याचे पंचांग'],
            'kn' => ['path' => 'kn/panchang/nale-panchanga', 'title' => 'ನಾಳೆ ಪಂಚಾಂಗ'],
        ], true, 'index,follow', 'daily', 0.9);

        foreach (['rahu-kaal' => 'Rahu Kaal', 'choghadiya' => 'Choghadiya', 'tithi' => 'Today Tithi', 'vaar' => 'Vaar', 'hora' => 'Hora', 'karana' => 'Karana', 'yoga' => 'Yoga'] as $slug => $label) {
            $makePage("panchang.{$slug}", 'panchang', "panchang/{$slug}", $label, 'P1', 'seo.templates.panchang', 'panchang', $panchangHub->id, ['mode' => 'element', 'element' => $slug, 'city' => 'mumbai'], ['Organization', 'BreadcrumbList'], [
                'hi' => ['path' => "hi/panchang/{$slug}", 'title' => $label],
                'mr' => ['path' => "mr/panchang/{$slug}", 'title' => $label],
                'kn' => ['path' => "kn/panchang/{$slug}", 'title' => $label],
            ], true, 'index,follow', 'daily', 0.8);
        }
        $makePage('panchang.gowri-panchangam', 'panchang', 'kn/panchang/gowri-panchangam', 'Gowri Panchangam', 'P2', 'seo.templates.panchang', 'panchang', $panchangHub->id, ['mode' => 'element', 'element' => 'gowri-panchangam', 'city' => 'mumbai']);

        $this->seedPanchangContent($pages, $enId);

        foreach ($cities as [$name, $slug]) {
            $makePage("panchang.city.{$slug}", 'panchang', "panchang/today/{$slug}", "Today Panchang {$name} {date}", 'P1', 'seo.templates.panchang', 'panchang', $panchangToday->id, ['mode' => 'today', 'city' => $slug], ['Organization', 'BreadcrumbList'], [
                'hi' => ['path' => "hi/panchang/aaj-ka-panchang/{$slug}", 'title' => "आज का पंचांग {$name}"],
                'mr' => ['path' => "mr/panchang/aajche-panchang/{$slug}", 'title' => "आजचे पंचांग {$name}"],
            ], true, 'index,follow', 'daily', 0.8);
        }

        // 7. Horoscope Silo + Year 2027 Hub
        $horoscopeHub = $makePage('horoscope.daily', 'horoscope', 'horoscope/daily-horoscope', 'Daily Horoscope {date}', 'P1', 'seo.templates.horoscope', 'horoscope', null, ['period' => 'daily', 'category' => 'general'], ['Organization', 'BreadcrumbList'], [
            'hi' => ['path' => 'hi/horoscope/aaj-ka-rashifal', 'title' => 'आज का राशिफल {date}'],
            'mr' => ['path' => 'mr/horoscope/aajche-rashibhavishya', 'title' => 'आजचे राशिभविष्य {date}'],
        ], true, 'index,follow', 'daily', 0.9);
        foreach (['tomorrow-horoscope' => ['Tomorrow Horoscope', 'tomorrow', 'general'], 'yesterday-horoscope' => ['Yesterday Horoscope', 'yesterday', 'general'], 'weekly-horoscope' => ['Weekly Horoscope', 'weekly', 'general'], 'monthly-horoscope' => ['Monthly Horoscope', 'monthly', 'general'], 'yearly-horoscope' => ['Yearly Horoscope', 'yearly', 'general'], 'daily-love-horoscope' => ['Daily Love Horoscope', 'daily', 'love'], 'daily-career-horoscope' => ['Daily Career Horoscope', 'daily', 'career'], 'daily-finance-horoscope' => ['Daily Finance Horoscope', 'daily', 'finance'], 'daily-health-horoscope' => ['Daily Health Horoscope', 'daily', 'health']] as $slug => [$title, $period, $cat]) {
            $makePage("horoscope.{$slug}", 'horoscope', "horoscope/{$slug}", $title, 'P1', 'seo.templates.horoscope', 'horoscope', $horoscopeHub->id, ['period' => $period, 'category' => $cat], ['Organization', 'BreadcrumbList'], [], true, 'index,follow', 'daily', 0.8);
        }
        $signs = ['aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo', 'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces'];
        foreach ($signs as $sign) {
            $label = ucfirst($sign);
            $makePage("horoscope.daily.{$sign}", 'horoscope', "horoscope/daily-horoscope/{$sign}", "{$label} Horoscope Today {date}", 'P1', 'seo.templates.horoscope', 'horoscope', $horoscopeHub->id, ['period' => 'daily', 'category' => 'general', 'sign' => $sign], ['Organization', 'BreadcrumbList'], [], true, 'index,follow', 'daily', 0.8);
            $makePage("zodiac.{$sign}", 'zodiac', "zodiac-signs/{$sign}", "{$label} Zodiac Sign Traits", 'P2', 'seo.templates.page', null, null, ['sign' => $sign]);
        }
        $makePage('zodiac.hub', 'zodiac', 'zodiac-signs', 'Zodiac Signs', 'P2');

        $y2027 = $makePage('year.2027', 'year_hub', 'horoscope/yearly-horoscope-2027', 'Horoscope 2027', 'P1', 'seo.templates.horoscope', 'horoscope', null, ['period' => 'yearly', 'period_key' => '2027', 'category' => 'general']);
        $makePage('year.2027.love', 'year_hub', 'horoscope/yearly-horoscope-2027/love-horoscope-2027', 'Love Horoscope 2027', 'P1', 'seo.templates.horoscope', 'horoscope', $y2027->id, ['period' => 'yearly', 'period_key' => '2027', 'category' => 'love']);
        $makePage('year.2027.numerology', 'year_hub', 'numerology/numerology-2027', 'Numerology 2027', 'P1', 'seo.templates.page', null, $y2027->id);
        $makePage('year.2027.transit', 'year_hub', 'planetary-transit-2027', 'Planetary Transit 2027', 'P1', 'seo.templates.page', null, $y2027->id);
        $makePage('year.2027.tarot', 'year_hub', 'tarot/tarot-2027', 'Tarot 2027', 'P3', 'seo.templates.page', null, $y2027->id);
        $makePage('year.2027.chinese', 'year_hub', 'chinese-astrology/horoscope-2027', 'Chinese Horoscope 2027', 'P3', 'seo.templates.page', null, $y2027->id);

        // 8. Kundli & Matchmaking Silos
        $kundliHub = $makePage('kundli.hub', 'kundli', 'kundli', 'Free Janam Kundli Online', 'P1', 'seo.templates.kundli', 'kundli', null, ['mode' => 'kundli'], ['Organization', 'BreadcrumbList', 'WebApplication'], [
            'hi' => ['path' => 'hi/kundli', 'title' => 'मुफ्त जन्म कुंडली'],
            'mr' => ['path' => 'mr/kundli', 'title' => 'मोफत जन्म कुंडली'],
        ], true, 'index,follow', 'weekly', 0.9);
        $makePage('kundli.analysis', 'kundli', 'kundli/analysis', 'Kundli Analysis Service', 'P1', 'seo.templates.page', null, $kundliHub->id);
        $makePage('kundli.prashna', 'kundli', 'kundli/prashna-kundli', 'Prashna Kundli Online', 'P2', 'seo.templates.kundli', 'kundli', $kundliHub->id);
        $makePage('kundli.pdf', 'kundli', 'kundli/pdf-report', 'Kundli PDF Report', 'P3', 'seo.templates.page', null, $kundliHub->id);
        foreach (['first','second','third','fourth','fifth','sixth','seventh','eighth','ninth','tenth','eleventh','twelfth'] as $h) {
            $makePage("kundli.house.{$h}", 'kundli', "kundli/house/{$h}", ucfirst($h) . ' House in Kundli', 'P2', 'seo.templates.page', null, $kundliHub->id);
        }
        foreach (['manglik','kaal-sarp','shani','nadi','bhakoot','pitra'] as $d) {
            $makePage("kundli.dosha.{$d}", 'kundli', "kundli/dosha/{$d}", ucwords(str_replace('-', ' ', $d)) . ' Dosha', 'P2', 'seo.templates.page', null, $kundliHub->id);
        }

        $matchHub = $makePage('matchmaking.hub', 'matchmaking', 'kundli-matching', 'Kundli Matching for Marriage', 'P1', 'seo.templates.matchmaking', 'matchmaking', null, ['mode' => 'matching'], ['Organization', 'BreadcrumbList', 'WebApplication'], [
            'hi' => ['path' => 'hi/kundli-matching', 'title' => 'कुंडली मिलान'],
            'mr' => ['path' => 'mr/kundli-matching', 'title' => 'कुंडली गुणमेलन'],
        ], true, 'index,follow', 'weekly', 0.9);
        foreach (['varna','vashya','tara','yoni','graha-maitri','gana','bhakoot','nadi'] as $k) {
            $makePage("matchmaking.koota.{$k}", 'matchmaking', "kundli-matching/{$k}-koota", ucwords(str_replace('-', ' ', $k)) . ' Koota', 'P1', 'seo.templates.page', null, $matchHub->id);
        }
        $makePage('compatibility.hub', 'hub', 'compatibility', 'Compatibility Hub', 'P2');

        // 9. Numerology & 25+ Calculators (Zero-API + Engine-Backed)
        $numHub = $makePage('numerology.hub', 'hub', 'numerology', 'Numerology Calculator & Guides', 'P1', 'seo.templates.calculator', 'name-numerology', null, [], ['Organization', 'BreadcrumbList', 'WebApplication']);
        $calcs = [
            ['calc.name-numerology', 'numerology/name-numerology-calculator', 'Name Numerology Calculator', 'name-numerology', 'P1'],
            ['calc.chaldean', 'numerology/chaldean-calculator', 'Chaldean Numerology Calculator', 'chaldean-numerology', 'P1'],
            ['calc.mobile-number', 'numerology/mobile-number-calculator', 'Mobile Number Numerology Calculator', 'mobile-number', 'P1'],
            ['calc.vehicle-number', 'numerology/vehicle-number-calculator', 'Lucky Vehicle Number Calculator', 'vehicle-number', 'P1'],
            ['calc.lucky-name', 'numerology/lucky-name-calculator', 'Lucky Name Numerology Calculator', 'lucky-name', 'P1'],
            ['calc.business-name', 'numerology/business-name-calculator', 'Business Name Numerology Calculator', 'business-name', 'P2'],
            ['calc.baby-name', 'numerology/baby-name-calculator', 'Baby Name Numerology Calculator', 'baby-name', 'P2'],
            ['calc.life-path', 'numerology/life-path-number-calculator', 'Life Path Number Calculator', 'life-path', 'P2'],
            ['calc.mulank', 'numerology/mulank-calculator', 'Mulank Calculator', 'mulank', 'P2'],
            ['calc.destiny', 'numerology/destiny-number-calculator', 'Destiny Number Calculator', 'destiny-number', 'P2'],
            ['calc.lo-shu', 'numerology/lo-shu-grid-calculator', 'Lo Shu Grid Calculator', 'lo-shu-grid', 'P2'],
            ['calc.love', 'love-calculator', 'Love Calculator', 'love', 'P3'],
            ['calc.flames', 'flames-calculator', 'FLAMES Calculator', 'flames', 'P2'],
            ['calc.friendship', 'friendship-calculator', 'Friendship Calculator', 'friendship', 'P2'],
            ['calc.name-compat', 'name-compatibility-calculator', 'Name Compatibility Calculator', 'name-compatibility', 'P2'],
            ['calc.age', 'age-calculator', 'Age Calculator', 'age', 'P2'],
            ['calc.sun-sign', 'sun-sign-calculator', 'Sun Sign Calculator', 'sun-sign', 'P2'],
            ['calc.rashi', 'rashi-calculator', 'Rashi (Moon Sign) Calculator', 'rashi', 'P1'],
            ['calc.ascendant', 'ascendant-calculator', 'Ascendant (Lagna) Calculator', 'ascendant', 'P2'],
            ['calc.nakshatra', 'nakshatra-calculator', 'Nakshatra Birth Star Calculator', 'nakshatra', 'P2'],
            ['calc.dasha', 'dasha-calculator', 'Vimshottari Dasha Calculator', 'dasha', 'P2'],
            ['calc.mangal-dosh', 'mangal-dosh-calculator', 'Mangal Dosh Calculator', 'mangal-dosh', 'P1'],
            ['calc.sade-sati', 'sade-sati-calculator', 'Shani Sade Sati Calculator', 'sade-sati', 'P2'],
            ['calc.kaal-sarp', 'kaal-sarp-dosh-calculator', 'Kaal Sarp Dosh Calculator', 'kaal-sarp', 'P2'],
            ['calc.navamsa', 'navamsa-chart-calculator', 'Navamsa D9 Chart Calculator', 'navamsa', 'P2'],
            ['calc.transits', 'planetary-transits', 'Planetary Transit Tool', 'transits', 'P2'],
            ['calc.atmakaraka', 'atmakaraka-darakaraka-calculator', 'Atmakaraka & Darakaraka Calculator', 'atmakaraka', 'P2'],
            ['calc.ishta-devata', 'ishta-devata-calculator', 'Ishta Devata Calculator', 'ishta-devata', 'P2'],
            ['calc.moon-phase', 'moon-phase-calculator', 'Moon Phase Calculator', 'moon-phase', 'P2'],
            ['calc.birth-chart', 'birth-natal-chart-calculator', 'Birth / Natal Chart Calculator', 'birth-chart', 'P2'],
        ];
        foreach ($calcs as [$key, $path, $title, $handler, $prio]) {
            $makePage($key, 'calculator', $path, $title, $prio, 'seo.templates.calculator', $handler, $numHub->id, ['handler' => $handler], ['Organization', 'BreadcrumbList', 'WebApplication']);
        }
        foreach (range(1, 9) as $n) {
            $makePage("numerology.number.{$n}", 'resource', "numerology/number-{$n}", "Numerology Number {$n}", 'P2', 'seo.templates.page', null, $numHub->id);
        }
        $makePage('numerology.alphabet-chart', 'resource', 'numerology/alphabet-chart', 'Numerology Alphabet Chart', 'P2', 'seo.templates.page', null, $numHub->id);
        $makePage('numerology.systems', 'resource', 'numerology/systems', 'Cheiro, Sepharial & Vedic Numerology', 'P2', 'seo.templates.page', null, $numHub->id);
        $makePage('numerology.chart', 'resource', 'numerology/chart', 'Numerology Chart', 'P2', 'seo.templates.page', null, $numHub->id);
        $makePage('numerology.master-numbers', 'resource', 'numerology/master-compound-numbers', 'Master & Compound Numbers (11, 13, 24)', 'P2', 'seo.templates.page', null, $numHub->id);

        // 10. 27 Nakshatras
        $nakHub = $makePage('nakshatra.hub', 'nakshatra', 'nakshatras', '27 Nakshatras Guide', 'P2');
        $nakshatras = ['ashwini','bharani','krittika','rohini','mrigashira','ardra','punarvasu','pushya','ashlesha','magha','purva-phalguni','uttara-phalguni','hasta','chitra','swati','vishakha','anuradha','jyeshta','mula','purva-ashadha','uttara-ashadha','shravana','dhanishta','shatabhisha','purva-bhadrapada','uttara-bhadrapada','revati'];
        foreach ($nakshatras as $nk) {
            $makePage("nakshatra.{$nk}", 'nakshatra', "nakshatras/{$nk}", ucwords(str_replace('-', ' ', $nk)) . ' Nakshatra', 'P2', 'seo.templates.page', null, $nakHub->id);
        }
        $makePage('nakshatra.baby-names', 'tool', 'baby-name-by-nakshatra', 'Baby Name by Nakshatra', 'P2', 'seo.templates.page', null, $nakHub->id);

        // 11. Muhurat, Festivals, Blog, Resources & Legal
        $muhHub = $makePage('muhurat.hub', 'hub', 'shubh-muhurat', 'Shubh Muhurat 2027', 'P2');
        $makePage('muhurat.marriage', 'resource', 'shubh-muhurat/marriage', 'Marriage Muhurat 2027', 'P2', 'seo.templates.page', null, $muhHub->id);
        $makePage('muhurat.griha-pravesh', 'resource', 'shubh-muhurat/griha-pravesh', 'Griha Pravesh Muhurat 2027', 'P2', 'seo.templates.page', null, $muhHub->id);
        $makePage('festival.calendar', 'resource', 'hindu-festival-calendar-2027', 'Hindu Festival Calendar 2027', 'P1');
        $makePage('festival.ekadashi', 'resource', 'ekadashi-dates-2027', 'Ekadashi Dates 2027', 'P2');
        $makePage('blog.hub', 'blog_hub', 'blog', 'Astrology Blog', 'P1', 'seo.templates.blog', null, null, [], ['Organization', 'BreadcrumbList']);
        $makePage('resource.tarot', 'resource', 'tarot', 'Tarot Reading', 'P3');
        $makePage('resource.yoga', 'resource', 'astrology-yoga', 'Astrology Yoga', 'P3');
        $makePage('resource.mantras', 'resource', 'mantras', 'Vedic Mantras', 'P3');
        $makePage('resource.mole', 'resource', 'mole-astrology', 'Mole Astrology', 'P3');
        $makePage('resource.vastu', 'resource', 'vastu-shastra', 'Vastu Shastra', 'P3');
        $makePage('legal.refund', 'static', 'refund-and-cancellation-policy', 'Refund & Cancellation Policy', 'P1');
        $makePage('legal.disclaimer', 'static', 'disclaimer', 'Disclaimer', 'P1');

        // 12. Seed Header & Footer Dynamic Navigation Menus
        $this->seedNavigation($pages);
    }

    protected function seedPanchangContent(array $pages, int $enId): void
    {
        $content = [
            'panchang.today' => [
                'subtitle' => 'Daily Vedic almanac with Tithi, Nakshatra, Yoga, Karana, Rahu Kaal, Choghadiya, and Shubh Muhurat calculated for your city.',
                'body_html' => <<<'HTML'
<h2>Understanding Today's Panchang</h2>
<p><em>Panchang</em> literally means "five limbs" in Sanskrit: <strong>Tithi</strong> (lunar day), <strong>Vaar</strong> (weekday), <strong>Nakshatra</strong> (lunar mansion), <strong>Yoga</strong> (Sun–Moon combination), and <strong>Karana</strong> (half of a Tithi). Every Vedic day begins at local sunrise, so timings vary smoothly across cities.</p>
<h3>How to Use Panchang Daily</h3>
<ul>
  <li><strong>Check Shubh Muhurat:</strong> Prioritize <em>Abhijit Muhurat</em>, <em>Brahma Muhurat</em>, and auspicious <em>Choghadiya</em> or <em>Do Ghati</em> slots for new beginnings.</li>
  <li><strong>Avoid Ashubha Windows:</strong> Defer major launches, contracts, or journeys during <em>Rahu Kaal</em>, <em>Yamaganda</em>, and <em>Gulika Kaal</em>.</li>
  <li><strong>Match with Tithi &amp; Nakshatra:</strong> Use <em>Tarabalam</em> and <em>Chandrabalam</em> to align important decisions with your birth star and Moon sign.</li>
</ul>
HTML,
                'faqs_json' => [
                    ['q' => 'What are the five limbs of Today Panchang?', 'a' => 'Panchang comprises Tithi (lunar day), Vaar (weekday), Nakshatra (lunar star), Yoga (Sun–Moon combination), and Karana (half-Tithi).'],
                    ['q' => 'Why do Panchang timings differ by city?', 'a' => 'Every Vedic day starts at local sunrise. Because sunrise, sunset, moonrise, and moonset depend on latitude and longitude, all timings are computed for your selected city.'],
                    ['q' => 'What is the Vedic Clock (Ghati, Pala, Vipala)?', 'a' => 'A full Vedic day from sunrise to next sunrise is divided into 60 Ghati (1 Ghati = 24 minutes), each Ghati into 60 Pala (24 seconds), and each Pala into 60 Vipala (0.4 seconds).'],
                    ['q' => 'What is Abhijit Muhurat?', 'a' => 'Abhijit Muhurat is the 8th of 15 daylight muhurtas centered around solar noon (~44–48 minutes), considered one of the most auspicious daily windows for important tasks.'],
                ],
            ],
            'panchang.tomorrow' => [
                'subtitle' => 'Plan ahead with tomorrow’s Tithi, Nakshatra, Rahu Kaal, Choghadiya, and auspicious Shubh Muhurat for your location.',
                'body_html' => <<<'HTML'
<h2>Planning with Tomorrow's Panchang</h2>
<p>Checking tomorrow's Panchang in advance helps you schedule meetings, travel, pujas, and purchases during favourable windows while steering clear of Rahu Kaal and Yamaganda.</p>
<h3>What to Review Before Tomorrow</h3>
<ul>
  <li><strong>Sunrise &amp; Sunset:</strong> All Vedic timings—including Hora, Choghadiya, and Rahu Kaal—are anchored to tomorrow's local sunrise.</li>
  <li><strong>Tithi &amp; Nakshatra Transitions:</strong> Note exact end times if a Tithi or Nakshatra changes mid-day so fasts and ceremonies stay properly aligned.</li>
  <li><strong>Best Window:</strong> Reserve important starts for <em>Abhijit Muhurat</em> or <em>Amrit / Shubh / Labh</em> Choghadiya.</li>
</ul>
HTML,
                'faqs_json' => [
                    ['q' => 'How is Tomorrow Panchang calculated?', 'a' => 'It uses the same local astronomical ephemeris (Lahiri Ayanamsha) anchored to tomorrow’s exact sunrise and sunset for your selected city.'],
                    ['q' => 'When does tomorrow’s Vedic day actually begin?', 'a' => 'In the Hindu calendar, a new weekday (Vaar) starts at local sunrise rather than midnight.'],
                ],
            ],
            'panchang.rahu-kaal' => [
                'subtitle' => 'Exact daily Rahu Kaal, Abhijit Muhurat, Yamaganda, and Gulika Kaal timings computed from your city’s sunrise and sunset.',
                'body_html' => <<<'HTML'
<h2>How to Calculate Rahu Kal Today in My Location?</h2>
<p>Rahu Kaal is calculated locally from your city’s sunrise and sunset. Because daylight length shifts by latitude and season, the exact start and end times change slightly every day.</p>
<ol>
  <li><strong>Find local sunrise and sunset</strong> for your city and date.</li>
  <li><strong>Calculate total daylight duration</strong> (Sunset minus Sunrise).</li>
  <li><strong>Divide daylight into 8 equal parts</strong> (each part is ~90 minutes on an equinox).</li>
  <li><strong>Pick the weekday’s assigned part</strong> from the Sunday–Saturday list below.</li>
</ol>
<h3>Rahu Kaal Part by Weekday</h3>
<ul>
  <li><strong>Sunday:</strong> 8th part (4:30 PM – 6:00 PM)</li>
  <li><strong>Monday:</strong> 2nd part (7:30 AM – 9:00 AM)</li>
  <li><strong>Tuesday:</strong> 7th part (3:00 PM – 4:30 PM)</li>
  <li><strong>Wednesday:</strong> 5th part (12:00 PM – 1:30 PM)</li>
  <li><strong>Thursday:</strong> 6th part (1:30 PM – 3:00 PM)</li>
  <li><strong>Friday:</strong> 4th part (10:30 AM – 12:00 PM)</li>
  <li><strong>Saturday:</strong> 3rd part (9:00 AM – 10:30 AM)</li>
</ul>
<p><strong>Worked Example (Saturday):</strong> With Sunrise at 6:00 AM and Sunset at 6:00 PM (720 minutes ÷ 8 = 90 minutes per part), Saturday’s Rahu Kaal is the 3rd part: <strong>9:00 AM to 10:30 AM</strong>.</p>
HTML,
                'faqs_json' => [
                    ['q' => 'What is Rahu Kaal and why is it avoided?', 'a' => 'Rahu Kaal is an approximately 90-minute daily window ruled by Rahu. Starting new ventures, weddings, agreements, or important journeys during Rahu Kaal is traditionally avoided to prevent obstacles or delays.'],
                    ['q' => 'Does Rahu Kaal change for every city?', 'a' => 'Yes. Rahu Kaal is one-eighth of the daylight duration between local sunrise and sunset, so it shifts slightly for every city and season.'],
                    ['q' => 'What can I do during Rahu Kaal?', 'a' => 'Routine work, completing ongoing tasks, prayers, meditation, and chanting are completely fine during Rahu Kaal.'],
                ],
            ],
            'panchang.choghadiya' => [
                'subtitle' => 'Live Day & Night Choghadiya timings showing auspicious Amrit, Shubh, Labh, neutral Char, and inauspicious slots for your city.',
                'body_html' => <<<'HTML'
<h2>How to Calculate Choghadiya?</h2>
<p>Choghadiya divides both daytime (sunrise to sunset) and nighttime (sunset to next sunrise) into <strong>8 equal time slots</strong>, each roughly 90 minutes (4 Ghati) long.</p>
<ol>
  <li>Note the exact local <strong>sunrise</strong> and <strong>sunset</strong> times.</li>
  <li>Subtract sunrise from sunset to get total <strong>daylight duration</strong>.</li>
  <li>Divide the daylight duration by <strong>8</strong> to find the length of one Day Choghadiya.</li>
  <li>Start from the <strong>weekday’s opening Choghadiya</strong> at sunrise and cycle in standard order.</li>
  <li>Repeat the same process from sunset to next sunrise for the 8 <strong>Night Choghadiya</strong> slots.</li>
</ol>
<p><strong>Monday Worked Example:</strong> With Sunrise at 6:00 AM and Sunset at 6:00 PM (12 hrs ÷ 8 = 90 min/slot), Monday begins with <strong>Amrit</strong> (6:00–7:30 AM), followed by <strong>Kaal</strong> (7:30–9:00 AM), <strong>Shubh</strong> (9:00–10:30 AM), <strong>Rog</strong> (10:30 AM–12:00 PM), and so on.</p>
<h3>What Are Different Types of Choghadiya?</h3>
<ul>
  <li><strong>Amrit (Best · Moon):</strong> Most auspicious for vital work, ceremonies, and new ventures.</li>
  <li><strong>Shubh (Good · Jupiter):</strong> Favourable for marriages, education, religious rites, and auspicious beginnings.</li>
  <li><strong>Labh (Gain · Mercury):</strong> Ideal for business, trade, investments, and learning.</li>
  <li><strong>Char (Neutral · Venus):</strong> Supportive for travel, relocation, and movement-related tasks.</li>
  <li><strong>Udveg (Evil · Sun):</strong> Generally avoided for peaceful starts; routine or government work is okay.</li>
  <li><strong>Kaal (Loss · Saturn):</strong> Avoid wealth-building ventures or major purchases.</li>
  <li><strong>Rog (Bad · Mars):</strong> Unfavourable for health procedures or new agreements; avoid if possible.</li>
</ul>
HTML,
                'faqs_json' => [
                    ['q' => 'Which Choghadiya is best for new beginnings?', 'a' => 'Amrit (Best), Shubh (Good), and Labh (Gain) are the most auspicious Choghadiyas for starting businesses, purchases, and ceremonies. Char is favorable for travel.'],
                    ['q' => 'How many Choghadiya slots are in a day?', 'a' => 'There are 8 Day Choghadiya slots (sunrise to sunset) and 8 Night Choghadiya slots (sunset to next sunrise), each roughly 90 minutes long.'],
                ],
            ],
            'panchang.tithi' => [
                'subtitle' => 'Today’s lunar day (Tithi), Paksha phase, Moon illumination, exact end time, and full 30-tithi lunar month chart.',
                'body_html' => <<<'HTML'
<h2>What Is Hindu Tithi Today and Why Is It Important?</h2>
<p>A <strong>Tithi</strong> is a lunar day in the traditional Vedic calendar. Astronomically, one Tithi completes each time the angular distance between the Moon and the Sun increases by <strong>12°</strong>. Because the Moon moves at varying speeds along its elliptical orbit, a Tithi can last between roughly 19 and 26 hours.</p>
<h3>Hindu Calendar</h3>
<p>Hindu festivals, fasting days (<em>vrats</em>), and sacred observances follow the Tithi. For example, <strong>Ekadashi</strong> (11th Tithi), <strong>Purnima</strong> (full moon), and <strong>Amavasya</strong> (new moon) are determined directly by the Tithi prevailing at sunrise or the specified festival window.</p>
<h3>Determining Muhurat</h3>
<p>In electional astrology (<em>Muhurta</em>), Tithi is combined with Vaar, Nakshatra, Yoga, and Karana to pick auspicious windows for weddings, griha pravesh, business launches, and travel.</p>
<h3>Shukla Paksha vs Krishna Paksha</h3>
<p>Every lunar month has <strong>30 Tithis</strong> split into two 15-day fortnights. <strong>Shukla Paksha</strong> (waxing, bright half) runs from Pratipada after Amavasya to Purnima and symbolises growth and vitality. <strong>Krishna Paksha</strong> (waning, dark half) runs from Pratipada after Purnima to Amavasya and supports introspection, completion, and ancestral remembrance.</p>
HTML,
                'faqs_json' => [
                    ['q' => 'What is a Tithi in the Hindu calendar?', 'a' => 'A Tithi is a lunar day measured by every 12° of angular separation between the Moon and the Sun. There are 15 Tithis in Shukla Paksha (waxing) and 15 in Krishna Paksha (waning).'],
                    ['q' => 'What is the difference between Shukla Paksha and Krishna Paksha?', 'a' => 'Shukla Paksha is the bright waxing fortnight from after Amavasya to Purnima, traditionally favored for growth and auspicious starts. Krishna Paksha is the waning fortnight from after Purnima to Amavasya.'],
                ],
            ],
            'panchang.vaar' => [
                'subtitle' => 'Interactive guide to today’s Vedic weekday (Vaar), ruling planet, presiding deity, and what to do or avoid on each day.',
                'body_html' => <<<'HTML'
<h2>Today Vaar in Hindu Calendar</h2>
<p><strong>Vaar</strong> refers to the Vedic weekday running from one local sunrise to the next. Unlike midnight-to-midnight civil days, early morning hours before sunrise still belong to the previous Vaar in traditional Panchang calculations.</p>
<h3>What Is Vaar in Panchang?</h3>
<p>Vaar is one of the five limbs (<em>Panchanga</em>) alongside Tithi, Nakshatra, Yoga, and Karana. Each weekday carries the energy of its ruling planet (<em>Navagraha</em>) and sets the first planetary hour (<strong>Hora</strong>) and opening <strong>Choghadiya</strong> at sunrise.</p>
<h3>A Complete Guide to All 7 Vaars of the Week</h3>
<ul>
  <li><strong>Somwar (Monday · Moon):</strong> Dedicated to Lord Shiva; favourable for peace, family, travel, and creative work.</li>
  <li><strong>Mangalwar (Tuesday · Mars):</strong> Dedicated to Lord Hanuman; ideal for courage, discipline, and resolving pending tasks.</li>
  <li><strong>Budhwar (Wednesday · Mercury):</strong> Dedicated to Lord Ganesha; supports business, accounts, learning, and communication.</li>
  <li><strong>Guruwar (Thursday · Jupiter):</strong> Dedicated to Lord Vishnu / Brihaspati; highly auspicious for education, wisdom, and finance.</li>
  <li><strong>Shukrawar (Friday · Venus):</strong> Dedicated to Goddess Lakshmi; suited for arts, relationships, comfort, and celebrations.</li>
  <li><strong>Shanivar (Saturday · Saturn):</strong> Dedicated to Lord Shani; good for patience, charity, service, and clearing overdue work.</li>
  <li><strong>Raviwar (Sunday · Sun):</strong> Dedicated to Surya Dev; great for leadership, vitality, honour, and spiritual clarity.</li>
</ul>
HTML,
                'faqs_json' => [
                    ['q' => 'What is Vaar in Panchang?', 'a' => 'Vaar is the Vedic weekday running from one local sunrise to the next. Each of the 7 Vaars is ruled by one of the seven classical planets (Sun through Saturn).'],
                    ['q' => 'How does the Vedic weekday differ from midnight-to-midnight?', 'a' => 'In the Hindu calendar, a new Vaar begins at local sunrise rather than 12:00 AM midnight. So early morning hours before sunrise still belong to the previous Vaar.'],
                ],
            ],
            'panchang.hora' => [
                'subtitle' => 'Daily Day & Night Hora (planetary hours) in Chaldean order starting from the weekday lord at local sunrise.',
                'body_html' => <<<'HTML'
<h2>Understanding Planetary Hora</h2>
<p><strong>Hora</strong> divides the daytime (sunrise to sunset) and nighttime (sunset to next sunrise) into <strong>12 equal planetary hours</strong> each. The first Hora of the day is always ruled by the weekday lord (e.g. Sun on Sunday, Moon on Monday), followed sequentially in Chaldean order: Sun → Venus → Mercury → Moon → Saturn → Jupiter → Mars.</p>
<h3>Best Hora for Common Activities</h3>
<ul>
  <li><strong>Jupiter Hora:</strong> Finance, education, marriage talks, and auspicious launches.</li>
  <li><strong>Mercury Hora:</strong> Business, contracts, communication, and accounts.</li>
  <li><strong>Venus Hora:</strong> Arts, purchases, celebrations, and relationships.</li>
  <li><strong>Sun Hora:</strong> Leadership, government work, and authority matters.</li>
  <li><strong>Moon Hora:</strong> Travel, food, nurturing, and creative inspiration.</li>
  <li><strong>Mars Hora:</strong> Property, competition, courage, and technical tasks.</li>
  <li><strong>Saturn Hora:</strong> Long-term planning, maintenance, discipline, and service.</li>
</ul>
HTML,
                'faqs_json' => [
                    ['q' => 'What is Hora in Vedic astrology?', 'a' => 'Hora divides daytime and nighttime into 12 planetary hours each, ruled sequentially in Chaldean order starting from the weekday lord at sunrise.'],
                    ['q' => 'Which Hora is best for finance or business?', 'a' => 'Jupiter Hora supports finance, education, and auspicious starts, while Mercury Hora favors business, contracts, and communication.'],
                ],
            ],
            'panchang.karana' => [
                'subtitle' => 'Half a lunar day, the most precise limb of the Panchang, and a window into personality and timing.',
                'body_html' => <<<'HTML'
<h2>What Is Karana in Panchang?</h2>
<p>A <strong>Karana</strong> is exactly half of a Tithi, completing every <strong>6°</strong> of angular separation between the Moon and the Sun. Because each Tithi spans 12°, every lunar day contains two Karanas—making Karana the sharpest, shortest limb of the five-part Vedic Panchang.</p>
<p>Across a full lunar month of 30 Tithis there are <strong>60 Karanas</strong> drawn from <strong>11 types</strong>: <strong>7 movable (<em>Chara</em>) Karanas</strong> that repeat eight times each cycle, and <strong>4 fixed (<em>Sthira</em>) Karanas</strong> that occur only once near Amavasya.</p>

<h3>The 7 Movable (Chara) Karanas</h3>
<ul>
    <li><strong>Bava (Lion):</strong> Bold, courageous, spiritual, and resourceful. Favourable for steady new ventures and sacred duties.</li>
    <li><strong>Balava (Tiger):</strong> Energetic, righteous, and action-oriented. Supportive for religious work, learning, and physical pursuits.</li>
    <li><strong>Kaulava (Boar):</strong> Friendly, expressive, and socially gifted. Good for teamwork, partnerships, and relationship building.</li>
    <li><strong>Taitila (Donkey):</strong> Patient, authoritative, and respected. Helpful for administrative tasks, home, and long-term responsibilities.</li>
    <li><strong>Gara (Elephant):</strong> Powerful, persistent, and practical. Favourable for agriculture, construction, and resource-building work.</li>
    <li><strong>Vanija (Bull):</strong> Sharp, business-minded, and decisive. Ideal for trade, contracts, commerce, and financial planning.</li>
    <li><strong>Vishti / Bhadra (Bird):</strong> Intense and cautious. Traditionally <strong>avoided</strong> for weddings, griha pravesh, business launches, and auspicious travel.</li>
</ul>

<h3>The 4 Fixed (Sthira) Karanas</h3>
<ul>
    <li><strong>Shakuni (Bird):</strong> Intuitive, strategic, and insightful. Best used for research, healing, and spiritual remedies rather than major launches.</li>
    <li><strong>Chatushpada (Cattle):</strong> Grounded, caring, and duty-bound. Suited for charity, ancestral rites (<em>Shraddha</em>), and community service.</li>
    <li><strong>Naga (Snake):</strong> Transformative, focused, and disciplined. Supports meditation, inner study, and resolving hidden obstacles.</li>
    <li><strong>Kimstughna (Breeze):</strong> Optimistic and fresh-start energy. Occurs right after Amavasya and supports auspicious beginnings and charity.</li>
</ul>

<h3>Why Check Karana Before Important Work?</h3>
<p>While Tithi sets the overall tone of the lunar day, Karana refines the timing down to roughly 6 hours. Pairing a supportive Karana (<em>Bava, Balava, Kaulava, Taitila, Gara, Vanija</em>) with a favourable Nakshatra and Muhurat helps align effort with smoother outcomes.</p>
HTML,
                'faqs_json' => [
                    ['q' => 'How many Karanas are there in a Tithi?', 'a' => 'There are 2 Karanas in every Tithi, each spanning 6° of angular separation between the Moon and the Sun.'],
                    ['q' => 'What is the difference between Movable (Chara) and Fixed (Sthira) Karanas?', 'a' => 'The 7 movable Karanas (Bava, Balava, Kaulava, Taitila, Gara, Vanija, Vishti) repeat 8 times across a lunar month, while the 4 fixed Karanas (Shakuni, Chatushpada, Naga, Kimstughna) appear once per month around Amavasya.'],
                    ['q' => 'Which Karana should be avoided for new beginnings?', 'a' => 'Vishti Karana (also called Bhadra) is traditionally avoided for weddings, griha pravesh, signing major contracts, or launching new ventures.'],
                    ['q' => 'Can birth Karana indicate personality traits?', 'a' => 'Yes. In traditional Vedic astrology, the Karana active at birth is studied alongside Lagna, Moon sign, and Nakshatra to reflect temperament, work style, and natural strengths.'],
                ],
            ],
            'panchang.yoga' => [
                'subtitle' => 'Today’s Vedic Yoga calculated from the combined sidereal longitudes of the Sun and Moon with exact end time.',
                'body_html' => <<<'HTML'
<h2>Understanding Yoga in Today's Panchang</h2>
<p><strong>Yoga</strong> is the fourth limb of Panchang, computed by adding the sidereal longitudes of the Sun and Moon and dividing by <strong>13°20′</strong> (360° ÷ 27). Each of the 27 Yogas carries a distinct quality—many like <em>Priti, Ayushman, Saubhagya, Shobhana, Sukarma, Vriddhi, Siddhi, and Shubha</em> are favourable for constructive work, while Yogas such as <em>Vyatipata, Vaidhriti, Ganda, and Atiganda</em> are used with caution for major launches.</p>
HTML,
                'faqs_json' => [
                    ['q' => 'How many Yogas are in Vedic Panchang?', 'a' => 'There are 27 Nithya Yogas based on the combined sidereal longitudes of the Sun and the Moon.'],
                    ['q' => 'Does Panchang Yoga mean physical yoga?', 'a' => 'No. In Panchang, Yoga means an astronomical “union” or angular sum between the Sun and the Moon that colours the energy of the day.'],
                ],
            ],
            'panchang.gowri-panchangam' => [
                'subtitle' => 'Traditional South Indian Gowri Panchangam (Day & Night) timings showing Amirtham, Labam, Dhanam, Sugam, and inauspicious slots.',
                'body_html' => <<<'HTML'
<h2>What Is Gowri Panchangam?</h2>
<p><strong>Gowri Panchangam</strong> is the widely followed South Indian daily muhurta system that divides both daytime and nighttime into <strong>8 equal periods</strong>. Favourable slots include <strong>Amirtham, Labam, Dhanam, and Sugam</strong>; <strong>Uthi</strong> is neutral; and <strong>Rogam, Soram, and Visham</strong> are traditionally avoided for auspicious starts.</p>
HTML,
                'faqs_json' => [
                    ['q' => 'Which Gowri Panchangam timings are auspicious?', 'a' => 'Amirtham, Labam, Dhanam, and Sugam are considered auspicious in Gowri Panchangam for new ventures, travel, and ceremonies.'],
                    ['q' => 'How many Gowri slots are in a day?', 'a' => 'There are 8 Day Gowri slots from sunrise to sunset and 8 Night Gowri slots from sunset to next sunrise.'],
                ],
            ],
        ];

        foreach ($content as $pageKey => $data) {
            $page = $pages[$pageKey] ?? null;
            if (!$page) {
                continue;
            }
            SeoPageTranslation::updateOrCreate(
                ['seo_page_id' => $page->id, 'language_id' => $enId],
                [
                    'subtitle' => $data['subtitle'],
                    'body_html' => $data['body_html'],
                    'faqs_json' => $data['faqs_json'],
                ]
            );
        }
    }

    protected function seedNavigation(array $pages): void
    {
        $header = SeoNavigationMenu::firstOrCreate(
            ['code' => 'header_main'],
            ['location' => 'header', 'name' => 'Header Navigation', 'label_json' => ['en' => 'Main Menu'], 'sort_order' => 1, 'is_active' => true]
        );

        $addItem = function (SeoNavigationMenu $menu, string $label, ?SeoPage $page = null, ?int $parentId = null, int $order = 1, ?string $external = null, ?string $badge = null): SeoNavigationItem {
            return SeoNavigationItem::firstOrCreate(
                ['menu_id' => $menu->id, 'parent_id' => $parentId, 'seo_page_id' => $page?->id, 'sort_order' => $order],
                [
                    'external_url' => $external,
                    'label_json' => ['en' => $label],
                    'badge_text' => $badge,
                    'open_in_new_tab' => (bool) $external,
                    'is_active' => true,
                ]
            );
        };

        $gConsult = $addItem($header, 'Consultations', null, null, 1);
        $addItem($header, 'Chat with Astrologer', $pages['consult.chat'] ?? null, $gConsult->id, 1);
        $addItem($header, 'Talk to Astrologer', $pages['consult.talk'] ?? null, $gConsult->id, 2);
        $addItem($header, 'Free Astrology Chat', $pages['consult.free-chat'] ?? null, $gConsult->id, 3, null, 'FREE');

        $gHoro = $addItem($header, 'Horoscope', null, null, 2);
        foreach (['horoscope.daily' => 'Daily Horoscope', 'horoscope.tomorrow-horoscope' => 'Tomorrow Horoscope', 'horoscope.yesterday-horoscope' => 'Yesterday Horoscope', 'horoscope.weekly-horoscope' => 'Weekly Horoscope', 'horoscope.monthly-horoscope' => 'Monthly Horoscope', 'horoscope.yearly-horoscope' => 'Yearly Horoscope'] as $i => $lbl) {
            if (isset($pages[$i])) {
                $addItem($header, $lbl, $pages[$i], $gHoro->id, array_search($i, array_keys(['horoscope.daily' => 1, 'horoscope.tomorrow-horoscope' => 2, 'horoscope.yesterday-horoscope' => 3, 'horoscope.weekly-horoscope' => 4, 'horoscope.monthly-horoscope' => 5, 'horoscope.yearly-horoscope' => 6]), true) + 1);
            }
        }

        $g2027 = $addItem($header, 'Year 2027', null, null, 3, null, 'NEW');
        foreach (['year.2027' => 'Horoscope 2027', 'year.2027.numerology' => 'Numerology 2027', 'year.2027.love' => 'Love Horoscope 2027', 'year.2027.transit' => 'Planetary Transit 2027', 'muhurat.hub' => 'Shubh Muhurat 2027'] as $idx => $lbl) {
            $pos = array_search($idx, ['year.2027', 'year.2027.numerology', 'year.2027.love', 'year.2027.transit', 'muhurat.hub'], true) + 1;
            $addItem($header, $lbl, $pages[$idx] ?? null, $g2027->id, $pos);
        }

        $gFree = $addItem($header, 'Free Services', null, null, 4);
        $addItem($header, 'Free Kundli', $pages['kundli.hub'] ?? null, $gFree->id, 1);
        $addItem($header, 'Kundli Matching', $pages['matchmaking.hub'] ?? null, $gFree->id, 2);
        $addItem($header, 'Compatibility', $pages['compatibility.hub'] ?? null, $gFree->id, 3);
        $addItem($header, 'Tarot', $pages['resource.tarot'] ?? null, $gFree->id, 4);

        $gCalc = $addItem($header, 'Calculators', null, null, 5);
        $calcKeys = array_filter(array_keys($pages), fn ($k) => str_starts_with($k, 'calc.'));
        $cOrder = 1;
        foreach ($calcKeys as $ck) {
            $t = $pages[$ck]->translations()->first();
            $addItem($header, $t?->title ?? $ck, $pages[$ck], $gCalc->id, $cOrder++);
        }

        $gPan = $addItem($header, 'Panchang', null, null, 6);
        foreach (['panchang.today' => 'Today Panchang', 'panchang.tomorrow' => 'Tomorrow Panchang', 'panchang.rahu-kaal' => 'Rahu Kaal', 'panchang.choghadiya' => 'Choghadiya', 'panchang.tithi' => 'Tithi', 'panchang.vaar' => 'Vaar', 'panchang.hora' => 'Hora', 'panchang.karana' => 'Karana', 'panchang.yoga' => 'Yoga', 'muhurat.hub' => 'Shubh Muhurat'] as $k => $lbl) {
            $pos = array_search($k, ['panchang.today', 'panchang.tomorrow', 'panchang.rahu-kaal', 'panchang.choghadiya', 'panchang.tithi', 'panchang.vaar', 'panchang.hora', 'panchang.karana', 'panchang.yoga', 'muhurat.hub'], true) + 1;
            $addItem($header, $lbl, $pages[$k] ?? null, $gPan->id, $pos);
        }

        $addItem($header, 'Blog', $pages['blog.hub'] ?? null, null, 7);

        // Footer Groups
        $footerGroups = [
            'footer_horoscope' => ['Horoscope', ['horoscope.daily' => 'Daily Horoscope', 'horoscope.weekly-horoscope' => 'Weekly Horoscope', 'horoscope.monthly-horoscope' => 'Monthly Horoscope', 'horoscope.yearly-horoscope' => 'Yearly Horoscope', 'horoscope.daily-love-horoscope' => 'Love Horoscope', 'horoscope.daily-finance-horoscope' => 'Finance Horoscope', 'year.2027' => 'Horoscope 2027']],
            'footer_services' => ['Free Services', ['kundli.hub' => 'Free Kundli', 'matchmaking.hub' => 'Kundli Matching', 'calc.love' => 'Love Calculator', 'calc.flames' => 'Flames Calculator', 'calc.rashi' => 'Moon Sign Calculator', 'calc.sun-sign' => 'Sun Sign Calculator']],
            'footer_resources' => ['Astrology Resources', ['numerology.hub' => 'Numerology', 'nakshatra.hub' => 'Nakshatras', 'zodiac.hub' => 'Zodiac Signs', 'festival.calendar' => 'Festivals 2027', 'muhurat.hub' => 'Shubh Muhurat', 'resource.yoga' => 'Astrology Yoga', 'resource.mantras' => 'Mantras', 'resource.vastu' => 'Vastu Shastra', 'blog.hub' => 'Blog']],
            'footer_panchang' => ['Panchang', ['panchang.today' => 'Today Panchang', 'panchang.tomorrow' => 'Tomorrow Panchang', 'panchang.rahu-kaal' => 'Rahu Kaal', 'panchang.choghadiya' => 'Choghadiya', 'panchang.tithi' => 'Tithi', 'panchang.vaar' => 'Vaar', 'panchang.hora' => 'Hora', 'panchang.karana' => 'Karana', 'panchang.yoga' => 'Yoga']],
            'footer_corporate' => ['Corporate & Trust', ['consult.pricing' => 'Pricing Policy', 'legal.refund' => 'Refund & Cancellation', 'legal.disclaimer' => 'Disclaimer', 'consult.reviews' => 'Reviews', 'consult.verify' => 'Verification Process', 'consult.signup' => 'Astrologer Registration']],
        ];
        $fSort = 1;
        foreach ($footerGroups as $code => [$heading, $links]) {
            $fm = SeoNavigationMenu::firstOrCreate(
                ['code' => $code],
                ['location' => 'footer', 'name' => $heading, 'label_json' => ['en' => $heading], 'sort_order' => $fSort++, 'is_active' => true]
            );
            $iSort = 1;
            foreach ($links as $pk => $lbl) {
                if (isset($pages[$pk])) {
                    $addItem($fm, $lbl, $pages[$pk], null, $iSort++);
                }
            }
        }
    }
}
