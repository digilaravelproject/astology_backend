<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;
use Carbon\CarbonImmutable;

final class VedicAstrologyCalculatorService implements CalculatorInterface
{
    /** @var list<array{sign: string, hindi: string, lord: string, element: string, traits: string}> */
    private const RASHIS = [
        ['sign' => 'Aries',       'hindi' => 'Mesh',      'lord' => 'Mars',    'element' => 'Fire',  'traits' => 'Courageous, direct, energetic, and natural initiator.'],
        ['sign' => 'Taurus',      'hindi' => 'Vrishabh',  'lord' => 'Venus',   'element' => 'Earth', 'traits' => 'Grounded, patient, loyal, and appreciates comfort and beauty.'],
        ['sign' => 'Gemini',      'hindi' => 'Mithun',    'lord' => 'Mercury', 'element' => 'Air',   'traits' => 'Curious, communicative, adaptable, and quick thinker.'],
        ['sign' => 'Cancer',      'hindi' => 'Kark',      'lord' => 'Moon',    'element' => 'Water', 'traits' => 'Intuitive, nurturing, emotionally deep, and protective.'],
        ['sign' => 'Leo',         'hindi' => 'Singh',     'lord' => 'Sun',     'element' => 'Fire',  'traits' => 'Confident, warm-hearted, creative, and natural leader.'],
        ['sign' => 'Virgo',       'hindi' => 'Kanya',     'lord' => 'Mercury', 'element' => 'Earth', 'traits' => 'Analytical, practical, detail-focused, and service-oriented.'],
        ['sign' => 'Libra',       'hindi' => 'Tula',      'lord' => 'Venus',   'element' => 'Air',   'traits' => 'Diplomatic, fair-minded, artistic, and values harmony.'],
        ['sign' => 'Scorpio',     'hindi' => 'Vrishchik', 'lord' => 'Mars',    'element' => 'Water', 'traits' => 'Focused, resilient, deeply intuitive, and transformative.'],
        ['sign' => 'Sagittarius', 'hindi' => 'Dhanu',     'lord' => 'Jupiter', 'element' => 'Fire',  'traits' => 'Optimistic, philosophical, adventurous, and truth-seeking.'],
        ['sign' => 'Capricorn',   'hindi' => 'Makar',     'lord' => 'Saturn',  'element' => 'Earth', 'traits' => 'Disciplined, ambitious, reliable, and patient builder.'],
        ['sign' => 'Aquarius',    'hindi' => 'Kumbh',     'lord' => 'Saturn',  'element' => 'Air',   'traits' => 'Innovative, independent, humanitarian, and forward-looking.'],
        ['sign' => 'Pisces',      'hindi' => 'Meen',      'lord' => 'Jupiter', 'element' => 'Water', 'traits' => 'Compassionate, imaginative, spiritual, and empathetic.'],
    ];

    /** @var list<array{name: string, lord: string, years: int, deity: string, letters: string}> */
    private const NAKSHATRAS = [
        ['name' => 'Ashwini',            'lord' => 'Ketu',    'years' => 7,  'deity' => 'Ashwini Kumaras', 'letters' => 'Chu, Che, Cho, La'],
        ['name' => 'Bharani',            'lord' => 'Venus',   'years' => 20, 'deity' => 'Yama',            'letters' => 'Li, Lu, Le, Lo'],
        ['name' => 'Krittika',           'lord' => 'Sun',     'years' => 6,  'deity' => 'Agni',            'letters' => 'A, I, U, E'],
        ['name' => 'Rohini',             'lord' => 'Moon',    'years' => 10, 'deity' => 'Brahma',          'letters' => 'O, Va, Vi, Vu'],
        ['name' => 'Mrigashira',         'lord' => 'Mars',    'years' => 7,  'deity' => 'Soma',            'letters' => 'Ve, Vo, Ka, Ki'],
        ['name' => 'Ardra',              'lord' => 'Rahu',    'years' => 18, 'deity' => 'Rudra',           'letters' => 'Ku, Gha, Ng, Chha'],
        ['name' => 'Punarvasu',          'lord' => 'Jupiter', 'years' => 16, 'deity' => 'Aditi',           'letters' => 'Ke, Ko, Ha, Hi'],
        ['name' => 'Pushya',             'lord' => 'Saturn',  'years' => 19, 'deity' => 'Brihaspati',      'letters' => 'Hu, He, Ho, Da'],
        ['name' => 'Ashlesha',           'lord' => 'Mercury', 'years' => 17, 'deity' => 'Nagas',           'letters' => 'Di, Du, De, Do'],
        ['name' => 'Magha',              'lord' => 'Ketu',    'years' => 7,  'deity' => 'Pitris',          'letters' => 'Ma, Mi, Mu, Me'],
        ['name' => 'Purva Phalguni',     'lord' => 'Venus',   'years' => 20, 'deity' => 'Bhaga',           'letters' => 'Mo, Ta, Ti, Tu'],
        ['name' => 'Uttara Phalguni',    'lord' => 'Sun',     'years' => 6,  'deity' => 'Aryaman',         'letters' => 'Te, To, Pa, Pi'],
        ['name' => 'Hasta',              'lord' => 'Moon',    'years' => 10, 'deity' => 'Savitar',         'letters' => 'Pu, Sha, Na, Tha'],
        ['name' => 'Chitra',             'lord' => 'Mars',    'years' => 7,  'deity' => 'Vishwakarma',     'letters' => 'Pe, Po, Ra, Ri'],
        ['name' => 'Swati',              'lord' => 'Rahu',    'years' => 18, 'deity' => 'Vayu',            'letters' => 'Ru, Re, Ro, Ta'],
        ['name' => 'Vishakha',           'lord' => 'Jupiter', 'years' => 16, 'deity' => 'Indra-Agni',      'letters' => 'Ti, Tu, Te, To'],
        ['name' => 'Anuradha',           'lord' => 'Saturn',  'years' => 19, 'deity' => 'Mitra',           'letters' => 'Na, Ni, Nu, Ne'],
        ['name' => 'Jyeshtha',           'lord' => 'Mercury', 'years' => 17, 'deity' => 'Indra',           'letters' => 'No, Ya, Yi, Yu'],
        ['name' => 'Mula',               'lord' => 'Ketu',    'years' => 7,  'deity' => 'Nirriti',         'letters' => 'Ye, Yo, Bha, Bhi'],
        ['name' => 'Purva Ashadha',      'lord' => 'Venus',   'years' => 20, 'deity' => 'Apah',            'letters' => 'Bhu, Dha, Pha, Dha'],
        ['name' => 'Uttara Ashadha',     'lord' => 'Sun',     'years' => 6,  'deity' => 'Vishvadevas',     'letters' => 'Bhe, Bho, Ja, Ji'],
        ['name' => 'Shravana',           'lord' => 'Moon',    'years' => 10, 'deity' => 'Vishnu',          'letters' => 'Khi, Khu, Khe, Kho'],
        ['name' => 'Dhanishta',          'lord' => 'Mars',    'years' => 7,  'deity' => 'Vasus',           'letters' => 'Ga, Gi, Gu, Ge'],
        ['name' => 'Shatabhisha',        'lord' => 'Rahu',    'years' => 18, 'deity' => 'Varuna',          'letters' => 'Go, Sa, Si, Su'],
        ['name' => 'Purva Bhadrapada',   'lord' => 'Jupiter', 'years' => 16, 'deity' => 'Aja Ekapada',     'letters' => 'Se, So, Da, Di'],
        ['name' => 'Uttara Bhadrapada',  'lord' => 'Saturn',  'years' => 19, 'deity' => 'Ahir Budhnya',    'letters' => 'Du, Tha, Jha, Na'],
        ['name' => 'Revati',             'lord' => 'Mercury', 'years' => 17, 'deity' => 'Pushan',          'letters' => 'De, Do, Cha, Chi'],
    ];

    /** @var list<array{planet: string, deity: string, focus: string}> */
    private const PLANET_DEITY = [
        ['planet' => 'Sun',     'deity' => 'Lord Surya / Lord Rama',       'focus' => 'Leadership, vitality, dharma, and self-confidence.'],
        ['planet' => 'Moon',    'deity' => 'Lord Shiva / Goddess Parvati', 'focus' => 'Peace of mind, emotional balance, and intuition.'],
        ['planet' => 'Mars',    'deity' => 'Lord Hanuman / Kartikeya',     'focus' => 'Courage, protection, discipline, and willpower.'],
        ['planet' => 'Mercury', 'deity' => 'Lord Vishnu / Lord Ganesha',   'focus' => 'Wisdom, speech, intellect, and business clarity.'],
        ['planet' => 'Jupiter', 'deity' => 'Lord Dakshinamurthy / Vishnu', 'focus' => 'Knowledge, spiritual grace, and prosperity.'],
        ['planet' => 'Venus',   'deity' => 'Goddess Lakshmi',              'focus' => 'Harmony, love, creativity, and abundance.'],
        ['planet' => 'Saturn',  'deity' => 'Lord Shani / Lord Hanuman',    'focus' => 'Karmic resilience, patience, and steady mastery.'],
    ];

    public function getKey(): string
    {
        return 'rashi';
    }

    public function getValidationRules(): array
    {
        return [
            'dob' => ['required', 'date'],
            'time' => ['nullable', 'string', 'max:10'],
            'name' => ['nullable', 'string', 'max:120'],
        ];
    }

    public function calculate(array $input): array
    {
        return $this->calculateRashi($input);
    }

    private function parseDob(array $input): CarbonImmutable
    {
        $raw = (string) ($input['dob'] ?? $input['birth_date'] ?? '2000-01-01');
        try {
            return CarbonImmutable::parse($raw, 'Asia/Kolkata');
        } catch (\Throwable) {
            return CarbonImmutable::create(2000, 1, 1, 12, 0, 0, 'Asia/Kolkata');
        }
    }

    /**
     * Compute true Julian Day (UT) and geographic coordinates from input.
     *
     * @param array<string, mixed> $input
     * @return array{dob: CarbonImmutable, utc: CarbonImmutable, jd: float, lat: float, lng: float, tz: string, time: ?string, unknown_time: bool}
     */
    private function buildContext(array $input): array
    {
        $loc = VedicEphemerisHelper::extractLocation($input);
        $rawDob = (string) ($input['dob'] ?? $input['birth_date'] ?? '2000-01-01');
        try {
            $dob = CarbonImmutable::parse($rawDob, $loc['tz']);
        } catch (\Throwable) {
            $dob = CarbonImmutable::create(2000, 1, 1, 12, 0, 0, $loc['tz']);
        }
        $unknownTime = !empty($input['unknown_time']);
        $rawTime = !$unknownTime ? trim((string) ($input['time'] ?? '')) : '';
        $time = $rawTime !== '' ? $rawTime : null;
        $utc = VedicEphemerisHelper::toUtc($dob, $time, $loc['tz']);
        $jd = VedicEphemerisHelper::julianDay($utc);

        return [
            'dob' => $dob,
            'utc' => $utc,
            'jd' => $jd,
            'lat' => $loc['lat'],
            'lng' => $loc['lng'],
            'tz' => $loc['tz'],
            'time' => $time,
            'unknown_time' => $unknownTime,
        ];
    }

    /**
     * Sidereal Moon longitude (0–360°) via Meeus Ch. 47 + Lahiri ayanamsha.
     */
    private function approxMoonLongitude(CarbonImmutable $dob, ?string $time = null, string $tz = VedicEphemerisHelper::DEFAULT_TZ): float
    {
        $utc = VedicEphemerisHelper::toUtc($dob, $time, $tz);
        $jd = VedicEphemerisHelper::julianDay($utc);

        return VedicEphemerisHelper::siderealLongitudes($jd)['Moon'];
    }

    private function approxSunSignIndex(CarbonImmutable $dob): int
    {
        $md = ((int) $dob->format('n')) * 100 + ((int) $dob->format('j'));
        return match (true) {
            $md >= 321 && $md <= 419 => 0,
            $md >= 420 && $md <= 520 => 1,
            $md >= 521 && $md <= 620 => 2,
            $md >= 621 && $md <= 722 => 3,
            $md >= 723 && $md <= 822 => 4,
            $md >= 823 && $md <= 922 => 5,
            $md >= 923 && $md <= 1022 => 6,
            $md >= 1023 && $md <= 1121 => 7,
            $md >= 1122 && $md <= 1221 => 8,
            $md >= 1222 || $md <= 119 => 9,
            $md >= 120 && $md <= 218 => 10,
            default => 11,
        };
    }

    public function calculateRashi(array $input): array
    {
        $ctx = $this->buildContext($input);
        $lon = VedicEphemerisHelper::siderealLongitudes($ctx['jd'])['Moon'];
        $idx = ((int) floor($lon / 30.0)) % 12;
        $r = self::RASHIS[$idx];

        return [
            'calculator' => 'rashi',
            'moon_sign' => $r['sign'],
            'hindi_rashi' => $r['hindi'],
            'ruling_planet' => $r['lord'],
            'element' => $r['element'],
            'traits' => $r['traits'],
            'disclaimer' => 'Computed using Meeus geocentric lunar longitude and Lahiri ayanamsha.',
        ];
    }

    public function calculateAscendant(array $input): array
    {
        $ctx = $this->buildContext($input);
        $ascLon = VedicEphemerisHelper::siderealAscendant($ctx['jd'], $ctx['lat'], $ctx['lng']);
        $ascIdx = ((int) floor($ascLon / 30.0)) % 12;
        $ascDeg = round(fmod($ascLon, 30.0), 2);
        $r = self::RASHIS[$ascIdx];

        $modalityMap = [
            0 => 'Cardinal (Chara)', 1 => 'Fixed (Sthira)', 2 => 'Mutable (Dwiswabhava)',
            3 => 'Cardinal (Chara)', 4 => 'Fixed (Sthira)', 5 => 'Mutable (Dwiswabhava)',
            6 => 'Cardinal (Chara)', 7 => 'Fixed (Sthira)', 8 => 'Mutable (Dwiswabhava)',
            9 => 'Cardinal (Chara)', 10 => 'Fixed (Sthira)', 11 => 'Mutable (Dwiswabhava)',
        ];
        $careerByEl = [
            'Fire'  => 'Leadership, entrepreneurship, sports, defense, media, and pioneering roles.',
            'Earth' => 'Finance, real estate, engineering, architecture, management, and grounded businesses.',
            'Air'   => 'Communication, technology, law, teaching, writing, design, and consulting.',
            'Water' => 'Healthcare, counseling, creative arts, hospitality, research, and spiritual guidance.',
        ];
        $relByEl = [
            'Fire'  => 'Passionate, direct, and loyal—thrives with honesty, respect, and shared adventure.',
            'Earth' => 'Steady, devoted, and practical—values long-term security and consistent affection.',
            'Air'   => 'Intellectually curious and expressive—connects deeply through conversation and friendship.',
            'Water' => 'Empathetic, nurturing, and intuitive—seeks emotional depth, trust, and closeness.',
        ];
        $healthByEl = [
            'Fire'  => 'Strong vitality; balance intense pace with hydration, cooling foods, and restful sleep.',
            'Earth' => 'Reliable stamina; prioritize regular movement, posture, and flexible daily routines.',
            'Air'   => 'Active mind; calm the nervous system with breathwork, screen breaks, and steady meals.',
            'Water' => 'Sensitive energy; protect emotional boundaries, digestion, and restorative evening rest.',
        ];
        $physicalByEl = [
            'Fire'  => 'Dynamic posture, expressive eyes, warm presence, and energetic stride.',
            'Earth' => 'Balanced, well-grounded frame, calm facial expression, and composed bearing.',
            'Air'   => 'Agile build, quick expressive gestures, alert gaze, and youthful appearance.',
            'Water' => 'Soft, approachable features, luminous eyes, and gentle, fluid demeanor.',
        ];

        $modality = $modalityMap[$ascIdx];
        $about = "With {$r['sign']} ({$r['hindi']}) rising at {$ascDeg}° on the eastern horizon, your Lagna is ruled by {$r['lord']} ({$r['element']} element, {$modality} quality). This shapes your first impression, vitality, and core approach to life.";

        $result = [
            'calculator' => 'ascendant',
            'rising_sign' => $r['sign'],
            'hindi_lagna' => $r['hindi'],
            'ascendant_degree' => "{$ascDeg}°",
            'ruling_planet' => $r['lord'],
            'element' => $r['element'],
            'modality' => $modality,
            'personality_traits' => $r['traits'],
            'career_path' => $careerByEl[$r['element']] ?? '',
            'relationships' => $relByEl[$r['element']] ?? '',
            'health_insights' => $healthByEl[$r['element']] ?? '',
            'ascendant_report' => [
                'name' => trim((string) ($input['name'] ?? '')),
                'has_name' => trim((string) ($input['name'] ?? '')) !== '',
                'rising_sign' => $r['sign'],
                'hindi_lagna' => $r['hindi'],
                'degree' => "{$ascDeg}°",
                'ruling_planet' => $r['lord'],
                'element' => $r['element'],
                'modality' => $modality,
                'dob_label' => $ctx['dob']->format('d M Y'),
                'time_label' => $ctx['time'] ? $ctx['time'] : '12:00 (default)',
                'place' => trim((string) ($input['place'] ?? '')),
                'tabs' => [
                    ['key' => 'about',       'label' => 'About',       'text' => $about],
                    ['key' => 'personality', 'label' => 'Personality', 'text' => $r['traits']],
                    ['key' => 'physical',    'label' => 'Physical',    'text' => $physicalByEl[$r['element']] ?? ''],
                    ['key' => 'health',      'label' => 'Health',      'text' => $healthByEl[$r['element']] ?? ''],
                    ['key' => 'career',      'label' => 'Career',      'text' => $careerByEl[$r['element']] ?? ''],
                    ['key' => 'love',        'label' => 'Love',        'text' => $relByEl[$r['element']] ?? ''],
                ],
            ],
            'disclaimer' => $ctx['unknown_time']
                ? 'Birth time marked unknown — shown as a noon reference estimate. Consult an astrologer for birth-time rectification.'
                : 'Sidereal Lagna computed via Local Sidereal Time (Lahiri ayanamsha) for your birth coordinates.',
        ];

        if (!empty($input['name'])) {
            $result = ['name' => trim((string) $input['name'])] + $result;
        }
        if (!empty($input['place'])) {
            $result['birth_place'] = trim((string) $input['place']);
        }

        return $result;
    }

    public function calculateNakshatra(array $input): array
    {
        $ctx = $this->buildContext($input);
        $lon = VedicEphemerisHelper::siderealLongitudes($ctx['jd'])['Moon'];
        $nakSpan = 360.0 / 27.0;
        $idx = ((int) floor($lon / $nakSpan)) % 27;
        $pada = ((int) floor(fmod($lon, $nakSpan) / ($nakSpan / 4.0))) + 1;
        $n = self::NAKSHATRAS[$idx];

        return [
            'calculator' => 'nakshatra',
            'nakshatra' => $n['name'],
            'pada' => $pada,
            'ruling_planet' => $n['lord'],
            'deity' => $n['deity'],
            'lucky_letters' => $n['letters'],
            'disclaimer' => 'Computed using Meeus geocentric lunar longitude and Lahiri ayanamsha.',
        ];
    }

    public function calculateDasha(array $input): array
    {
        $ctx = $this->buildContext($input);
        $lon = VedicEphemerisHelper::siderealLongitudes($ctx['jd'])['Moon'];
        $nakSpan = 360.0 / 27.0;
        $idx = ((int) floor($lon / $nakSpan)) % 27;
        $fracElapsed = fmod($lon, $nakSpan) / $nakSpan;
        $fracRemaining = max(0.0, 1.0 - $fracElapsed);
        $birthNak = self::NAKSHATRAS[$idx];

        $sequence = [
            ['Ketu',    7,  'Spiritual clarity, detachment, introspection, and karmic release.'],
            ['Venus',   20, 'Love, marriage, luxury, creativity, comforts, and relationships.'],
            ['Sun',     6,  'Leadership, vitality, recognition, career authority, and confidence.'],
            ['Moon',    10, 'Emotions, home, intuition, travel, and mental harmony.'],
            ['Mars',    7,  'Energy, courage, property, ambition, and decisive action.'],
            ['Rahu',    18, 'Rapid growth, ambition, foreign connections, and big shifts.'],
            ['Jupiter', 16, 'Wisdom, wealth, education, family blessings, and expansion.'],
            ['Saturn',  19, 'Discipline, patience, karmic mastery, and lasting career foundations.'],
            ['Mercury', 17, 'Communication, business, learning, logic, and networking.'],
        ];
        $startPos = 0;
        foreach ($sequence as $i => [$p]) {
            if ($p === $birthNak['lord']) {
                $startPos = $i;
                break;
            }
        }

        $cursor = $ctx['dob'];
        $now = CarbonImmutable::now($ctx['tz']);
        $currentDasha = $sequence[$startPos][0];
        $dashaTimeline = [];
        for ($k = 0; $k < 9; $k++) {
            [$planet, $yrs, $theme] = $sequence[($startPos + $k) % 9];
            $days = $k === 0
                ? (int) round($yrs * $fracRemaining * 365.2425)
                : (int) round($yrs * 365.2425);
            $end = $cursor->addDays($days);
            $isCurrent = $now->between($cursor, $end);
            if ($isCurrent) {
                $currentDasha = "{$planet} Mahadasha ({$cursor->format('d-m-Y')} – {$end->format('d-m-Y')})";
            }
            $dashaTimeline[] = [
                'planet' => $planet,
                'years' => $k === 0 ? round($yrs * $fracRemaining, 1) : $yrs,
                'start' => $k === 0 ? 'Birth' : $cursor->format('d-m-Y'),
                'end' => $end->format('d-m-Y'),
                'theme' => $theme,
                'is_birth' => $k === 0,
                'is_current' => $isCurrent,
            ];
            $cursor = $end;
        }

        $result = [
            'calculator' => 'dasha',
            'birth_nakshatra' => $birthNak['name'],
            'birth_dasha_lord' => $birthNak['lord'],
            'current_mahadasha' => $currentDasha,
            'dasha_timeline' => $dashaTimeline,
            'disclaimer' => 'Vimshottari sequence computed from mean Vedic Moon longitude and remaining Nakshatra balance at birth.',
        ];
        if (!empty($input['name'])) {
            $result = ['name' => trim((string) $input['name'])] + $result;
        }
        return $result;
    }

    public function calculateMoonPhase(array $input): array
    {
        $ctx = $this->buildContext($input);
        $birthUtc = $ctx['utc'];
        $birthLocal = $birthUtc->setTimezone($ctx['tz']);
        $dob = $ctx['dob'];
        $unknownTime = $ctx['unknown_time'];
        $rawTime = $ctx['time'] ?? '';

        $ref = CarbonImmutable::create(2000, 1, 6, 18, 14, 0, 'UTC');
        $synodic = 29.53058867;
        $days = ($birthUtc->getTimestamp() - $ref->getTimestamp()) / 86400.0;
        $age = fmod($days, $synodic);
        if ($age < 0) {
            $age += $synodic;
        }

        $angleDeg = round(($age / $synodic) * 360.0, 1);
        $illum = (int) round((1 - cos(2 * M_PI * $age / $synodic)) / 2 * 100);
        $paksha = $angleDeg < 180.0 ? 'Shukla Paksha (Waxing)' : 'Krishna Paksha (Waning)';

        $phases = [
            [
                'key' => 'new-moon',
                'name' => 'New Moon',
                'vedic' => 'Amavasya',
                'archetype' => 'The Visionary',
                'number' => '#1',
                'start' => '337.5°',
                'end' => '22.5°',
                'traits' => ['Intuition', 'Beginnings', 'Renewal'],
                'meaning' => 'A quiet, seed-planting lunar phase connected with fresh intentions, inner stillness, and visionary thinking.',
            ],
            [
                'key' => 'waxing-crescent',
                'name' => 'Waxing Crescent',
                'vedic' => 'Shukla Pratipada – Chaturthi',
                'archetype' => 'The Seeker',
                'number' => '#2',
                'start' => '22.5°',
                'end' => '67.5°',
                'traits' => ['Curiosity', 'Hope', 'Momentum'],
                'meaning' => 'Rising light supports steady steps, learning, patience, and nurturing newly planted goals.',
            ],
            [
                'key' => 'first-quarter',
                'name' => 'First Quarter',
                'vedic' => 'Shukla Ashtami',
                'archetype' => 'The Builder',
                'number' => '#3',
                'start' => '67.5°',
                'end' => '112.5°',
                'traits' => ['Action', 'Courage', 'Focus'],
                'meaning' => 'A decisive turning point that favors overcoming resistance, bold choices, and disciplined progress.',
            ],
            [
                'key' => 'waxing-gibbous',
                'name' => 'Waxing Gibbous',
                'vedic' => 'Shukla Navami – Chaturdashi',
                'archetype' => 'The Refiner',
                'number' => '#4',
                'start' => '112.5°',
                'end' => '157.5°',
                'traits' => ['Precision', 'Growth', 'Devotion'],
                'meaning' => 'Near-peak energy ideal for polishing details, gathering feedback, and preparing for culmination.',
            ],
            [
                'key' => 'full-moon',
                'name' => 'Full Moon',
                'vedic' => 'Purnima',
                'archetype' => 'The Illuminator',
                'number' => '#5',
                'start' => '157.5°',
                'end' => '202.5°',
                'traits' => ['Clarity', 'Power', 'Realization'],
                'meaning' => 'Peak lunar illumination magnifies intuition, emotional awareness, fulfillment, and visible results.',
            ],
            [
                'key' => 'waning-gibbous',
                'name' => 'Waning Gibbous',
                'vedic' => 'Krishna Pratipada – Saptami',
                'archetype' => 'The Guide',
                'number' => '#6',
                'start' => '202.5°',
                'end' => '247.5°',
                'traits' => ['Wisdom', 'Gratitude', 'Sharing'],
                'meaning' => 'A reflective, generous phase suited for teaching, expressing gratitude, and integrating recent lessons.',
            ],
            [
                'key' => 'last-quarter',
                'name' => 'Last Quarter',
                'vedic' => 'Krishna Ashtami',
                'archetype' => 'The Releaser',
                'number' => '#7',
                'start' => '247.5°',
                'end' => '292.5°',
                'traits' => ['Balance', 'Release', 'Discernment'],
                'meaning' => 'Time to clear clutter, forgive old patterns, and let go of commitments that no longer align.',
            ],
            [
                'key' => 'waning-crescent',
                'name' => 'Waning Crescent',
                'vedic' => 'Krishna Navami – Chaturdashi',
                'archetype' => 'The Mystic',
                'number' => '#8',
                'start' => '292.5°',
                'end' => '337.5°',
                'traits' => ['Rest', 'Surrender', 'Healing'],
                'meaning' => 'The closing phase of the lunar month restores energy through quiet rest, meditation, and closure.',
            ],
        ];

        $phaseIndex = match (true) {
            $angleDeg < 22.5 || $angleDeg >= 337.5 => 0,
            $angleDeg < 67.5 => 1,
            $angleDeg < 112.5 => 2,
            $angleDeg < 157.5 => 3,
            $angleDeg < 202.5 => 4,
            $angleDeg < 247.5 => 5,
            $angleDeg < 292.5 => 6,
            default => 7,
        };
        $meta = $phases[$phaseIndex];

        $name = trim((string) ($input['name'] ?? ''));
        $place = trim((string) ($input['place'] ?? ''));
        $gender = in_array(strtolower((string) ($input['gender'] ?? '')), ['male', 'female'], true)
            ? ucfirst(strtolower((string) $input['gender']))
            : null;

        return [
            'calculator' => 'moon-phase',
            'moon_phase' => $meta['name'] . ($meta['key'] === 'new-moon' ? ' (Amavasya)' : ($meta['key'] === 'full-moon' ? ' (Purnima)' : '')),
            'illumination' => "{$illum}%",
            'paksha' => $paksha,
            'lunar_age_days' => round($age, 1),
            'meaning' => $meta['meaning'],
            'moon_phase_report' => [
                'has_name' => $name !== '',
                'name' => $name !== '' ? $name : 'Your',
                'gender' => $gender,
                'place' => $place !== '' ? $place : null,
                'dob_label' => $birthLocal->format('d M Y'),
                'time_label' => $rawTime !== '' && !$unknownTime ? $birthLocal->format('h:i A') : '12:00 PM (default)',
                'phase_key' => $meta['key'],
                'phase_name' => $meta['name'],
                'vedic_name' => $meta['vedic'],
                'archetype' => $meta['archetype'],
                'characteristics' => $meta['traits'],
                'phase_number' => $meta['number'],
                'phase_start_deg' => $meta['start'],
                'phase_end_deg' => $meta['end'],
                'angle_deg' => "{$angleDeg}°",
                'illumination_pct' => $illum,
                'paksha' => $paksha,
                'lunar_age_days' => round($age, 1),
                'meaning' => $meta['meaning'],
            ],
            'disclaimer' => 'Calculated using standard synodic lunar phase geometry (29.53 days). Traditional lunar meanings are for reflection and informational use.',
        ];
    }

    /**
     * Approximate sidereal Mars longitude (0–360°) using mean orbital motion (Lahiri ayanamsha offset).
     */
    private function approxMarsLongitude(CarbonImmutable $dob, ?string $time = null): float
    {
        $hour = 12.0;
        if ($time && str_contains($time, ':')) {
            [$h, $m] = array_pad(explode(':', $time), 2, '0');
            $hour = (float) $h + ((float) $m / 60.0);
        }
        $dt = $dob->setTime((int) floor($hour), (int) round(($hour - floor($hour)) * 60));
        $epoch = CarbonImmutable::create(2000, 1, 1, 12, 0, 0, 'UTC');
        $days = ($dt->utc()->getTimestamp() - $epoch->getTimestamp()) / 86400.0;
        // Mars mean heliocentric longitude & gentle equation of center approximation
        $meanLon = fmod(355.453 + 0.524033 * $days, 360.0);
        if ($meanLon < 0) {
            $meanLon += 360.0;
        }
        $anomalyRad = deg2rad(fmod(19.373 + 0.524021 * $days, 360.0));
        $tropical = fmod($meanLon + 10.691 * sin($anomalyRad) + 0.623 * sin(2 * $anomalyRad), 360.0);
        if ($tropical < 0) {
            $tropical += 360.0;
        }
        $sidereal = fmod($tropical - 23.85, 360.0);
        return $sidereal < 0 ? $sidereal + 360.0 : $sidereal;
    }

    private function ordinal(int $num): string
    {
        $suffix = match ($num % 100) {
            11, 12, 13 => 'th',
            default => match ($num % 10) {
                1 => 'st',
                2 => 'nd',
                3 => 'rd',
                default => 'th',
            },
        };
        return $num . $suffix;
    }

    public function calculateMangalDosh(array $input): array
    {
        $ctx = $this->buildContext($input);
        $unknownTime = $ctx['unknown_time'];
        $name = trim((string) ($input['name'] ?? ''));

        $sid = VedicEphemerisHelper::siderealLongitudes($ctx['jd']);
        $moonIdx = ((int) floor($sid['Moon'] / 30.0)) % 12;
        $moonRashi = self::RASHIS[$moonIdx];

        $marsIdx = ((int) floor($sid['Mars'] / 30.0)) % 12;
        $marsRashi = self::RASHIS[$marsIdx];

        $jupIdx = ((int) floor($sid['Jupiter'] / 30.0)) % 12;
        $ascLon = VedicEphemerisHelper::siderealAscendant($ctx['jd'], $ctx['lat'], $ctx['lng']);
        $ascIdx = ((int) floor($ascLon / 30.0)) % 12;

        // Houses (1-indexed) where Mars sits from Lagna & Moon
        $marsHouseFromLagna = (($marsIdx - $ascIdx + 12) % 12) + 1;
        $marsHouseFromMoon = (($marsIdx - $moonIdx + 12) % 12) + 1;

        $manglikHouses = [1, 2, 4, 7, 8, 12];
        $inLagna = in_array($marsHouseFromLagna, $manglikHouses, true);
        $inMoon = in_array($marsHouseFromMoon, $manglikHouses, true);

        // Classic Parashari Dosha Bhang (cancellation) checks
        $cancellations = [];
        if (in_array($marsIdx, [0, 7, 9], true)) {
            $cancellations[] = "Mars is placed in its own/exalted sign ({$marsRashi['sign']}).";
        }
        if ($marsHouseFromLagna === 1 && in_array($marsIdx, [0, 4, 5, 10], true)) {
            $cancellations[] = "Mars in the 1st house in {$marsRashi['sign']} softens or cancels Mangal Dosha per classical exceptions.";
        }
        if ($marsHouseFromLagna === 2 && in_array($marsIdx, [2, 5], true)) {
            $cancellations[] = "Mars in the 2nd house in Mercury's sign ({$marsRashi['sign']}) cancels Dosha.";
        }
        if ($marsHouseFromLagna === 12 && in_array($marsIdx, [1, 6], true)) {
            $cancellations[] = "Mars in the 12th house in Venus's sign ({$marsRashi['sign']}) cancels Dosha.";
        }
        $jupToMarsDiff = ($marsIdx - $jupIdx + 12) % 12;
        if (in_array($jupToMarsDiff, [0, 4, 6, 8], true)) {
            $cancellations[] = "Benefic Jupiter aspects/conjoins Mars (from {$this->ordinal((($jupIdx - $ascIdx + 12) % 12) + 1)} house), mitigating Dosha.";
        }
        if ($marsHouseFromLagna === 8 && in_array($marsIdx, [8, 11], true)) {
            $cancellations[] = "Mars in the 8th house in Jupiter's sign ({$marsRashi['sign']}) cancels Dosha.";
        }

        $rawDosha = $inLagna || $inMoon;
        $cancelled = $rawDosha && !empty($cancellations);
        $isManglik = $rawDosha && !$cancelled;

        if (!$rawDosha) {
            $statusLabel = 'Non Manglik';
            $naturalDosha = 'Not Present';
            $tone = 'safe';
        } elseif ($cancelled) {
            $statusLabel = 'Non Manglik';
            $naturalDosha = 'Cancelled (Dosha Bhang)';
            $tone = 'safe';
        } elseif ($inLagna && $inMoon) {
            $statusLabel = 'Double Manglik';
            $naturalDosha = 'Present (Lagna & Moon)';
            $tone = 'high';
        } else {
            $statusLabel = 'Anshik (Low) Manglik';
            $naturalDosha = 'Present (Partial)';
            $tone = 'mild';
        }

        $houseOrd = $this->ordinal($marsHouseFromLagna);
        $moonHouseOrd = $this->ordinal($marsHouseFromMoon);
        $marsSignNum = $marsIdx + 1;
        $moonSignNum = $moonIdx + 1;

        if ($cancelled) {
            $summary = "Mars is placed in the {$houseOrd} house in {$marsRashi['sign']} ({$marsRashi['hindi']}) sign. Traditional Parashari Dosha Bhang rules apply, so this check reads as Non Manglik.";
        } elseif ($isManglik) {
            $summary = "Mars is placed in the {$houseOrd} house from Lagna ({$moonHouseOrd} from Moon) in {$marsRashi['sign']} ({$marsRashi['hindi']}) sign, which falls inside the classical Manglik houses (1, 2, 4, 7, 8, 12).";
        } else {
            $summary = "Since Mars sits in the {$houseOrd} house in {$marsRashi['sign']} ({$marsRashi['hindi']}) sign (outside the Manglik houses), this check reads as Non Manglik.";
        }

        $moonChartStatus = ($inMoon && !$cancelled) ? 'Manglik' : 'Non-Manglik';
        $recommendation = 'This result uses geocentric sidereal longitudes (Lahiri ayanamsha) and classical Parashari cancellation rules. Always consult a qualified Vedic astrologer before making marriage decisions.';

        return [
            'calculator' => 'mangal-dosh',
            'status' => $statusLabel,
            'mars_note' => $summary,
            'recommendation' => $recommendation,
            'mangal_report' => [
                'name' => $name !== '' ? $name : 'Your',
                'has_name' => $name !== '',
                'is_manglik' => $isManglik,
                'tone' => $tone,
                'status_label' => $statusLabel,
                'summary_text' => $summary,
                'current_status' => $statusLabel,
                'natural_dosha' => $naturalDosha,
                'moon_chart_status' => $moonChartStatus,
                'moon_rashi' => "{$this->ordinal($moonSignNum)} Sign ({$moonRashi['sign']} / {$moonRashi['hindi']})",
                'mars_rashi' => "{$this->ordinal($marsSignNum)} Sign ({$marsRashi['sign']} / {$marsRashi['hindi']})",
                'mars_house_label' => "{$houseOrd} House (Lagna) · {$moonHouseOrd} (Moon)",
                'cancellations' => $cancellations,
            ],
            'disclaimer' => $unknownTime
                ? 'Birth time marked unknown — noon estimate used for Lagna. Consult an astrologer for birth-time rectification.'
                : 'Geocentric sidereal longitudes (Lahiri ayanamsha) with Parashari Dosha Bhang evaluation.',
        ];
    }

    public function calculateSadeSati(array $input): array
    {
        $ctx = $this->buildContext($input);
        $sidBirth = VedicEphemerisHelper::siderealLongitudes($ctx['jd']);
        $moonIdx = ((int) floor($sidBirth['Moon'] / 30.0)) % 12;
        $moonRashi = self::RASHIS[$moonIdx];

        // Compute LIVE current sidereal Saturn longitude (never hardcoded!)
        $nowUtc = CarbonImmutable::now('UTC');
        $nowJd = VedicEphemerisHelper::julianDay($nowUtc);
        $saturnLon = VedicEphemerisHelper::siderealLongitudes($nowJd)['Saturn'];
        $saturnIdx = ((int) floor($saturnLon / 30.0)) % 12;
        $saturnDeg = round(fmod($saturnLon, 30.0), 1);
        $saturnRashi = self::RASHIS[$saturnIdx];

        $diff = ($saturnIdx - $moonIdx + 12) % 12;
        [$phase, $tone, $guidance] = match ($diff) {
            11 => [
                'Rising Phase (1st Dhaiya — 12th from Moon)',
                'mild',
                'Saturn is transiting the 12th house from your Moon. Focus on financial discipline, healthy sleep, and mindful expenses.',
            ],
            0 => [
                'Peak Phase (2nd Dhaiya — Over Natal Moon)',
                'high',
                'Saturn is passing directly over your natal Moon. Prioritize patience, emotional steadiness, honesty, and consistent routines.',
            ],
            1 => [
                'Setting Phase (3rd Dhaiya — 2nd from Moon)',
                'mild',
                'The final phase eases pressure and stabilizes foundations. Stay measured in speech, family commitments, and long-term savings.',
            ],
            3 => [
                'Small Panoti (Kantaka Shani — 4th from Moon)',
                'mild',
                'Outside 7.5-year Sade Sati, but Saturn transits the 4th house from Moon. Care for home harmony, rest, and work-life balance.',
            ],
            7 => [
                'Small Panoti (Ashtama Shani — 8th from Moon)',
                'mild',
                'Outside 7.5-year Sade Sati, but Saturn transits the 8th house from Moon. Favor caution in major risks and steady self-care.',
            ],
            default => [
                'Not in Sade Sati',
                'safe',
                'You are currently outside Saturn’s 7.5-year Sade Sati and Dhaiya cycles. Great window to build steady long-term goals.',
            ],
        };

        return [
            'calculator' => 'sade-sati',
            'moon_sign' => "{$moonRashi['sign']} ({$moonRashi['hindi']})",
            'current_saturn_sign' => "{$saturnRashi['sign']} ({$saturnRashi['hindi']}) · {$saturnDeg}°",
            'sade_sati_status' => $phase,
            'tone' => $tone,
            'guidance' => $guidance,
            'disclaimer' => 'Computed from real-time geocentric Saturn longitude and your natal sidereal Moon sign (Lahiri ayanamsha).',
        ];
    }

    public function calculateKaalSarp(array $input): array
    {
        $ctx = $this->buildContext($input);
        $sid = VedicEphemerisHelper::siderealLongitudes($ctx['jd']);
        $ascLon = VedicEphemerisHelper::siderealAscendant($ctx['jd'], $ctx['lat'], $ctx['lng']);
        $ascIdx = ((int) floor($ascLon / 30.0)) % 12;

        $rahuLon = $sid['Rahu'];
        $ketuLon = $sid['Ketu'];
        $rahuHouse = ((((int) floor($rahuLon / 30.0)) % 12) - $ascIdx + 12) % 12 + 1;

        // Check if ALL 7 classical planets lie in the same arc between Rahu and Ketu
        $seven = ['Sun', 'Moon', 'Mars', 'Mercury', 'Jupiter', 'Venus', 'Saturn'];
        $arcFromRahu = static function (float $lon) use ($rahuLon): float {
            return VedicEphemerisHelper::norm($lon - $rahuLon);
        };
        $allInFirstHalf = true;
        $allInSecondHalf = true;
        $outsidePlanets = [];
        foreach ($seven as $p) {
            $d = $arcFromRahu($sid[$p]);
            if ($d > 180.0) {
                $allInFirstHalf = false;
            } else {
                $allInSecondHalf = false;
            }
        }
        $isKaalSarp = $allInFirstHalf || $allInSecondHalf;

        $yogaNames = [
            1  => 'Anant Kaal Sarp Yoga',
            2  => 'Kulik Kaal Sarp Yoga',
            3  => 'Vasuki Kaal Sarp Yoga',
            4  => 'Shankhpal Kaal Sarp Yoga',
            5  => 'Padma Kaal Sarp Yoga',
            6  => 'Mahapadma Kaal Sarp Yoga',
            7  => 'Takshak Kaal Sarp Yoga',
            8  => 'Karkotak Kaal Sarp Yoga',
            9  => 'Shankhachud Kaal Sarp Yoga',
            10 => 'Ghatak Kaal Sarp Yoga',
            11 => 'Vishdhar Kaal Sarp Yoga',
            12 => 'Sheshnag Kaal Sarp Yoga',
        ];
        $yogaType = $isKaalSarp ? ($yogaNames[$rahuHouse] ?? 'Kaal Sarp Yoga') : 'None';

        $rahuSign = self::RASHIS[((int) floor($rahuLon / 30.0)) % 12]['sign'];
        $ketuSign = self::RASHIS[((int) floor($ketuLon / 30.0)) % 12]['sign'];

        return [
            'calculator' => 'kaal-sarp',
            'status' => $isKaalSarp ? "Present — {$yogaType}" : 'Not Present (No Kaal Sarp Dosha)',
            'yoga_type' => $yogaType,
            'rahu_axis' => "Rahu in {$rahuSign} (H{$rahuHouse}) · Ketu in {$ketuSign}",
            'guidance' => $isKaalSarp
                ? "All 7 classical planets fall on one side of the Rahu–Ketu axis ({$rahuSign}–{$ketuSign}). Balanced spiritual practices, discipline, and patience help channel this intense focus constructively."
                : "Your 7 classical planets are distributed across both sides of the Rahu–Ketu axis ({$rahuSign}–{$ketuSign}), so classical Kaal Sarp Yoga is not formed.",
            'recommendation' => 'Kaal Sarp Yoga should always be read alongside benefic aspects and planetary strength in a full Janam Kundli.',
            'disclaimer' => 'Computed using exact geocentric sidereal longitudes of all 9 grahas (Lahiri ayanamsha).',
        ];
    }

    public function calculateAtmakaraka(array $input): array
    {
        $ctx = $this->buildContext($input);
        $sid = VedicEphemerisHelper::siderealLongitudes($ctx['jd']);
        $seven = ['Sun', 'Moon', 'Mars', 'Mercury', 'Jupiter', 'Venus', 'Saturn'];
        $degs = [];
        foreach ($seven as $p) {
            $degs[$p] = fmod($sid[$p], 30.0);
        }
        arsort($degs);

        $karakaLabels = [
            'Atmakaraka (AK)',
            'Amatyakaraka (AmK)',
            'Bhratrukaraka (BK)',
            'Matrukaraka (MK)',
            'Putrakaraka (PK)',
            'Gnatikaraka (GK)',
            'Darakaraka (DK)',
        ];
        // Simple classical dignity lookup (0=Aries .. 11=Pisces)
        $exalted = ['Sun' => 0, 'Moon' => 1, 'Mars' => 9, 'Mercury' => 5, 'Jupiter' => 3, 'Venus' => 11, 'Saturn' => 6];
        $debilitated = ['Sun' => 6, 'Moon' => 7, 'Mars' => 3, 'Mercury' => 11, 'Jupiter' => 9, 'Venus' => 5, 'Saturn' => 0];
        $ownSigns = [
            'Sun' => [4], 'Moon' => [3], 'Mars' => [0, 7],
            'Mercury' => [2, 5], 'Jupiter' => [8, 11], 'Venus' => [1, 6], 'Saturn' => [9, 10],
        ];
        $mooltrikona = ['Sun' => 4, 'Moon' => 1, 'Mars' => 0, 'Mercury' => 5, 'Jupiter' => 8, 'Venus' => 6, 'Saturn' => 10];
        $nakSpan = 360.0 / 27.0;

        $karakaTable = [];
        $i = 0;
        foreach ($degs as $planet => $deg) {
            $lon = $sid[$planet];
            $sIdx = ((int) floor($lon / 30.0)) % 12;
            $nIdx = ((int) floor($lon / $nakSpan)) % 27;
            $pada = ((int) floor(fmod($lon, $nakSpan) / ($nakSpan / 4.0))) + 1;
            $dignity = match (true) {
                $exalted[$planet] === $sIdx => 'Exalted',
                $debilitated[$planet] === $sIdx => 'Debilitated',
                $mooltrikona[$planet] === $sIdx => 'Mooltrikona',
                in_array($sIdx, $ownSigns[$planet], true) => 'Own Sign',
                default => 'Active',
            };
            $karakaTable[] = [
                'karaka' => $karakaLabels[$i] ?? 'Karaka',
                'planet' => $planet,
                'degree' => number_format($deg, 2) . '°',
                'sign' => self::RASHIS[$sIdx]['sign'],
                'sign_lord' => self::RASHIS[$sIdx]['lord'],
                'nakshatra' => self::NAKSHATRAS[$nIdx]['name'] . " (Pada {$pada})",
                'status' => $dignity,
            ];
            $i++;
        }

        $akPlanet = array_key_first($degs);
        $akDeg = round($degs[$akPlanet], 2);
        $dkPlanet = array_key_last($degs);
        $dkDeg = round($degs[$dkPlanet], 2);

        $byPlanet = [];
        foreach (self::PLANET_DEITY as $pd) {
            $byPlanet[$pd['planet']] = $pd;
        }
        $ak = $byPlanet[$akPlanet] ?? self::PLANET_DEITY[0];
        $dk = $byPlanet[$dkPlanet] ?? self::PLANET_DEITY[1];

        return [
            'calculator' => 'atmakaraka',
            'atmakaraka_planet' => "{$ak['planet']} ({$akDeg}°)",
            'soul_purpose' => $ak['focus'],
            'darakaraka_planet' => "{$dk['planet']} ({$dkDeg}°)",
            'partner_theme' => $dk['focus'],
            'karaka_table' => $karakaTable,
            'disclaimer' => 'Degree-based Jaimini 7-Karaka ranking (Lahiri ayanamsha) across Sun through Saturn.',
        ];
    }

    public function calculateIshtaDevata(array $input): array
    {
        $ctx = $this->buildContext($input);
        $dob = $ctx['dob'];
        $sid = VedicEphemerisHelper::siderealLongitudes($ctx['jd']);
        $lon = $sid['Moon'];
        $nakIdx = (int) floor($lon / (360.0 / 27.0)) % 27;
        $nak = self::NAKSHATRAS[$nakIdx];

        // True Jaimini Karakamsha: Navamsa (D9) sign of the Atmakaraka (highest degree among 7 classical grahas)
        $seven = ['Sun', 'Moon', 'Mars', 'Mercury', 'Jupiter', 'Venus', 'Saturn'];
        $degs = [];
        foreach ($seven as $p) {
            $degs[$p] = fmod($sid[$p], 30.0);
        }
        arsort($degs);
        $akPlanet = (string) array_key_first($degs);
        $karakamshaIdx = VedicEphemerisHelper::navamsaSignIndex($sid[$akPlanet]);
        $twelfthIdx = ($karakamshaIdx + 11) % 12;
        $twelfthSign = self::RASHIS[$twelfthIdx];
        $jaiminiLord = $twelfthSign['lord'];
        $jaiminiDeityMap = [
            'Sun' => 'Lord Shiva / Lord Surya',
            'Moon' => 'Goddess Parvati / Gauri',
            'Mars' => 'Lord Hanuman / Kartikeya',
            'Mercury' => 'Lord Vishnu / Lord Krishna',
            'Jupiter' => 'Lord Dakshinamurthy / Lord Shiva',
            'Venus' => 'Goddess Lakshmi / Devi',
            'Saturn' => 'Lord Vishnu / Lord Narayana',
        ];
        $jaiminiDeity = $jaiminiDeityMap[$jaiminiLord] ?? 'Lord Vishnu';

        $deityTraditions = [
            ['Ashwini Kumar', 'The twin Vedic healers famed for swiftness, vitality, and restoration. Invoked for rapid recovery, renewed vigor, and youthful energy.', 'Asvini Devargal', 'Celebrated in Southern traditions as swift divine physicians who bring healing blessings, resilience, and vital life force.'],
            ['Yama (Dharmaraja)', 'The guardian of cosmic order (Dharma) and righteous balance. Honored for discipline, ethical clarity, and steady inner strength.', 'Yama Dharmarajan', 'Revered across South Indian lore as the impartial upholder of justice, encouraging truthfulness, accountability, and fearlessness.'],
            ['Agni Dev', 'The sacred Vedic fire symbolizing purification, focus, and radiant willpower. Invoked for courage, clarity, and transformative energy.', 'Agni Bhagavan', 'Venerated in Tamil traditions as the living spark of devotion and purification that illuminates spiritual growth and resolve.'],
            ['Brahma (Prajapati)', 'The creator deity representing imagination, abundance, and fertile potential. Associated with artistry, growth, and nourishing creations.', 'Brahma Dev', 'Honored as the architect of form and sacred beauty, inspiring harmony, craftsmanship, and steady prosperity.'],
            ['Soma (Chandra)', 'The gentle lunar deity linked with curiosity, serenity, and nourishment. Invoked for emotional peace, learning, and intuitive grace.', 'Chandra Bhagavan', 'Celebrated in Southern worship for cool, restorative calm that soothes the mind and guides gentle exploration.'],
            ['Rudra (Lord Shiva)', 'The fierce yet compassionate transformer who clears stagnation to reveal deeper truth. Invoked for strength, healing, and renewal.', 'Rudra (Sivan)', 'Revered in Saiva traditions as the compassionate destroyer of ignorance, granting resilience, insight, and inner liberation.'],
            ['Aditi', 'The cosmic mother of boundless space, optimism, and protection. Associated with safe return, renewal, and nurturing wisdom.', 'Aditi Devi', 'Honored for expansive grace and protective shelter, bringing fresh hope and steady harmony to home and spirit.'],
            ['Brihaspati (Guru)', 'The divine teacher of sacred wisdom, counsel, and dharma. Invoked for clarity, righteous prosperity, and uplifting mentorship.', 'Guru Bhagavan', 'Venerated across the South as the benevolent preceptor who lights the path of learning, faith, and auspicious timing.'],
            ['Sarpas (Naga Devatas)', 'The mystic serpent guardians of intuition, kundalini, and hidden knowledge. Invoked for protection, perception, and transformation.', 'Nagaraja', 'Deeply honored in Kerala and Tamil Nadu temples for ancestral protection, fertility, intuition, and healing grace.'],
            ['Pitris (Ancestors)', 'The revered ancestral lineage embodying dignity, tradition, and legacy. Honored for gratitude, family stability, and rightful authority.', 'Pithru Devargal', 'Celebrated in Southern rites as guiding elders whose blessings strengthen heritage, integrity, and lasting respect.'],
            ['Bhaga', 'The Vedic solar deity of good fortune, warmth, and joyful partnership. Invoked for harmony, appreciation, and creative fulfillment.', 'Bhaga Dev', 'Associated with auspicious abundance, love, and gracious celebration of life’s simple and meaningful gifts.'],
            ['Aryaman', 'The guardian of loyalty, vows, and noble companionship. Invoked for trustworthy alliances, honor, and balanced leadership.', 'Aryaman Dev', 'Honored for steadfast friendship, ethical agreements, and enduring support in family and career partnerships.'],
            ['Savitr (Surya)', 'The radiant solar inspirer of skill, precision, and dexterous creation. Invoked for craft, healing touch, and focused mastery.', 'Surya Narayanan', 'Revered in Southern traditions as the energizing light that sharpens intellect, vitality, and purposeful action.'],
            ['Vishwakarma (Tvashtar)', 'The celestial architect symbolizing geometry, design, and radiant craftsmanship. Invoked for innovation, artistry, and enduring work.', 'Mayan / Vishwakarma', 'Celebrated in South Indian temple artistry as the patron of sacred proportion, brilliance, and creative mastery.'],
            ['Vayu Dev', 'The sacred wind embodying freedom, movement, and adaptive intelligence. Invoked for flexibility, swift progress, and clear breath.', 'Vayu Bhagavan', 'Honored as the life-giving prana that sustains vitality, independence, and smooth transitions through change.'],
            ['Indra & Agni', 'The twin forces of victorious determination and purifying ambition. Invoked for focus, goal-achievement, and noble perseverance.', 'Indra-Agni Devargal', 'Revered for fiery resolve and steadfast drive that guide seekers toward worthy milestones with discipline.'],
            ['Mitra', 'The gentle deity of friendship, devotion, and loyal harmony. Invoked for trust, collaboration, and heartfelt unity.', 'Mitra Bhagavan', 'Associated with warm alliances, mutual respect, and lasting goodwill across personal and spiritual circles.'],
            ['Indra Dev', 'The sovereign protector representing courage, resilience, and mastery over fear. Invoked for bold leadership and decisive protection.', 'Indiran', 'Celebrated in ancient Tamil literature as the noble guardian of righteousness, strength, and timely rain of grace.'],
            ['Nirriti', 'The deep force of root inquiry and release of illusions. Invoked for clearing deep obstacles and discovering inner truth.', 'Nirriti Devi', 'Associated with fearless introspection, letting go of old burdens, and uncovering hidden resilience at life’s roots.'],
            ['Apas (Water Deities)', 'The sacred cosmic waters symbolizing purification, renewal, and invincible flow. Invoked for emotional clarity and rejuvenation.', 'Apas Devargal', 'Revered as the nurturing essence of life that washes away fatigue and restores spiritual radiance and hope.'],
            ['Vishwadevas', 'The collective deities of universal truth, virtue, and enduring victory. Invoked for integrity, wisdom, and lasting success.', 'Visvadevas', 'Honored for collective harmony, steadfast dharma, and blessings that ripen patiently into unshakeable achievement.'],
            ['Lord Vishnu', 'The cosmic preserver representing listening, balance, and compassionate order. Invoked for learning, clarity, and peaceful progress.', 'Perumal (Vishnu)', 'Deeply revered in Vaishnava traditions as the serene protector who sustains harmony, devotion, and wise guidance.'],
            ['Ashta Vasus', 'The eight elemental deities of abundance, rhythm, and worldly grace. Invoked for prosperity, harmony, and creative expression.', 'Vasus Devargal', 'Celebrated for steady material and spiritual richness, nurturing music, teamwork, and balanced living.'],
            ['Varuna Dev', 'The celestial keeper of cosmic waters, healing, and hidden laws. Invoked for deep restoration, truth, and insightful wisdom.', 'Varuna Bhagavan', 'Honored across coastal Southern traditions for vast intuition, purification, and quiet inner healing.'],
            ['Aja Ekapada', 'The mystical one-footed fire deity of intense focus and spiritual ascent. Invoked for unwavering dedication and inner elevation.', 'Aja Ekapadan', 'Associated with penetrating insight, austere willpower, and transformative spiritual conviction.'],
            ['Ahir Budhnya', 'The deep serpent of the cosmic ocean embodying stillness, wisdom, and calm support. Invoked for peace, grounding, and insight.', 'Ahirbudhnyan', 'Revered for profound serenity, patient compassion, and quiet strength during deep chapters of life.'],
            ['Pushan', 'The benevolent solar guide of safe journeys, nourishment, and gentle guidance. Invoked for protection, clarity, and graceful paths.', 'Pushan Dev', 'Honored as the compassionate shepherd who watches over travelers, seekers, and harmonious new beginnings.'],
        ];

        [$northName, $northDesc, $southName, $southDesc] = $deityTraditions[$nakIdx];

        $name = trim((string) ($input['name'] ?? ''));
        $gender = in_array(strtolower((string) ($input['gender'] ?? '')), ['male', 'female'], true)
            ? ucfirst(strtolower((string) $input['gender']))
            : null;
        $place = trim((string) ($input['place'] ?? ''));

        $karakamshaSignName = self::RASHIS[$karakamshaIdx]['sign'];
        $karakamshaOrd = $this->ordinal($karakamshaIdx + 1);
        return [
            'calculator' => 'ishta-devata',
            'birth_nakshatra' => $nak['name'],
            'guiding_planet' => $jaiminiLord,
            'atmakaraka' => $akPlanet,
            'karakamsha_sign' => $karakamshaSignName,
            'recommended_ishta_devata' => $jaiminiDeity,
            'ishta_devata_report' => [
                'has_name' => $name !== '',
                'name' => $name !== '' ? $name : 'Your',
                'gender' => $gender,
                'place' => $place !== '' ? $place : null,
                'dob_label' => $dob->format('d M Y'),
                'nakshatra' => $nak['name'],
                'lord' => $nak['lord'],
                'atmakaraka' => $akPlanet,
                'karakamsha' => $karakamshaSignName,
                'twelfth_sign' => $twelfthSign['sign'],
                'jaimini_deity' => $jaiminiDeity,
                'north' => [
                    'region' => 'JAIMINI (KARAKAMSHA)',
                    'title' => "{$twelfthSign['sign']} (12th) - {$jaiminiDeity}",
                    'deity' => $jaiminiDeity,
                    'description' => "Your Atmakaraka is {$akPlanet}, placing Karakamsha in {$karakamshaOrd} sign ({$karakamshaSignName}). The 12th house from Karakamsha falls in {$twelfthSign['sign']} (lord: {$jaiminiLord}), indicating {$jaiminiDeity} as your primary Jaimini Ishta Devata.",
                ],
                'south' => [
                    'region' => 'NAKSHATRA TRADITION',
                    'title' => $nak['name'] . ' - ' . $southName,
                    'deity' => $southName,
                    'description' => $southDesc,
                ],
            ],
            'disclaimer' => 'Computed from true Jaimini Karakamsha (Navamsa D9 of Atmakaraka, 12th house) alongside your birth Nakshatra deity.',
        ];
    }

    public function calculateBirthChart(array $input): array
    {
        $ctx = $this->buildContext($input);
        $sid = VedicEphemerisHelper::siderealLongitudes($ctx['jd']);
        $sun = self::RASHIS[((int) floor($sid['Sun'] / 30.0)) % 12];
        $moon = self::RASHIS[((int) floor($sid['Moon'] / 30.0)) % 12];
        $asc = $this->calculateAscendant($input);
        $nak = $this->calculateNakshatra($input);
        $chart = $this->calculateTransitChart($input);

        return [
            'calculator' => 'birth-chart',
            'sun_sign' => "{$sun['sign']} ({$sun['hindi']})",
            'moon_sign' => "{$moon['sign']} ({$moon['hindi']})",
            'rising_sign' => "{$asc['rising_sign']} ({$asc['hindi_lagna']})",
            'nakshatra' => "{$nak['nakshatra']} (Pada {$nak['pada']})",
            'nakshatra_lord' => $nak['ruling_planet'],
            'transit_report' => $chart['transit_report'],
            'disclaimer' => 'Full sidereal Janam Kundli overview computed via Meeus ephemeris & Lahiri ayanamsha. Open /kundli for Dashas & Doshas.',
        ];
    }

    public function calculateTransitChart(array $input): array
    {
        $ctx = $this->buildContext($input);
        $dob = $ctx['dob'];
        $unknownTime = $ctx['unknown_time'];
        $rawTime = $ctx['time'] ?? '';
        $birthLocal = $ctx['utc']->setTimezone($ctx['tz']);

        $sid = VedicEphemerisHelper::siderealLongitudes($ctx['jd']);
        $ascLon = VedicEphemerisHelper::siderealAscendant($ctx['jd'], $ctx['lat'], $ctx['lng']);
        $ascIdx = ((int) floor($ascLon / 30.0)) % 12;
        $ascDeg = round(fmod($ascLon, 30.0), 1);

        $planetDefs = [
            ['abbr' => 'Su', 'symbol' => '☉', 'name' => 'Sun',     'lon' => $sid['Sun'],     'retro' => false, 'theme' => 'vitality, confidence, purpose, and self-expression'],
            ['abbr' => 'Mo', 'symbol' => '☽', 'name' => 'Moon',    'lon' => $sid['Moon'],    'retro' => false, 'theme' => 'emotions, intuition, comfort, and inner peace'],
            ['abbr' => 'Me', 'symbol' => '☿', 'name' => 'Mercury', 'lon' => $sid['Mercury'], 'retro' => false, 'theme' => 'communication, learning, clarity, and analytical skill'],
            ['abbr' => 'Ve', 'symbol' => '♀', 'name' => 'Venus',   'lon' => $sid['Venus'],   'retro' => false, 'theme' => 'love, harmony, creativity, and refined enjoyment'],
            ['abbr' => 'Ma', 'symbol' => '♂', 'name' => 'Mars',    'lon' => $sid['Mars'],    'retro' => false, 'theme' => 'courage, drive, ambition, and decisive action'],
            ['abbr' => 'Ju', 'symbol' => '♃', 'name' => 'Jupiter', 'lon' => $sid['Jupiter'], 'retro' => false, 'theme' => 'wisdom, growth, abundance, and supportive guidance'],
            ['abbr' => 'Sa', 'symbol' => '♄', 'name' => 'Saturn',  'lon' => $sid['Saturn'],  'retro' => false, 'theme' => 'discipline, responsibility, patience, and lasting structure'],
            ['abbr' => 'Ra', 'symbol' => '☊', 'name' => 'Rahu',    'lon' => $sid['Rahu'],    'retro' => true,  'theme' => 'ambition, unconventional paths, and evolutionary curiosity'],
            ['abbr' => 'Ke', 'symbol' => '☋', 'name' => 'Ketu',    'lon' => $sid['Ketu'],    'retro' => true,  'theme' => 'detachment, spiritual insight, and letting go of excess'],
        ];

        $houseThemes = [
            1 => 'identity, presence, and new beginnings',
            2 => 'values, finances, speech, and family roots',
            3 => 'communication, courage, siblings, and skill-building',
            4 => 'home, emotional foundations, and inner security',
            5 => 'creativity, romance, intellect, and joyful expression',
            6 => 'daily routines, wellness, service, and problem-solving',
            7 => 'partnerships, marriage, trust, and mutual balance',
            8 => 'transformation, shared resources, and deep insight',
            9 => 'higher learning, beliefs, travel, and dharma',
            10 => 'career, reputation, leadership, and public contribution',
            11 => 'friendships, community networks, and long-term goals',
            12 => 'rest, spirituality, solitude, and quiet release',
        ];

        $houses = [];
        for ($h = 1; $h <= 12; $h++) {
            $signIdx = ($ascIdx + $h - 1) % 12;
            $houses[$h] = [
                'house' => $h,
                'sign_num' => $signIdx + 1,
                'sign' => self::RASHIS[$signIdx]['sign'],
                'planets' => [],
            ];
        }
        $houses[1]['planets'][] = "Asc-{$ascDeg}°";

        $planets = [];
        foreach ($planetDefs as $pd) {
            $signIdx = (int) floor($pd['lon'] / 30.0) % 12;
            $degInSign = round(fmod($pd['lon'], 30.0), 1);
            $houseNum = (($signIdx - $ascIdx + 12) % 12) + 1;
            $signName = self::RASHIS[$signIdx]['sign'];
            $retroMark = $pd['retro'] ? 'Ⓡ' : '';

            $houses[$houseNum]['planets'][] = "{$pd['abbr']}-{$degInSign}°{$retroMark}";

            $planets[] = [
                'abbr' => $pd['abbr'],
                'symbol' => $pd['symbol'],
                'name' => $pd['name'],
                'sign' => $signName,
                'house' => $houseNum,
                'degree' => "{$degInSign}°",
                'retro' => $pd['retro'],
                'interpretation' => "{$pd['name']} transiting {$signName} in House {$houseNum} spotlights {$pd['theme']} through the lens of {$houseThemes[$houseNum]}.",
                'advice' => "Notice how this placement nudges balance between {$signName} traits and practical choices around House {$houseNum}.",
            ];
        }

        $name = trim((string) ($input['name'] ?? ''));
        $gender = in_array(strtolower((string) ($input['gender'] ?? '')), ['male', 'female'], true)
            ? ucfirst(strtolower((string) $input['gender']))
            : null;
        $place = trim((string) ($input['place'] ?? ''));
        $rashi = $this->calculateRashi($input);

        return [
            'calculator' => 'transit-chart',
            'natal_moon_sign' => "{$rashi['moon_sign']} ({$rashi['hindi_rashi']})",
            'ascendant' => self::RASHIS[$ascIdx]['sign'],
            'transit_report' => [
                'has_name' => $name !== '',
                'name' => $name !== '' ? $name : 'Your',
                'gender' => $gender,
                'place' => $place !== '' ? $place : null,
                'dob_label' => $birthLocal->format('d M Y'),
                'time_label' => $rawTime !== '' && !$unknownTime ? $birthLocal->format('h:i A') : '12:00 PM (default)',
                'ascendant' => self::RASHIS[$ascIdx]['sign'],
                'houses' => $houses,
                'planets' => $planets,
            ],
            'disclaimer' => 'Sidereal planetary positions calculated with Lahiri ayanamsha mean-orbital geometry. For exact ephemeris degree precision, open /kundli.',
        ];
    }
}
