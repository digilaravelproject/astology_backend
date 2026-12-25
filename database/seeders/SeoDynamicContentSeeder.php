<?php

namespace Database\Seeders;

use App\Models\SeoNumerologyCard;
use App\Models\SeoPageFaq;
use App\Models\SeoTarotCard;
use App\Models\SeoZodiacSign;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SeoDynamicContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 22 Major Arcana Tarot Cards
        $tarotCards = [
            ['0',     'The Fool',          'fa-feather',           'Yes',   'New beginnings, leap of faith, optimism', 'Fresh opportunities await. Trust the journey and stay open to spontaneous growth.', 'Pause before leaping. Check practical details to avoid unnecessary risks.'],
            ['I',     'The Magician',      'fa-wand-magic-sparkles','Yes',  'Manifestation, skill, willpower', 'You already hold every tool needed to turn your ideas into real results.', 'Scatter or hesitation may slow momentum. Re-focus on one clear intention.'],
            ['II',    'The High Priestess','fa-moon',              'Maybe', 'Intuition, inner wisdom, stillness', 'Listen quietly to your inner voice—answers are revealed through patience.', 'Ignoring your instincts or rushing outward noise creates confusion.'],
            ['III',   'The Empress',       'fa-crown',             'Yes',   'Abundance, creativity, nurturing', 'Comfort, warmth, and flourishing creative or romantic blessings surround you.', 'Remember to nurture yourself too before pouring endlessly into others.'],
            ['IV',    'The Emperor',       'fa-chess-king',        'Yes',   'Structure, authority, stability', 'Discipline and clear leadership create solid long-term foundations.', 'Soften rigid expectations to keep harmony in close partnerships.'],
            ['V',     'The Hierophant',    'fa-landmark',          'Maybe', 'Tradition, wisdom, guidance', 'Trusted mentors, timeless values, and structured learning serve you well.', 'Question outdated rules and honor what genuinely feels aligned.'],
            ['VI',    'The Lovers',        'fa-heart',             'Yes',   'Harmony, union, conscious choice', 'Deep connection, mutual respect, and heartfelt alignment shine brightly.', 'Clear up mixed signals and choose what matches your core values.'],
            ['VII',   'The Chariot',       'fa-shield-halved',     'Yes',   'Determination, victory, focus', 'Stay steady—focused willpower carries you straight toward your goal.', 'Slow down and align your direction before pushing harder.'],
            ['VIII',  'Strength',          'fa-fire-flame-curved', 'Yes',   'Courage, compassion, patience', 'Gentle resilience overcomes obstacles far more gracefully than force.', 'Reconnect with calm self-belief and release lingering self-doubt.'],
            ['IX',    'The Hermit',        'fa-lightbulb',         'Maybe', 'Reflection, solitude, truth', 'Stepping back for quiet reflection brings crystal-clear insight.', 'Do not isolate too long—reach out to a trusted friend or guide.'],
            ['X',     'Wheel of Fortune',  'fa-compass',           'Yes',   'Destiny, turning point, luck', 'A positive shift is turning in your favor—welcome the new cycle.', 'Temporary delays clear soon; stay adaptable and grounded.'],
            ['XI',    'Justice',           'fa-scale-balanced',    'Maybe', 'Fairness, truth, karma', 'Honest actions and balanced decisions bring well-earned rewards.', 'Take a closer look at all facts before making final commitments.'],
            ['XII',   'The Hanged Man',    'fa-hourglass-half',    'Maybe', 'Pause, perspective, surrender', 'A brief pause reveals a wiser perspective you would have missed by rushing.', 'Release resistance so stagnant energy can start moving again.'],
            ['XIII',  'Death',             'fa-rotate',            'No',    'Transformation, release, rebirth', 'Closing an outdated chapter clears space for powerful renewal.', 'Holding onto what has ended delays the fresh start waiting for you.'],
            ['XIV',   'Temperance',        'fa-droplet',           'Yes',   'Balance, moderation, healing', 'Patience and calm blending of priorities bring lasting harmony.', 'Notice where extremes are draining your peace and restore balance.'],
            ['XV',    'The Devil',         'fa-link',              'No',    'Attachment, awareness, freedom', 'Spot habits or expectations that bind you—awareness breaks the cycle.', 'You are ready to release limiting patterns and reclaim your freedom.'],
            ['XVI',   'The Tower',         'fa-bolt',              'No',    'Breakthrough, sudden change, truth', 'Unexpected shifts clear fragile foundations to make room for truth.', 'Embrace needed change calmly instead of resisting it.'],
            ['XVII',  'The Star',          'fa-star',              'Yes',   'Hope, renewal, inspiration', 'Healing light returns—stay hopeful and trust your unfolding path.', 'Reignite faith with small daily moments of gratitude and rest.'],
            ['XVIII', 'The Moon',          'fa-cloud-moon',        'No',    'Mystery, intuition, dreams', 'Not every detail is visible yet; rely on calm intuition and patience.', 'Fog lifts soon, bringing emotional clarity and peace of mind.'],
            ['XIX',   'The Sun',           'fa-sun',               'Yes',   'Joy, success, vitality', 'Radiant clarity, confidence, and heartfelt happiness illuminate your path.', 'Bright days remain close—focus on steady warmth and optimism.'],
            ['XX',    'Judgement',         'fa-bell',              'Yes',   'Awakening, clarity, calling', 'A meaningful breakthrough invites you to step confidently into your next chapter.', 'Release harsh self-criticism and forgive past mistakes.'],
            ['XXI',   'The World',         'fa-globe',             'Yes',   'Completion, mastery, fulfillment', 'A proud milestone arrives—celebrate your growth and readiness for more.', 'Tie up final loose ends so you can complete this cycle smoothly.'],
        ];

        foreach ($tarotCards as $idx => [$num, $name, $icon, $yn, $kw, $up, $rev]) {
            SeoTarotCard::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'numeral' => $num,
                    'name' => $name,
                    'arcana_type' => 'major',
                    'icon_class' => $icon,
                    'yes_no' => $yn,
                    'keywords' => $kw,
                    'upright_meaning' => $up,
                    'reversed_meaning' => $rev,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        // 2. 12 Zodiac Signs & Lucky Config
        $zodiacs = [
            ['aries',       'Mesh',      'Mar 21 – Apr 19', '♈', 'Fire',  'Mars',    'Ram',          'The Emperor',    'Red Coral (Moonga)', '#E11D48', '#7C3AED', '11:29 AM – 12:21 PM', 'Confident',  8, 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300'],
            ['taurus',      'Vrishabh',  'Apr 20 – May 20', '♉', 'Earth', 'Venus',   'Bull',         'The Hierophant', 'Diamond / Opal',     '#10B981', '#F59E0B', '10:15 AM – 11:10 AM', 'Grounded',   6, 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300'],
            ['gemini',      'Mithun',    'May 21 – Jun 20', '♊', 'Air',   'Mercury', 'Twins',        'The Lovers',     'Emerald (Panna)',    '#F59E0B', '#0EA5E9', '09:45 AM – 10:40 AM', 'Curious',    5, 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300'],
            ['cancer',      'Kark',      'Jun 21 – Jul 22', '♋', 'Water', 'Moon',    'Crab',         'The Chariot',    'Pearl (Moti)',       '#0EA5E9', '#E2E8F0', '01:20 PM – 02:15 PM', 'Intuitive',  2, 'bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300'],
            ['leo',         'Singh',     'Jul 23 – Aug 22', '♌', 'Fire',  'Sun',     'Lion',         'Strength',       'Ruby (Manik)',       '#F97316', '#EAB308', '12:00 PM – 12:55 PM', 'Radiant',    1, 'bg-orange-50 dark:bg-orange-950/40 text-orange-700 dark:text-orange-300'],
            ['virgo',       'Kanya',     'Aug 23 – Sep 22', '♍', 'Earth', 'Mercury', 'Maiden',       'The Hermit',     'Emerald (Panna)',    '#65A30D', '#0D9488', '10:50 AM – 11:45 AM', 'Focused',    3, 'bg-lime-50 dark:bg-lime-950/40 text-lime-700 dark:text-lime-300'],
            ['libra',       'Tula',      'Sep 23 – Oct 22', '♎', 'Air',   'Venus',   'Scales',       'Justice',        'Opal / Diamond',     '#EC4899', '#6366F1', '02:10 PM – 03:05 PM', 'Balanced',   7, 'bg-pink-50 dark:bg-pink-950/40 text-pink-700 dark:text-pink-300'],
            ['scorpio',     'Vrishchik', 'Oct 23 – Nov 21', '♏', 'Water', 'Mars',    'Scorpion',     'Death',          'Red Coral (Moonga)', '#991B1B', '#1E293B', '03:30 PM – 04:20 PM', 'Intense',    9, 'bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-300'],
            ['sagittarius', 'Dhanu',     'Nov 22 – Dec 21', '♐', 'Fire',  'Jupiter', 'Archer',       'Temperance',     'Yellow Sapphire',    '#D97706', '#7C3AED', '11:05 AM – 12:00 PM', 'Optimistic', 4, 'bg-amber-100/70 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300'],
            ['capricorn',   'Makar',     'Dec 22 – Jan 19', '♑', 'Earth', 'Saturn',  'Goat',         'The Devil',      'Blue Sapphire',      '#334155', '#0F766E', '04:00 PM – 04:55 PM', 'Determined', 8, 'bg-slate-100 dark:bg-slate-800/60 text-slate-700 dark:text-slate-200'],
            ['aquarius',    'Kumbh',     'Jan 20 – Feb 18', '♒', 'Air',   'Saturn',  'Water Bearer', 'The Star',       'Blue Sapphire',      '#06B6D4', '#3B82F6', '02:40 PM – 03:35 PM', 'Inspired',   4, 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300'],
            ['pisces',      'Meen',      'Feb 19 – Mar 20', '♓', 'Water', 'Jupiter', 'Fish',         'The Moon',       'Yellow Sapphire',    '#14B8A6', '#8B5CF6', '01:00 PM – 01:55 PM', 'Dreamy',     3, 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300'],
        ];

        foreach ($zodiacs as $idx => $z) {
            SeoZodiacSign::firstOrCreate(
                ['sign' => $z[0]],
                [
                    'hindi_name' => $z[1],
                    'date_range' => $z[2],
                    'glyph' => $z[3],
                    'element' => $z[4],
                    'ruling_planet' => $z[5],
                    'symbol' => $z[6],
                    'tarot_card' => $z[7],
                    'lucky_stone' => $z[8],
                    'swatch_color_1' => $z[9],
                    'swatch_color_2' => $z[10],
                    'auspicious_time' => $z[11],
                    'default_mood' => $z[12],
                    'default_lucky_number' => $z[13],
                    'badge_classes' => $z[14],
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 3. 9 Numerology Cards (for Numerology 2027 3x3 grid & calculator)
        $numerology = [
            [1, 'Sun',     'New Beginnings & Leadership',    'Strong year for leadership collaborations. Balance ambition with patience in relationships and finances.', 'A fresh 9-year cycle starts. Ideal for launching projects, bold career moves, and independence.', 'bg-amber-50 dark:bg-amber-950/30 border-amber-200/70'],
            [2, 'Moon',    'Harmony & Partnerships',         'Your signature year! Intuition peaks, emotional bonds deepen, and creative partnerships flourish.', 'Double Moon energy in 2027. Focus on relationships, diplomacy, teamwork, and patience.', 'bg-sky-50 dark:bg-sky-950/30 border-sky-200/70'],
            [3, 'Jupiter', 'Creativity & Expansion',         'Great for communication, learning, and expanding your social and professional circle.', 'A joyful year for communication, artistic expression, networking, and social visibility.', 'bg-yellow-50 dark:bg-yellow-950/30 border-yellow-200/70'],
            [4, 'Rahu',    'Structure & Stability',          'Steady planning pays off. Stay adaptable to unexpected shifts and prioritize long-term security.', 'Time to build solid foundations in work, health, and finances through steady discipline.', 'bg-slate-50 dark:bg-slate-800/40 border-slate-200/80'],
            [5, 'Mercury', 'Change & Freedom',               'Travel, networking, and fresh ideas bring growth. Channel restless energy into focused goals.', 'Expect dynamic shifts, travel, new opportunities, and exciting personal flexibility.', 'bg-emerald-50 dark:bg-emerald-950/30 border-emerald-200/70'],
            [6, 'Venus',   'Love, Family & Responsibility',  'A harmonious year for love, marriage, home upgrades, and luxury or creative ventures.', 'Focus centers on home, marriage, caregiving, and creating beauty and harmony around you.', 'bg-rose-50 dark:bg-rose-950/30 border-rose-200/70'],
            [7, 'Ketu',    'Wisdom & Introspection',         'Deep spiritual and intellectual breakthroughs. Trust your instincts before major commitments.', 'A reflective year favoring research, spirituality, skill mastery, and inner clarity.', 'bg-indigo-50 dark:bg-indigo-950/30 border-indigo-200/70'],
            [8, 'Saturn',  'Power, Wealth & Achievement',    'Career authority and financial discipline bring tangible rewards through patient effort.', 'Strong momentum for career recognition, business growth, and financial rewards.', 'bg-stone-100 dark:bg-stone-800/40 border-stone-300/70'],
            [9, 'Mars',    'Completion & Renewal',           'High energy and completion of key goals. Lead with compassion to avoid unnecessary conflicts.', 'Release old chapters gracefully, forgive, and prepare your space for a brand-new cycle in 2028.', 'bg-orange-50 dark:bg-orange-950/30 border-orange-200/70'],
        ];

        foreach ($numerology as [$n, $planet, $theme, $short, $calc, $cls]) {
            SeoNumerologyCard::firstOrCreate(
                ['number' => $n],
                [
                    'planet' => $planet,
                    'theme_title' => $theme,
                    'short_card_text' => $short,
                    'calculator_description' => $calc,
                    'badge_classes' => $cls,
                ]
            );
        }

        // 4. Default Admin-Manageable Page FAQs
        $faqs = [
            ['home', 'How accurate are Surya Path Kundli & Panchang predictions?', 'Our predictions are based on authentic Vedic astronomical algorithms and real-time planetary calculations verified by senior Vedic Acharyas.'],
            ['home', 'Are my personal consultation chats and call details confidential?', 'Yes, 100%. All chats and voice calls on Surya Path are strictly private between you and your astrologer.'],
            ['kundli', 'What details do I need to generate my Free Kundli?', 'You only need your Date of Birth, exact Time of Birth, and Place of Birth to calculate your Lagna, Rashi, houses, and dashas.'],
            ['kundli-matching', 'What is the minimum Guna Milan score for marriage?', 'Traditionally, 18 out of 36 Gunas is considered decent, 24+ is good compatibility, and 30+ is considered a very strong match.'],
            ['compatibility', 'Can two opposite zodiac elements have a successful relationship?', 'Yes! Differences often inspire growth when paired with mutual respect, patience, and honest communication.'],
            ['tarot', 'What does a Reversed Tarot card mean?', 'A reversed card invites inner reflection—highlighting a delay, blockage, or gentle reminder to restore balance before moving ahead.'],
        ];

        foreach ($faqs as $idx => [$pageKey, $q, $a]) {
            SeoPageFaq::firstOrCreate(
                ['page_key' => $pageKey, 'question' => $q],
                [
                    'answer' => $a,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        $this->command?->info('Seeded 22 Tarot cards, 12 Zodiac signs, 9 Numerology cards, and default Page FAQs.');
    }
}
