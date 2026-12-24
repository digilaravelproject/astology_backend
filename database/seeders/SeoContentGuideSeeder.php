<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;

class SeoContentGuideSeeder extends Seeder
{
    public function run(): void
    {
        $en = Language::where('code', 'en')->first();
        if (! $en) {
            return;
        }

        $guides = [
            'horoscope.daily' => [
                'body_html' => <<<'HTML'
<h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-3">How to Check Your Daily Horoscope?</h2>
<p class="text-slate-600 dark:text-amber-100/80 mb-5">Checking your daily horoscope on Surya Path Kundli is simple and takes just a moment.</p>

<h3 class="text-base font-bold text-slate-900 dark:text-white mt-5 mb-1.5">1. Choose Your Zodiac Sign</h3>
<p>Select your sign from the 12-sign grid above. Not sure of your Moon sign (Rashi)? Use our <a href="/rashi-calculator" class="text-surya-red dark:text-surya-gold font-semibold underline">Rashi (Moon Sign) Calculator</a> to find it in seconds.</p>

<h3 class="text-base font-bold text-slate-900 dark:text-white mt-5 mb-1.5">2. Check Today's Date</h3>
<p>Always confirm the live date shown at the top of the page so you are reading today's planetary guidance rather than a previous day's outlook.</p>

<h3 class="text-base font-bold text-slate-900 dark:text-white mt-5 mb-1.5">3. Explore Different Areas of Life</h3>
<p>Use the life-area cards above to read focused predictions for <a href="/horoscope/daily-love-horoscope" class="text-surya-red dark:text-surya-gold font-semibold underline">Love</a>, <a href="/horoscope/daily-career-horoscope" class="text-surya-red dark:text-surya-gold font-semibold underline">Career</a>, <a href="/horoscope/daily-finance-horoscope" class="text-surya-red dark:text-surya-gold font-semibold underline">Money</a>, and <a href="/horoscope/daily-health-horoscope" class="text-surya-red dark:text-surya-gold font-semibold underline">Health</a>.</p>

<h3 class="text-base font-bold text-slate-900 dark:text-white mt-5 mb-1.5">4. Pair It with Daily Panchang &amp; Kundli</h3>
<p>For deeper traditional context, review <a href="/panchang/today" class="text-surya-red dark:text-surya-gold font-semibold underline">Today's Panchang</a> (Tithi, Nakshatra, Rahu Kaal, Choghadiya) and explore your <a href="/kundli" class="text-surya-red dark:text-surya-gold font-semibold underline">Free Janam Kundli</a>.</p>

<h3 class="text-base font-bold text-slate-900 dark:text-white mt-5 mb-1.5">5. Consult a Specialist When Needed</h3>
<p>Daily horoscopes offer general guidance. For decisions tied to your exact birth chart and Dasha, <a href="/chat-with-astrologer" class="text-surya-red dark:text-surya-gold font-semibold underline">chat with a verified astrologer</a>.</p>
HTML,
                'faqs' => [
                    ['q' => 'Should I read my Sun sign or Moon sign horoscope?', 'a' => 'In Vedic astrology, the Moon sign (Janam Rashi) is traditionally prioritized for daily readings because the Moon shifts signs every 2.25 days. You can also check your Sun sign for broader themes.'],
                    ['q' => 'How often is the daily horoscope updated?', 'a' => 'Daily horoscopes are refreshed for each calendar date in IST (Asia/Kolkata) along with Tomorrow, Weekly, Monthly, and Yearly 2027 views.'],
                    ['q' => 'Are daily horoscopes guaranteed predictions?', 'a' => 'No. Horoscopes represent traditional belief-based and cultural guidance meant to support mindful reflection and planning.'],
                    ['q' => 'How can I know my Moon sign (Rashi)?', 'a' => 'Use our free Rashi (Moon Sign) Calculator with your birth date, time, and birthplace to determine your Moon sign accurately.'],
                ],
            ],

            'panchang.today' => [
                'body_html' => <<<'HTML'
<h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-3">What Is the Importance of Today's Panchang?</h2>
<p class="mb-4">The Hindu Panchang is based on five core limbs: <strong>Tithi</strong>, <strong>Vaar</strong>, <strong>Nakshatra</strong>, <strong>Yoga</strong>, and <strong>Karana</strong>. Checking local sunrise, sunset, Rahu Kaal, and Abhijit Muhurat helps families plan traditional events thoughtfully.</p>
<ul class="list-disc pl-5 space-y-2">
    <li><strong>Marriage &amp; Engagement:</strong> Families consult <a href="/shubh-muhurat/marriage" class="text-surya-red dark:text-surya-gold font-semibold underline">Marriage Muhurat</a> and avoid inauspicious periods.</li>
    <li><strong>New Beginnings &amp; Business:</strong> Check Choghadiya and Abhijit Muhurat before starting new ventures.</li>
    <li><strong>Fasting &amp; Festivals:</strong> Track Ekadashi, Purnima, Amavasya, and Vrat timings in our <a href="/hindu-festival-calendar-2027" class="text-surya-red dark:text-surya-gold font-semibold underline">Hindu Festival Calendar 2027</a>.</li>
    <li><strong>Travel &amp; Daily Planning:</strong> Review <a href="/panchang/rahu-kaal" class="text-surya-red dark:text-surya-gold font-semibold underline">Rahu Kaal Today</a> for your city's exact timezone.</li>
</ul>
HTML,
                'faqs' => [
                    ['q' => 'Why does Panchang differ between cities?', 'a' => 'Sunrise and sunset depend on a city\'s latitude and longitude, which directly shifts Muhurat, Rahu Kaal, and Choghadiya timings.'],
                    ['q' => 'What are the 5 elements of Panchang?', 'a' => 'Tithi (lunar day), Vaar (weekday), Nakshatra (lunar mansion), Yoga (Sun-Moon combination), and Karana (half Tithi).'],
                ],
            ],

            'kundli.hub' => [
                'body_html' => <<<'HTML'
<h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-3">How to Read Your Free Janam Kundli</h2>
<p class="mb-4">A Janam Kundli (birth chart) maps the positions of the nine Grahas across the twelve houses (Bhavas) at your exact time and place of birth.</p>
<p>Explore each house individually in our <a href="/kundli/house/first" class="text-surya-red dark:text-surya-gold font-semibold underline">12 Houses Guide</a>, check traditional Dosha criteria such as <a href="/kundli/dosha/manglik" class="text-surya-red dark:text-surya-gold font-semibold underline">Manglik Dosha</a> or <a href="/kundli/dosha/kaal-sarp" class="text-surya-red dark:text-surya-gold font-semibold underline">Kaal Sarp Dosh</a>, or compare charts using <a href="/kundli-matching" class="text-surya-red dark:text-surya-gold font-semibold underline">Kundli Matching</a>.</p>
HTML,
                'faqs' => [
                    ['q' => 'Is exact birth time required for a Janam Kundli?', 'a' => 'Yes. The Lagna (Ascendant) changes approximately every two hours, so an accurate birth time produces the most reliable house placement.'],
                    ['q' => 'Are my personal birth details kept private?', 'a' => 'Yes. Private birth results are never indexed in search engines or public sitemaps.'],
                ],
            ],

            'matchmaking.hub' => [
                'body_html' => <<<'HTML'
<h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-3">Understanding 36-Point Ashtakoota Kundli Matching</h2>
<p class="mb-4">Ashtakoota Gun Milan evaluates compatibility across eight traditional factors totaling 36 points: <strong>Varna (1)</strong>, <strong>Vashya (2)</strong>, <strong>Tara (3)</strong>, <strong>Yoni (4)</strong>, <strong>Graha Maitri (5)</strong>, <strong>Gana (6)</strong>, <strong>Bhakoot (7)</strong>, and <strong>Nadi (8)</strong>.</p>
<p>Traditional charts also examine Manglik criteria alongside personal values and family discussions — a score alone never guarantees relationship outcomes.</p>
HTML,
                'faqs' => [
                    ['q' => 'What is the maximum score in Ashtakoota Gun Milan?', 'a' => 'The maximum score is 36 Gunas (points) across the eight Kootas.'],
                    ['q' => 'Does a low score mean marriage is not recommended?', 'a' => 'Not necessarily. Traditional astrologers evaluate planetary placements, Dasha periods, and exceptions like Nadi/Bhakoot cancellations alongside personal compatibility.'],
                ],
            ],

            'calc.name-numerology' => [
                'body_html' => <<<'HTML'
<h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-3">Chaldean vs Pythagorean Name Numerology</h2>
<p class="mb-4"><strong>Chaldean numerology</strong> assigns vibration values 1–8 based on sound frequency and is widely preferred in India for name spelling and business names. <strong>Pythagorean numerology</strong> assigns sequential values 1–9 (A=1 to I=9) and is popular in Western traditions.</p>
<p>Use the calculator above to switch between Chaldean, Pythagorean, Sepharial, and Modern systems instantaneously — zero external API calls needed.</p>
HTML,
                'faqs' => [
                    ['q' => 'Which name numerology system is used in India?', 'a' => 'The Chaldean (Cheiro) system is the most commonly followed method in India for personal, baby, and business name calculations.'],
                    ['q' => 'Are my name inputs stored?', 'a' => 'No. Calculations are computed on the fly and are not shared with third-party analytics.'],
                ],
            ],
        ];

        foreach ($guides as $pageKey => $data) {
            $page = SeoPage::where('page_key', $pageKey)->first();
            if (! $page) {
                continue;
            }

            SeoPageTranslation::where('seo_page_id', $page->id)
                ->where('language_id', $en->id)
                ->update([
                    'body_html' => $data['body_html'],
                    'faqs_json' => $data['faqs'],
                ]);
        }
    }
}
