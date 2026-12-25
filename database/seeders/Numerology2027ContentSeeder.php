<?php

namespace Database\Seeders;

use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;

class Numerology2027ContentSeeder extends Seeder
{
    public function run(): void
    {
        $html = <<<'HTML'
<section class="space-y-6">
    <div>
        <h2>What Does 2027 Mean in Numerology?</h2>
        <p>In numerology, every calendar year carries a unique energetic signature called the <strong>Universal Year Number</strong>. For <strong>2027</strong>, we add the digits together: <strong>2 + 0 + 2 + 7 = 11</strong>, which further reduces to <strong>1 + 1 = 2</strong>. This makes 2027 a rare combination of <strong>Master Number 11</strong> and root <strong>Number 2</strong>, governed by the <strong>Moon (Chandra)</strong>.</p>
        <p>After the bold, pioneering energy of 2026 (a Universal 1 Year), 2027 shifts the collective focus toward <strong>intuition, emotional balance, diplomacy, partnerships, and spiritual awareness</strong>. Rather than rushing forward alone, the greatest breakthroughs in 2027 come from collaboration, patience, active listening, and trusting your inner voice.</p>
    </div>

    <div>
        <h2>Key Themes of Universal Year 2027 (11 / 2)</h2>
        <ul>
            <li><strong>Partnerships &amp; Collaboration:</strong> Joint ventures, marriage decisions, business alliances, and team projects receive strong cosmic support.</li>
            <li><strong>Intuition &amp; Spiritual Growth:</strong> Master Number 11 amplifies gut instincts, creative inspiration, meditation, and emotional clarity.</li>
            <li><strong>Diplomacy Over Conflict:</strong> Soft power, empathy, and thoughtful communication solve problems far faster than aggression.</li>
            <li><strong>Emotional Balance:</strong> Because the Moon governs emotions, maintaining calm daily routines, quality sleep, and mindful boundaries is essential.</li>
        </ul>
    </div>

    <div>
        <h2>Detailed Numerology 2027 Predictions (Numbers 1 to 9)</h2>
        <p>Find your <strong>Mulank (Birth Number)</strong> or <strong>Life Path Number</strong> below to read your complete 2027 outlook across love, career, finance, and health. <em>(All sections below are 100% editable from Admin → SEO Manager.)</em></p>
    </div>

    <div class="space-y-5">
        <div>
            <h3>Number 1 (Ruling Planet: Sun) — Lead with Empathy</h3>
            <p><strong>Career &amp; Business:</strong> Your natural leadership shines brightest when paired with strong teamwork. Avoid micromanaging; delegate wisely and welcome fresh ideas from partners.</p>
            <p><strong>Love &amp; Relationships:</strong> Pride can create friction early in the year. Honest, gentle conversations deepen trust with your partner or family.</p>
            <p><strong>Finance &amp; Health:</strong> Steady financial progress is favored over risky speculation. Prioritize heart health, morning sunlight, and stress management.</p>
        </div>

        <div>
            <h3>Number 2 (Ruling Planet: Moon) — Your Signature Year</h3>
            <p><strong>Career &amp; Business:</strong> 2027 mirrors your core vibration, bringing recognition for diplomacy, counseling, design, healing, and collaborative roles.</p>
            <p><strong>Love &amp; Relationships:</strong> Emotional bonds flourish. Singles may meet someone deeply compatible, while committed couples feel renewed closeness.</p>
            <p><strong>Finance &amp; Health:</strong> Listen to your intuition before signing major agreements. Guard against overthinking and keep a consistent sleep schedule.</p>
        </div>

        <div>
            <h3>Number 3 (Ruling Planet: Jupiter) — Expand Your Voice</h3>
            <p><strong>Career &amp; Business:</strong> Excellent year for writers, teachers, marketers, creators, and public speakers. Networking opens unexpected doors in Q2 and Q3.</p>
            <p><strong>Love &amp; Relationships:</strong> Joyful energy surrounds romance and friendships. Express feelings clearly to avoid misunderstandings.</p>
            <p><strong>Finance &amp; Health:</strong> Multiple income streams are possible if you avoid impulsive spending. Balance social energy with quiet recovery days.</p>
        </div>

        <div>
            <h3>Number 4 (Ruling Planet: Rahu) — Adapt &amp; Build</h3>
            <p><strong>Career &amp; Business:</strong> Structured planning remains your strength, but 2027 asks you to stay flexible when collaborators change direction.</p>
            <p><strong>Love &amp; Relationships:</strong> Show emotional warmth, not just practical support. Small gestures of appreciation transform close relationships.</p>
            <p><strong>Finance &amp; Health:</strong> Great year for long-term savings and real estate research. Watch posture, hydration, and work-life boundaries.</p>
        </div>

        <div>
            <h3>Number 5 (Ruling Planet: Mercury) — Purposeful Momentum</h3>
            <p><strong>Career &amp; Business:</strong> Travel, media, trading, and tech ventures bring exciting opportunities. Focus on completing your top two goals before starting new ones.</p>
            <p><strong>Love &amp; Relationships:</strong> Chemistry is high, though restlessness can test patience. Clear expectations keep connections strong.</p>
            <p><strong>Finance &amp; Health:</strong> Income fluctuates if unchecked—automate savings early in the year. Channel nervous energy into regular exercise.</p>
        </div>

        <div>
            <h3>Number 6 (Ruling Planet: Venus) — Harmony, Love &amp; Luxury</h3>
            <p><strong>Career &amp; Business:</strong> Creative, hospitality, wellness, fashion, and client-facing fields thrive. Partnerships bring both goodwill and steady profit.</p>
            <p><strong>Love &amp; Relationships:</strong> One of the strongest years for engagements, marriage, home upgrades, and deepening family harmony.</p>
            <p><strong>Finance &amp; Health:</strong> Enjoy comforts responsibly while avoiding overspending on aesthetics. Balance rich foods with mindful fitness.</p>
        </div>

        <div>
            <h3>Number 7 (Ruling Planet: Ketu) — Inner Mastery</h3>
            <p><strong>Career &amp; Business:</strong> Research, analytics, spirituality, astrology, and specialized technical work shine. Behind-the-scenes effort pays off later in the year.</p>
            <p><strong>Love &amp; Relationships:</strong> You may crave extra solitude. Communicate that need kindly so loved ones don't mistake it for distance.</p>
            <p><strong>Finance &amp; Health:</strong> Avoid hasty investments; rely on verified data and intuition. Meditation, journaling, and nature walks restore vitality.</p>
        </div>

        <div>
            <h3>Number 8 (Ruling Planet: Saturn) — Disciplined Growth</h3>
            <p><strong>Career &amp; Business:</strong> Authority and responsibility grow steadily. Ethical leadership and patient negotiation yield long-lasting career milestones.</p>
            <p><strong>Love &amp; Relationships:</strong> Don't let work consume every evening. Scheduling dedicated family time brings emotional stability and peace.</p>
            <p><strong>Finance &amp; Health:</strong> Strong potential for wealth consolidation and debt reduction. Protect joint health, rest well, and stay consistent with routines.</p>
        </div>

        <div>
            <h3>Number 9 (Ruling Planet: Mars) — Complete &amp; Renew</h3>
            <p><strong>Career &amp; Business:</strong> High energy helps you finish pending projects and clear old clutter. Mentor others and collaborate rather than pushing alone.</p>
            <p><strong>Love &amp; Relationships:</strong> Forgiveness heals past tensions. Compassion softens Mars's intensity and invites deeper mutual respect.</p>
            <p><strong>Finance &amp; Health:</strong> Wise charitable giving and clearing old dues improve financial flow. Practice cooling breathwork and stay well hydrated.</p>
        </div>
    </div>

    <div>
        <h2>Lucky Colors, Days &amp; Remedies for 2027</h2>
        <ul>
            <li><strong>Lucky Colors:</strong> White, Pearl, Cream, Silver, Soft Blue, and Pastel Yellow (Moon &amp; Jupiter harmony).</li>
            <li><strong>Auspicious Days:</strong> Monday (Moon) and Thursday (Jupiter).</li>
            <li><strong>Simple Remedy:</strong> Spend a few quiet minutes every Monday evening reflecting or meditating to stay aligned with 2027's intuitive 11/2 energy.</li>
        </ul>
    </div>

    <div>
        <h2>Frequently Asked Questions About Numerology 2027</h2>
        <h3>How is the Universal Year Number for 2027 calculated?</h3>
        <p>Add all digits of the year: 2 + 0 + 2 + 7 = 11. In numerology, 11 is a Master Number and further reduces to 2 (1 + 1 = 2).</p>
        <h3>Is 2027 a good year for marriage and partnerships?</h3>
        <p>Yes. Because 2027 carries strong Number 2 (Moon) vibration, it is considered highly supportive for emotional bonding, marriage decisions, and balanced business partnerships.</p>
        <h3>Can I edit this Numerology 2027 content from the Admin Panel?</h3>
        <p>Yes. Go to <strong>Admin → SEO Manager → Pages</strong>, edit <code>numerology/numerology-2027</code>, and update the body content anytime without touching code.</p>
    </div>
</section>
HTML;

        $t = SeoPageTranslation::where('slug', 'numerology-2027')->first();
        if ($t) {
            $t->body_html = $html;
            $t->save();
            $this->command?->info('Updated numerology-2027 body_html (' . strlen($html) . ' bytes).');
        }
    }
}
