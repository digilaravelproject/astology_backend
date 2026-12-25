<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class Year2027AllPagesSeeder extends Seeder
{
    public function run(): void
    {
        $lang = Language::whereRaw('LOWER(code) = ?', ['en'])->first();
        if (!$lang) {
            return;
        }

        $pages = [
            'chinese-horoscope-2027' => [
                'title' => 'Chinese Horoscope 2027',
                'h1' => 'Chinese Horoscope 2027',
                'subtitle' => 'Year of the Fire Goat (Ding Wei) — starting 6 February 2027. Complete Birth Year & Elements table plus detailed 2027 predictions for all 12 Chinese zodiac signs.',
                'html' => <<<'HTML'
<section class="space-y-7">
    <div class="space-y-3">
        <p>Traditionally, <strong>2027</strong> is celebrated as the <strong>Year of the Fire Goat (Ding Wei)</strong> in the Chinese Zodiac calendar, beginning on <strong>6 February 2027</strong>. This cycle blends the warmth and expressiveness of <strong>Yin Fire</strong> with the grounded, caring Earth nature of the <strong>Goat</strong>—encouraging creativity, patience, meaningful relationships, and steady progress.</p>
        <p>Each of the 12 Chinese zodiac animals interacts uniquely with the Goat's energy. Explore your sign's element, birth years, and complete 2027 outlook below.</p>
    </div>

    <div>
        <h2>Chinese Zodiac Signs: Birth Year &amp; Elements</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-3 font-semibold text-slate-900 dark:text-white whitespace-nowrap">Chinese Zodiac Sign</th>
                        <th class="px-4 py-3 font-semibold text-slate-900 dark:text-white whitespace-nowrap">Traditional Element</th>
                        <th class="px-4 py-3 font-semibold text-slate-900 dark:text-white">Birth Year</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-medium">Rat</td><td class="px-4 py-2.5">Water</td><td class="px-4 py-2.5">1924, 1936, 1948, 1960, 1972, 1984, 1996, 2008, 2020</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Ox</td><td class="px-4 py-2.5">Earth</td><td class="px-4 py-2.5">1925, 1937, 1949, 1961, 1973, 1985, 1997, 2009, 2021</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Tiger</td><td class="px-4 py-2.5">Wood</td><td class="px-4 py-2.5">1926, 1938, 1950, 1962, 1974, 1986, 1998, 2010, 2022</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Rabbit</td><td class="px-4 py-2.5">Wood</td><td class="px-4 py-2.5">1927, 1939, 1951, 1963, 1975, 1987, 1999, 2011, 2023</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Dragon</td><td class="px-4 py-2.5">Earth</td><td class="px-4 py-2.5">1928, 1940, 1952, 1964, 1976, 1988, 2000, 2012, 2024</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Snake</td><td class="px-4 py-2.5">Fire</td><td class="px-4 py-2.5">1929, 1941, 1953, 1965, 1977, 1989, 2001, 2013, 2025</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Horse</td><td class="px-4 py-2.5">Fire</td><td class="px-4 py-2.5">1930, 1942, 1954, 1966, 1978, 1990, 2002, 2014, 2026</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Goat</td><td class="px-4 py-2.5">Earth</td><td class="px-4 py-2.5">1931, 1943, 1955, 1967, 1979, 1991, 2003, 2015, 2027</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Monkey</td><td class="px-4 py-2.5">Metal</td><td class="px-4 py-2.5">1932, 1944, 1956, 1968, 1980, 1992, 2004, 2016, 2028</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Rooster</td><td class="px-4 py-2.5">Metal</td><td class="px-4 py-2.5">1933, 1945, 1957, 1969, 1981, 1993, 2005, 2017, 2029</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Dog</td><td class="px-4 py-2.5">Earth</td><td class="px-4 py-2.5">1934, 1946, 1958, 1970, 1982, 1994, 2006, 2018, 2030</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Pig</td><td class="px-4 py-2.5">Water</td><td class="px-4 py-2.5">1935, 1947, 1959, 1971, 1983, 1995, 2007, 2019, 2031</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Chinese Horoscope 2027: Year of the Fire Goat</h2>
        <p>The Chinese Zodiac rotates through a 12-animal cycle combined with the Five Elements and Yin/Yang polarity. In 2027, <strong>Ding Wei</strong> pairs Yin Fire with the Goat branch—symbolizing gentleness, artistic sensitivity, harmony, and devotion. This year rewards patient communication and building things of lasting value rather than chasing quick wins. For personalized insights, you can always <a href="/chat-with-astrologer">consult a verified astrologer</a>.</p>
    </div>

    <div>
        <h2>When Does the Chinese Year of the Goat Begin?</h2>
        <p>Chinese New Year 2027 falls on <strong>6 February 2027</strong> and runs through <strong>25 January 2028</strong>. If you were born in January or early February, double-check the lunar New Year date for your birth year, since the Chinese Zodiac does not change on 1 January.</p>
        <p>Curious what 2027 holds for your Vedic Moon Sign? Read <a href="/horoscope/yearly-horoscope-2027">Horoscope 2027</a>.</p>
    </div>

    <div class="space-y-5">
        <h2>Chinese Horoscope 2027 for All 12 Zodiac Signs</h2>

        <div>
            <h3>Rat 2027 Horoscope</h3>
            <p>2027 asks Rats for patience, balance, and careful planning. Because the Rat and Goat share a delicate traditional dynamic, avoid rushing major decisions. Steady workplace progress, clear communication with colleagues, and disciplined budgeting will deliver stronger results than risky leaps. In love, share your feelings openly instead of expecting your partner to guess. <em>Explore your Moolank too in <a href="/numerology/numerology-2027">Numerology 2027</a>.</em></p>
        </div>

        <div>
            <h3>Ox 2027 Horoscope</h3>
            <p>Placed opposite the Goat on the Chinese zodiac wheel, the Ox may notice changes that call for greater adaptability in 2027. Stay calm when plans shift at work and focus on improving outdated routines. Plan finances conservatively and listen carefully in close relationships—flexibility turns change into a stronger foundation.</p>
        </div>

        <div>
            <h3>Tiger 2027 Horoscope</h3>
            <p>Cooperation unlocks Tiger's best momentum in 2027. Teamwork, networking, and mentoring from experienced peers take you further than solo effort. Favor steady financial growth over speculation, and let sincere romantic connections develop naturally without forcing outcomes.</p>
        </div>

        <div>
            <h3>Rabbit 2027 Horoscope</h3>
            <p>The Goat and Rabbit enjoy strong natural harmony, making 2027 an uplifting year for creativity, communication, and partnerships. Collaborative work environments flourish, finances remain steady, and couples enjoy warmer home life while singles attract emotionally reliable partners.</p>
        </div>

        <div>
            <h3>Dragon 2027 Horoscope</h3>
            <p>Dragon thrives through thoughtful, measured progress in 2027. Ventures that require careful preparation bring lasting rewards. Review long-term financial goals calmly and make room for empathy and compromise in relationships to avoid small misunderstandings.</p>
        </div>

        <div>
            <h3>Snake 2027 Horoscope</h3>
            <p>2027 supports refinement, learning, and smart strategic choices for the Snake. Trust your sharp intuition on career pivots and investments, keep routines balanced, and nurture honest conversations with loved ones.</p>
        </div>

        <div>
            <h3>Horse 2027 Horoscope</h3>
            <p>A companion sign of the Goat, the Horse welcomes supportive partnerships, joyful travel, and renewed creative spark in 2027. Channel enthusiasm into consistent follow-through for both career recognition and stronger romantic ties.</p>
        </div>

        <div>
            <h3>Goat 2027 Horoscope</h3>
            <p>As your zodiac year (Ben Ming Nian), 2027 encourages self-care, emotional clarity, and grounding routines. Protect your energy with healthy boundaries, focus on meaningful creative projects, and lean on supportive friends and family.</p>
        </div>

        <div>
            <h3>Monkey 2027 Horoscope</h3>
            <p>Adaptability and fresh ideas bring exciting openings in media, business, and learning. Avoid scattered spending during festive months and focus on finishing your highest-value projects with steady discipline.</p>
        </div>

        <div>
            <h3>Rooster 2027 Horoscope</h3>
            <p>Consistency earns recognition for Roosters in 2027. Organized planning boosts career stability and finances, while softer communication keeps family and romantic bonds harmonious.</p>
        </div>

        <div>
            <h3>Dog 2027 Horoscope</h3>
            <p>Loyalty, friendships, and family support anchor your year. Balance dedication to work with proper rest, stay transparent in partnerships, and trust steady long-term financial decisions.</p>
        </div>

        <div>
            <h3>Pig 2027 Horoscope</h3>
            <p>Strongly compatible with the Goat, the Pig enjoys a warm, creative, and emotionally fulfilling 2027. Collaborative work shines, romance deepens, and gradual financial growth builds lasting comfort.</p>
        </div>
    </div>

    <div>
        <h2>Lucky Elements for 2027</h2>
        <ul>
            <li><strong>Lucky Colors:</strong> Soft Red, Peach, Cream, Emerald Green, and Warm Gold.</li>
            <li><strong>Lucky Numbers:</strong> 2, 7, and 9.</li>
            <li><strong>Best Months:</strong> March, June, September, and November.</li>
        </ul>
    </div>
</section>
HTML,
            ],
            'planetary-transit-2027' => [
                'title' => 'Planetary Transit 2027',
                'h1' => 'Planetary Transit 2027',
                'subtitle' => 'Complete month-by-month 2027 planetary transit calendar (Jan–Dec) and Vedic impact of all 9 planets.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>Overall Impact of the 9 Planetary Transits in 2027</h2>
        <p>The movement of the nine planets creates layered astrological influences throughout 2027. The Sun and Moon drive faster shifts, Mercury, Venus, and Mars shape communication, relationships, and action, while <strong>Jupiter (Guru)</strong> and <strong>Saturn (Shani)</strong> define long-term growth and responsibility. <strong>Rahu and Ketu</strong> highlight desire, detachment, and karma. Always evaluate transits alongside your Moon sign, ascendant, and current Dasha.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">January 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Venus transit in Scorpio</td><td class="px-4 py-2 text-right whitespace-nowrap">01 Jan 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mercury transit in Capricorn</td><td class="px-4 py-2 text-right whitespace-nowrap">10 Jan 2027</td></tr>
                    <tr><td class="px-4 py-2">Sun transit in Capricorn</td><td class="px-4 py-2 text-right whitespace-nowrap">14 Jan 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Retrograde Jupiter in Cancer</td><td class="px-4 py-2 text-right whitespace-nowrap">25 Jan 2027</td></tr>
                    <tr><td class="px-4 py-2">Mercury transit in Aquarius</td><td class="px-4 py-2 text-right whitespace-nowrap">28 Jan 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Sagittarius</td><td class="px-4 py-2 text-right whitespace-nowrap">29 Jan 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">February 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Sun transit in Aquarius</td><td class="px-4 py-2 text-right whitespace-nowrap">13 Feb 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Capricorn</td><td class="px-4 py-2 text-right whitespace-nowrap">24 Feb 2027</td></tr>
                    <tr><td class="px-4 py-2">Retrograde Mercury in Capricorn</td><td class="px-4 py-2 text-right whitespace-nowrap">24 Feb 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">March 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Retrograde Mars in Cancer</td><td class="px-4 py-2 text-right whitespace-nowrap">09 Mar 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mercury transit in Aquarius</td><td class="px-4 py-2 text-right whitespace-nowrap">12 Mar 2027</td></tr>
                    <tr><td class="px-4 py-2">Sun transit in Pisces</td><td class="px-4 py-2 text-right whitespace-nowrap">15 Mar 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Aquarius</td><td class="px-4 py-2 text-right whitespace-nowrap">21 Mar 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">April 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Mercury transit in Pisces</td><td class="px-4 py-2 text-right whitespace-nowrap">05 Apr 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Sun transit in Aries</td><td class="px-4 py-2 text-right whitespace-nowrap">14 Apr 2027</td></tr>
                    <tr><td class="px-4 py-2">Venus transit in Pisces</td><td class="px-4 py-2 text-right whitespace-nowrap">15 Apr 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mercury transit in Aries</td><td class="px-4 py-2 text-right whitespace-nowrap">22 Apr 2027</td></tr>
                    <tr><td class="px-4 py-2">Mars transit in Leo</td><td class="px-4 py-2 text-right whitespace-nowrap">26 Apr 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">May 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Mercury transit in Taurus</td><td class="px-4 py-2 text-right whitespace-nowrap">06 May 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Aries</td><td class="px-4 py-2 text-right whitespace-nowrap">10 May 2027</td></tr>
                    <tr><td class="px-4 py-2">Sun transit in Taurus</td><td class="px-4 py-2 text-right whitespace-nowrap">15 May 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mercury transit in Gemini</td><td class="px-4 py-2 text-right whitespace-nowrap">23 May 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">June 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Saturn transit in Aries</td><td class="px-4 py-2 text-right whitespace-nowrap">03 Jun 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Taurus</td><td class="px-4 py-2 text-right whitespace-nowrap">04 Jun 2027</td></tr>
                    <tr><td class="px-4 py-2">Sun transit in Gemini</td><td class="px-4 py-2 text-right whitespace-nowrap">15 Jun 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Jupiter transit in Leo</td><td class="px-4 py-2 text-right whitespace-nowrap">26 Jun 2027</td></tr>
                    <tr><td class="px-4 py-2">Venus transit in Gemini</td><td class="px-4 py-2 text-right whitespace-nowrap">28 Jun 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">July 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Mars transit in Virgo</td><td class="px-4 py-2 text-right whitespace-nowrap">05 Jul 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Sun transit in Cancer</td><td class="px-4 py-2 text-right whitespace-nowrap">17 Jul 2027</td></tr>
                    <tr><td class="px-4 py-2">Venus transit in Cancer</td><td class="px-4 py-2 text-right whitespace-nowrap">23 Jul 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mercury transit in Cancer</td><td class="px-4 py-2 text-right whitespace-nowrap">30 Jul 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">August 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Mercury transit in Leo</td><td class="px-4 py-2 text-right whitespace-nowrap">14 Aug 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Leo</td><td class="px-4 py-2 text-right whitespace-nowrap">16 Aug 2027</td></tr>
                    <tr><td class="px-4 py-2">Sun transit in Leo</td><td class="px-4 py-2 text-right whitespace-nowrap">17 Aug 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mars transit in Libra</td><td class="px-4 py-2 text-right whitespace-nowrap">24 Aug 2027</td></tr>
                    <tr><td class="px-4 py-2">Mercury transit in Virgo</td><td class="px-4 py-2 text-right whitespace-nowrap">31 Aug 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">September 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Venus transit in Virgo</td><td class="px-4 py-2 text-right whitespace-nowrap">09 Sep 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Sun transit in Virgo</td><td class="px-4 py-2 text-right whitespace-nowrap">17 Sep 2027</td></tr>
                    <tr><td class="px-4 py-2">Mercury transit in Libra</td><td class="px-4 py-2 text-right whitespace-nowrap">21 Sep 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">October 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Venus transit in Libra</td><td class="px-4 py-2 text-right whitespace-nowrap">03 Oct 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mars transit in Scorpio</td><td class="px-4 py-2 text-right whitespace-nowrap">08 Oct 2027</td></tr>
                    <tr><td class="px-4 py-2">Sun transit in Libra</td><td class="px-4 py-2 text-right whitespace-nowrap">18 Oct 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Retrograde Saturn in Pisces</td><td class="px-4 py-2 text-right whitespace-nowrap">20 Oct 2027</td></tr>
                    <tr><td class="px-4 py-2">Retrograde Mercury in Virgo</td><td class="px-4 py-2 text-right whitespace-nowrap">21 Oct 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Scorpio</td><td class="px-4 py-2 text-right whitespace-nowrap">27 Oct 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">November 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Mercury transit in Libra</td><td class="px-4 py-2 text-right whitespace-nowrap">05 Nov 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Sun transit in Scorpio</td><td class="px-4 py-2 text-right whitespace-nowrap">17 Nov 2027</td></tr>
                    <tr><td class="px-4 py-2">Mars transit in Sagittarius</td><td class="px-4 py-2 text-right whitespace-nowrap">18 Nov 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Venus transit in Sagittarius</td><td class="px-4 py-2 text-right whitespace-nowrap">21 Nov 2027</td></tr>
                    <tr><td class="px-4 py-2">Mercury transit in Scorpio</td><td class="px-4 py-2 text-right whitespace-nowrap">26 Nov 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Jupiter transit in Virgo</td><td class="px-4 py-2 text-right whitespace-nowrap">26 Nov 2027</td></tr>
                </tbody>
            </table>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold" colspan="2">December 2027</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2">Venus transit in Capricorn</td><td class="px-4 py-2 text-right whitespace-nowrap">15 Dec 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mercury transit in Sagittarius</td><td class="px-4 py-2 text-right whitespace-nowrap">15 Dec 2027</td></tr>
                    <tr><td class="px-4 py-2">Sun transit in Sagittarius</td><td class="px-4 py-2 text-right whitespace-nowrap">16 Dec 2027</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2">Mars transit in Capricorn</td><td class="px-4 py-2 text-right whitespace-nowrap">27 Dec 2027</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Impact of the 9 Planets in 2027</h2>
        <ul>
            <li><strong>Sun Transit 2027:</strong> Monthly Sankranti cycle shifting focus across confidence, leadership, and career goals.</li>
            <li><strong>Moon Transit 2027:</strong> Changes sign every 2–2.5 days, shaping short-term emotional focus and daily intuition.</li>
            <li><strong>Mars Transit 2027:</strong> Moves through Leo (Apr 26), Virgo (Jul 5), Libra (Aug 24), Scorpio (Oct 8), Sagittarius (Nov 18), and Capricorn (Dec 27).</li>
            <li><strong>Mercury Transit 2027:</strong> Drives communication, business, and contracts, with retrograde phases in February and October.</li>
            <li><strong>Jupiter Transit 2027:</strong> Retrogrades into Cancer in January, enters Leo on June 26, and shifts into Virgo on November 26.</li>
            <li><strong>Saturn Transit 2027:</strong> Moves from Pisces into Aries on June 3, then returns retrograde to Pisces on October 20.</li>
            <li><strong>Rahu &amp; Ketu:</strong> Guide karmic lessons, ambition, and spiritual detachment throughout 2027.</li>
        </ul>
    </div>
</section>
HTML,
            ],
            'tarot-2027' => [
                'title' => 'Tarot 2027',
                'h1' => '2027 Tarot Card Reading',
                'subtitle' => 'Special Tarot Card of the Year for all 12 zodiac signs across love, career, finances, health, remedies, and lucky elements.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <p>The <strong>2027 Tarot Card Reading</strong> highlights a year of new possibilities, thoughtful decisions, and personal growth. Discover your zodiac sign's signature card of the year below—along with guidance for love, career, money, health, remedies, and lucky elements.</p>
    </div>
    <div class="space-y-5">
        <h2>Tarot Predictions 2027 for All 12 Zodiac Signs</h2>
        <div><h3>1. Aries — The Chariot</h3><p>Determination, ambition, and focused momentum. Balance leadership drives with open communication in love, disciplined financial planning, and mindful breathing before big decisions. <strong>Lucky:</strong> Red, 7, Tuesday.</p></div>
        <div><h3>2. Taurus — The Empress</h3><p>Abundance, comfort, and creative fulfillment. Nurturing relationships flourish, practical projects bring steady prosperity, and time in nature restores vitality. <strong>Lucky:</strong> Green, 6, Friday.</p></div>
        <div><h3>3. Gemini — The Magician</h3><p>Communication, intelligence, and turning ideas into reality. Focus on execution over constant plan changes, clear romantic dialogue, and steady mental rest. <strong>Lucky:</strong> Yellow, 5, Wednesday.</p></div>
        <div><h3>4. Cancer — The Moon</h3><p>Heightened intuition and emotional clarity. Pause before major commitments, verify financial details carefully, and journal daily to separate intuition from worry. <strong>Lucky:</strong> Silver, 2, Monday.</p></div>
        <div><h3>5. Leo — The Sun</h3><p>Joy, confidence, recognition, and clarity. Warm romance and career achievements shine brightest when balanced with humility and smart saving. <strong>Lucky:</strong> Gold, 1, Sunday.</p></div>
        <div><h3>6. Virgo — The Hermit</h3><p>Inner wisdom, research, and quiet refinement. Ideal for skill mastery, mindful budgeting, and honest conversations with loved ones. <strong>Lucky:</strong> Olive Green, 5, Wednesday.</p></div>
        <div><h3>7. Libra — Justice</h3><p>Balance, fairness, and karmic alignment. Ethical agreements and transparent partnerships reward you across both love and career. <strong>Lucky:</strong> White, 6, Friday.</p></div>
        <div><h3>8. Scorpio — Death (Transformation)</h3><p>Releasing outdated chapters to welcome renewal. Deep emotional healing and disciplined planning clear the way for stronger growth. <strong>Lucky:</strong> Maroon, 9, Tuesday.</p></div>
        <div><h3>9. Sagittarius — Temperance</h3><p>Harmony, patience, and moderation. Steady progress in travel, study, and finance comes from balancing enthusiasm with grounded pacing. <strong>Lucky:</strong> Saffron, 3, Thursday.</p></div>
        <div><h3>10. Capricorn — The World</h3><p>Completion, mastery, and well-earned milestones. Celebrate achievements while staying organized with health and long-term commitments. <strong>Lucky:</strong> Navy, 8, Saturday.</p></div>
        <div><h3>11. Aquarius — The Star</h3><p>Hope, inspiration, and renewed vision. Creative networks and authentic friendships support both career growth and healing romance. <strong>Lucky:</strong> Sky Blue, 4, Saturday.</p></div>
        <div><h3>12. Pisces — The High Priestess</h3><p>Deep intuition, spiritual insight, and calm wisdom. Trust quiet inner nudges in relationships, creativity, and personal wellness. <strong>Lucky:</strong> Sea Green, 7, Thursday.</p></div>
    </div>
</section>
HTML,
            ],
            'love-horoscope-2027' => [
                'title' => 'Love Horoscope 2027',
                'h1' => 'Love Horoscope 2027',
                'subtitle' => 'Detailed 2027 love, romance, marriage, and relationship predictions for all 12 zodiac signs based on Jupiter, Saturn, Venus & Rahu-Ketu.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Does 2027 Have in Store for Your Love Life?</h2>
        <p>2027 blends romantic opportunities, emotional lessons, and meaningful relationship decisions. With <strong>Jupiter</strong> transiting Cancer, Leo, and Virgo, <strong>Saturn</strong> stepping from Pisces into Aries, and <strong>Rahu–Ketu</strong> influencing emotional expectations, the year encourages moving beyond surface attraction toward mutual respect and long-term compatibility. Want personalized insights? <a href="/chat-with-astrologer">Connect with an astrologer!</a></p>
    </div>

    <div>
        <h2>Important Periods for Love &amp; Relationships in 2027</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Period</th>
                        <th class="px-4 py-3 font-semibold">Major Planetary Movement</th>
                        <th class="px-4 py-3 font-semibold">Relationship Themes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 whitespace-nowrap">Jan – Apr</td><td class="px-4 py-2.5">Jupiter moves into Cancer, turns direct in April</td><td class="px-4 py-2.5">Revising emotional expectations and priorities</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 whitespace-nowrap">Apr – Jun</td><td class="px-4 py-2.5">Jupiter in Cancer; Saturn prepares for Aries</td><td class="px-4 py-2.5">Clarity about emotional needs and commitment</td></tr>
                    <tr><td class="px-4 py-2.5 whitespace-nowrap">Jun – Oct</td><td class="px-4 py-2.5">Jupiter enters Leo; Saturn enters Aries</td><td class="px-4 py-2.5">Responsibilities, romantic expression &amp; big decisions</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 whitespace-nowrap">Oct – Nov</td><td class="px-4 py-2.5">Saturn returns retrograde to Pisces</td><td class="px-4 py-2.5">Reviewing unresolved matters &amp; foundations</td></tr>
                    <tr><td class="px-4 py-2.5 whitespace-nowrap">Nov – Dec</td><td class="px-4 py-2.5">Jupiter enters Virgo</td><td class="px-4 py-2.5">Practical talks on commitment and stability</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Love Horoscope 2027 for All 12 Zodiac Signs</h2>
        <ul>
            <li><strong>Aries:</strong> Greater romantic confidence arrives in the second half of 2027; Saturn builds patience.</li>
            <li><strong>Taurus:</strong> Introspective start opens into grounded, lasting romance when Jupiter enters Virgo.</li>
            <li><strong>Gemini:</strong> Engaging conversations spark fresh romance and clearer emotional boundaries.</li>
            <li><strong>Cancer:</strong> Emotional fulfillment deepens; past hurts heal with honest dialogue.</li>
            <li><strong>Leo:</strong> Warm admiration flows when you share attention and appreciation equally.</li>
            <li><strong>Virgo:</strong> Practical care meets deeper affection; release perfectionism in love.</li>
            <li><strong>Libra:</strong> Classic romantic year favoring harmony, beauty, and balanced commitment.</li>
            <li><strong>Scorpio:</strong> Intense soul-level bonding thrives on honesty and emotional openness.</li>
            <li><strong>Sagittarius:</strong> Love blends joyfully with travel, learning, and shared ideals.</li>
            <li><strong>Capricorn:</strong> Serious commitments solidify into dependable long-term security.</li>
            <li><strong>Aquarius:</strong> Friendship blossoms into deep, authentic romance.</li>
            <li><strong>Pisces:</strong> Jupiter blesses your 5th and 7th houses for meaningful love and marriage prospects.</li>
        </ul>
    </div>
</section>
HTML,
            ],
            'shubh-muhurat-2027' => [
                'title' => 'Shubh Muhurat 2027',
                'h1' => 'Shubh Muhurats 2026-27',
                'subtitle' => 'Auspicious Vedic timings guide for Marriage, Griha Pravesh, Vehicle, Bhumi Pujan, Namkaran, Mundan, Annaprashan & Property Purchase.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <p>In Vedic astrology, <strong>Shubh Muhurat</strong> refers to an auspicious time window chosen using Hindu Panchang elements and planetary positions—inviting peace, prosperity, and smooth progress for major life milestones.</p>
    </div>

    <div>
        <h2>Auspicious Muhurat for Different Activities</h2>
        <ul>
            <li><strong>Marriage Muhurat:</strong> Selected by matching both charts, Nakshatras, and planetary strength for harmony and stability.</li>
            <li><strong>Griha Pravesh Muhurat:</strong> Auspicious timings to enter a new home for positive energy and financial growth.</li>
            <li><strong>Vehicle Purchase Muhurat:</strong> Chosen using Vaar, Nakshatra, and Tithi for safe and smooth ownership.</li>
            <li><strong>Bhumi Pujan Muhurat:</strong> Traditional ceremony before construction to seek Mother Earth's blessings.</li>
            <li><strong>Namkaran Muhurat:</strong> Favorable timing for a newborn baby's naming ceremony.</li>
            <li><strong>Mundan Muhurat:</strong> Auspicious dates for a child's first haircut ceremony.</li>
            <li><strong>Annaprashan Muhurat:</strong> Ideal timing for a baby's first solid food ceremony.</li>
            <li><strong>Property Purchase Muhurat:</strong> Favorable windows for buying land, home, or commercial property.</li>
        </ul>
    </div>

    <div>
        <h2>How Is Shubh Muhurat Calculated? (5 Panchang Elements)</h2>
        <ol>
            <li><strong>Tithi:</strong> The lunar day based on the angular distance between the Sun and Moon.</li>
            <li><strong>Vaar:</strong> The weekday and its ruling planet.</li>
            <li><strong>Nakshatra:</strong> The Moon's position among the 27 lunar constellations.</li>
            <li><strong>Yoga:</strong> Combined longitudinal positions of the Sun and Moon (27 Yogas).</li>
            <li><strong>Karana:</strong> Half of a Tithi (11 Karanas total).</li>
        </ol>
        <p>Astrologers also review Lagna, planetary placements, <strong>Rahu Kaal</strong>, Yamaganda, and Gulika Kaal—plus Tara Bala and Chandra Bala for ceremonies like marriage.</p>
    </div>

    <div>
        <h2>How to Choose the Right Shubh Muhurat (6 Steps)</h2>
        <ol>
            <li>Identify the exact activity (Marriage, Griha Pravesh, Vehicle, Business, etc.).</li>
            <li>Select your preferred date and city (sunrise/sunset timings vary by location).</li>
            <li>Check the local <a href="/panchang/today">Panchang</a> (Tithi, Vaar, Nakshatra, Yoga, Karana).</li>
            <li>Review auspicious windows (Abhijit Muhurat, Amrit Kaal, Vijay Muhurat) and avoid Rahu Kaal.</li>
            <li>Match with your Janam Kundali, Tara Bala, and Chandra Bala for key ceremonies.</li>
            <li>Respect your family and regional traditions.</li>
        </ol>
    </div>
</section>
HTML,
            ],
        ];

        foreach ($pages as $slug => $data) {
            $t = SeoPageTranslation::where('slug', $slug)->first();
            if ($t) {
                $t->update([
                    'title' => $data['title'],
                    'h1' => $data['h1'],
                    'subtitle' => $data['subtitle'],
                    'body_html' => $data['html'],
                ]);
                $this->command?->info("Updated {$slug} (" . strlen($data['html']) . " bytes)");
            } else {
                // Also handle 'shubh-muhurat' if slug differs slightly
                $alt = $slug === 'shubh-muhurat-2027'
                    ? SeoPageTranslation::where('slug', 'like', '%shubh-muhurat%')->first()
                    : null;
                if ($alt) {
                    $alt->update([
                        'title' => $data['title'],
                        'h1' => $data['h1'],
                        'subtitle' => $data['subtitle'],
                        'body_html' => $data['html'],
                    ]);
                    $this->command?->info("Updated {$alt->slug} (" . strlen($data['html']) . " bytes)");
                }
            }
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
