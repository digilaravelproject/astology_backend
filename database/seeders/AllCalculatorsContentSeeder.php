<?php

namespace Database\Seeders;

use App\Models\SeoPageFaq;
use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class AllCalculatorsContentSeeder extends Seeder
{
    public function run(): void
    {
        $calculators = [
            'love-calculator' => [
                'h1' => 'Love Calculator by Name',
                'subtitle' => 'Check your love compatibility percentage instantly by entering both names. Powered by classic letter-vibration matching, paired with score interpretation tiers, zodiac element harmony, and deeper Vedic Kundli matching tips.',
                'html' => <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>What is a Love Calculator?</h2>
        <p>A <strong>Love Calculator by Name</strong> is a quick, engaging compatibility tool that evaluates the vibrational harmony between two names. By comparing letter energies and numerical balance, it gives couples and crushes an instant love percentage—helping spark fun conversations about communication, chemistry, and shared strengths.</p>
    </div>

    <div>
        <h2>How Does Love Calculator By Name Work?</h2>
        <p>Every letter in the alphabet carries a distinct numerological frequency. When you enter your name and your partner’s name, our calculator balances both letter sets, reduces the combined vibration, and maps it to a compatibility percentage from 0% to 100%. While it offers a playful snapshot, lasting relationships thrive on trust, empathy, and—for marriage decisions—birth-chart <a href="/kundli-matching">Kundli Matching (36 Gunas)</a>.</p>
    </div>

    <div>
        <h2>What Does Your Love Percentage Say?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-3">
            <div class="rounded-2xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200/80 dark:border-rose-800/40 p-4">
                <div class="font-bold text-rose-700 dark:text-rose-300">90% – 100% · Soulmate Bond</div>
                <p class="text-sm mt-1">Effortless emotional flow, strong mutual respect, and natural alignment in long-term values.</p>
            </div>
            <div class="rounded-2xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/40 p-4">
                <div class="font-bold text-amber-800 dark:text-amber-300">70% – 89% · A Promising Bond</div>
                <p class="text-sm mt-1">Warm chemistry and shared joy! Open communication turns small differences into lasting strength.</p>
            </div>
            <div class="rounded-2xl bg-sky-50 dark:bg-sky-950/30 border border-sky-200/80 dark:border-sky-800/40 p-4">
                <div class="font-bold text-sky-800 dark:text-sky-300">50% – 69% · A Growing Bond</div>
                <p class="text-sm mt-1">Complementary personalities—patience, listening, and curiosity deepen trust steadily over time.</p>
            </div>
            <div class="rounded-2xl bg-stone-50 dark:bg-white/5 border border-stone-200/80 dark:border-white/10 p-4">
                <div class="font-bold text-slate-800 dark:text-amber-100">Below 50% · A Tender Bond</div>
                <p class="text-sm mt-1">Different pacing or styles—don’t judge love by a number alone! Empathy and clear boundaries work wonders.</p>
            </div>
        </div>
    </div>

    <div>
        <h2>Love Compatibility by Zodiac Element</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-2.5 font-semibold">Element</th>
                        <th class="px-4 py-2.5 font-semibold">Signs</th>
                        <th class="px-4 py-2.5 font-semibold">Most Compatible Elements</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2 font-medium">Fire</td><td class="px-4 py-2">Aries, Leo, Sagittarius</td><td class="px-4 py-2">Fire &amp; Air</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Earth</td><td class="px-4 py-2">Taurus, Virgo, Capricorn</td><td class="px-4 py-2">Earth &amp; Water</td></tr>
                    <tr><td class="px-4 py-2 font-medium">Air</td><td class="px-4 py-2">Gemini, Libra, Aquarius</td><td class="px-4 py-2">Air &amp; Fire</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Water</td><td class="px-4 py-2">Cancer, Scorpio, Pisces</td><td class="px-4 py-2">Water &amp; Earth</td></tr>
                </tbody>
            </table>
        </div>
        <p class="mt-2">Explore detailed sign-by-sign love pairings on our <a href="/compatibility">Zodiac Compatibility</a> hub.</p>
    </div>

    <div>
        <h2>How to Use the Love Calculator (4 Steps)</h2>
        <ol>
            <li>Enter your full first name in the <strong>Your Name</strong> field.</li>
            <li>Enter your partner’s or crush’s name in the <strong>Partner’s Name</strong> field.</li>
            <li>Select your gender toggles (optional) for a personalized display.</li>
            <li>Click <strong>Calculate Love % &rarr;</strong> to instantly see your love percentage and compatibility insight.</li>
        </ol>
    </div>

    <div>
        <h2>Other Love &amp; Compatibility Tools</h2>
        <ul>
            <li><a href="/kundli-matching">Kundli Matching (36 Gunas)</a> — Traditional Vedic marriage matching using exact birth charts.</li>
            <li><a href="/flames-calculator">FLAMES Calculator</a> — Classic Friends, Love, Affection, Marriage, Enemy, Sibling game.</li>
            <li><a href="/friendship-calculator">Friendship Calculator</a> — Check your bond strength with friends and partners.</li>
        </ul>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How is the love percentage calculated by name?', 'Letters in both names are converted into deterministic numerological vibrations and balanced together to produce a percentage from 0% to 100%.'],
                    ['Is the love calculator accurate or scientifically proven?', 'It is a lighthearted name-vibration tool meant for reflection and fun. For serious marriage decisions, consult Ashtakoota Kundli Matching and an experienced Vedic astrologer.'],
                    ['What does a 100% love score mean?', 'A high score highlights strong symbolic harmony in name vibration—yet real love always grows through mutual respect, honesty, and daily care.'],
                    ['What if my love percentage is below 50%?', 'A lower score simply suggests contrasting communication or pacing styles. Many deeply happy couples have opposite traits that balance each other.'],
                    ['Can a love calculator predict my future relationship?', 'No single online score guarantees the future. Full birth-chart analysis (7th house, Venus, Navamsa D9, and Dashas) gives deeper relationship timing insight.'],
                    ['Why do different love calculators give different results?', 'Each website uses its own letter-mapping or hashing algorithm (Chaldean, Pythagorean, or custom formulas), so scores can vary across platforms.'],
                ],
            ],
            'atmakaraka-and-darakaraka-calculator' => [
                'h1' => 'Atmakaraka and Darakaraka Calculator',
                'subtitle' => 'Discover your Jaimini Atmakaraka (soul planet) and Darakaraka (spouse planet) from your birth chart for deeper clarity on life purpose, karmic lessons, and marriage compatibility.',
                'html' => <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>What is Darakaraka?</h2>
        <p>In Jaimini Vedic astrology, the <strong>Darakaraka (DK)</strong> is the planet with the <strong>lowest longitudinal degree</strong> in your birth chart (typically among the 7 classical planets: Sun through Saturn). It represents the core nature of your life partner, emotional expectations in marriage, and the relationship lessons you are invited to master.</p>
        <p>Because the Darakaraka mirrors the qualities that complement your own growth, studying its zodiac sign, Nakshatra, and house placement gives meaningful clarity on partnership harmony and long-term commitment.</p>
    </div>

    <div>
        <h2>What is Atmakaraka?</h2>
        <p>The <strong>Atmakaraka (AK)</strong>—literally meaning <em>significator of the soul</em>—is the planet with the <strong>highest longitudinal degree</strong> in your chart. It reveals your soul’s deepest desires, karmic strengths, and the primary lessons life asks you to work through.</p>
        <p>Early in life, the themes of your Atmakaraka can feel challenging or intense. As you mature and practice self-awareness, that very planet often becomes your greatest source of wisdom, confidence, and fulfillment.</p>
    </div>

    <div>
        <h2>How Does the Atmakaraka and Darakaraka Calculator Work?</h2>
        <ol class="list-decimal pl-5 space-y-2">
            <li><strong>Step 1 — Enter your birth details:</strong> Provide your full name, gender, date of birth, exact time of birth (or check unknown time), and birthplace.</li>
            <li><strong>Step 2 — Calculate your chart:</strong> Click <em>“Calculate my Atmakaraka and Darakaraka”</em> to compute sidereal (Lahiri) planetary longitudes.</li>
            <li><strong>Step 3 — Identify your AK &amp; DK planets:</strong> The tool ranks planetary degrees to reveal your highest-degree Atmakaraka and lowest-degree Darakaraka along with their signs and Nakshatras.</li>
            <li><strong>Step 4 — Explore soul &amp; relationship themes:</strong> Understand how both planets interact to shape your personal purpose and partnership compatibility.</li>
        </ol>
    </div>

    <div>
        <h2>What Does Your Atmakaraka Planet Reveal?</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-2.5 font-semibold">Planet</th>
                        <th class="px-4 py-2.5 font-semibold">Core Characteristics</th>
                        <th class="px-4 py-2.5 font-semibold">Lessons to Learn</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-semibold">Sun (Surya)</td><td class="px-4 py-2.5">Leadership, vitality, self-expression</td><td class="px-4 py-2.5">Cultivating humility and letting go of ego</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Moon (Chandra)</td><td class="px-4 py-2.5">Empathy, nurturing, emotional depth</td><td class="px-4 py-2.5">Balancing feelings with inner steadiness</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Mars (Mangal)</td><td class="px-4 py-2.5">Courage, drive, protective energy</td><td class="px-4 py-2.5">Channeling anger into patience and non-violence</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Mercury (Budh)</td><td class="px-4 py-2.5">Intellect, communication, curiosity</td><td class="px-4 py-2.5">Speaking truthfully and avoiding overthinking</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Jupiter (Guru)</td><td class="px-4 py-2.5">Wisdom, dharma, optimism</td><td class="px-4 py-2.5">Respecting diverse beliefs, elders, and teachers</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Venus (Shukra)</td><td class="px-4 py-2.5">Love, creativity, refinement</td><td class="px-4 py-2.5">Practicing purity, balance, and detachment from excess</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Saturn (Shani)</td><td class="px-4 py-2.5">Discipline, perseverance, service</td><td class="px-4 py-2.5">Accepting responsibility with compassion and patience</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Rahu</td><td class="px-4 py-2.5">Ambition, innovation, worldly desire</td><td class="px-4 py-2.5">Finding contentment and authenticity beyond illusion</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>What Does Your Darakaraka Planet Reveal?</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-2.5 font-semibold">Planet</th>
                        <th class="px-4 py-2.5 font-semibold">Spouse Traits &amp; Partnership Themes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-semibold">Sun (Surya)</td><td class="px-4 py-2.5">Confident, dignified, principled partner with strong leadership presence and high self-respect.</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Moon (Chandra)</td><td class="px-4 py-2.5">Caring, intuitive, family-oriented spouse who brings emotional warmth and adaptability.</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Mars (Mangal)</td><td class="px-4 py-2.5">Energetic, bold, protective partner who values honesty, action, and mutual courage.</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Mercury (Budh)</td><td class="px-4 py-2.5">Intelligent, witty, communicative spouse who enjoys learning, conversation, and humor.</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Jupiter (Guru)</td><td class="px-4 py-2.5">Wise, generous, supportive partner with ethical values and a philosophical outlook on life.</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Venus (Shukra)</td><td class="px-4 py-2.5">Artistic, affectionate, charming spouse who appreciates beauty, comfort, and harmony.</td></tr>
                    <tr><td class="px-4 py-2.5 font-semibold">Saturn (Shani)</td><td class="px-4 py-2.5">Mature, loyal, grounded partner who builds lasting commitment through patience and duty.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>How Atmakaraka and Darakaraka Work Together</h2>
        <p>Your <strong>Atmakaraka</strong> describes your inner soul journey, while your <strong>Darakaraka</strong> acts as a mirror through your partner. Together they reveal how love supports your personal evolution:</p>
        <ul class="list-disc pl-5 space-y-1.5 mt-2">
            <li><strong>Sun AK + Saturn DK:</strong> A proud, ambitious soul learns humility, steadiness, and grounded duty through a mature partner.</li>
            <li><strong>Moon AK + Mars DK:</strong> A deeply sensitive individual develops inner courage, clear boundaries, and decisiveness alongside a bold spouse.</li>
            <li><strong>Mars AK + Jupiter DK:</strong> Driven, fiery energy softens into purposeful wisdom and dharma with the support of a calm, guiding partner.</li>
        </ul>
        <p class="mt-3">For complete degree-exact Jaimini analysis including Navamsa (D9) and Karakamsha Lagna, generate your free <a href="/kundli">Janam Kundli</a> or <a href="/chat-with-astrologer">consult a verified Vedic astrologer</a>.</p>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How do I find my Atmakaraka planet?', 'Enter your date, time, and place of birth in the calculator above. It compares the sidereal degrees of the classical planets and selects the one with the highest degree (ignoring the zodiac sign) as your Atmakaraka.'],
                    ['What is Darakaraka in Vedic astrology?', 'Darakaraka is the planet with the lowest longitudinal degree in your birth chart in Jaimini astrology. It signifies your spouse’s nature, core relationship values, and partnership karma.'],
                    ['Which planets can be Atmakaraka or Darakaraka?', 'In standard 7-karaka Jaimini astrology, any of the seven classical planets (Sun, Moon, Mars, Mercury, Jupiter, Venus, or Saturn) can become AK or DK. Some lineages also include Rahu in the 8-karaka scheme.'],
                    ['What does Darakaraka tell about my future spouse?', 'Your Darakaraka planet, along with its sign, Nakshatra, and Navamsa (D9) placement, highlights your partner’s temperament, strengths, communication style, and how you grow together.'],
                    ['What happens when Atmakaraka and Darakaraka are in the same house?', 'When AK and DK sit together in the same house, soul purpose and marriage become deeply intertwined—your partner often plays a transformative role in your spiritual and personal growth.'],
                ],
            ],
            'name-numerology-calculator' => [
                'h1' => 'Name Numerology Calculator',
                'subtitle' => 'Ever wondered why each letter in your name carries a unique vibration? Calculate your Name Number across Cheiro / Chaldean, Pythagorean, Sepharial, and Modern systems with full letter charts, 1–9 meanings, and personalized attributes.',
                'html' => <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>What Is Name Numerology?</h2>
        <p>In <strong>Name Numerology</strong>, every letter of the alphabet holds a specific numerical frequency. The habitual use of your name shapes how your inner intentions and outer personality resonate with career opportunities, relationships, and confidence.</p>
    </div>

    <div>
        <h2>Difference Between Name Numerology Systems</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-2.5 font-semibold">Aspect</th>
                        <th class="px-4 py-2.5 font-semibold">Chaldean</th>
                        <th class="px-4 py-2.5 font-semibold">Pythagorean</th>
                        <th class="px-4 py-2.5 font-semibold">Sepharial</th>
                        <th class="px-4 py-2.5 font-semibold">Modern</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2 font-medium">Numbers Used</td><td class="px-4 py-2">1 – 8 (9 sacred)</td><td class="px-4 py-2">1 – 9</td><td class="px-4 py-2">1 – 8</td><td class="px-4 py-2">1 – 9</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Core Principle</td><td class="px-4 py-2">Sound vibration</td><td class="px-4 py-2">Alphabetical order</td><td class="px-4 py-2">Chaldean + occult</td><td class="px-4 py-2">Pythagorean + modern</td></tr>
                    <tr><td class="px-4 py-2 font-medium">Name Used</td><td class="px-4 py-2">Common calling name</td><td class="px-4 py-2">Full birth name</td><td class="px-4 py-2">Calling name</td><td class="px-4 py-2">Full legal name</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-2xl bg-amber-50/60 dark:bg-white/5 border border-amber-200/70 dark:border-white/10 p-4">
            <h3 class="font-semibold mb-2">Chaldean Letter Chart (1–8)</h3>
            <ul class="text-sm space-y-1">
                <li><strong>1:</strong> A, I, J, Q, Y</li>
                <li><strong>2:</strong> B, K, R</li>
                <li><strong>3:</strong> C, G, L, S</li>
                <li><strong>4:</strong> D, M, T</li>
                <li><strong>5:</strong> E, H, N, X</li>
                <li><strong>6:</strong> U, V, W</li>
                <li><strong>7:</strong> O, Z</li>
                <li><strong>8:</strong> F, P</li>
            </ul>
        </div>
        <div class="rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10 p-4">
            <h3 class="font-semibold mb-2">Pythagorean Letter Chart (1–9)</h3>
            <ul class="text-sm space-y-1">
                <li><strong>1:</strong> A, J, S &nbsp;|&nbsp; <strong>2:</strong> B, K, T &nbsp;|&nbsp; <strong>3:</strong> C, L, U</li>
                <li><strong>4:</strong> D, M, V &nbsp;|&nbsp; <strong>5:</strong> E, N, W &nbsp;|&nbsp; <strong>6:</strong> F, O, X</li>
                <li><strong>7:</strong> G, P, Y &nbsp;|&nbsp; <strong>8:</strong> H, Q, Z &nbsp;|&nbsp; <strong>9:</strong> I, R</li>
            </ul>
            <p class="text-xs mt-3 opacity-80">Example: <strong>RAJAT</strong> → 9+1+1+1+2 = <strong>14 → 5</strong> (Mercury)</p>
        </div>
    </div>

    <div>
        <h2>Name Numerology Number Meanings (1 to 9)</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-2.5 font-semibold">Number</th>
                        <th class="px-4 py-2.5 font-semibold">Ruling Planet</th>
                        <th class="px-4 py-2.5 font-semibold">Key Qualities</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2 font-bold">1</td><td class="px-4 py-2">Sun</td><td class="px-4 py-2">Bold, independent, courageous, ambitious</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-bold">2</td><td class="px-4 py-2">Moon</td><td class="px-4 py-2">Caring, sensitive, emotional, intuitive</td></tr>
                    <tr><td class="px-4 py-2 font-bold">3</td><td class="px-4 py-2">Jupiter</td><td class="px-4 py-2">Creative, communicator, storyteller, enthusiastic</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-bold">4</td><td class="px-4 py-2">Rahu</td><td class="px-4 py-2">Disciplined, responsible, trustworthy, hardworking</td></tr>
                    <tr><td class="px-4 py-2 font-bold">5</td><td class="px-4 py-2">Mercury</td><td class="px-4 py-2">Witty, adventurous, quick thinker, adaptable</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-bold">6</td><td class="px-4 py-2">Venus</td><td class="px-4 py-2">Artistic, magnetic, charming, caring</td></tr>
                    <tr><td class="px-4 py-2 font-bold">7</td><td class="px-4 py-2">Ketu</td><td class="px-4 py-2">Intuitive, philosophical, analytical, introspective</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-bold">8</td><td class="px-4 py-2">Saturn</td><td class="px-4 py-2">Ambitious, authoritative, resilient, disciplined</td></tr>
                    <tr><td class="px-4 py-2 font-bold">9</td><td class="px-4 py-2">Mars</td><td class="px-4 py-2">Energetic, brave, humanitarian, independent</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Why Check Your Name Number With Date of Birth?</h2>
        <p>Numerologists evaluate your Name Number alongside your <a href="/numerology/mulank-calculator">Mulank (Birth Number)</a> and <a href="/numerology/destiny-number-calculator">Bhagyank (Destiny Number)</a> so your name vibration harmonizes smoothly with your innate strengths.</p>
    </div>

    <div>
        <h2>Everyday Uses of Name Numerology</h2>
        <ul>
            <li><strong>Baby Name Numerology:</strong> Choosing a harmonious spelling from birth.</li>
            <li><strong>Business Name Numerology:</strong> Aligning brand names with growth and trust.</li>
            <li><strong>Name Correction:</strong> Subtle spelling refinements after consulting a verified numerologist.</li>
        </ul>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How do I check my name numerology?', 'Enter your name in English, choose a system (Cheiro/Chaldean, Pythagorean, Sepharial, or Modern), and click Calculate Now to see your Name Total and ruling planet vibration.'],
                    ['What is the best number in Name Numerology?', 'Number 5 (Mercury) is widely considered the most versatile and broadly compatible, while 1, 3, and 6 are also highly favorable depending on your birth date.'],
                    ['Which numerology system is best for Indian names?', 'The Chaldean (Cheiro) system is most popular in India because it measures sound vibrations and compound numbers.'],
                    ['Should I use my full name or my nickname?', 'In Chaldean numerology use your commonly called name; in Pythagorean numerology use your full birth certificate name.'],
                    ['What are Master Numbers 11, 22, and 33?', 'Master Numbers carry heightened spiritual and practical potential—11 (intuition), 22 (master builder), and 33 (compassion & service).'],
                ],
            ],
            'sun-sign-calculator' => [
                'h1' => 'Sun Sign Calculator - Zodiac Sign Calculator',
                'subtitle' => 'Find your Western zodiac Sun Sign instantly from your date of birth, along with your ruling planet, element, strengths, growth traits, and cusp guidance.',
                'html' => <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>How Does a Sun Sign Calculator Work?</h2>
        <p>A <strong>Sun Sign Calculator</strong> uses your date of birth to identify which of the 12 zodiac constellations the Sun occupied in the tropical (Western) solar calendar. Simply select your birth date using the calendar above and get your Sun Sign, ruling planet, element, and core personality traits instantly.</p>
    </div>

    <div>
        <h2>What Is a Sun Sign?</h2>
        <p>Your <strong>Sun Sign</strong> represents your core identity, willpower, confidence, and natural way of expressing yourself in everyday life. While your Vedic Moon Sign (Rashi) reflects your inner emotional world, your Sun Sign highlights what motivates you and how you shine. Compare both using our <a href="/rashi-moon-sign-calculator">Rashi (Moon Sign) Calculator</a>.</p>
    </div>

    <div>
        <h2>Why Is Your Sun Sign Important?</h2>
        <p>Knowing your Sun Sign offers a simple, practical lens for self-awareness:</p>
        <ul class="list-disc pl-5 space-y-1.5 mt-2">
            <li><strong>Self-Discovery:</strong> Spot your natural leadership style, core strengths, and blind spots.</li>
            <li><strong>Career Direction:</strong> Understand work environments where your energy naturally thrives.</li>
            <li><strong>Relationships:</strong> Recognize how different elements (Fire, Earth, Air, Water) communicate and bond.</li>
        </ul>
    </div>

    <div>
        <h2>What Are the 12 Sun Signs in Astrology?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mt-3 text-sm">
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♈ Aries (March 21 – April 19)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Fire · Ruled by Mars</p>
                <p><strong>Positive:</strong> Bold, energetic, pioneering, honest.<br><strong>Growth:</strong> Patience, listening before reacting.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♉ Taurus (April 20 – May 20)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Earth · Ruled by Venus</p>
                <p><strong>Positive:</strong> Loyal, grounded, patient, artistic.<br><strong>Growth:</strong> Flexibility, embracing change.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♊ Gemini (May 21 – June 20)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Air · Ruled by Mercury</p>
                <p><strong>Positive:</strong> Curious, witty, adaptable, expressive.<br><strong>Growth:</strong> Consistency, deeper focus.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♋ Cancer (June 21 – July 22)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Water · Ruled by the Moon</p>
                <p><strong>Positive:</strong> Caring, intuitive, protective, loyal.<br><strong>Growth:</strong> Healthy emotional boundaries.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♌ Leo (July 23 – August 22)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Fire · Ruled by the Sun</p>
                <p><strong>Positive:</strong> Confident, generous, creative, warm.<br><strong>Growth:</strong> Humility, sharing the spotlight.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♍ Virgo (August 23 – September 22)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Earth · Ruled by Mercury</p>
                <p><strong>Positive:</strong> Analytical, helpful, organized, sincere.<br><strong>Growth:</strong> Letting go of perfectionism.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♎ Libra (September 23 – October 22)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Air · Ruled by Venus</p>
                <p><strong>Positive:</strong> Diplomatic, charming, fair, social.<br><strong>Growth:</strong> Decisiveness, speaking needs clearly.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♏ Scorpio (October 23 – November 21)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Water · Ruled by Mars / Pluto</p>
                <p><strong>Positive:</strong> Focused, passionate, resilient, insightful.<br><strong>Growth:</strong> Trust, forgiveness, openness.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♐ Sagittarius (November 22 – December 21)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Fire · Ruled by Jupiter</p>
                <p><strong>Positive:</strong> Optimistic, adventurous, wise, candid.<br><strong>Growth:</strong> Tact, following through on details.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♑ Capricorn (December 22 – January 19)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Earth · Ruled by Saturn</p>
                <p><strong>Positive:</strong> Disciplined, ambitious, reliable, practical.<br><strong>Growth:</strong> Rest, emotional warmth, joy.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♒ Aquarius (January 20 – February 18)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Air · Ruled by Saturn / Uranus</p>
                <p><strong>Positive:</strong> Original, humanitarian, independent, inventive.<br><strong>Growth:</strong> Emotional presence in close bonds.</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                <h3 class="font-bold text-slate-900 dark:text-white text-base mb-1">♓ Pisces (February 19 – March 20)</h3>
                <p class="text-xs text-slate-500 dark:text-amber-200/70 mb-2">Water · Ruled by Jupiter / Neptune</p>
                <p><strong>Positive:</strong> Compassionate, imaginative, soulful, gentle.<br><strong>Growth:</strong> Grounded boundaries, clarity.</p>
            </div>
        </div>
    </div>

    <div>
        <h2>Born on a Cusp</h2>
        <p>If your birthday falls within 1–2 days of a sign transition (for example, March 20–21 or September 22–23), the exact degree of the Sun depends on your birth year, time, and city. For degree-exact confirmation across both Western and Vedic charts, generate your free <a href="/kundli">Janam Kundli</a> or <a href="/chat-with-astrologer">consult a verified Vedic astrologer</a>.</p>
    </div>

    <div>
        <h2>Conclusion</h2>
        <p>Your Sun Sign is an inviting first step into astrology—capturing your core spirit and natural strengths. Pair it with your Vedic <a href="/rashi-moon-sign-calculator">Moon Sign (Rashi)</a> and <a href="/rising-ascendant-sign-calculator">Rising Sign (Lagna)</a> for a complete, balanced picture of your life path.</p>
    </div>
</section>
HTML,
                'faqs' => [
                    ['Is Sun Sign different from Moon Sign (Rashi)?', 'Yes! Your Sun Sign is based on your birth date in the solar calendar, while your Vedic Moon Sign (Rashi) depends on the exact position of the Moon at your birth time and place.'],
                    ['Can my Sun Sign help me choose the right career?', 'Your Sun Sign highlights natural strengths, communication style, and leadership traits—helpful for exploring careers where you feel energized. Pair it with your 10th house and Dasha for deeper career insight.'],
                    ['Are certain Sun Signs more compatible for relationships?', 'Signs sharing the same element (Fire with Air, Earth with Water) often feel effortless harmony, though full birth-chart compatibility (Venus, Moon, and Ashtakoota matching) gives a much fuller picture.'],
                    ['How does my Sun Sign affect family relationships?', 'It shapes how you express care, resolve disagreements, and take responsibility at home—helping family members appreciate each other’s communication styles.'],
                    ['Can knowing someone’s Sun Sign help understand their love behavior?', 'Yes, it offers a helpful snapshot of their core values and emotional expression, though real relationship understanding always grows through empathy and honest conversation.'],
                ],
            ],
            'rising-ascendant-sign-calculator' => [
                'h1' => 'Rising Sign (Ascendant) Calculator',
                'subtitle' => 'Find your Rising Sign (Lagna) — the zodiac sign rising on the eastern horizon at your birth — to understand your first impression, life direction, and Vedic house structure.',
                'html' => <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>What Is a Rising Sign (Ascendant / Lagna)?</h2>
        <p>Your <strong>Rising Sign (Ascendant or Lagna)</strong> is the zodiac sign rising on the eastern horizon at the exact moment and place of your birth. While your Sun Sign reflects inner identity and your Moon Sign reflects emotions, your Rising Sign shapes your outward personality, physical presence, life approach, and anchors all 12 houses of your <a href="/kundli">Janam Kundli</a>.</p>
    </div>

    <div>
        <h2>Rising Sign Elements (Fire, Earth, Air &amp; Water)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-3">
            <div class="rounded-2xl bg-orange-50/70 dark:bg-orange-950/30 border border-orange-200/70 dark:border-white/10 p-4"><strong>Fire Risings (Aries, Leo, Sagittarius):</strong> Energetic, expressive, confident, and naturally proactive in new environments.</div>
            <div class="rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/70 dark:border-white/10 p-4"><strong>Earth Risings (Taurus, Virgo, Capricorn):</strong> Calm, reliable, practical, and focused on tangible long-term progress.</div>
            <div class="rounded-2xl bg-sky-50/70 dark:bg-sky-950/30 border border-sky-200/70 dark:border-white/10 p-4"><strong>Air Risings (Gemini, Libra, Aquarius):</strong> Communicative, observant, witty, and thrives on ideas and social connection.</div>
            <div class="rounded-2xl bg-indigo-50/70 dark:bg-indigo-950/30 border border-indigo-200/70 dark:border-white/10 p-4"><strong>Water Risings (Cancer, Scorpio, Pisces):</strong> Intuitive, empathetic, deeply perceptive, and emotionally protective.</div>
        </div>
    </div>

    <div>
        <h2>Degrees of the Rising Sign (Lagna)</h2>
        <ul>
            <li><strong>Early Degrees (0°–9°):</strong> Pure, energetic, beginner-mind expression of the sign.</li>
            <li><strong>Middle Degrees (10°–19°):</strong> Balanced, confident, and strongly centered manifestation.</li>
            <li><strong>Late Degrees (20°–29°):</strong> Mature, nuanced, and transitional energy bridging toward the next sign.</li>
        </ul>
    </div>

    <div>
        <h2>All 12 Rising Signs Explained</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3 text-sm">
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♈ Aries Rising (Mesh):</strong> Direct, bold, quick to act, natural pioneer.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♉ Taurus Rising (Vrishabh):</strong> Steady, calm, artistic, loves comfort &amp; stability.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♊ Gemini Rising (Mithun):</strong> Curious, expressive, youthful, versatile thinker.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♋ Cancer Rising (Kark):</strong> Caring, protective, deeply intuitive, family-rooted.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♌ Leo Rising (Singh):</strong> Warm, radiant, dignified, natural magnetic presence.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♍ Virgo Rising (Kanya):</strong> Neat, thoughtful, analytical, quietly helpful.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♎ Libra Rising (Tula):</strong> Charming, diplomatic, balanced, appreciates beauty.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♏ Scorpio Rising (Vrishchik):</strong> Magnetic, observant, resilient, intensely focused.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♐ Sagittarius Rising (Dhanu):</strong> Optimistic, open-minded, adventurous, truth-seeker.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♑ Capricorn Rising (Makar):</strong> Serious, disciplined, ambitious, quietly authoritative.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♒ Aquarius Rising (Kumbh):</strong> Independent, inventive, humanitarian, original.</div>
            <div class="p-3.5 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>♓ Pisces Rising (Meen):</strong> Gentle, imaginative, empathetic, spiritually attuned.</div>
        </div>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How accurate are online Rising Sign calculators?', 'Accuracy depends directly on your exact birth time and city coordinates because the ascendant shifts roughly every 2 hours.'],
                    ['How do I find my Rising Sign (Lagna)?', 'Enter your exact date of birth, time of birth, and birthplace into the calculator above.'],
                    ['What if I don’t know my birth time?', 'Without an exact birth time, a rising sign cannot be locked with certainty. Tick the "I don’t know my exact birth time" option for a reference estimate or consult a Vedic astrologer for birth-time rectification.'],
                    ['Is my birthday my Rising Sign?', 'No — your birthday determines your Sun Sign, whereas your Rising Sign depends on your exact birth time and location.'],
                    ['Why is Rising Sign more important than Sun Sign in Vedic astrology?', 'In Vedic astrology, the Lagna anchors all 12 houses and shows which planets act as benefics or challengers in your personal birth chart.'],
                ],
            ],
            'rashi-moon-sign-calculator' => [
                'h1' => 'Rashi (Moon Sign) Calculator',
                'subtitle' => 'Find your Vedic Moon Sign (Janam Rashi) using your date, time, and city of birth—essential for daily Rashifal, Kundli Matching, and Sade Sati.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Is Janam Rashi (Moon Sign)?</h2>
        <p>In Vedic astrology, your <strong>Rashi (Moon Sign)</strong> is the zodiac sign occupied by the Moon at the exact moment of your birth. While your Sun Sign reflects outward identity, your Moon Sign governs your mind, emotions, instincts, daily habits, and how you respond to life changes.</p>
    </div>
    <div>
        <h2>Why Moon Sign Matters in Vedic Astrology</h2>
        <ul>
            <li><strong>Daily Rashifal:</strong> Traditional Vedic daily, weekly, monthly, and yearly <a href="/horoscope/daily-horoscope">horoscopes</a> are calculated from your Moon Sign.</li>
            <li><strong>Marriage Compatibility:</strong> Ashtakoota 36 Guna Milan compares both partners’ Moon Signs and Nakshatras in <a href="/kundli-matching">Kundli Matching</a>.</li>
            <li><strong>Saturn Transits:</strong> <a href="/shani-sade-sati-calculator">Shani Sade Sati</a> and Small Panoti (Dhaiya) are read directly from your natal Moon Sign.</li>
            <li><strong>Naming Syllable:</strong> Your Moon’s Nakshatra Pada suggests traditional Vedic starting letters for naming ceremonies.</li>
        </ul>
    </div>
    <div>
        <h2>12 Vedic Rashis &amp; Their Ruling Planets</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2 font-semibold">Rashi (English / Hindi)</th><th class="px-4 py-2 font-semibold">Ruling Planet</th><th class="px-4 py-2 font-semibold">Element</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-1.5">Aries (Mesh)</td><td class="px-4 py-1.5">Mars</td><td class="px-4 py-1.5">Fire</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5">Taurus (Vrishabh)</td><td class="px-4 py-1.5">Venus</td><td class="px-4 py-1.5">Earth</td></tr>
                    <tr><td class="px-4 py-1.5">Gemini (Mithun)</td><td class="px-4 py-1.5">Mercury</td><td class="px-4 py-1.5">Air</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5">Cancer (Kark)</td><td class="px-4 py-1.5">Moon</td><td class="px-4 py-1.5">Water</td></tr>
                    <tr><td class="px-4 py-1.5">Leo (Singh)</td><td class="px-4 py-1.5">Sun</td><td class="px-4 py-1.5">Fire</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5">Virgo (Kanya)</td><td class="px-4 py-1.5">Mercury</td><td class="px-4 py-1.5">Earth</td></tr>
                    <tr><td class="px-4 py-1.5">Libra (Tula)</td><td class="px-4 py-1.5">Venus</td><td class="px-4 py-1.5">Air</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5">Scorpio (Vrishchik)</td><td class="px-4 py-1.5">Mars</td><td class="px-4 py-1.5">Water</td></tr>
                    <tr><td class="px-4 py-1.5">Sagittarius (Dhanu)</td><td class="px-4 py-1.5">Jupiter</td><td class="px-4 py-1.5">Fire</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5">Capricorn (Makar)</td><td class="px-4 py-1.5">Saturn</td><td class="px-4 py-1.5">Earth</td></tr>
                    <tr><td class="px-4 py-1.5">Aquarius (Kumbh)</td><td class="px-4 py-1.5">Saturn</td><td class="px-4 py-1.5">Air</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5">Pisces (Meen)</td><td class="px-4 py-1.5">Jupiter</td><td class="px-4 py-1.5">Water</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
HTML,
                'faqs' => [
                    ['Should I read my horoscope by Sun Sign or Moon Sign?', 'Traditional Vedic horoscopes (Rashifal) are read by your Moon Sign (Janam Rashi), because the Moon reflects how daily transits touch your mind and real-life events.'],
                    ['How often does the Moon change signs?', 'The Moon stays in one zodiac sign for roughly 2.25 days (54 hours), which is why exact birth time matters if you were born on a transition day.'],
                    ['Can my Moon Sign and Sun Sign be different?', 'Yes, most people have different Sun, Moon, and Rising (Lagna) signs—together they form your core astrological profile.'],
                    ['Is Moon Sign the same as Janam Rashi?', 'Yes—Janam Rashi is the Sanskrit/Vedic term for the zodiac sign occupied by the Moon at your birth.'],
                    ['Does birthplace affect my Moon Sign?', 'Birthplace sets your local timezone offset and coordinates, which keeps the Moon’s exact longitude accurate when the Moon is near a sign border.'],
                ],
            ],
            'dasha-calculator' => [
                'h1' => 'Vimshottari Dasha Calculator',
                'subtitle' => 'Find your active Mahadasha and complete 120-year 9-planet Vimshottari Dasha sequence with birth-balance dates, Antardasha & Pratyantar Dasha guides, and balanced remedies.',
                'html' => <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>Vimshottari Dasha Meaning</h2>
        <p><strong>Vimshottari Dasha</strong> is Vedic astrology’s most widely used timing system. Dividing human life into a <strong>120-year cycle</strong> across 9 planetary periods (Mahadashas), it is anchored by the Moon’s exact birth Nakshatra and explains why specific phases highlight growth, marriage, career shifts, or inner reflection.</p>
    </div>

    <div>
        <h2>9 Planetary Mahadasha Durations</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold">Planet</th><th class="px-4 py-2.5 font-semibold">Years</th><th class="px-4 py-2.5 font-semibold">Key Themes</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2 font-medium">Ketu</td><td class="px-4 py-2">7</td><td class="px-4 py-2">Detachment, intuition, spiritual focus</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Venus</td><td class="px-4 py-2">20</td><td class="px-4 py-2">Love, comfort, arts, marriage</td></tr>
                    <tr><td class="px-4 py-2 font-medium">Sun</td><td class="px-4 py-2">6</td><td class="px-4 py-2">Authority, confidence, leadership</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Moon</td><td class="px-4 py-2">10</td><td class="px-4 py-2">Emotions, home, creativity</td></tr>
                    <tr><td class="px-4 py-2 font-medium">Mars</td><td class="px-4 py-2">7</td><td class="px-4 py-2">Energy, courage, property, ambition</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Rahu</td><td class="px-4 py-2">18</td><td class="px-4 py-2">Ambition, foreign growth, breakthroughs</td></tr>
                    <tr><td class="px-4 py-2 font-medium">Jupiter</td><td class="px-4 py-2">16</td><td class="px-4 py-2">Wisdom, wealth, family blessings</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Saturn</td><td class="px-4 py-2">19</td><td class="px-4 py-2">Discipline, karma, long-term mastery</td></tr>
                    <tr><td class="px-4 py-2 font-medium">Mercury</td><td class="px-4 py-2">17</td><td class="px-4 py-2">Intellect, business, communication</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Impact of All 9 Mahadashas</h2>
        <ul>
            <li><strong>Sun (6 yrs):</strong> Confidence, visibility, leadership; guard against ego clashes.</li>
            <li><strong>Moon (10 yrs):</strong> Emotional depth, family focus, creativity; avoid overthinking.</li>
            <li><strong>Mars (7 yrs):</strong> Drive, property, bold action; channel anger calmly.</li>
            <li><strong>Rahu (18 yrs):</strong> Ambition, innovation, foreign opportunities; stay grounded in ethics.</li>
            <li><strong>Jupiter (16 yrs):</strong> Wisdom, education, marriage &amp; prosperity; avoid complacency.</li>
            <li><strong>Saturn (19 yrs):</strong> Steady rewards, responsibility, discipline; patience is essential.</li>
            <li><strong>Mercury (17 yrs):</strong> Business, communication, skills; watch scattered focus.</li>
            <li><strong>Ketu (7 yrs):</strong> Spiritual insight, letting go, deep research; nurture close ties.</li>
            <li><strong>Venus (20 yrs):</strong> Romance, comfort, luxury, arts; balance indulgence wisely.</li>
        </ul>
    </div>

    <div>
        <h2>Antardasha &amp; Pratyantar Dasha</h2>
        <p>Each <strong>Mahadasha</strong> (major period) is subdivided into 9 <strong>Antardashas</strong> (Bhukti / sub-periods), and each Antardasha into 9 <strong>Pratyantar Dashas</strong> for finer event timing across career, marriage, and finances.</p>
    </div>

    <div>
        <h2>How to Evaluate If a Mahadasha Is Favorable</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2.5 font-semibold">Factor</th><th class="px-4 py-2.5 font-semibold">Favorable</th><th class="px-4 py-2.5 font-semibold">Challenging</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2 font-medium">House Placement</td><td class="px-4 py-2">Kendra (1,4,7,10) / Trikona (5,9)</td><td class="px-4 py-2">Dusthana (6,8,12) without support</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Sign Strength</td><td class="px-4 py-2">Own, exalted, or friendly sign</td><td class="px-4 py-2">Debilitated or enemy sign</td></tr>
                    <tr><td class="px-4 py-2 font-medium">Benefic Aspects</td><td class="px-4 py-2">Aspected by Jupiter, Venus, Mercury</td><td class="px-4 py-2">Heavy unmitigated malefic pressure</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2 font-medium">Navamsa (D9)</td><td class="px-4 py-2">Strong D9 placement</td><td class="px-4 py-2">Weak D9 dignity</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Simple Remedies for Challenging Mahadashas</h2>
        <ul>
            <li><strong>Rahu Mahadasha:</strong> Practice honesty, avoid shortcuts, stay consistent with meditation.</li>
            <li><strong>Shani (Saturn) Mahadasha:</strong> Value hard work, discipline, punctuality, and service to elders.</li>
            <li><strong>Ketu Mahadasha:</strong> Journaling, mindfulness, and gratitude soften detachment phases.</li>
        </ul>
    </div>
</section>
HTML,
                'faqs' => [
                    ['Is Vimshottari Dasha the same as Mahadasha?', 'Vimshottari Dasha is the 120-year timing system, while each of the 9 major planetary chapters inside it is called a Mahadasha.'],
                    ['How do I know which Mahadasha is currently running?', 'Enter your date, time, and place of birth above—your active period is automatically marked "Active Now".'],
                    ['How is Mercury Mahadasha generally experienced?', 'Lasting 17 years, Mercury Mahadasha supports communication, education, business, analytics, and networking when well placed.'],
                    ['What comes after Saturn Mahadasha?', 'In the Vimshottari sequence, Saturn (19 yrs) is always followed by Mercury Mahadasha (17 yrs).'],
                    ['What comes after Rahu Mahadasha?', 'Rahu Mahadasha (18 yrs) is always followed by Jupiter (Guru) Mahadasha (16 yrs).'],
                    ['What happens during Saturn Mahadasha?', 'Saturn rewards patience, ethical work, and long-term discipline while restructuring weak habits.'],
                    ['How can I navigate a challenging Rahu Mahadasha?', 'Stay grounded, avoid impulsive speculation, practice mindfulness, and seek chart-specific guidance from a verified Vedic astrologer.'],
                ],
            ],
            'nakshatra-birth-star-calculator' => [
                'h1' => 'Nakshatra (Birth Star) Calculator',
                'subtitle' => 'Discover your Vedic birth Nakshatra, Pada (quarter), ruling planet, presiding deity, and auspicious naming syllables instantly.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Is a Nakshatra (Birth Star)?</h2>
        <p>In Vedic astrology, the 360° zodiac is divided into <strong>27 Nakshatras (lunar mansions)</strong> of <strong>13°20′</strong> each. Your birth Nakshatra is the lunar mansion occupied by the Moon at birth. It adds deeper psychological precision beyond your Rashi, revealing core instincts, emotional rhythm, and your starting <a href="/dasha-calculator">Vimshottari Dasha</a>.</p>
    </div>
    <div>
        <h2>What Are the 4 Padas of a Nakshatra?</h2>
        <p>Each Nakshatra is divided into <strong>4 equal quarters (Padas)</strong> of <strong>3°20′</strong> each, totaling 108 Padas across the zodiac. Every Pada maps to a specific Navamsa (D9) sign and an auspicious starting syllable (<em>Akshara</em>) traditionally used in baby naming ceremonies.</p>
    </div>
    <div>
        <h2>9 Planetary Lords &amp; Their Nakshatras</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2 font-semibold">Ruling Planet</th><th class="px-4 py-2 font-semibold">Nakshatras</th><th class="px-4 py-2 font-semibold">Dasha Years</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-1.5 font-medium">Ketu</td><td class="px-4 py-1.5">Ashwini, Magha, Mula</td><td class="px-4 py-1.5">7 yrs</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-medium">Venus</td><td class="px-4 py-1.5">Bharani, Purva Phalguni, Purva Ashadha</td><td class="px-4 py-1.5">20 yrs</td></tr>
                    <tr><td class="px-4 py-1.5 font-medium">Sun</td><td class="px-4 py-1.5">Krittika, Uttara Phalguni, Uttara Ashadha</td><td class="px-4 py-1.5">6 yrs</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-medium">Moon</td><td class="px-4 py-1.5">Rohini, Hasta, Shravana</td><td class="px-4 py-1.5">10 yrs</td></tr>
                    <tr><td class="px-4 py-1.5 font-medium">Mars</td><td class="px-4 py-1.5">Mrigashira, Chitra, Dhanishta</td><td class="px-4 py-1.5">7 yrs</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-medium">Rahu</td><td class="px-4 py-1.5">Ardra, Swati, Shatabhisha</td><td class="px-4 py-1.5">18 yrs</td></tr>
                    <tr><td class="px-4 py-1.5 font-medium">Jupiter</td><td class="px-4 py-1.5">Punarvasu, Vishakha, Purva Bhadrapada</td><td class="px-4 py-1.5">16 yrs</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-medium">Saturn</td><td class="px-4 py-1.5">Pushya, Anuradha, Uttara Bhadrapada</td><td class="px-4 py-1.5">19 yrs</td></tr>
                    <tr><td class="px-4 py-1.5 font-medium">Mercury</td><td class="px-4 py-1.5">Ashlesha, Jyeshtha, Revati</td><td class="px-4 py-1.5">17 yrs</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How many Padas are in each Nakshatra?', 'Every Nakshatra has 4 Padas (quarters) of 3°20′ each, giving 108 total Padas across the 27 Nakshatras.'],
                    ['How do Nakshatras affect Vimshottari Dasha?', 'The ruling planet of your birth Nakshatra sets your starting Mahadasha, and the remaining degree inside that Nakshatra determines its birth balance.'],
                    ['Is Nakshatra used in marriage matching?', 'Yes—Ashtakoota 36 Guna Milan compares both partners’ birth Nakshatras for emotional harmony, temperament, and Nadi compatibility.'],
                    ['Can two people share the same Moon Sign but different Nakshatras?', 'Yes! Each Rashi (30°) spans roughly 2.25 Nakshatras, so people with the same Moon Sign can have very different birth stars and traits.'],
                    ['Do I need exact birth time for my Nakshatra?', 'Exact birth time is recommended because the Moon changes Nakshatra roughly once every 24 hours.'],
                ],
            ],
            'mangal-dosha-calculator' => [
                'h1' => 'Mangal Dosha Calculator – Check Manglik Dosh Online',
                'subtitle' => 'Check whether Mars creates Mangal Dosha (Kuja Dosha) across your Lagna and Moon charts instantly, with house-by-house effects, natural cancellation rules, and balanced Vedic remedies for marriage harmony.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Does Manglik Dosha Mean?</h2>
        <p><strong>Mangal Dosha (Kuja Dosha)</strong> occurs in Vedic astrology when Mars (Mangal) occupies the <strong>1st, 2nd, 4th, 7th, 8th, or 12th house</strong> from the Ascendant (Lagna), Moon (Chandra), or Venus (Shukra). Mars represents courage, passion, drive, and assertiveness—when strongly placed in relationship-sensitive houses without balancing aspects, it can create ego friction or delays in marriage.</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
            <div class="p-4 rounded-2xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/80 dark:border-rose-800/40">
                <h3 class="text-sm font-bold text-rose-800 dark:text-rose-200 mb-1">High / Poorna Manglik</h3>
                <p class="text-xs leading-relaxed">Mars sits in Manglik houses across <strong>all three charts</strong> (Lagna, Moon, and Venus). Requires careful compatibility matching and remedies.</p>
            </div>
            <div class="p-4 rounded-2xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/40">
                <h3 class="text-sm font-bold text-amber-800 dark:text-amber-200 mb-1">Double Manglik</h3>
                <p class="text-xs leading-relaxed">Mars influences Manglik houses from both the <strong>Ascendant (Lagna) and Moon charts</strong>. Check Jupiter/Venus aspects for cancellation.</p>
            </div>
            <div class="p-4 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/80 dark:border-emerald-800/40">
                <h3 class="text-sm font-bold text-emerald-800 dark:text-emerald-200 mb-1">Low / Anshik Manglik</h3>
                <p class="text-xs leading-relaxed">Mars appears in a Manglik house from <strong>only one chart</strong>. Usually mild and naturally softened by maturity or simple Tuesday practices.</p>
            </div>
        </div>
        <p class="mt-3 text-sm">Want a detailed chart-level confirmation? You can <a href="/chat-with-astrologer">chat with expert Vedic astrologers</a> anytime.</p>
    </div>

    <div>
        <h2>What Are the Effects of Mangal in Different Houses?</h2>
        <p>The influence of Mars depends heavily on which house it occupies in your Janam Kundli. Here are the classic interpretations:</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/80 dark:border-white/10">
                <h3 class="text-sm font-bold text-surya-red dark:text-surya-gold mb-2">Mangal in 1st House</h3>
                <ul class="list-disc pl-4 space-y-1 text-xs">
                    <li>High energy &amp; assertiveness</li>
                    <li>Dominating behaviour at times</li>
                    <li>Ego clashes if patience lacks</li>
                </ul>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/80 dark:border-white/10">
                <h3 class="text-sm font-bold text-surya-red dark:text-surya-gold mb-2">Mangal in 2nd House</h3>
                <ul class="list-disc pl-4 space-y-1 text-xs">
                    <li>Direct or blunt speech patterns</li>
                    <li>Occasional family disagreements</li>
                    <li>Need for disciplined budgeting</li>
                </ul>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/80 dark:border-white/10">
                <h3 class="text-sm font-bold text-surya-red dark:text-surya-gold mb-2">Mangal in 4th House</h3>
                <ul class="list-disc pl-4 space-y-1 text-xs">
                    <li>Restlessness inside the home</li>
                    <li>Domestic or property friction</li>
                    <li>Deep inner emotional intensity</li>
                </ul>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/80 dark:border-white/10">
                <h3 class="text-sm font-bold text-surya-red dark:text-surya-gold mb-2">Mangal in 7th House</h3>
                <ul class="list-disc pl-4 space-y-1 text-xs">
                    <li>Delays in marriage decisions</li>
                    <li>Ego friction with partners</li>
                    <li>Strong drive in partnerships</li>
                </ul>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/80 dark:border-white/10">
                <h3 class="text-sm font-bold text-surya-red dark:text-surya-gold mb-2">Mangal in 8th House</h3>
                <ul class="list-disc pl-4 space-y-1 text-xs">
                    <li>Adjustments with in-laws</li>
                    <li>Sudden financial ups &amp; downs</li>
                    <li>Intense emotional transformations</li>
                </ul>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/80 dark:border-white/10">
                <h3 class="text-sm font-bold text-surya-red dark:text-surya-gold mb-2">Mangal in 12th House</h3>
                <ul class="list-disc pl-4 space-y-1 text-xs">
                    <li>Hidden stress or sleep restlessness</li>
                    <li>High impulse expenses</li>
                    <li>Private emotional struggles</li>
                </ul>
            </div>
        </div>
    </div>

    <div>
        <h2>How to Check Manglik Dosha in 5 Simple Steps</h2>
        <ol class="list-decimal pl-5 space-y-2 text-sm">
            <li>Generate your accurate birth chart using our <a href="/kundli">Free Janam Kundli</a> tool with exact date, time, and city.</li>
            <li>Locate <strong>Mars (Ma / Mangal)</strong> in the Lagna (D1) chart and check if it sits in houses <strong>1, 2, 4, 7, 8, or 12</strong>.</li>
            <li>Repeat the same check from your <strong>Moon (Chandra) chart</strong> and Venus placement.</li>
            <li>Verify natural cancellations—such as Mars in <strong>Aries, Scorpio, or Capricorn</strong>, or benefic aspects from <strong>Jupiter or Venus</strong>.</li>
            <li>Compare both partners together using <a href="/kundli-matching">36 Guna Kundli Matching</a> or consult a senior Vedic astrologer.</li>
        </ol>
    </div>

    <div>
        <h2>Classic Natural Cancellation Rules (Dosha Bhang)</h2>
        <ul class="list-disc pl-5 space-y-1.5 text-sm">
            <li><strong>Own or Exalted Sign:</strong> Mars placed in <strong>Aries, Scorpio</strong> (own signs), or <strong>Capricorn</strong> (exalted sign) neutralizes harsh Dosha effects.</li>
            <li><strong>Sign-Specific Exceptions:</strong> Mars in Gemini or Virgo in the 2nd house, or Taurus/Libra in the 12th house, softens Manglik influence.</li>
            <li><strong>Jupiter Aspect:</strong> Strong aspect or conjunction with Jupiter (Guru) cools fiery Martian energy significantly.</li>
            <li><strong>Both Partners Manglik:</strong> When both bride and groom share comparable Manglik placements, the Dosha mutually balances out.</li>
        </ul>
    </div>

    <div>
        <h2>Traditional Manglik Dosha Remedies</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
            <div class="p-5 rounded-2xl bg-amber-50/50 dark:bg-white/5 border border-amber-200/70 dark:border-white/10">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Remedies for Male</h3>
                <ul class="list-disc pl-4 space-y-1.5 text-xs leading-relaxed">
                    <li>Worship Lord Hanuman, observe simple Tuesday fasts, and recite <em>Hanuman Chalisa</em> regularly.</li>
                    <li>Recite <em>Mangal Stotra</em> or donate blood (if medically eligible) to channel Martian energy positively.</li>
                    <li>Redirect excess drive into disciplined fitness, sports, or structured physical routines.</li>
                    <li>Under expert guidance, perform traditional Vedic rituals like Arka Vivah or Mangal Shanti puja if strongly advised.</li>
                </ul>
            </div>
            <div class="p-5 rounded-2xl bg-rose-50/50 dark:bg-white/5 border border-rose-200/70 dark:border-white/10">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Remedies for Female</h3>
                <ul class="list-disc pl-4 space-y-1.5 text-xs leading-relaxed">
                    <li>Perform Monday prayers or Abhishek to Lord Shiva for emotional calmness and marital harmony.</li>
                    <li>Recite <em>Balkand</em> of Ramcharitmanas or <em>Hanuman Chalisa</em> with steady devotion.</li>
                    <li>Donate red lentils (masoor dal), jaggery, or red cloth to the needy on Tuesdays.</li>
                    <li>Consult an experienced Acharya before opting for traditional symbolic rituals such as Kumbh Vivah.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How do I know if I have Mangal Dosha?', 'Check whether Mars occupies the 1st, 2nd, 4th, 7th, 8th, or 12th house from your Lagna (Ascendant), Moon, or Venus chart. Our free calculator gives an instant Lagna and Moon check, and you can confirm exact degrees in your full Janam Kundli.'],
                    ['Which deity helps balance Mangal Dosha?', 'Lord Hanuman is traditionally worshipped to balance the fiery energy of Mars. Reciting Hanuman Chalisa and staying calm and disciplined on Tuesdays are widely recommended remedies.'],
                    ['Which dosha affects marriage the most?', 'Mangal Dosha (Kuja Dosha) is the most discussed marriage-related yoga because Mars can heighten ego friction or impatience if unmatched. Always evaluate the entire chart and 36 Guna Milan together.'],
                    ['In which house is Mars most sensitive for marriage?', 'Among the Manglik houses (1, 2, 4, 7, 8, and 12), the 7th house directly governs marriage and partnerships, and the 8th house governs in-laws and shared stability—so these receive the closest review.'],
                    ['What cancels Mangal Dosha naturally?', 'Mars in Aries, Scorpio, or Capricorn, benefic aspects from Jupiter or Venus, specific sign exceptions in the 2nd or 12th house, and matching with another Manglik chart are classic cancellation factors.'],
                    ['Can a Manglik marry a non-Manglik?', 'Yes! Many Manglik combinations are neutralized by planetary cancellations, strong Navamsa (D9) compatibility, or mature communication and mutual respect.'],
                    ['How accurate is an online Mangal Dosha Calculator?', 'Online calculators quickly flag Mars placement from Lagna and Moon signs using mean longitudes. For final marriage decisions, verify exact city latitude/longitude and planetary aspects with a qualified Vedic astrologer.'],
                ],
            ],
            'shani-sade-sati-calculator' => [
                'h1' => 'Shani Sade Sati Calculator',
                'subtitle' => 'Check your current 7.5-year Saturn (Shani) Sade Sati phase—Rising, Peak, or Setting—and Small Panoti using live Saturn transit data.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Is Shani Sade Sati?</h2>
        <p><strong>Sade Sati</strong> is the 7.5-year transit cycle when Saturn (Shani) moves through the <strong>12th, 1st, and 2nd signs</strong> from your natal <a href="/rashi-moon-sign-calculator">Moon Sign (Janam Rashi)</a>. Because Saturn spends roughly 2.5 years in each sign, three consecutive signs create a 7.5-year period focused on maturity, patience, accountability, and lasting foundations.</p>
    </div>
    <div>
        <h2>The 3 Phases of Shani Sade Sati</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
            <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 border border-amber-200/70 dark:border-white/10 p-4">
                <div class="font-bold text-surya-red dark:text-surya-gold">1. Rising Phase (12th)</div>
                <p class="text-sm mt-1">Encourages clearing wasteful habits, managing expenses carefully, prioritizing sleep, and preparing for change.</p>
            </div>
            <div class="rounded-2xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/70 dark:border-rose-800/40 p-4">
                <div class="font-bold text-rose-700 dark:text-rose-300">2. Peak Phase (1st / Moon)</div>
                <p class="text-sm mt-1">The most transformative phase—builds resilience, emotional steadiness, honesty, and disciplined self-reliance.</p>
            </div>
            <div class="rounded-2xl bg-sky-50/70 dark:bg-sky-950/30 border border-sky-200/70 dark:border-sky-800/40 p-4">
                <div class="font-bold text-sky-800 dark:text-sky-300">3. Setting Phase (2nd)</div>
                <p class="text-sm mt-1">Pressure gradually eases—supports financial stabilization, family responsibility, and steady rewards for honest effort.</p>
            </div>
        </div>
    </div>
    <div>
        <h2>What Is Small Panoti (Dhaiya)?</h2>
        <p>Outside Sade Sati, Saturn also creates two 2.5-year periods called <strong>Dhaiya</strong>: <strong>Kantaka Shani</strong> (4th house from Moon) and <strong>Ashtama Shani</strong> (8th house from Moon). Balanced routines, humility, and ethical work help you navigate both smoothly.</p>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How long does Shani Sade Sati last?', 'Sade Sati lasts approximately 7.5 years—about 2.5 years in each of the three signs around your natal Moon Sign.'],
                    ['Is Sade Sati always bad?', 'No. Saturn rewards patience, integrity, and hard work; many people achieve career breakthroughs, property, or marriage during Sade Sati.'],
                    ['Which phase of Sade Sati is most intense?', 'The Peak (2nd) phase, when Saturn passes directly over your natal Moon, is traditionally considered the most reflective and transformative.'],
                    ['How often does Sade Sati occur in a lifetime?', 'Since Saturn takes about 29.5 years to orbit the zodiac, most people experience Sade Sati roughly two to three times in a lifetime.'],
                    ['What are simple everyday remedies during Sade Sati?', 'Practice honesty, punctuality, service to elders or people in need, regular meditation, and avoid impulsive financial shortcuts.'],
                ],
            ],
            'moon-phase-calculator' => [
                'h1' => 'Moon Phase Calculator',
                'subtitle' => 'Check the exact Moon Phase, degree sector, illumination percentage, lunar age, and Vedic Paksha (Shukla or Krishna) for your birth date or any date.',
                'html' => '<section class="space-y-6">
<h2>Moon Phase Calculator: Understanding Lunar Cycles</h2>
<p>In Indian homes, <strong>Amavasya</strong> (New Moon) and <strong>Purnima</strong> (Full Moon) have always held deep spiritual and cultural significance. From fasting and festivals to daily Panchang planning, traditional wisdom has long honored the Moon’s rhythm. With the <strong>Surya Path Kundli Moon Phase Calculator</strong>, you can discover your birth Moon phase in seconds and understand how lunar cycles reflect emotional energy and focus.</p>

<h2>What are the Moon Phases?</h2>
<p>The Moon does not produce its own light—what we see from Earth is sunlight reflecting off its surface at changing angles as it orbits us. A complete lunar cycle (synodic month) from New Moon to Full Moon and back lasts roughly <strong>29.53 days</strong>.</p>
<p>Throughout history, cultures across India and the world followed this 29.5-day rhythm for agriculture, rituals, emotional balance, and planning major milestones. There are <strong>eight main Moon phases</strong>, each lasting around 3–4 days and carrying a distinct symbolic quality.</p>

<h2>What are All the Moon Phases?</h2>
<p>Each of the eight phases represents a stage of growth, peak clarity, reflection, or release:</p>

<h3>New Moon (Amavasya)</h3>
<ul>
<li><strong>Degree Sector:</strong> 337.5° – 22.5° (Phase #1)</li>
<li>The Moon lies between Earth and the Sun, appearing dark in the sky—a symbolic reset button for stillness, prayer, journaling, and setting clear intentions.</li>
<li>In Vedic tradition, Amavasya is respected for introspection, ancestral remembrance, and quiet fresh starts rather than rushed action.</li>
</ul>

<h3>Waxing Crescent</h3>
<ul>
<li><strong>Degree Sector:</strong> 22.5° – 67.5° (Phase #2)</li>
<li>A delicate crescent grows brighter each evening, encouraging patience, learning, and taking small, steady steps toward your goals.</li>
<li>Energy begins rising—ideal for building daily habits such as yoga, reading, meditation, or focused planning.</li>
</ul>

<h3>First Quarter</h3>
<ul>
<li><strong>Degree Sector:</strong> 67.5° – 112.5° (Phase #3)</li>
<li>Half-illuminated and decisive, this phase highlights commitment, problem-solving, and taking courageous action despite obstacles.</li>
<li>A strong window for making decisions, tackling tough conversations, and moving projects from idea to execution.</li>
</ul>

<h3>Waxing Gibbous</h3>
<ul>
<li><strong>Degree Sector:</strong> 112.5° – 157.5° (Phase #4)</li>
<li>Almost full, this phase invites you to refine, review, and polish what you have already built before the peak arrives.</li>
<li>Stay grounded, seek trusted feedback, and avoid impulsive leaps while building final momentum.</li>
</ul>

<h3>Full Moon (Purnima)</h3>
<ul>
<li><strong>Degree Sector:</strong> 157.5° – 202.5° (Phase #5)</li>
<li>The Moon shines completely bright, symbolizing clarity, intuition, emotional depth, and the culmination of efforts begun at the New Moon.</li>
<li>In India, Purnima is widely observed for gratitude, fasting, spiritual practices, and reflection. Across global lunar calendars, seasonal Full Moons also carry traditional nature names such as the <strong>Flower Moon</strong> (May) and <strong>Harvest Moon</strong> (September).</li>
</ul>

<h3>Waning Gibbous</h3>
<ul>
<li><strong>Degree Sector:</strong> 202.5° – 247.5° (Phase #6)</li>
<li>Just past peak brightness, this phase favors gratitude, sharing wisdom, teaching, and reviewing lessons learned.</li>
<li>Just as Panchangs and farming calendars follow seasonal Moons throughout the year, the Waning Gibbous reminds you to slow down and realign.</li>
</ul>

<h3>Last Quarter</h3>
<ul>
<li><strong>Degree Sector:</strong> 247.5° – 292.5° (Phase #7)</li>
<li>Half-lit again as light fades, the Last Quarter encourages releasing old habits, clearing emotional clutter, and creating healthy boundaries.</li>
<li>A balanced phase for honest reflection, forgiveness, and simplifying commitments.</li>
</ul>

<h3>Waning Crescent</h3>
<ul>
<li><strong>Degree Sector:</strong> 292.5° – 337.5° (Phase #8)</li>
<li>The final silver sliver before the next New Moon calls for deep rest, recovery, surrender, and quiet spiritual closure.</li>
<li>Prioritize sleep, calm routines, and gentle preparation before the next lunar cycle begins.</li>
</ul>

<h2>Which Zodiac Sign is affected the most by changing Moon Phases?</h2>
<p>In both Vedic and Western astrology, <strong>Cancer (Karka)</strong> is ruled directly by the Moon (Chandra), making Cancer natives especially sensitive to lunar shifts in mood, intuition, and family harmony. Water signs (<strong>Scorpio</strong> and <strong>Pisces</strong>) and anyone with a prominent natal Moon placement also tend to notice Purnima and Amavasya cycles more vividly.</p>

<h2>What is the Moon cycle?</h2>
<p>The Moon cycle—formally called a <strong>synodic month</strong>—measures the time between two consecutive New Moons (~29.53 days). In Vedic Panchang, it is divided into <strong>Shukla Paksha</strong> (the waxing bright fortnight from Amavasya to Purnima) and <strong>Krishna Paksha</strong> (the waning dark fortnight from Purnima to Amavasya), spanning 30 lunar days (Tithis).</p>

<h3>Moon age</h3>
<p><strong>Moon age</strong> counts the exact number of days elapsed since the previous New Moon (0 to 29.5 days). Day 0 marks Amavasya, roughly day 7 marks First Quarter, day 14.8 marks Purnima, and day 22 marks Last Quarter.</p>

<h3>When will the Moon be visible tonight?</h3>
<p>Moonrise changes by roughly 50 minutes every day. Waxing phases (Crescent and First Quarter) are easiest to spot in the afternoon and evening sky, Full Moon rises around sunset and stays visible all night, and Waning phases appear late at night into early morning.</p>

<h2>What is the best time to see the Moon?</h2>
<p>The clearest view usually comes right after sunset during Waxing phases or shortly after moonrise when the Moon appears golden near the horizon. Using binoculars or a small telescope along the terminator (the shadow line separating light and dark) reveals dramatic lunar craters.</p>

<h3>Which Moon phase is best for stargazing?</h3>
<p>The <strong>New Moon (Amavasya)</strong> is the best phase for stargazing because there is no bright moonlight washing out faint stars, planets, and constellations.</p>

<h2>Conclusion</h2>
<p>Understanding your birth Moon phase connects astronomy with timeless lunar wisdom. Whether you explore Amavasya for quiet intention-setting or Purnima for clarity and gratitude, tracking the lunar cycle helps you move with a calmer, more intentional rhythm. For a deeper personalized view of your Moon sign (Rashi), Nakshatra, and planetary Dashas, explore your <a href="/kundli">Free Janam Kundli</a> on Surya Path Kundli.</p>
</section>',
                'faqs' => [
                    ['Which moon phase are soulmates?', 'Traditional lunar astrology does not restrict soulmates to a single phase; instead, complementary phases (like New Moon with Full Moon) or matching emotional rhythm are often viewed as deeply supportive. For marriage compatibility, check 36 Guna Kundli Matching.'],
                    ['Which phase of the moon will be today?', 'Enter today’s date in the Surya Path Kundli Moon Phase Calculator above to instantly see today’s exact Moon phase, illumination percentage, lunar age, and Vedic Paksha.'],
                    ['How do Moon phases differ between Shukla and Krishna Paksha?', 'Shukla Paksha is the waxing bright fortnight moving from New Moon (Amavasya) to Full Moon (Purnima), while Krishna Paksha is the waning fortnight returning from Full Moon to New Moon.'],
                    ['Is Waning Gibbous a Full Moon?', 'No. Waning Gibbous comes right after the Full Moon when illumination drops below 100% down toward the half-lit Last Quarter phase.'],
                    ['How do Moon phases affect family relationships and career decisions?', 'Many people use waxing phases (Shukla Paksha) for starting new initiatives and teamwork, Full Moon for clarity and important discussions, and waning phases (Krishna Paksha) for review, decluttering, and completing pending work.'],
                ],
            ],
            'birth-natal-chart-calculator' => [
                'h1' => 'Birth / Natal Chart Calculator',
                'subtitle' => 'Generate your North Indian sidereal Janam Kundli chart with Sun Sign, Moon Sign, Rising Sign (Lagna), Nakshatra, and all 9 planetary houses.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Is a Birth (Natal) Chart?</h2>
        <p>Your <strong>Birth Chart (Janam Kundli)</strong> is a snapshot of the sky at the exact date, time, and city you were born. In Vedic astrology, it uses the sidereal zodiac (Lahiri ayanamsha) to place the <strong>Ascendant (Lagna)</strong> and all <strong>9 Grahas</strong> across the 12 houses of life.</p>
    </div>
    <div>
        <h2>Understanding Your Big Three &amp; 12 Houses</h2>
        <ul>
            <li><strong>Ascendant (Lagna):</strong> Anchors House 1—your vitality, appearance, and first impressions.</li>
            <li><strong>Moon Sign (Rashi):</strong> Reveals emotional instincts, mind, and inner comfort.</li>
            <li><strong>Sun Sign (Surya Rashi):</strong> Highlights purpose, confidence, and vitality.</li>
            <li><strong>Nakshatra:</strong> Pinpoints your lunar mansion and starting <a href="/dasha-calculator">Vimshottari Dasha</a>.</li>
        </ul>
    </div>
    <div>
        <h2>Quick Guide to the 12 Vedic Houses</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2 font-semibold">Houses</th><th class="px-4 py-2 font-semibold">Key Life Areas</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-1.5 font-medium">1st, 5th, 9th (Trikona)</td><td class="px-4 py-1.5">Identity, creativity, intellect, dharma, fortune &amp; blessings</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-medium">1st, 4th, 7th, 10th (Kendra)</td><td class="px-4 py-1.5">Self, home/peace, marriage/partnerships, career &amp; reputation</td></tr>
                    <tr><td class="px-4 py-1.5 font-medium">2nd, 6th, 10th (Artha)</td><td class="px-4 py-1.5">Wealth/speech, daily work/service, public achievement</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-medium">3rd, 7th, 11th (Kama)</td><td class="px-4 py-1.5">Communication/courage, relationships, friendships &amp; gains</td></tr>
                    <tr><td class="px-4 py-1.5 font-medium">4th, 8th, 12th (Moksha)</td><td class="px-4 py-1.5">Inner peace, transformation, spirituality &amp; release</td></tr>
                </tbody>
            </table>
        </div>
        <p class="mt-3">For divisional charts (D9 Navamsa), full Dashas, and Dosha checks, open your <a href="/kundli">Free Janam Kundli</a>.</p>
    </div>
</section>
HTML,
                'faqs' => [
                    ['What is the Big Three in a birth chart?', 'Your Sun Sign (identity), Moon Sign (emotions), and Rising Sign/Ascendant (life direction and outward persona).'],
                    ['Why is exact birth time important for a natal chart?', 'The Ascendant changes roughly every 2 hours, so even a small shift in birth time can move planets into different houses.'],
                    ['How is a North Indian chart read?', 'House 1 is always the top center diamond; houses count anti-clockwise (1 through 12), and the number inside each box indicates its zodiac sign (1=Aries to 12=Pisces).'],
                    ['What is the difference between a Birth Chart and a Transit Chart?', 'Your Birth Chart captures planetary positions at your birth, while a Transit Chart compares moving current planets (Gochar) against your natal chart.'],
                    ['Is this calculator free?', 'Yes—generating your birth chart, SVG diamond diagram, and 9-planet interpretations is 100% free on Surya Path Kundli.'],
                ],
            ],
            'flames-calculator' => [
                'h1' => 'FLAMES Calculator: Understanding Love Compatibility',
                'subtitle' => 'Play the classic FLAMES relationship game—Friends, Lovers, Affection, Marriage, Enemy, or Siblings—instantly with two names on Surya Path Kundli!',
                'html' => '<section class="space-y-6">
<h2>What Is a Flames Game?</h2>
<p>The <strong>FLAMES game</strong> is a beloved childhood pastime enjoyed across India and around the world. By comparing the letters of two names, FLAMES playfully predicts the nature of your bond—<strong>F</strong>riends, <strong>L</strong>overs, <strong>A</strong>ffection, <strong>M</strong>arriage, <strong>E</strong>nemy, or <strong>S</strong>iblings. Whether you are curious about a crush, a close friend, or a life partner, the Surya Path Kundli FLAMES Calculator makes this nostalgic game instant and effortless.</p>

<h2>What Does Flames Calculator by Name Reveal?</h2>
<p>The calculator cancels out every common letter shared between both names and counts the remaining unique letters. For example, take <strong>Rahul</strong> and <strong>Priya</strong>:</p>
<ul>
<li>Cross out the matching letters: <strong>R</strong> and <strong>A</strong>.</li>
<li>Remaining letters: <strong>H, U, L</strong> (3) and <strong>P, I, Y</strong> (3) — total <strong>6 letters</strong>.</li>
<li>Counting in a cycle across <strong>F – L – A – M – E – S</strong> eliminates letters one by one until a single result remains: <strong>M (Marriage)</strong>.</li>
</ul>
<p><strong>Friendship (F):</strong> A dependable bond filled with trust, shared laughter, and easy support through every season of life.</p>
<p><strong>Lovers (L):</strong> Warm romantic chemistry, excitement, and emotional closeness between two hearts drawn together.</p>
<p><strong>Affection (A):</strong> Gentle care, deep admiration, and heartfelt kindness that goes beyond ordinary friendship.</p>
<p><strong>Marriage (M):</strong> Strong long-term partnership potential. For real-life marriage compatibility based on birth charts, explore our free <a href="/kundli">Janam Kundli</a> and <a href="/kundli-matching">Kundli Matching</a>.</p>
<p><strong>Enemy (E):</strong> Contrasting views or playful rivalry—often a reminder that patience and clear communication build mutual respect.</p>
<p><strong>Siblings (S):</strong> Protective, loyal, family-like closeness grounded in unconditional care.</p>

<h2>How Does This Flame Calculator Work?</h2>
<ul>
<li><strong>Enter the Details:</strong> Type your name and your partner’s or friend’s name in the input boxes above.</li>
<li><strong>Click “Calculate FLAMES”:</strong> Submit the form to open your clean, shareable FLAMES result card.</li>
<li><strong>Calculates the Common Letters:</strong> Our calculator ignores spaces and capitalization, removing matching letters one-for-one from both names.</li>
<li><strong>Uses the Remaining Letters for Final Result:</strong> The remaining count cycles through F-L-A-M-E-S until the winning bond appears instantly.</li>
</ul>

<h2>What Are the Benefits of Using Surya Path Kundli’s Flames Calculator Tool?</h2>
<ul>
<li><strong>Reduces Manual Counting Effort:</strong> No pen, paper, or accidental letter-counting mistakes—get your exact result in one click.</li>
<li><strong>Easy to Share:</strong> Copy or share your result card link with friends or your partner right from the report page.</li>
<li><strong>Free and Accessible:</strong> 100% free on mobile and desktop with no login required.</li>
<li><strong>Works for Any Relationship Type:</strong> Fun for crushes, couples, best friends, classmates, and colleagues alike.</li>
</ul>
</section>',
                'faqs' => [
                    ['How to use Flames Calculator love?', 'Enter your name and your partner’s name in the calculator above, then click Calculate FLAMES to reveal your instant relationship result.'],
                    ['Is the love calculator Flames 100% accurate?', 'No—FLAMES is a classic lighthearted name game created for entertainment. For deeper Vedic compatibility analysis, check 36 Guna Kundli Matching.'],
                    ['How to use the Flames calculator by name?', 'Simply type both full names (or first names), submit the form, and the tool automatically cancels common letters and cycles through F-L-A-M-E-S.'],
                    ['Can I use nicknames in the Flames calculator love?', 'Yes! You can try first names, full names, or nicknames—note that changing spellings changes the remaining letter count and may give a different outcome.'],
                    ['Does getting love in Flames calculator mean soulmate?', 'Getting “Lovers” is a fun, encouraging sign in the game, though real lasting relationships are built on trust, communication, and shared values.'],
                ],
            ],
            'lucky-vehicle-number-calculator' => [
                'h1' => 'Lucky Vehicle Number Calculator',
                'subtitle' => 'Check the numerology total, ruling planet, and personal DOB compatibility of your car or bike registration number instantly.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>Why Check Vehicle Number Numerology?</h2>
        <p>Many vehicle owners in India check the single-digit vibration of their car, bike, or scooter registration plate before finalizing a number. Aligning your vehicle’s total with your personal <strong>Driver (Mulank)</strong> and <strong>Destiny (Bhagyank)</strong> numbers supports confidence, calm focus, and harmony on the road.</p>
    </div>
    <div>
        <h2>Vehicle Numbers &amp; Their Planetary Vibrations</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2 font-semibold">Number</th><th class="px-4 py-2 font-semibold">Planet</th><th class="px-4 py-2 font-semibold">Key Road Energy</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-1.5 font-bold">1</td><td class="px-4 py-1.5">Sun</td><td class="px-4 py-1.5">Leadership, prestige, strong presence</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">2</td><td class="px-4 py-1.5">Moon</td><td class="px-4 py-1.5">Smooth comfort, family rides, calm pace</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">3</td><td class="px-4 py-1.5">Jupiter</td><td class="px-4 py-1.5">Luck, expansion, long journeys</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">4</td><td class="px-4 py-1.5">Rahu</td><td class="px-4 py-1.5">Stability, practicality; drive mindfully</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">5</td><td class="px-4 py-1.5">Mercury</td><td class="px-4 py-1.5">Agility, travel, business commutes</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">6</td><td class="px-4 py-1.5">Venus</td><td class="px-4 py-1.5">Luxury, comfort, family harmony</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">7</td><td class="px-4 py-1.5">Ketu</td><td class="px-4 py-1.5">Quiet solo drives, focus, reflection</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">8</td><td class="px-4 py-1.5">Saturn</td><td class="px-4 py-1.5">Heavy-duty durability, steady discipline</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">9</td><td class="px-4 py-1.5">Mars</td><td class="px-4 py-1.5">Dynamic speed, bold energy; stay patient</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How is a vehicle number calculated?', 'Add all digits in your registration plate (for example MH12AB1234 → 1+2+1+2+3+4 = 13 → 1+3 = 4) until reduced to a single digit from 1 to 9.'],
                    ['How do I check if a vehicle number suits my Date of Birth?', 'Enter your Date of Birth in the optional field above to see whether your vehicle’s single-digit vibration is Compatible, Neutral, or Not Compatible with your Destiny number.'],
                    ['Which vehicle numbers are widely considered auspicious?', 'Numbers 1, 3, 5, 6, and 9 are popular choices depending on your personal Mulank and Destiny number.'],
                    ['Does a lucky number replace safe driving?', 'Never—numerology offers symbolic comfort, while safe driving habits, maintenance, and traffic discipline always come first.'],
                    ['Should I check both the last 4 digits and the full plate?', 'Checking the full numeric sum is standard, though many owners also verify that the last 4 digits form a friendly number.'],
                ],
            ],
            'friendship-calculator' => [
                'h1' => 'Friendship Compatibility Calculator',
                'subtitle' => 'Ever wondered if your bond with someone is built to last? Measure your friendship compatibility, trust harmony, and communication style instantly using both names.',
                'html' => '<section class="space-y-6">
<h2>Friendship Compatibility Calculator: Understanding True Bonds</h2>
<p>True friendships bring comfort, laughter, and steady support through every season of life. Whether you are checking a childhood bond, a college buddy, or a new workplace connection, the <strong>Surya Path Kundli Friendship Compatibility Calculator</strong> offers a fun, reflective look at how your names vibrate together.</p>

<h2>What Is Friendship?</h2>
<p>Friendship is a voluntary bond built on mutual respect, emotional safety, loyalty, and shared experiences. Healthy friendships encourage honest communication and allow both people to grow without fear of judgment.</p>

<h2>What is a Friendship Compatibility Calculator?</h2>
<p>A <strong>Friendship Compatibility Calculator</strong> compares the letter vibrations of two names and converts them into an instant percentage match. Alongside a clear bond tier, it highlights communication style, trust potential, and simple ways to nurture harmony.</p>

<h2>How does this Friendship Compatibility Calculator work?</h2>
<p>Simply enter your name and your friend’s name, then click <strong>Calculate our friendship</strong>. Our tool analyzes the combined name frequencies deterministically to generate your percentage score, bond tier, and short analysis on a clean shareable report page.</p>

<h2>What are the Types of friendship?</h2>
<p><strong>Casual Friendships:</strong> Light, enjoyable connections formed through daily routines, classes, or neighborhoods.</p>
<p><strong>Close Friendships:</strong> Trusted confidants with whom you share real thoughts, milestones, and honest feedback.</p>
<p><strong>Best Friendships:</strong> Rare, deeply loyal bonds where silence feels comfortable and support comes without hesitation.</p>
<p><strong>Karmic Friendships:</strong> Intense connections that arrive to teach vital lessons about boundaries, forgiveness, and growth.</p>
<p><strong>Spiritual Friendships:</strong> Soul-nourishing companions who inspire inner peace, wisdom, and shared purpose.</p>

<h2>How is a Friendship Compatibility Calculator Based On Name Numerology?</h2>
<p>In numerology, every letter carries a subtle vibrational number. Blending the patterns of both names reveals where energies flow easily and where extra patience creates stronger balance—offering a lighthearted companion to full birth-chart insights.</p>

<h2>Which Planets Affect Friendships?</h2>
<h3>Planet Sun</h3>
<p>The Sun reflects confidence, warmth, and leadership—helping groups rally around a shared vision while reminding friends to balance ego with humility.</p>
<h3>Planet Mars</h3>
<p>Mars fuels enthusiasm, protectiveness, and adventurous energy, though unmanaged Mars energy can spark quick arguments that cool down just as fast.</p>
<h3>Planet Saturn</h3>
<p>Saturn represents loyalty, endurance, and responsibility—often marking lifelong friendships that survive distance, change, and hard times.</p>
<h3>Planet Rahu</h3>
<p>Rahu draws unconventional, exciting, and cross-cultural friendships that expand your worldview while encouraging clear discernment.</p>
<h3>Planet Ketu</h3>
<p>Ketu deepens intuitive, quiet, and spiritually inclined friendships that value authenticity over surface-level socializing.</p>

<h2>Which Is The House Of Friendship In Astrology?</h2>
<p>In Vedic astrology, the <strong>11th house (Labha Bhava)</strong> governs friendships, social circles, community networks, and shared hopes. Strong, well-supported placements in the 11th house often bring supportive mentors, loyal peers, and uplifting collaborations.</p>

<h2>What are the Benefits of Using a Friendship Compatibility Calculator?</h2>
<ul>
<li><strong>Self-awareness:</strong> Reflect on how you communicate and show up for the people you care about.</li>
<li><strong>Compatibility assessment:</strong> Enjoy an instant snapshot of harmony with new or longtime friends.</li>
<li><strong>Conflict resolution:</strong> Spot differing pacing styles early so patience replaces frustration.</li>
<li><strong>Better communication:</strong> Spark fun, honest conversations about expectations and shared values.</li>
</ul>

<h2>Conclusion</h2>
<p>Every friendship is unique—and numbers are simply a playful starting point to appreciate the bonds around you. For deeper relationship insight based on exact birth charts, explore your <a href="/kundli">Free Janam Kundli</a> or talk to a verified astrologer via <a href="/chat-with-astrologer">Chat with Astrologer</a>.</p>
</section>',
                'faqs' => [
                    ['How can Friendship Compatibility Calculators help resolve conflicts in relationships?', 'They encourage honest reflection on communication styles and expectations, sparking lighthearted conversations that make resolving misunderstandings easier.'],
                    ['Can astrological friendship analysis improve family relationships and professional networking?', 'Yes! Understanding planetary strengths and communication styles supports harmony not only with friends, but also with siblings, colleagues, and collaborators.'],
                    ['Which planets indicate natural leadership abilities in friendships and group situations?', 'The Sun and Mars are traditionally linked with initiative, confidence, and leadership, while Jupiter supports wise, inclusive group guidance.'],
                    ['How do Friendship Compatibility Calculators account for different life stages and changing priorities?', 'While name vibration remains constant, real friendships evolve over time—pairing name insights with your current Dasha or transit chart reflects shifting priorities.'],
                    ['Can using friendship insights help attract more compatible companions and social opportunities?', 'Yes—knowing what traits you value most helps you invest energy in supportive, uplifting circles with clearer boundaries.'],
                ],
            ],
            'kaal-sarp-dosh-calculator' => [
                'h1' => 'Kaal Sarp Dosh Calculator',
                'subtitle' => 'Check whether all 7 classical planets fall inside the Rahu–Ketu axis in your Kundli, with all 12 Kaal Sarp Yoga types and calm Vedic guidance.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Is Kaal Sarp Dosha?</h2>
        <p>In Vedic astrology, <strong>Kaal Sarp Dosha (Yoga)</strong> is formed when all 7 classical planets (Sun, Moon, Mars, Mercury, Jupiter, Venus, and Saturn) sit exclusively on one side of the <strong>Rahu–Ketu axis</strong>. Depending on which house Rahu occupies from the Lagna, 12 classical types are described—from <em>Anant</em> (1st house) to <em>Sheshnag</em> (12th house).</p>
    </div>
    <div>
        <h2>12 Types of Kaal Sarp Yoga (By Rahu’s House)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 text-sm mt-3">
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H1:</strong> Anant Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H2:</strong> Kulik Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H3:</strong> Vasuki Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H4:</strong> Shankhpal Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H5:</strong> Padma Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H6:</strong> Mahapadma Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H7:</strong> Takshak Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H8:</strong> Karkotak Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H9:</strong> Shankhachud Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H10:</strong> Ghatak Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H11:</strong> Vishdhar Kaal Sarp</div>
            <div class="p-3 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10"><strong>H12:</strong> Sheshnag Kaal Sarp</div>
        </div>
    </div>
    <div>
        <h2>Balanced Perspective &amp; Next Steps</h2>
        <p>Many high achievers, leaders, and innovators have strong Rahu–Ketu placements. Rather than fearing a label, always evaluate planetary strength, benefic aspects (especially Jupiter), and your active <a href="/dasha-calculator">Vimshottari Dasha</a> inside a complete <a href="/kundli">Janam Kundli</a>.</p>
    </div>
</section>
HTML,
                'faqs' => [
                    ['Is Kaal Sarp Dosh always negative?', 'No. Its real-life impact depends heavily on house placements, benefic Jupiter/Venus aspects, overall chart strength, and active Dasha periods.'],
                    ['How is Kaal Sarp Dosha calculated?', 'We compute the sidereal longitudes of all 9 Grahas and check whether every one of the 7 classical planets lies within the same 180° arc between Rahu and Ketu.'],
                    ['What if even one planet is outside the Rahu–Ketu axis?', 'Then full classical Kaal Sarp Yoga is not formed (some astrologers informally call near-misses partial, though full cancellation applies when planets sit on both sides).'],
                    ['Does exact birth time matter for Kaal Sarp Yoga?', 'Birth date locks the Rahu–Ketu and planet positions, while exact birth time fixes Rahu’s house number—determining which of the 12 Yoga types applies.'],
                    ['What are simple, balanced remedies?', 'Regular meditation, ethical consistency, respect for elders, chanting Om Namah Shivaya, and consulting a qualified Vedic astrologer for personalized guidance.'],
                ],
            ],
            'ishta-devata-calculator' => [
                'h1' => 'Ishta Devata Calculator – Find Your Personal Deity',
                'subtitle' => 'Discover your guiding Vedic deity (Ishta Devata) across North and South Indian traditions based on your birth Nakshatra and planetary influence.',
                'html' => '<section class="space-y-6">
<h2>Ishta Devata Calculator: Discover Your Divine Connection</h2>
<p>In Vedic tradition, every soul resonates naturally with a guiding divine form known as the <strong>Ishta Devata</strong>. Whether you seek peace, courage, clarity, or spiritual depth, the <strong>Surya Path Kundli Ishta Devata Calculator</strong> reveals the deities traditionally connected with your birth Nakshatra in both North and South Indian lineages.</p>

<h2>What is the Ishta Devata Calculator?</h2>
<p>The Ishta Devata Calculator is a simple Vedic tool that uses your birth date, time, and place to determine your birth <strong>Nakshatra (lunar mansion)</strong> and display its presiding deities across Northern and Southern temple traditions.</p>

<h2>How Does the Ishta Devata Calculator Work?</h2>
<p>Enter your name, gender, date of birth, time of birth (or check unknown time), and birthplace. The calculator computes your Moon’s sidereal longitude, identifies your birth Nakshatra among the 27 lunar mansions, and presents both traditional deity alignments on a clean, shareable report page.</p>

<h2>What is Ishta Devata?</h2>
<p>The word <em>Ishta</em> means “cherished” or “beloved,” and <em>Devata</em> means “deity.” Your Ishta Devata is the divine form that brings natural emotional comfort, inner courage, and steady spiritual resonance throughout life.</p>

<h2>What is the Importance of Ishta Devata?</h2>
<p>Remembering your Ishta Devata anchors daily mindfulness, strengthens resilience during difficult planetary periods (Dashas), and creates a calm, personal rhythm of gratitude and devotion.</p>

<h2>How to Find Your Ishta Devata? (Planetary Influence)</h2>
<p>In classical Jaimini astrology, astrologers also examine the 12th house from the Karakamsa alongside the guiding planet:</p>
<ul>
<li><strong>Moon (Chandra):</strong> Devi Parvati, Gauri, or nurturing feminine forms.</li>
<li><strong>Mars (Mangal):</strong> Lord Hanuman, Kartikeya (Murugan), or Narasimha.</li>
<li><strong>Mercury (Budha):</strong> Lord Vishnu, Krishna, or Narayana.</li>
<li><strong>Saturn (Shani):</strong> Lord Shiva, Shani Dev, or Bhairava.</li>
<li><strong>Jupiter (Guru):</strong> Lord Shiva, Dakshinamurthy, or Guru Dattatreya.</li>
<li><strong>Venus (Shukra):</strong> Goddess Lakshmi, Radha, or Lalita Devi.</li>
<li><strong>Rahu:</strong> Goddess Durga or Chandi Devi.</li>
<li><strong>Ketu:</strong> Lord Ganesha or Matsya Avatar.</li>
</ul>

<h2>What Are Karakamsha And Kul Devta?</h2>
<p><strong>Karakamsha</strong> is the zodiac sign occupied by your Atmakaraka (the planet with the highest degree) inside the Navamsa (D9) chart—it helps scholars confirm your Ishta Devata. <strong>Kul Devta / Kul Devi</strong>, on the other hand, is your family’s ancestral deity passed down across generations for household protection and lineage blessings.</p>

<h2>Conclusion</h2>
<p>Your Ishta Devata is a gentle reflection of your soul’s natural devotion—there is never any rigid rule preventing you from praying to the form your heart loves most. For exact degree-based Atmakaraka and Navamsa (D9) confirmation, generate your <a href="/kundli">Free Janam Kundli</a> or consult a Vedic Acharya via <a href="/chat-with-astrologer">Chat with Astrologer</a>.</p>
</section>',
                'faqs' => [
                    ['How do I find my Ishta Devata?', 'Enter your birth details in the Surya Path Kundli Ishta Devata Calculator above to discover the North and South Indian deities linked to your birth Nakshatra.'],
                    ['Can you have 2 Ishta Devata?', 'Yes! Devotion is personal—many seekers honor more than one divine form alongside their family Kul Devta and birth Nakshatra deity.'],
                    ['Who is the god Ishta Devata?', 'Ishta Devata is not one single deity for everyone; it refers to the specific form of the divine that resonates most deeply with your birth chart and heart.'],
                    ['How do I find my lucky god?', 'Your birth Nakshatra deity and the planet ruling your 12th house from Karakamsa highlight the divine forms most supportive for peace and clarity.'],
                    ['How to find Ishta Devata from kundli?', 'In Vedic astrology, locate your Atmakaraka planet, find its sign in the Navamsa (D9) chart (Karakamsha), and study the planets occupying or aspecting the 12th house from it.'],
                ],
            ],
            'lo-shu-grid-calculator' => [
                'h1' => 'Lo Shu Grid Calculator',
                'subtitle' => 'Generate your 3×3 Chinese Numerology Lo Shu Grid with Driver, Conductor, present planes, and missing numbers instantly.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>How the 3×3 Lo Shu Grid Works</h2>
        <p>The ancient Chinese <strong>Lo Shu Grid</strong> places the digits of your date of birth—plus your <strong>Driver (Mulank)</strong> and <strong>Conductor (Bhagyank)</strong> numbers—into a magic 3×3 square where every row, column, and diagonal sums to <strong>15</strong>. Repeated numbers show amplified natural strengths, while missing numbers point to qualities worth cultivating.</p>
    </div>
    <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
        <table class="w-full max-w-md text-center border-collapse text-sm">
            <thead><tr class="bg-amber-50/90 dark:bg-white/10"><th class="border p-2.5">Mental Plane</th><th class="border p-2.5">4 (Wealth)</th><th class="border p-2.5">9 (Fame)</th><th class="border p-2.5">2 (Love)</th></tr></thead>
            <tbody>
                <tr><th class="border p-2.5 bg-amber-50/60 dark:bg-white/5">Emotional Plane</th><td class="border p-2.5 font-bold">3 (Health)</td><td class="border p-2.5 font-bold">5 (Balance)</td><td class="border p-2.5 font-bold">7 (Creativity)</td></tr>
                <tr><th class="border p-2.5 bg-amber-50/60 dark:bg-white/5">Practical Plane</th><td class="border p-2.5 font-bold">8 (Wisdom)</td><td class="border p-2.5 font-bold">1 (Career)</td><td class="border p-2.5 font-bold">6 (Support)</td></tr>
            </tbody>
        </table>
    </div>
    <div>
        <h2>The 3 Horizontal Planes</h2>
        <ul>
            <li><strong>Mental Plane (4 – 9 – 2):</strong> Logic, planning, memory, and analytical vision.</li>
            <li><strong>Emotional Plane (3 – 5 – 7):</strong> Empathy, intuition, spirituality, and emotional steadiness.</li>
            <li><strong>Practical Plane (8 – 1 – 6):</strong> Action, discipline, execution, and material stability.</li>
        </ul>
    </div>
</section>
HTML,
                'faqs' => [
                    ['Are missing numbers in a Lo Shu Grid bad?', 'Not at all! Almost everyone has 2–4 missing numbers—they simply highlight traits you can build through conscious habits and supportive routines.'],
                    ['Are Driver and Conductor numbers included in the Lo Shu Grid?', 'Yes! Our calculator adds both your Driver (Mulank) and Conductor (Bhagyank) numbers alongside your date-of-birth digits for a complete grid.'],
                    ['What do repeated numbers mean?', 'Repeating a digit strengthens its theme (for example, double 5 boosts adaptability), while excessive repetition benefits from mindful balance.'],
                    ['What is the rarest plane to complete?', 'Because every digit from 1–9 has specific placement, completing a full 3-number horizontal plane (like 4-9-2 or 8-1-6) is a strong marker of focused talent.'],
                    ['Can Lo Shu Grid help with career planning?', 'Yes—many people pair it with their Mulank and full <a href="/kundli">Janam Kundli</a> to recognize natural working strengths.'],
                ],
            ],
            'transit-chart-calculator' => [
                'h1' => 'Transit Chart Calculator – Calculate Your Planetary Transits',
                'subtitle' => 'Track planetary positions (Gochar) in a North Indian diamond Kundli chart and explore concise house-by-house interpretations for all 9 Grahas.',
                'html' => '<section class="space-y-6">
<h2>Transit Chart Calculator: Guide to Life’s Cosmic Timing</h2>
<p>In Vedic astrology, planets never stand still. Every day they glide across the zodiac, activating different houses and themes of your birth chart. With the <strong>Surya Path Kundli Transit Chart Calculator</strong>, you can visualize your planetary positions in a clean North Indian diamond chart and understand their symbolic timing.</p>

<h2>What is a Transit Chart?</h2>
<p>A <strong>Transit Chart (Gochar Kundli)</strong> maps planetary positions relative to your natal Ascendant and Moon sign. While your birth chart shows lifelong potential, transits highlight which chapters are actively illuminated.</p>

<h2>What is a Transit Chart Calculator?</h2>
<p>A Transit Chart Calculator converts your birth details into sidereal zodiac signs, house placements (1–12), and degrees for all nine Vedic planets—giving you an instant overview without complex manual ephemeris tables.</p>

<h2>How does the Transit Chart Calculator work?</h2>
<p>Enter your name, gender, date of birth, time of birth (or choose unknown time), and birthplace. The calculator computes sidereal longitudes (Lahiri ayanamsha), places all 9 Grahas inside a North Indian diamond chart, and builds house-by-house interpretation cards on a clean shareable report page.</p>

<h2>What is the Significance of the Transit Chart?</h2>
<h3>Understanding the Timing of Life Events</h3>
<p>Transits help you observe favorable windows for career growth, study, travel, relationships, and quiet reflection.</p>
<h3>Activation of Karmic Lessons</h3>
<p>Slow-moving planets like Saturn, Jupiter, and Rahu–Ketu act like cosmic clocks that bring deeper lessons into focus.</p>
<h3>Better Decision-Making, Backed by the Cosmos</h3>
<p>Pairing transit awareness with grounded planning encourages patience during demanding cycles and confident action during supportive ones.</p>
<h3>A Bridge Between the Universe and You</h3>
<p>Tracking Gochar reminds you that challenging chapters are temporary—every planetary cycle eventually shifts forward.</p>

<h2>How is a Transit Chart Drawn?</h2>
<h3>Your Birth Chart Is the Base</h3>
<p>Your Lagna (Ascendant) anchors House 1 at the top diamond of a North Indian Kundli chart, setting the sign sequence for all 12 houses.</p>
<h3>What’s Happening Now: Planetary Movements</h3>
<p>Each planet moves at its own speed—from the swift Moon (about 2.25 days per sign) to steady Saturn (about 2.5 years per sign).</p>
<h3>Overlaying the Present on the Past</h3>
<p>Astronomers and astrologers compare moving planetary degrees against natal placements to see which life areas receive renewed energy.</p>
<h3>How Planets Communicate: Aspects</h3>
<p>Beyond occupying a house, planets also cast Vedic Drishti (aspects) across the chart, blending themes between opposing or trinal houses.</p>
<h3>Why Accurate Birth Time Matters</h3>
<p>Your birth time fixes the rising Ascendant—if it changes by two hours, every planet shifts by one whole house in the chart.</p>

<h2>What are the Popular Planetary Transits &amp; Their Effects?</h2>
<h3>Saturn Transit (Shani Gochar)</h3>
<p>Saturn stays roughly 2.5 years in each sign, bringing discipline, maturity, steady responsibility, and long-term rewards for consistent effort.</p>
<h3>Jupiter Transit (Guru Gochar)</h3>
<p>Jupiter moves about 1 year per sign, traditionally brightening wisdom, optimism, mentorship, education, and auspicious expansion.</p>
<h3>Rahu–Ketu Transits (Shadow Planets)</h3>
<p>The lunar nodes shift roughly every 18 months, spotlighting ambition, sudden opportunities, unconventional choices, and spiritual detachment.</p>
<h3>Mars, Venus &amp; Mercury</h3>
<p>Faster planets act as short-term triggers for energy (Mars), harmony and finances (Venus), and communication or business decisions (Mercury).</p>

<h2>What are the Benefits of a Transit Chart Calculator?</h2>
<p>Using a transit chart calculator makes Vedic timing approachable in seconds—offering visual clarity through the diamond chart, concise takeaways for every Graha, and an easy way to prepare thoughtful questions for a deeper consultation.</p>

<h2>Conclusion</h2>
<p>A transit chart is best used as a mindful compass—never a rigid verdict. Explore your complete divisional charts and active Dashas on your <a href="/kundli">Free Janam Kundli</a>, review the <a href="/planetary-transit-2027">Planetary Transit 2027</a> guide, or talk to a verified astrologer via <a href="/chat-with-astrologer">Chat with Astrologer</a>.</p>
</section>',
                'faqs' => [
                    ['How do you calculate the transit chart?', 'Enter your birth details in the Surya Path Kundli Transit Chart Calculator above to generate your sidereal North Indian diamond chart and 9-planet house interpretations instantly.'],
                    ['Which planet transit gives marriage?', 'In Vedic astrology, Jupiter (Guru) and Saturn (Shani) transiting or aspecting the 7th house, 7th lord, or natal Moon/Venus are widely studied alongside active Dasha periods for marriage timing.'],
                    ['What transit indicates finding love?', 'Supportive transits of Venus, Jupiter, or the Moon through the 5th, 7th, or 11th houses often highlight warmth, romance, and new meaningful connections.'],
                    ['Is a transit chart important?', 'Yes—while your birth chart maps lifelong themes, transits (Gochar) reveal which areas are most active during a specific season or year.'],
                    ['Can transit charts predict career success and family harmony?', 'Transits highlight supportive windows for career visibility (10th house) and home harmony (4th house); for full accuracy, combine them with your Mahadasha and full Janam Kundli.'],
                ],
            ],
            'name-compatibility-calculator' => [
                'h1' => 'Name Compatibility Calculator',
                'subtitle' => 'Compare the Chaldean numerology compatibility of two names for love, marriage, friendship, or business partnerships instantly.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>How Name Compatibility Works</h2>
        <p>Using the ancient <strong>Chaldean numerology</strong> system, every letter in both names is converted into its vibrational number (1–8) and reduced to a core single digit (1–9). Comparing both core numbers shows whether two names naturally harmonize, balance each other, or require extra patience in communication.</p>
    </div>
    <div>
        <h2>Where Name Compatibility Is Useful</h2>
        <ul>
            <li><strong>Couples &amp; Marriage:</strong> Fun snapshot of day-to-day communication harmony—pair with <a href="/kundli-matching">36 Guna Kundli Matching</a> for serious marriage decisions.</li>
            <li><strong>Friendships:</strong> Spot complementary strengths and pacing differences.</li>
            <li><strong>Business Partners:</strong> Evaluate how co-founders’ name energies align around leadership, risk, and execution.</li>
        </ul>
    </div>
</section>
HTML,
                'faqs' => [
                    ['Can I use Name Compatibility for business partners?', 'Yes! Comparing co-founder or brand name vibrations is a popular numerology practice before launching joint ventures.'],
                    ['Which numerology system does this tool use?', 'It uses the traditional Chaldean (Cheiro) system, widely favored in Indian numerology for its sound-based vibrations.'],
                    ['What does a lower compatibility score mean?', 'A lower score simply highlights contrasting communication styles—real relationships succeed through empathy, honesty, and mutual respect.'],
                    ['Does spelling change the result?', 'Yes! Even adding a middle name or changing one letter changes the compound sum and core number.'],
                    ['How is this different from the Love Calculator?', 'Name Compatibility calculates Chaldean single-digit numerology harmony for any pair (couples, friends, or business partners), while the Love Calculator gives a playful romantic score with 4 sub-scores.'],
                ],
            ],
            'mulank-calculator' => [
                'h1' => 'Mulank Calculator – Find Your Mulank by Date of Birth',
                'subtitle' => 'Calculate your Mulank (Birth / Psychic Number) from your birth day to uncover core personality, strengths, and life direction instantly.',
                'html' => '<section class="space-y-6">
<h2>What is Mulank?</h2>
<p>In Vedic numerology, your <strong>Mulank</strong> (also called Birth Number or Psychic Number) is derived solely from the calendar <strong>day</strong> you were born (1–31), reduced to a single digit from 1 to 9. For example, if you were born on the 15th, then 1 + 5 = <strong>6</strong>.</p>

<h2>What is the Difference Between Mulank and Bhagyank?</h2>
<p><strong>Mulank</strong> reflects your core personality, instincts, and daily nature using only the birth day. <strong>Bhagyank (Destiny Number)</strong> sums every digit of your complete date of birth (DD + MM + YYYY) to illuminate your broader life purpose and long-term path.</p>

<h2>How to Calculate Your Mulank?</h2>
<p>Take the day of the month you were born and add its digits until a single number between 1 and 9 remains. Birth dates 1–9 already give their Mulank directly; 10 reduces to 1, 14 reduces to 5, 29 reduces to 2 + 9 = 11 → 1 + 1 = 2.</p>

<h2>What is a Mulank Calculator?</h2>
<p>A <strong>Mulank Calculator</strong> automates this reduction and presents your core archetype and personality snapshot instantly—helping you reflect on strengths, relationships, and career preferences without manual math.</p>

<h2>How to Use the Mulank Calculator?</h2>
<p>Enter your name in English, choose your birth day, month, and year from the dropdowns above, and click <strong>SUBMIT</strong>. Your clean, shareable Mulank Report opens immediately.</p>

<h2>What is the Meaning of Each Mulank? (1 to 9)</h2>
<h3>🔢 Mulank 1 – The Born Leader</h3>
<p>Ruled by the Sun, Mulank 1 natives are ambitious, independent, and confident trailblazers who thrive when leading initiatives.</p>
<h3>🤝 Mulank 2 – The Peace Maker</h3>
<p>Ruled by the Moon, Mulank 2 brings empathy, diplomacy, creativity, and a calm gift for building harmonious partnerships.</p>
<h3>🎨 Mulank 3 – The Creative Soul</h3>
<p>Ruled by Jupiter, Mulank 3 natives shine in communication, wisdom, teaching, and expressive storytelling.</p>
<h3>🧱 Mulank 4 – The Builder</h3>
<p>Ruled by Rahu, Mulank 4 values discipline, practical strategy, originality, and rock-solid foundations.</p>
<h3>🌍 Mulank 5 – The Explorer</h3>
<p>Ruled by Mercury, Mulank 5 loves curiosity, travel, fast learning, and versatile communication.</p>
<h3>💗 Mulank 6 – The Caregiver</h3>
<p>Ruled by Venus, Mulank 6 radiates warmth, beauty, responsibility, and devotion to family and harmonious living.</p>
<h3>🔍 Mulank 7 – The Thinker</h3>
<p>Ruled by Ketu, Mulank 7 is reflective, intuitive, and naturally drawn to research, philosophy, and spiritual insight.</p>
<h3>💼 Mulank 8 – The Power Player</h3>
<p>Ruled by Saturn, Mulank 8 embodies endurance, accountability, strategic leadership, and long-term achievement.</p>
<h3>💖 Mulank 9 – The Giver</h3>
<p>Ruled by Mars, Mulank 9 combines courage with deep compassion, inspiring service, generosity, and purposeful action.</p>

<h2>What are the Benefits of Mulank in Daily Life?</h2>
<h3>💼 Career Guidance</h3>
<p>Spot work environments and leadership styles that match your natural temperament.</p>
<h3>❤️ Relationship Understanding</h3>
<p>Appreciate differing emotional pacing and communication habits with loved ones.</p>
<h3>🤔 Decision Making</h3>
<p>Recognize your instinctive strengths—and where extra patience balances impulsive choices.</p>
<h3>🌱 Personal Growth</h3>
<p>Turn core personality patterns into mindful habits and clearer priorities.</p>
<h3>📅 Timing Decisions</h3>
<p>Many numerology followers pair Mulank with friendly dates and personal year cycles for planning.</p>
<h3>🧘 Health and Wellness</h3>
<p>Notice whether rest, creative outlets, or structured routines restore your energy best.</p>
<h3>🔮 How Astrologers Use Mulank</h3>
<p>Vedic numerologists combine Mulank with Bhagyank, name vibration, and your full birth chart for deeper harmony insights.</p>

<h2>Conclusion</h2>
<p>Your Mulank is a simple, timeless mirror of your core energy—easy to remember and rewarding to explore. Pair it with your full <a href="/kundli">Free Janam Kundli</a> or explore your year ahead in <a href="/numerology/numerology-2027">Numerology 2027</a> on Surya Path Kundli.</p>
</section>',
                'faqs' => [
                    ['How do you calculate your mulank?', 'Add the digits of your birth day (1–31) until you reach a single number from 1 to 9. For example, born on the 24th → 2 + 4 = 6.'],
                    ['Which mulank is lucky?', 'No single Mulank is universally luckier—every number from 1 to 9 holds its own strengths, planetary ruler, and unique path to success.'],
                    ['Can mulank help in choosing a life partner?', 'Mulank offers a playful snapshot of temperament compatibility, though serious marriage decisions are best paired with 36 Guna Kundli Matching.'],
                    ['Does mulank affect career success?', 'It reflects natural strengths like leadership (1, 8), creativity (3, 6), research (7), or adaptability (5) that help you choose fulfilling roles.'],
                    ['Can I change my mulank number?', 'No—your Mulank is fixed by your date of birth, though you can intentionally balance name vibrations or cultivate supportive daily habits.'],
                ],
            ],
            'destiny-number-calculator' => [
                'h1' => 'Destiny Number Calculator',
                'subtitle' => 'Calculate your Destiny Number (Bhagyank / Life Path) from your date of birth to uncover long-term purpose, career strengths, and Master Numbers.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Is Destiny Number (Bhagyank)?</h2>
        <p>Your <strong>Destiny Number (Bhagyank)</strong> sums every digit of your complete date of birth (<strong>DD + MM + YYYY</strong>) and reduces it to a single number from 1 to 9—or preserves the powerful <strong>Master Numbers 11, 22, and 33</strong>. While your <a href="/mulank-calculator">Mulank</a> reflects daily personality, your Destiny Number illuminates your broader life mission and long-term path.</p>
    </div>
    <div>
        <h2>Destiny Numbers 1 to 9 at a Glance</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2 font-semibold">Number</th><th class="px-4 py-2 font-semibold">Core Theme</th><th class="px-4 py-2 font-semibold">Ruling Planet</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-1.5 font-bold">1</td><td class="px-4 py-1.5">Leadership, independence, initiative</td><td class="px-4 py-1.5">Sun</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">2</td><td class="px-4 py-1.5">Diplomacy, intuition, partnership</td><td class="px-4 py-1.5">Moon</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">3</td><td class="px-4 py-1.5">Creativity, expression, wisdom</td><td class="px-4 py-1.5">Jupiter</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">4</td><td class="px-4 py-1.5">Structure, reliability, execution</td><td class="px-4 py-1.5">Rahu</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">5</td><td class="px-4 py-1.5">Adaptability, communication, travel</td><td class="px-4 py-1.5">Mercury</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">6</td><td class="px-4 py-1.5">Care, harmony, responsibility</td><td class="px-4 py-1.5">Venus</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">7</td><td class="px-4 py-1.5">Analysis, spirituality, truth-seeking</td><td class="px-4 py-1.5">Ketu</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">8</td><td class="px-4 py-1.5">Mastery, discipline, lasting success</td><td class="px-4 py-1.5">Saturn</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">9</td><td class="px-4 py-1.5">Compassion, courage, service</td><td class="px-4 py-1.5">Mars</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
HTML,
                'faqs' => [
                    ['What are Master Numbers in Destiny Numerology?', '11, 22, and 33 are Master Numbers—carrying intensified intuition (11), master builder vision (22), and compassionate teaching energy (33).'],
                    ['How is Destiny Number different from Mulank?', 'Mulank uses only your birth day (1–31) and describes core personality, whereas Destiny Number (Bhagyank) sums your entire date of birth (DDMMYYYY) to describe your long-term path.'],
                    ['Can my Destiny Number change?', 'No—your Destiny Number is permanently tied to your date of birth, though balancing your name vibration can support smoother alignment.'],
                    ['Is Destiny Number 11 the same as 2?', '11 carries Master Number intensity alongside the cooperative, intuitive qualities of its reduced base digit 2 (1 + 1 = 2).'],
                    ['How can I use my Destiny Number in daily life?', 'Use it to reflect on career environments, strengths to invest in, and personal growth habits that align naturally with your temperament.'],
                ],
            ],
            'age-calculator' => [
                'h1' => 'Age Calculator: Decode Your Life’s Journey with Cosmic Insight',
                'subtitle' => 'Calculate your exact chronological age in years, months, and days—as of today or any chosen target date—with leap-year accuracy.',
                'html' => '<section class="space-y-6">
<h2>What is Age Calculator?</h2>
<p>An <strong>Age Calculator</strong> is an accurate, instant calendar tool that computes the exact duration between your date of birth and today—or any reference date you choose. In seconds, it displays your age cleanly in years, months, and days.</p>

<h2>How Does the Age Calculator Work?</h2>
<p>Simply pick your birth day, month, and year, confirm the target date under <em>Current Age or Age as of</em> (pre-filled to today in IST), and click <strong>Calculate my Age</strong>. Our calculator accounts for exact month lengths (28, 29, 30, or 31 days) and leap years automatically.</p>

<h2>What Do the Results of the Age Calculator Mean?</h2>
<p>Your report displays three clear numbers: completed <strong>Years</strong>, additional completed <strong>Months</strong>, and remaining <strong>Days</strong>. Together, they give your precise chronological age for official forms, planning, or personal milestones.</p>

<h2>What Role Does Time Zone Play in Age Calculation?</h2>
<p>Because birthdays turn at local midnight, your time zone can shift your calendar age by one day if you are traveling or checking from a different country. Surya Path Kundli defaults to Indian Standard Time (IST) for consistent daily dates.</p>

<h2>What Are the Shortcuts to Calculate Your Age?</h2>
<p>To estimate quickly in your head, subtract your birth year from the current year; if your birthday has not yet arrived this year, subtract 1. For exact month and day counts—especially around leap years—an online calculator prevents arithmetic slips.</p>

<h2>What Are the Different Cultural Methods of Age Calculation?</h2>
<p>Most countries follow the international Gregorian system starting at age 0 and incrementing on each birthday. Traditional East Asian counting methods historically treated newborns as age 1 and added a year at the Lunar New Year, though modern legal documents universally use chronological age.</p>

<h2>Where Can You Use This Age Calculator?</h2>
<p>Exact age checks are useful across everyday life: school and college admissions, government exam eligibility, passport and insurance forms, retirement and financial planning, pediatric milestones, and verifying exact planetary age in Vedic astrology and Dasha timelines.</p>

<h2>Conclusion</h2>
<p>Whether you need your exact age for an important application or want to reflect on a life milestone, our Age Calculator gives instant, reliable clarity. To explore the deeper chapters unfolding in your life, generate your <a href="/kundli">Free Janam Kundli</a> or check your <a href="/dasha-calculator">Vimshottari Dasha Calculator</a> on Surya Path Kundli.</p>
</section>',
                'faqs' => [
                    ['Can an age calculator help me understand my relationship compatibility?', 'Chronological age provides context for life stages, while deeper relationship compatibility is best explored through 36 Guna Kundli Matching or our Love Calculator.'],
                    ['How does knowing my exact age help in career planning?', 'Exact age helps verify eligibility for competitive exams, fellowships, retirement timelines, and long-term career milestones.'],
                    ['Does my calculated age affect family planning decisions?', 'Yes—knowing exact age in years and months helps families plan schooling admissions, health checkups, and milestone schedules accurately.'],
                    ['Can age calculators help me understand my life patterns better?', 'Tracking exact age makes it easier to align personal reflections with major astrological cycles such as Saturn Return (~29.5 years) and Vimshottari Mahadashas.'],
                    ['How accurate are online age calculators for important documents?', 'Our calculator uses standard Gregorian calendar math including exact month lengths and leap years—always double-check against your official birth certificate.'],
                ],
            ],
            'mobile-number-numerology-calculator' => [
                'h1' => 'Mobile Number Numerology Calculator',
                'subtitle' => 'Check the numerology total, ruling planet, lucky vibration, and personal DOB compatibility of your phone number instantly.',
                'html' => <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>Why Check Mobile Number Numerology?</h2>
        <p>Your mobile number is dialed, shared, and typed every single day—making its repeating digit vibration one of the most active numbers in modern life. Checking its single-digit total (1–9) alongside your <strong>Date of Birth</strong> reveals whether your phone number supports your career, communication, and peace of mind.</p>
    </div>
    <div>
        <h2>Best Mobile Number Vibrations by Goal</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead><tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10"><th class="px-4 py-2 font-semibold">Total</th><th class="px-4 py-2 font-semibold">Planet</th><th class="px-4 py-2 font-semibold">Best Suited For</th></tr></thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-1.5 font-bold">1</td><td class="px-4 py-1.5">Sun</td><td class="px-4 py-1.5">Entrepreneurs, leaders, executives</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">2</td><td class="px-4 py-1.5">Moon</td><td class="px-4 py-1.5">Counseling, hospitality, arts, diplomacy</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">3</td><td class="px-4 py-1.5">Jupiter</td><td class="px-4 py-1.5">Teachers, writers, media, consultants</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">4</td><td class="px-4 py-1.5">Rahu</td><td class="px-4 py-1.5">Tech, engineering, structured operations</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">5</td><td class="px-4 py-1.5">Mercury</td><td class="px-4 py-1.5">Sales, trading, marketing, travel, networking</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">6</td><td class="px-4 py-1.5">Venus</td><td class="px-4 py-1.5">Luxury, design, beauty, family harmony</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">7</td><td class="px-4 py-1.5">Ketu</td><td class="px-4 py-1.5">Research, IT, spirituality, deep focus</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-1.5 font-bold">8</td><td class="px-4 py-1.5">Saturn</td><td class="px-4 py-1.5">Real estate, finance, long-term authority</td></tr>
                    <tr><td class="px-4 py-1.5 font-bold">9</td><td class="px-4 py-1.5">Mars</td><td class="px-4 py-1.5">Sports, defense, bold action, social causes</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
HTML,
                'faqs' => [
                    ['How is mobile number numerology calculated?', 'Sum all 10 digits of your phone number (excluding country code) and reduce the compound total down to a single digit from 1 to 9.'],
                    ['Should I include the country code (+91)?', 'No—standard mobile number numerology uses only your core 10-digit subscriber number.'],
                    ['How do I check compatibility with my Date of Birth?', 'Enter your Date of Birth in the optional field above to compare your phone number’s ruling digit with your personal Destiny and Driver numbers.'],
                    ['Which mobile number total is best for business?', 'Number 5 (Mercury) for networking/sales, 1 (Sun) for leadership, 6 (Venus) for client goodwill, and 3 (Jupiter) for advisory roles are popular choices.'],
                    ['Do I have to change my number if it is Not Compatible?', 'No—many people keep long-standing numbers without issue. Use numerology as reflective guidance rather than stress; pair with a verified astrologer if you are selecting a brand-new number.'],
                ],
            ],
            'lucky-name-numerology-calculator' => [
                'h1' => 'Lucky Name Numerology Calculator: Find Your Perfect Name',
                'subtitle' => 'Check how harmoniously your full name aligns with your birth date across Cheiro, Chaldean, and Pythagorean numerology—complete with 5 core numbers and compatibility score.',
                'html' => '<section class="space-y-6">
<h2>What Is Name Numerology?</h2>
<p>Name numerology is the ancient practice of translating every letter of your name into a vibrational number (1–9). Used across Chaldean, Cheiro, and Pythagorean traditions, it highlights how your spoken name interacts with your personality, ambitions, and birth date energy. Explore plain letter totals anytime with our <a href="/name-numerology-calculator">Name Numerology Calculator</a>.</p>

<h2>How to find your Lucky Name?</h2>
<p>A truly lucky name harmonizes smoothly with your core birth numbers—your <strong>Life Path Number</strong> (full date of birth) and <strong>Radical Number / Mulank</strong> (day of birth). You can also cross-check alignment across everyday vibrations like our <a href="/mobile-number-numerology-calculator">Mobile Number Numerology Calculator</a>.</p>

<h2>What is a Lucky Name Number Numerology Calculator?</h2>
<p>A <strong>Lucky Name Number Numerology Calculator</strong> automatically computes five key numerology pillars—Life Path, Radical (see our <a href="/mulank-calculator">Mulank Calculator</a>), Personality, Destiny, and Heart Desire—and evaluates how well they synchronize into a clear compatibility percentage.</p>

<h2>How Does the Lucky Name Numerology Calculator Work?</h2>
<ul>
<li>Enter your full name in English exactly as commonly used.</li>
<li>Select your birth day, month, and year from the dropdown menus.</li>
<li>Choose your preferred system: <strong>Cheiro</strong>, <strong>Chaldean</strong>, or <strong>Pythagorean</strong>.</li>
<li>Every letter maps to its system’s numeric value (ignoring spaces and punctuation).</li>
<li><strong>Life Path Number:</strong> Sum of all digits of your full date of birth reduced to 1–9.</li>
<li><strong>Radical Number (Mulank):</strong> Sum of the digits of your birth day reduced to 1–9.</li>
<li><strong>Destiny Number:</strong> Sum of every letter in your full name reduced to 1–9.</li>
<li><strong>Heart Desire Number:</strong> Sum of all vowels (A, E, I, O, U) in your name reduced to 1–9.</li>
<li><strong>Personality Number:</strong> Sum of all consonants in your name reduced to 1–9.</li>
<li>Pairwise harmony is checked across friendly, neutral, and contrasting planetary vibrations.</li>
<li>The result produces a clear compatibility percentage (0–100%).</li>
<li>Compatibility tiers label your alignment as Strong, Moderate, or Weak.</li>
<li>For comparing two people’s names, try our <a href="/name-compatibility-calculator">Name Compatibility Calculator</a>.</li>
</ul>

<h2>How to Change your Name According to Numerology?</h2>
<ul>
<li>Never change your legal name hastily based on a single quick score.</li>
<li>Check compatibility against both your Mulank and Life Path numbers first.</li>
<li>Keep changes subtle—many practitioners test adding or removing a single vowel.</li>
<li>Verify that the new spelling feels natural to pronounce and write daily.</li>
<li>Test the revised spelling under the same system (Cheiro, Chaldean, or Pythagorean).</li>
<li>Check how the updated Destiny, Personality, and Heart Desire numbers interact.</li>
<li>Avoid chasing one “universal lucky number”—harmony with your birth date matters most.</li>
<li>Use a new spelling consistently in signatures, email, or brand handles before legal paperwork.</li>
<li>Pay attention to personal confidence and feedback over several months.</li>
<li>Pair numerology adjustments with your full Vedic birth chart when possible.</li>
<li>Consult an experienced numerologist before making formal name changes.</li>
</ul>

<h2>What are the Benefits of Using a Lucky Name Calculator?</h2>
<ul>
<li><strong>Clarity Through Name:</strong> See how your name’s energy mirrors your natural strengths and habits.</li>
<li><strong>Instant Core Breakdown:</strong> Get all 5 major numerology numbers in one clean view.</li>
<li><strong>System Flexibility:</strong> Compare results effortlessly across Cheiro, Chaldean, and Pythagorean charts.</li>
<li><strong>Career Boost:</strong> Helpful for professionals, creators, and entrepreneurs evaluating personal or brand names.</li>
<li><strong>Baby Naming Support:</strong> Parents can test candidate spellings against a child’s birth date quickly.</li>
<li><strong>Relationship Awareness:</strong> Understand how your inner desires (vowels) align with your outer image (consonants).</li>
<li><strong>Zero Manual Errors:</strong> Eliminates arithmetic slips when totaling long multi-word names.</li>
<li><strong>Free &amp; Shareable:</strong> Run unlimited checks and share your report link anytime.</li>
</ul>

<h2>Conclusion</h2>
<p>Your name carries both personal memory and symbolic vibration. Whether you are checking your own name, choosing a brand title, or exploring baby-name spellings, understanding how your core numbers align offers grounded clarity. For a complete view of your chart, generate your <a href="/birth-natal-chart-calculator">Birth / Natal Chart</a> on Surya Path Kundli.</p>
</section>',
                'faqs' => [
                    ['How do I find my lucky name?', 'Enter your full name, date of birth, and preferred system (Cheiro, Chaldean, or Pythagorean) above to instantly see your 5 core numbers and name-birth compatibility percentage.'],
                    ['Which numerology is luckiest?', 'Chaldean and Cheiro are widely favored in India for name vibration analysis, while Pythagorean is popular globally—no single system is universally luckier, so consistency matters most.'],
                    ['How to convert name to numerology?', 'Assign each letter its numeric value under your chosen chart (e.g., Chaldean 1–8 or Pythagorean 1–9), add all values together, and reduce the sum to a single digit from 1 to 9.'],
                    ['What is the numerology of 1 2 3 4 5 6 7 8 9?', '1=Sun (leadership), 2=Moon (harmony), 3=Jupiter (creativity), 4=Rahu (structure), 5=Mercury (adaptability), 6=Venus (care), 7=Ketu (wisdom), 8=Saturn (discipline), and 9=Mars (compassion).'],
                    ['Can name changes improve family relationships?', 'A name adjustment cannot replace empathy and communication, though many families enjoy choosing harmonious spellings as a positive, mindful intention.'],
                ],
            ],
        ];

        $updated = 0;
        foreach ($calculators as $slug => $cfg) {
            $t = SeoPageTranslation::where('slug', $slug)->first();
            if ($t) {
                $updates = [
                    'h1' => $cfg['h1'],
                    'subtitle' => $cfg['subtitle'],
                    'body_html' => $cfg['html'],
                ];
                // Keep Name Numerology Calculator at exact root slug (no /numerology/ prefix)
                if ($slug === 'name-numerology-calculator') {
                    $updates['full_path'] = 'name-numerology-calculator';
                }
                $t->update($updates);
                $updated++;
            }

            foreach ($cfg['faqs'] as $idx => [$q, $a]) {
                SeoPageFaq::firstOrCreate(
                    ['page_key' => $slug, 'question' => $q],
                    [
                        'answer' => $a,
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }

            if ($slug === 'moon-phase-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'What is the difference between Shukla and Krishna Paksha?')
                    ->delete();
            }
            if ($slug === 'flames-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'Is FLAMES scientifically accurate?')
                    ->delete();
            }
            if ($slug === 'friendship-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'Can I check compatibility with business partners too?')
                    ->delete();
            }
            if ($slug === 'ishta-devata-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'Can I worship my Ishta Devata daily?')
                    ->delete();
            }
            if ($slug === 'transit-chart-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'Which planetary transits matter most?')
                    ->delete();
            }
            if ($slug === 'mulank-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'What is the difference between Mulank and Bhagyank?')
                    ->delete();
            }
            if ($slug === 'age-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'Does this Age Calculator account for leap years?')
                    ->delete();
            }
            if ($slug === 'lucky-name-numerology-calculator') {
                SeoPageFaq::where('page_key', $slug)
                    ->where('question', 'Can small spelling changes improve name vibration?')
                    ->delete();
            }
        }

        // Also seed default fallback FAQs under page_key = 'calculators' (public-safe only!)
        SeoPageFaq::where('page_key', 'calculators')
            ->where('question', 'like', '%Admin Panel%')
            ->delete();
        SeoPageFaq::firstOrCreate(
            ['page_key' => 'calculators', 'question' => 'Are these astrology and numerology calculators free to use?'],
            ['answer' => 'Yes, all 25 calculators on Surya Path Kundli are 100% free to use with instant results and no sign-up required.', 'sort_order' => 1, 'is_active' => true]
        );
        SeoPageFaq::firstOrCreate(
            ['page_key' => 'calculators', 'question' => 'How can I get a more detailed personalized reading?'],
            ['answer' => 'For chart-specific analysis covering houses, Dashas, Yogas, and remedies, explore our Free Janam Kundli or consult a verified Vedic astrologer via Chat or Call.', 'sort_order' => 2, 'is_active' => true]
        );

        try {
            Cache::store(config('seo.cache_store', 'seo_failover'))->flush();
        } catch (\Throwable) {
        }
        try {
            Cache::flush();
        } catch (\Throwable) {
        }

        $this->command?->info("Seeded rich content & FAQs for {$updated} / " . count($calculators) . ' calculators.');
    }
}
