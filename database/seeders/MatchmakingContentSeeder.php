<?php

namespace Database\Seeders;

use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class MatchmakingContentSeeder extends Seeder
{
    public function run(): void
    {
        $html = <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>What is Kundali Matching? (Kundli Milan Meaning)</h2>
        <p><strong>Kundali Matching</strong> (also called <em>Kundli Milan</em> or <em>Patrika Matching</em>) is a traditional Vedic astrology method used to assess marriage compatibility between two partners. By comparing both birth charts using the <strong>Ashtakoota system (36 Gunas)</strong>, Mangal Dosha, the 7th house, Navamsa (D9), and active Dashas, it reveals emotional harmony, communication style, family growth, and long-term stability. You can also explore our <a href="/love-calculator">Love Calculator</a>.</p>
    </div>

    <div>
        <h2>Why is Patrika Matching Important for Marriage?</h2>
        <ul>
            <li><strong>Emotional Compatibility (Gana &amp; Graha Maitri):</strong> Helps partners understand each other's temperament, reactions, and emotional needs.</li>
            <li><strong>Financial Stability:</strong> Evaluates planetary support for shared wealth, career balance, and mutual prosperity.</li>
            <li><strong>Health &amp; Longevity:</strong> Nadi Koota highlights energy balance and well-being across the married journey.</li>
            <li><strong>Progeny &amp; Family Growth:</strong> Looks at the 5th house, Jupiter's strength, and supportive timings for family expansion.</li>
            <li><strong>Works for Love Marriages Too:</strong> Even when love is already strong, matching highlights sensitive areas so couples can build deeper understanding.</li>
        </ul>
    </div>

    <div>
        <h2>How Does Kundli Matching Work? (6 Steps)</h2>
        <ol>
            <li><strong>Step 1:</strong> Generate the <a href="/kundli">Janam Kundli</a> for both partners using accurate date, time, and place of birth.</li>
            <li><strong>Step 2:</strong> Calculate the Ashtakoota Guna Milan score out of 36 points (18+ decent, 24+ good, 30+ very strong).</li>
            <li><strong>Step 3:</strong> Check for <a href="/kundli/dosha/manglik">Mangal Dosha</a> and any cancellation factors.</li>
            <li><strong>Step 4:</strong> Analyse the 7th house (marriage &amp; partnerships) and its lord in both charts.</li>
            <li><strong>Step 5:</strong> Review active Vimshottari Dasha periods for timing alignment.</li>
            <li><strong>Step 6:</strong> Compare the Navamsa (D9) chart for deeper marital strength and harmony.</li>
        </ol>
    </div>

    <div>
        <h2>The 8 Kootas in Guna Milan — All 36 Points Explained</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-3 font-semibold">Koota</th>
                        <th class="px-4 py-3 font-semibold text-center">Points</th>
                        <th class="px-4 py-3 font-semibold">Meaning</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-medium">Varna</td><td class="px-4 py-2.5 text-center">1</td><td class="px-4 py-2.5">Spiritual alignment and ego compatibility</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Vashya</td><td class="px-4 py-2.5 text-center">2</td><td class="px-4 py-2.5">Mutual attraction and emotional balance</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Tara</td><td class="px-4 py-2.5 text-center">3</td><td class="px-4 py-2.5">Health, fortune, and birth-star harmony</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Yoni</td><td class="px-4 py-2.5 text-center">4</td><td class="px-4 py-2.5">Physical intimacy and instinctive compatibility</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Graha Maitri</td><td class="px-4 py-2.5 text-center">5</td><td class="px-4 py-2.5">Mental rapport and friendship between Moon lords</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Gana</td><td class="px-4 py-2.5 text-center">6</td><td class="px-4 py-2.5">Temperament and behavioral harmony</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Bhakoot</td><td class="px-4 py-2.5 text-center">7</td><td class="px-4 py-2.5">Emotional bonding, love, and family prosperity</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Nadi</td><td class="px-4 py-2.5 text-center">8</td><td class="px-4 py-2.5">Energy balance, health, and progeny harmony</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>How to Interpret Your Kundli Matching Score (Out of 36)</h2>
        <ul>
            <li><strong>Below 18 Gunas:</strong> Needs careful chart review and personalized guidance from a senior astrologer.</li>
            <li><strong>18 to 24 Gunas:</strong> Decent match—focus on communication, planetary strengths, and Dosha cancellations.</li>
            <li><strong>24 to 32 Gunas:</strong> Very good compatibility across emotional, practical, and family dimensions.</li>
            <li><strong>32 to 36 Gunas:</strong> Exceptional traditional alignment and strong mutual understanding.</li>
        </ul>
    </div>

    <div>
        <h2>Key Doshas &amp; Remedies in Kundli Matching</h2>
        <ul>
            <li><strong>Mangal Dosha:</strong> Check Mars placements and natural cancellations with a <a href="/mangal-dosh-calculator">Mangal Dosha check</a>.</li>
            <li><strong>Nadi Dosha:</strong> Often neutralized by same Rashi/different Nakshatra or strong benefic aspects.</li>
            <li><strong>Bhakoot Dosha:</strong> Reviewed alongside Moon sign lords and Graha Maitri compatibility.</li>
            <li><strong>Low Score Remedies:</strong> Consult an expert astrologer for personalized guidance, mantras, charity, and shanti pujas before making fear-based decisions.</li>
        </ul>
    </div>

    <div>
        <h2>North Indian vs South Indian Matching Systems</h2>
        <p>North Indian astrology uses the <strong>Ashtakoota (36 Guna)</strong> method, while South Indian traditions commonly use <strong>Dashakuta (10 Poruthams)</strong>. Both evaluate emotional, physical, spiritual, and family compatibility using Moon sign and Nakshatra principles.</p>
    </div>
</section>
HTML;

        $t = SeoPageTranslation::where('slug', 'kundli-matching')->orWhere('full_path', 'kundli-matching')->first();
        if ($t) {
            $t->body_html = $html;
            $t->save();
            $this->command?->info('Updated kundli-matching body_html (' . strlen($html) . ' bytes).');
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
