<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\SeoNavigationItem;
use App\Models\SeoNavigationMenu;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class Year2027MissingPagesSeeder extends Seeder
{
    public function run(): void
    {
        $lang = Language::whereRaw('LOWER(code) = ?', ['en'])->first();
        if (!$lang) {
            return;
        }

        $pages = [
            [
                'slug' => 'chinese-horoscope-2027',
                'full_path' => 'chinese-horoscope-2027',
                'title' => 'Chinese Horoscope 2027',
                'h1' => 'Chinese Horoscope 2027',
                'subtitle' => 'Year of the Fire Goat (Ding Wei) — predictions for all 12 Chinese zodiac signs across love, career, wealth, and health.',
                'body_html' => <<<'HTML'
<section class="space-y-5">
    <div>
        <h2>2027: Year of the Fire Goat (Ding Wei)</h2>
        <p>According to Chinese astrology, <strong>2027</strong> is the <strong>Year of the Fire Goat (Yin Fire Goat / Ding Wei)</strong>. This gentle yet creative energy encourages artistic expression, emotional healing, collaboration, and thoughtful planning over impulsive action.</p>
    </div>
    <div>
        <h2>Predictions for All 12 Chinese Zodiac Signs in 2027</h2>
        <ul>
            <li><strong>Rat:</strong> Focus on clear communication and steady financial habits.</li>
            <li><strong>Ox:</strong> Patience pays off; avoid unnecessary conflicts at work.</li>
            <li><strong>Tiger:</strong> Bold creative ideas gain support from trusted allies.</li>
            <li><strong>Rabbit:</strong> One of the most harmonious years for love, peace, and growth.</li>
            <li><strong>Dragon:</strong> Leadership thrives when paired with empathy and flexibility.</li>
            <li><strong>Snake:</strong> Strong intuition guides smart career and investment choices.</li>
            <li><strong>Horse:</strong> High harmony with the Goat brings exciting partnerships and travel.</li>
            <li><strong>Goat:</strong> Your Ben Ming Nian year—prioritize self-care, calm routines, and clarity.</li>
            <li><strong>Monkey:</strong> Networking opens fresh doors in business and learning.</li>
            <li><strong>Rooster:</strong> Consistent effort brings recognition and financial stability.</li>
            <li><strong>Dog:</strong> Family bonds deepen; trust loyal friends during key decisions.</li>
            <li><strong>Pig:</strong> Abundant creativity, emotional warmth, and steady career progress.</li>
        </ul>
    </div>
    <div>
        <p><em>All content on this page is 100% editable from Admin → SEO Manager → Pages.</em></p>
    </div>
</section>
HTML,
                'sort_order' => 3,
            ],
            [
                'slug' => 'tarot-2027',
                'full_path' => 'tarot-2027',
                'title' => 'Tarot 2027',
                'h1' => 'Tarot Reading 2027',
                'subtitle' => 'Explore your 2027 Major Arcana tarot guidance for love, career, finances, and spiritual alignment.',
                'body_html' => <<<'HTML'
<section class="space-y-5">
    <div>
        <h2>2027 Tarot Theme: Justice &amp; The High Priestess</h2>
        <p>With 2027 reducing to <strong>Master Number 11 / 2</strong>, its collective tarot energy mirrors <strong>Justice (XI)</strong> and <strong>The High Priestess (II)</strong>. Together, they invite truth, inner intuition, karmic balance, and mindful decision-making throughout the year.</p>
    </div>
    <div>
        <h2>Key Tarot Guidance by Life Area</h2>
        <ul>
            <li><strong>Love &amp; Relationships:</strong> Honesty and emotional presence deepen bonds. Release past expectations and listen with an open heart.</li>
            <li><strong>Career &amp; Business:</strong> Collaborations built on fairness and clear agreements succeed long term.</li>
            <li><strong>Finance:</strong> Balanced budgeting and ethical investments bring steady security over quick gambles.</li>
            <li><strong>Spiritual Growth:</strong> Meditation, journaling, and trusting quiet inner nudges unlock clarity.</li>
        </ul>
    </div>
    <div>
        <p><em>All content on this page is 100% editable from Admin → SEO Manager → Pages.</em></p>
    </div>
</section>
HTML,
                'sort_order' => 5,
            ],
        ];

        $menu = SeoNavigationMenu::where('location', 'header')->first() ?? SeoNavigationMenu::first();
        $yearParent = $menu
            ? SeoNavigationItem::where('menu_id', $menu->id)
                ->whereNull('parent_id')
                ->where('label_json', 'like', '%2027%')
                ->first()
            : null;

        foreach ($pages as $data) {
            $existingTrans = SeoPageTranslation::where('slug', $data['slug'])->first();
            if ($existingTrans) {
                $page = SeoPage::find($existingTrans->seo_page_id);
                $existingTrans->update([
                    'title' => $data['title'],
                    'h1' => $data['h1'],
                    'subtitle' => $data['subtitle'],
                    'body_html' => $data['body_html'],
                ]);
            } else {
                $page = SeoPage::firstOrCreate(
                    ['page_key' => $data['slug']],
                    [
                        'page_type' => 'year_hub',
                        'template_view' => 'seo.templates.page',
                        'default_language_id' => $lang->id,
                        'is_active' => true,
                        'is_in_sitemap' => true,
                        'config_json' => ['year' => '2027'],
                    ]
                );
                SeoPageTranslation::updateOrCreate(
                    ['seo_page_id' => $page->id, 'language_id' => $lang->id],
                    [
                        'slug' => $data['slug'],
                        'full_path' => $data['full_path'],
                        'title' => $data['title'],
                        'h1' => $data['h1'],
                        'subtitle' => $data['subtitle'],
                        'meta_title' => $data['title'] . ' | Surya Path Kundli',
                        'meta_description' => $data['subtitle'],
                        'body_html' => $data['body_html'],
                    ]
                );
            }

            if ($menu && $yearParent && $page) {
                $existsItem = SeoNavigationItem::where('menu_id', $menu->id)
                    ->where('parent_id', $yearParent->id)
                    ->where('label_json', 'like', '%' . $data['title'] . '%')
                    ->exists();
                if (!$existsItem) {
                    SeoNavigationItem::create([
                        'menu_id' => $menu->id,
                        'parent_id' => $yearParent->id,
                        'seo_page_id' => $page->id,
                        'external_url' => null,
                        'label_json' => ['en' => $data['title']],
                        'sort_order' => $data['sort_order'],
                        'is_active' => true,
                    ]);
                }
            }
        }

        // Enforce exact Astrotalk sequence across all 7 Year 2027 dropdown items
        if ($menu && $yearParent) {
            $orderMap = [
                'Love Horoscope 2027' => 6,
                'Chinese Horoscope 2027' => 3,
                'Horoscope 2027' => 1,
                'Numerology 2027' => 2,
                'Transit 2027' => 4,
                'Tarot 2027' => 5,
                'Shubh Muhurat 2027' => 7,
            ];
            $children = SeoNavigationItem::where('menu_id', $menu->id)
                ->where('parent_id', $yearParent->id)
                ->get();
            foreach ($children as $item) {
                $lbl = (string) ($item->label_json['en'] ?? '');
                foreach ($orderMap as $needle => $order) {
                    if (stripos($lbl, $needle) !== false) {
                        $item->update(['sort_order' => $order]);
                        break;
                    }
                }
            }
        }

        // Flush SEO menu cache
        try {
            Cache::store(config('seo.cache_store', 'seo_failover'))->flush();
        } catch (\Throwable $e) {
        }
        try {
            Cache::flush();
        } catch (\Throwable $e) {
        }

        $this->command?->info('Seeded Chinese Horoscope 2027 & Tarot 2027 pages and Year 2027 dropdown menu items.');
    }
}
