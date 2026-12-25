<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class CompatibilityContentSeeder extends Seeder
{
    public function run(): void
    {
        $html = <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>Understanding Zodiac Sign Compatibility</h2>
        <p><strong>Zodiac compatibility</strong> compares the natural elements, ruling planets, and communication styles of two signs to highlight where love flows effortlessly and where patience builds deeper trust. While Sun sign compatibility offers a quick snapshot, Vedic astrologers also evaluate Moon sign (Rashi), Nakshatra, and <a href="/kundli-matching">Kundli Matching (36 Gunas)</a> for marriage decisions.</p>
    </div>

    <div>
        <h2>Element Compatibility Table (Fire, Earth, Air, Water)</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-3 font-semibold">Element</th>
                        <th class="px-4 py-3 font-semibold">Zodiac Signs</th>
                        <th class="px-4 py-3 font-semibold">Best Matches</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-medium">Fire</td><td class="px-4 py-2.5">Aries, Leo, Sagittarius</td><td class="px-4 py-2.5">Fire &amp; Air</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Earth</td><td class="px-4 py-2.5">Taurus, Virgo, Capricorn</td><td class="px-4 py-2.5">Earth &amp; Water</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Air</td><td class="px-4 py-2.5">Gemini, Libra, Aquarius</td><td class="px-4 py-2.5">Air &amp; Fire</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Water</td><td class="px-4 py-2.5">Cancer, Scorpio, Pisces</td><td class="px-4 py-2.5">Water &amp; Earth</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Western Zodiac Compatibility vs Vedic Ashtakoota</h2>
        <p>Western astrology focuses mainly on Sun sign personality traits and element harmony. Vedic astrology uses the <strong>Moon Sign (Janam Rashi)</strong> and <strong>27 Nakshatras</strong> to calculate the 36-point Ashtakoota score—evaluating emotional, spiritual, physical, and family harmony in greater depth.</p>
    </div>

    <div>
        <h2>Frequently Asked Questions</h2>
        <h3>Can two opposite elements have a successful relationship?</h3>
        <p>Yes! Differences often create strong attraction and growth when paired with mutual respect, patience, and honest communication.</p>
        <h3>Which is better for marriage: Zodiac Compatibility or Kundli Matching?</h3>
        <p>Zodiac compatibility is great for quick insight, while full <a href="/kundli-matching">Kundli Matching</a> is recommended for marriage because it checks Nakshatras, Mangal Dosha, Navamsa (D9), and Dashas.</p>
    </div>
</section>
HTML;

        $t = SeoPageTranslation::where('slug', 'compatibility')->orWhere('full_path', 'compatibility')->first();
        if ($t) {
            $t->update([
                'title' => 'Compatibility With Zodiac Sign',
                'h1' => 'Compatibility With Zodiac Sign',
                'subtitle' => 'Explore love, marriage, friendship, and communication compatibility between any two zodiac signs.',
                'body_html' => $html,
            ]);
            SeoPage::where('id', $t->seo_page_id)->update(['template_view' => 'seo.templates.compatibility']);
            $this->command?->info('Updated compatibility page template & body_html (' . strlen($html) . ' bytes).');
        }

        try {
            Cache::store(config('seo.cache_store', 'seo_failover'))->flush();
        } catch (\Throwable $e) {
        }
        try {
            Cache::flush();
        } catch (\Throwable $e) {
        }
    }
}
