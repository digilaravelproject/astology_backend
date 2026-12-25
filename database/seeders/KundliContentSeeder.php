<?php

namespace Database\Seeders;

use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class KundliContentSeeder extends Seeder
{
    public function run(): void
    {
        $html = <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>What is Kundli?</h2>
        <p>The term <strong>Kundli</strong> comes from the Sanskrit word <em>Kundali</em>, meaning "circular" or "coiled." It represents the exact positions of the planets and Nakshatras across the 12 houses and 12 zodiac signs at the moment of your birth. Because even a few minutes' difference can shift the Lagna (Ascendant), accurate date, time, and place of birth are essential when generating your Janam Kundli online.</p>
    </div>

    <div>
        <h2>What Does Your Kundli Include?</h2>
        <div class="space-y-4 mt-3">
            <div><h3>Lagna / Ascendant — The Foundation of Your Chart</h3><p>Lagna is the zodiac sign rising on the eastern horizon at birth. It shapes your personality, life path, and which planets act as benefics or challengers in your chart.</p></div>
            <div><h3>Rashi / Moon Sign</h3><p>Your Rashi is the zodiac sign occupied by the Moon at birth. In Vedic astrology, the Moon governs the mind, emotions, habits, and daily transits.</p></div>
            <div>
                <h3>Navgrahas — The 9 Planets and Their Role</h3>
                <ul>
                    <li><strong>Sun (Surya):</strong> Authority, confidence, vitality, leadership, and father.</li>
                    <li><strong>Moon (Chandra):</strong> Emotions, intuition, peace of mind, and mother.</li>
                    <li><strong>Mars (Mangal):</strong> Courage, energy, discipline, and decisive action.</li>
                    <li><strong>Mercury (Budh):</strong> Intelligence, communication, logic, and business.</li>
                    <li><strong>Jupiter (Guru):</strong> Wisdom, wealth, spirituality, teachers, and expansion.</li>
                    <li><strong>Venus (Shukra):</strong> Love, marriage, luxury, beauty, and creativity.</li>
                    <li><strong>Saturn (Shani):</strong> Karma, patience, discipline, and long-term mastery.</li>
                    <li><strong>Rahu:</strong> Ambition, innovation, foreign influence, and unconventional growth.</li>
                    <li><strong>Ketu:</strong> Spirituality, detachment, intuition, and past-life karma.</li>
                </ul>
            </div>
            <div><h3>Nakshatras — Your Birth Star</h3><p>The lunar constellation occupied by the Moon at birth reveals deeper instincts, emotional patterns, compatibility, and auspicious timing for marriage and muhurat.</p></div>
            <div><h3>Vimshottari Dasha — Your Life Timeline</h3><p>Divides life into a 120-year planetary sequence. Knowing your active Mahadasha and Antardasha shows which life themes are activated right now.</p></div>
            <div><h3>12 Houses (Bhavas), Yogas &amp; Doshas</h3><p>Your chart maps 12 distinct areas of life, highlights auspicious planetary combinations (Yogas), and identifies key karmic patterns (Doshas) such as Mangal, Kaal Sarp, and Pitra Dosha.</p></div>
        </div>
    </div>

    <div>
        <h2>North Indian vs South Indian Kundli</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-3 font-semibold">Feature</th>
                        <th class="px-4 py-3 font-semibold">North Indian Kundli</th>
                        <th class="px-4 py-3 font-semibold">South Indian Kundli</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-medium">House Representation</td><td class="px-4 py-2.5">Houses are fixed</td><td class="px-4 py-2.5">Zodiac signs are fixed</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Chart Style</td><td class="px-4 py-2.5">Diamond-shaped layout</td><td class="px-4 py-2.5">Square / rectangular layout</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Zodiac Signs</td><td class="px-4 py-2.5">Move according to Lagna</td><td class="px-4 py-2.5">Follow fixed positions</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Reading Approach</td><td class="px-4 py-2.5">Houses identified first</td><td class="px-4 py-2.5">Signs identified first</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Usage</td><td class="px-4 py-2.5">Common in North India</td><td class="px-4 py-2.5">Common in South India</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Divisional Charts (Varga Charts) in Kundli</h2>
        <ul>
            <li><strong>D2 (Hora):</strong> Wealth and finances</li>
            <li><strong>D3 (Drekkana):</strong> Siblings and courage</li>
            <li><strong>D7 (Saptamsa):</strong> Children and creativity</li>
            <li><strong>D9 (Navamsa):</strong> Marriage, spouse, and planetary strength</li>
            <li><strong>D10 (Dasamsa):</strong> Career and profession</li>
            <li><strong>D12 (Dwadasamsa):</strong> Parents and ancestry</li>
            <li><strong>D16 (Shodasamsa):</strong> Comforts and vehicles</li>
            <li><strong>D20 (Vimsamsa):</strong> Spirituality and devotion</li>
            <li><strong>D24 (Chaturvimsamsa):</strong> Education and learning</li>
            <li><strong>D27 (Bhamsa):</strong> Strengths and weaknesses</li>
            <li><strong>D30 (Trimsamsa):</strong> Challenges and resilience</li>
            <li><strong>D60 (Shashtiamsa):</strong> Deeper karmic influences</li>
        </ul>
    </div>

    <div>
        <h2>Houses in a Kundli &amp; What They Represent</h2>
        <ul>
            <li><a href="/kundli/house/first">1st House (Lagna)</a> — Personality, health, appearance, and self.</li>
            <li><a href="/kundli/house/second">2nd House (Dhan)</a> — Wealth, savings, speech, and family.</li>
            <li><a href="/kundli/house/third">3rd House (Sahaj)</a> — Courage, siblings, media, and short travel.</li>
            <li><a href="/kundli/house/fourth">4th House (Sukha)</a> — Home, mother, property, vehicles, and peace.</li>
            <li><a href="/kundli/house/fifth">5th House (Putra)</a> — Education, romance, creativity, and children.</li>
            <li><a href="/kundli/house/sixth">6th House (Shatru)</a> — Health, competition, discipline, and debts.</li>
            <li><a href="/kundli/house/seventh">7th House (Yuvati)</a> — Marriage, spouse, and business partnerships.</li>
            <li><a href="/kundli/house/eighth">8th House (Aayu)</a> — Transformation, research, occult, and longevity.</li>
            <li><a href="/kundli/house/ninth">9th House (Bhagya)</a> — Fortune, dharma, higher learning, and father.</li>
            <li><a href="/kundli/house/tenth">10th House (Karma)</a> — Career, authority, status, and public image.</li>
            <li><a href="/kundli/house/eleventh">11th House (Labha)</a> — Income, gains, networks, and fulfilled desires.</li>
            <li><a href="/kundli/house/twelfth">12th House (Vyaya)</a> — Spirituality, moksha, expenses, and foreign lands.</li>
        </ul>
    </div>

    <div>
        <h2>Important Doshas in Kundli &amp; Remedies</h2>
        <ul>
            <li><a href="/kundli/dosha/manglik">Mangal Dosha</a> — Check placement of Mars using our <a href="/mangal-dosh-calculator">Mangal Dosha Calculator</a>.</li>
            <li><a href="/kundli/dosha/kaal-sarp">Kaal Sarp Dosha</a> — Formed when all 7 planets sit between Rahu and Ketu.</li>
            <li><a href="/kundli/dosha/pitra">Pitra Dosha</a> — Linked to ancestral karma involving Sun, Rahu, and the 9th house.</li>
            <li><a href="/kundli/dosha/shani">Shani Sade Sati</a> — The 7.5-year Saturn transit teaching discipline and long-term maturity.</li>
        </ul>
    </div>

    <div>
        <h2>Kundli Matching for Marriage</h2>
        <p>Using the traditional Ashtakoot system, <a href="/kundli-matching">Kundli Matching</a> evaluates 36 Gunas across 8 categories—where 18+ is decent, 24+ is good, and 30+ is considered a strong match. Experienced astrologers also evaluate Mangal Dosha, Navamsa (D9), and active Dashas.</p>
    </div>

    <div>
        <h2>What You Need to Generate Your Kundli</h2>
        <ul>
            <li><strong>Date of Birth:</strong> Determines planetary positions on the day you were born.</li>
            <li><strong>Time of Birth:</strong> Fixes your exact Lagna (Ascendant) and house cusps.</li>
            <li><strong>Place of Birth:</strong> Provides latitude, longitude, and local timezone coordinates.</li>
        </ul>
    </div>
</section>
HTML;

        $t = SeoPageTranslation::where('slug', 'kundli')->orWhere('full_path', 'kundli')->first();
        if ($t) {
            $t->body_html = $html;
            $t->save();
            $this->command?->info('Updated kundli body_html (' . strlen($html) . ' bytes).');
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
