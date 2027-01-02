@extends('seo.layouts.app')

@section('inline_seo_body', '1')
@section('inline_seo_faqs', '1')

@section('content')
<style>
    #panchang-filter select {
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: none !important;
        padding-right: 2.5rem !important;
    }
    #panchang-filter select::-ms-expand {
        display: none !important;
    }
</style>
@php
    $tzName = $city?->timezone ?: 'Asia/Kolkata';
    $dateObj = \Carbon\Carbon::parse($date, $tzName);
    $dateLabel = $dateObj->format('d F, Y');
    $weekdayName = $dateObj->format('l');
    $weekdayIdx = $dateObj->dayOfWeek; // 0=Sun..6=Sat
    $todayObj = \Carbon\Carbon::now($tzName);
    $todayStr = $todayObj->toDateString();
    $tomorrowStr = $todayObj->copy()->addDay()->toDateString();
    $prevDate = $dateObj->copy()->subDay()->toDateString();
    $nextDate = $dateObj->copy()->addDay()->toDateString();
    $isViewingToday = $date === $todayStr;
    $isViewingTomorrow = $date === $tomorrowStr;
    $nowMinutes = ($todayObj->hour * 60) + $todayObj->minute;

    $currentBase = $canonicalPanchangBase ?? ('/' . ltrim(request()->path(), '/'));
    $activeMode = $panchangMode ?? 'today';
    $activeElement = $panchangElement ?? null;
    $loc = strtolower($localeCode ?? 'en');

    // Time formatting helpers (always 12-hour human format, never raw ISO)
    $fmtTime = function ($raw) use ($tzName): string {
        $s = trim((string) ($raw ?? ''));
        if ($s === '' || $s === '—' || stripos($s, 'No Moon') !== false) {
            return $s === '' ? '—' : $s;
        }
        try {
            if (preg_match('/^\d{4}-\d{2}-\d{2}\s+\d{1,2}:\d{2}/', $s)) {
                return \Carbon\Carbon::parse($s, $tzName)->format('h:i A');
            }
            if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?(?:\s*(AM|PM))?$/i', $s, $m)) {
                $h = (int) $m[1];
                $min = (int) $m[2];
                if (!empty($m[3])) {
                    $ap = strtoupper($m[3]);
                    if ($ap === 'PM' && $h < 12) $h += 12;
                    if ($ap === 'AM' && $h === 12) $h = 0;
                }
                return \Carbon\Carbon::createFromTime($h, $min, 0, $tzName)->format('h:i A');
            }
            return \Carbon\Carbon::parse($s, $tzName)->format('h:i A');
        } catch (\Throwable) {
            return $s;
        }
    };

    $fmtRange = function ($v) use ($fmtTime): string {
        if (is_array($v) && isset($v['start'], $v['end'])) {
            return $fmtTime($v['start']) . ' → ' . $fmtTime($v['end']);
        }
        if (is_string($v) && trim($v) !== '') {
            $parts = preg_split('/\s*(?:–|—|→|-)\s*/u', trim($v));
            if (is_array($parts) && count($parts) >= 2 && preg_match('/\d{1,2}:\d{2}/', $parts[0])) {
                return $fmtTime($parts[0]) . ' → ' . $fmtTime($parts[1]);
            }
            return trim($v);
        }
        return '—';
    };

    $toMinutes = function ($raw): ?int {
        $s = trim((string) ($raw ?? ''));
        if (preg_match('/(\d{1,2}):(\d{2})(?:\s*(AM|PM))?/i', $s, $m)) {
            $h = (int) $m[1];
            $min = (int) $m[2];
            if (!empty($m[3])) {
                $ap = strtoupper($m[3]);
                if ($ap === 'PM' && $h < 12) $h += 12;
                if ($ap === 'AM' && $h === 12) $h = 0;
            }
            return ($h * 60) + $min;
        }
        return null;
    };

    $isSlotActive = function (?string $start, ?string $end) use ($isViewingToday, $nowMinutes, $toMinutes): bool {
        if (!$isViewingToday) {
            return false;
        }
        $sm = $toMinutes($start);
        $em = $toMinutes($end);
        if ($sm === null || $em === null) {
            return false;
        }
        if ($em < $sm) {
            // Spans midnight
            return $nowMinutes >= $sm || $nowMinutes < $em;
        }
        return $nowMinutes >= $sm && $nowMinutes < $em;
    };

    $durationLabel = function ($v) use ($toMinutes): string {
        if (!is_array($v) || !isset($v['start'], $v['end'])) {
            return '90 mins';
        }
        $sm = $toMinutes($v['start']);
        $em = $toMinutes($v['end']);
        if ($sm === null || $em === null) {
            return '90 mins';
        }
        $diff = $em >= $sm ? ($em - $sm) : ((1440 - $sm) + $em);
        if ($diff <= 0) {
            return '—';
        }
        $hrs = intdiv($diff, 60);
        $mins = $diff % 60;
        if ($hrs > 0 && $mins > 0) {
            return "{$hrs}h {$mins}m";
        }
        return $hrs > 0 ? "{$hrs} hr" : "{$mins} mins";
    };

    // Heading (always include date for today-panchang & tomorrow-panchang)
    $rawHeading = trim((string) str_replace('{date}', $dateLabel, $translation->h1 ?: $translation->title));
    if ($activeElement === null) {
        if ($activeMode === 'tomorrow' && !str_contains($rawHeading, $dateLabel)) {
            $heading = 'Tomorrow Panchang ' . $dateLabel;
        } elseif ($activeMode === 'today' && !str_contains($rawHeading, $dateLabel)) {
            $heading = ($isViewingToday ? 'Today Panchang ' : 'Daily Panchang ') . $dateLabel;
        } else {
            $heading = $rawHeading;
        }
    } else {
        $heading = $rawHeading;
    }

    $hWords = explode(' ', $heading ?: 'Today Panchang');
    $hSplit = count($hWords) >= 3 ? 2 : 1;
    $hFirst = implode(' ', array_slice($hWords, 0, $hSplit));
    $hRest = implode(' ', array_slice($hWords, $hSplit));

    $heroSubtitle = trim((string) str_replace('{date}', $dateLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));

    $pl = [
        'get_btn' => ['en' => 'Get Panchang', 'hi' => 'पंचांग देखें', 'mr' => 'पंचांग पहा', 'kn' => 'ಪಂಚಾಂಗ ನೋಡಿ'][$loc] ?? 'Get Panchang',
        'prev' => ['en' => '← Prev', 'hi' => '← पिछला', 'mr' => '← मागील', 'kn' => '← ಹಿಂದಿನ'][$loc] ?? '← Prev',
        'today' => ['en' => 'Today', 'hi' => 'आज', 'mr' => 'आज', 'kn' => 'ಇಂದು'][$loc] ?? 'Today',
        'tomorrow' => ['en' => 'Tomorrow', 'hi' => 'कल', 'mr' => 'उद्या', 'kn' => 'ನಾಳೆ'][$loc] ?? 'Tomorrow',
        'next' => ['en' => 'Next →', 'hi' => 'अगला →', 'mr' => 'पुढील →', 'kn' => 'ಮುಂದಿನ →'][$loc] ?? 'Next →',
        'cities_h' => ['en' => 'Panchang in Major Cities', 'hi' => 'प्रमुख शहरों का पंचांग', 'mr' => 'प्रमुख शहरांचे पंचांग', 'kn' => 'ಪ್ರಮುಖ ನಗರಗಳ ಪಂಚಾಂಗ'][$loc] ?? 'Panchang in Major Cities',
        'elements' => ['en' => 'Panchang Elements', 'hi' => 'पंचांग के अंग', 'mr' => 'पंचांग घटक', 'kn' => 'ಪಂಚಾಂಗ ಅಂಶಗಳು'][$loc] ?? 'Panchang Elements',
        'tithi' => ['en' => 'Tithi', 'hi' => 'तिथि', 'mr' => 'तिथी', 'kn' => 'ತಿಥಿ'][$loc] ?? 'Tithi',
        'nakshatra' => ['en' => 'Nakshatra', 'hi' => 'नक्षत्र', 'mr' => 'नक्षत्र', 'kn' => 'ನಕ್ಷತ್ರ'][$loc] ?? 'Nakshatra',
        'yoga' => ['en' => 'Yoga', 'hi' => 'योग', 'mr' => 'योग', 'kn' => 'ಯೋಗ'][$loc] ?? 'Yoga',
        'karana' => ['en' => 'Karana', 'hi' => 'करण', 'mr' => 'करण', 'kn' => 'ಕರಣ'][$loc] ?? 'Karana',
        'vaar' => ['en' => 'Vaar / Paksha', 'hi' => 'वार / पक्ष', 'mr' => 'वार / पक्ष', 'kn' => 'ವಾರ / ಪಕ್ಷ'][$loc] ?? 'Vaar / Paksha',
        'sun' => ['en' => 'Sunrise / Sunset', 'hi' => 'सूर्योदय / सूर्यास्त', 'mr' => 'सूर्योदय / सूर्यास्त', 'kn' => 'ಸೂರ್ಯೋದಯ / ಸೂರ್ಯಾಸ್ತ'][$loc] ?? 'Sunrise / Sunset',
        'moon' => ['en' => 'Moonrise / Moonset', 'hi' => 'चंद्रोदय / चंद्रास्त', 'mr' => 'चंद्रोदय / चंद्रास्त', 'kn' => 'ಚಂದ್ರೋದಯ / ಚಂದ್ರಾಸ್ತ'][$loc] ?? 'Moonrise / Moonset',
        'abhijit' => ['en' => 'Abhijit Muhurat', 'hi' => 'अभिजीत मुहूर्त', 'mr' => 'अभिजीत मुहूर्त', 'kn' => 'ಅಭಿಜಿತ್ ಮುಹೂರ್ತ'][$loc] ?? 'Abhijit Muhurat',
        'rahu' => ['en' => 'Rahu Kaal', 'hi' => 'राहुकाल', 'mr' => 'राहुकाळ', 'kn' => 'ರಾಹುಕಾಲ'][$loc] ?? 'Rahu Kaal',
        'gulika' => ['en' => 'Gulika Kaal', 'hi' => 'गुलिक काल', 'mr' => 'गुलिक काळ', 'kn' => 'ಗುಲಿಕ ಕಾಲ'][$loc] ?? 'Gulika Kaal',
        'yama' => ['en' => 'Yamaganda Kaal', 'hi' => 'यमगंड काल', 'mr' => 'यमगंड काळ', 'kn' => 'ಯಮಗಂಡ ಕಾಲ'][$loc] ?? 'Yamaganda Kaal',
        'tz' => ['en' => 'Timezone / Date', 'hi' => 'समय क्षेत्र / तिथि', 'mr' => 'वेळ क्षेत्र / दिनांक', 'kn' => 'ಸಮಯ ವಲಯ / ದಿನಾಂಕ'][$loc] ?? 'Timezone / Date',
        'day_chog' => ['en' => 'Day Choghadiya', 'hi' => 'दिन का चौघड़िया', 'mr' => 'दिवसाचे चौघडिया', 'kn' => 'ಹಗಲಿನ ಚೋಘಡಿಯಾ'][$loc] ?? 'Day Choghadiya',
        'night_chog' => ['en' => 'Night Choghadiya', 'hi' => 'रात का चौघड़िया', 'mr' => 'रात्रीचे चौघडिया', 'kn' => 'ರಾತ್ರಿಯ ಚೋಘಡಿಯಾ'][$loc] ?? 'Night Choghadiya',
        'day_hora' => ['en' => 'Day Hora', 'hi' => 'दिन की होरा', 'mr' => 'दिवसाची होरा', 'kn' => 'ಹಗಲಿನ ಹೋರಾ'][$loc] ?? 'Day Hora',
        'night_hora' => ['en' => 'Night Hora', 'hi' => 'रात की होरा', 'mr' => 'रात्रीची होरा', 'kn' => 'ರಾತ್ರಿಯ ಹೋರಾ'][$loc] ?? 'Night Hora',
        'note_fallback' => ['en' => 'Calculated using Surya Path Astronomical Ephemeris (Lahiri Ayanamsha).', 'hi' => 'सूर्य पथ खगोलीय पंचांग (लाहिड़ी अयनांश) द्वारा गणना।', 'mr' => 'सूर्य पथ खगोलीय पंचांग (लाहिरी अयनांश) द्वारे गणना.', 'kn' => 'ಸೂರ್ಯ ಪಥ ಖಗೋಳ ಪಂಚಾಂಗ (ಲಾಹಿರಿ ಅಯನಾಂಶ) ಮೂಲಕ ಲೆಕ್ಕಾಚಾರ.'][$loc] ?? 'Calculated using Surya Path Astronomical Ephemeris.',
        'note_live' => ['en' => 'Live Panchang powered by AstrologyAPI with astronomical enrichment.', 'hi' => 'AstrologyAPI और खगोलीय गणना द्वारा लाइव पंचांग।', 'mr' => 'AstrologyAPI आणि खगोलीय गणनेद्वारे थेट पंचांग.', 'kn' => 'AstrologyAPI ಮತ್ತು ಖಗೋಳ ಲೆಕ್ಕಾಚಾರದ ಮೂಲಕ ಲೈವ್ ಪಂಚಾಂಗ.'][$loc] ?? 'Live Panchang powered by AstrologyAPI.',
    ];

    $pd = is_array($panchang['data'] ?? null) ? $panchang['data'] : ($panchang ?? []);
    $valText = function ($v): string {
        if (is_array($v)) {
            if (isset($v['name'])) return (string) $v['name'];
            if (isset($v['start'], $v['end'])) return $v['start'] . ' – ' . $v['end'];
            return json_encode($v);
        }
        return (string) ($v ?: '—');
    };

    $tithiEnd = is_array($pd['tithi'] ?? null) ? ($pd['tithi']['ends_at'] ?? null) : null;
    $nakEnd = is_array($pd['nakshatra'] ?? null) ? ($pd['nakshatra']['ends_at'] ?? null) : null;
    $yogaEnd = is_array($pd['yoga'] ?? null) ? ($pd['yoga']['ends_at'] ?? null) : null;
    $karanaEnd = is_array($pd['karana'] ?? null) ? ($pd['karana']['ends_at'] ?? null) : null;
    $karanaName = $valText($pd['karana'] ?? null);
    $karanaNext = is_array($pd['karana'] ?? null) ? ($pd['karana']['next'] ?? null) : null;
    $choghadiyaDay = $pd['choghadiya']['day'] ?? [];
    $choghadiyaNight = $pd['choghadiya']['night'] ?? [];
    $horaDay = $pd['hora']['day'] ?? [];
    $horaNight = $pd['hora']['night'] ?? [];
    $gowriDay = $pd['gowri_panchangam']['day'] ?? [];
    $gowriNight = $pd['gowri_panchangam']['night'] ?? [];

    $qualityBadge = function (string $quality): string {
        return match ($quality) {
            'auspicious' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200 border-emerald-200 dark:border-emerald-700/40',
            'neutral' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200 border-amber-200 dark:border-amber-700/40',
            default => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200 border-rose-200 dark:border-rose-700/40',
        };
    };

    $sourceTag = (string) ($panchang['source'] ?? 'local_ephemeris');
    $isLiveApi = $sourceTag === 'astrologyapi' && empty($panchang['is_fallback']);

    // Reference data for Vaar (7 days)
    $vaarReference = [
        ['day' => 'Monday', 'hindi' => 'Somvaar', 'planet' => 'Moon (Chandra)', 'deity' => 'Lord Shiva', 'color' => 'White / Silver', 'vrat' => 'Somvaar Vrat (milk, rice, fruits)', 'idx' => 1],
        ['day' => 'Tuesday', 'hindi' => 'Mangalvaar', 'planet' => 'Mars (Mangal)', 'deity' => 'Lord Hanuman', 'color' => 'Red / Orange', 'vrat' => 'Mangalvaar Vrat (avoid salt)', 'idx' => 2],
        ['day' => 'Wednesday', 'hindi' => 'Budhvaar', 'planet' => 'Mercury (Budh)', 'deity' => 'Lord Ganesha / Vishnu', 'color' => 'Green', 'vrat' => 'Budhvaar Vrat (green moong)', 'idx' => 3],
        ['day' => 'Thursday', 'hindi' => 'Guruvaar', 'planet' => 'Jupiter (Guru)', 'deity' => 'Lord Vishnu / Brihaspati', 'color' => 'Yellow / Gold', 'vrat' => 'Guruvaar Vrat (chana dal, yellow food)', 'idx' => 4],
        ['day' => 'Friday', 'hindi' => 'Shukravaar', 'planet' => 'Venus (Shukra)', 'deity' => 'Goddess Lakshmi / Santoshi', 'color' => 'White / Pink', 'vrat' => 'Shukravaar Vrat (avoid sour food)', 'idx' => 5],
        ['day' => 'Saturday', 'hindi' => 'Shanivaar', 'planet' => 'Saturn (Shani)', 'deity' => 'Lord Shani / Hanuman', 'color' => 'Black / Dark Blue', 'vrat' => 'Shanivaar Vrat (sesame, mustard oil lamp)', 'idx' => 6],
        ['day' => 'Sunday', 'hindi' => 'Ravivaar', 'planet' => 'Sun (Surya)', 'deity' => 'Surya Dev', 'color' => 'Red / Saffron / Gold', 'vrat' => 'Ravivaar Vrat (offer Arghya to Sun)', 'idx' => 0],
    ];
    $todayVaarInfo = collect($vaarReference)->firstWhere('idx', $weekdayIdx) ?? $vaarReference[0];

    // Weekly Rahu / Gulika / Yamaganda reference table (for a standard 06:00 AM - 06:00 PM day)
    $weeklyRahuRef = [
        ['day' => 'Monday', 'rahu' => '07:30 AM – 09:00 AM', 'gulika' => '01:30 PM – 03:00 PM', 'yama' => '10:30 AM – 12:00 PM', 'idx' => 1],
        ['day' => 'Tuesday', 'rahu' => '03:00 PM – 04:30 PM', 'gulika' => '12:00 PM – 01:30 PM', 'yama' => '09:00 AM – 10:30 AM', 'idx' => 2],
        ['day' => 'Wednesday', 'rahu' => '12:00 PM – 01:30 PM', 'gulika' => '10:30 AM – 12:00 PM', 'yama' => '07:30 AM – 09:00 AM', 'idx' => 3],
        ['day' => 'Thursday', 'rahu' => '01:30 PM – 03:00 PM', 'gulika' => '09:00 AM – 10:30 AM', 'yama' => '06:00 AM – 07:30 AM', 'idx' => 4],
        ['day' => 'Friday', 'rahu' => '10:30 AM – 12:00 PM', 'gulika' => '07:30 AM – 09:00 AM', 'yama' => '03:00 PM – 04:30 PM', 'idx' => 5],
        ['day' => 'Saturday', 'rahu' => '09:00 AM – 10:30 AM', 'gulika' => '06:00 AM – 07:30 AM', 'yama' => '01:30 PM – 03:00 PM', 'idx' => 6],
        ['day' => 'Sunday', 'rahu' => '04:30 PM – 06:00 PM', 'gulika' => '03:00 PM – 04:30 PM', 'yama' => '12:00 PM – 01:30 PM', 'idx' => 0],
    ];

    // 11 Karanas reference table (7 Movable + 4 Fixed)
    $karanasReference = [
        ['name' => 'Bava', 'type' => 'Movable (Char)', 'deity' => 'Indra', 'nature' => 'Auspicious', 'best' => 'Good for health, travel, and starting auspicious work.'],
        ['name' => 'Balava', 'type' => 'Movable (Char)', 'deity' => 'Brahma', 'nature' => 'Auspicious', 'best' => 'Ideal for religious rituals, charity, and learning.'],
        ['name' => 'Kaulava', 'type' => 'Movable (Char)', 'deity' => 'Mitra', 'nature' => 'Auspicious', 'best' => 'Favorable for friendships, love, and alliances.'],
        ['name' => 'Taitila', 'type' => 'Movable (Char)', 'deity' => 'Aryama', 'nature' => 'Auspicious', 'best' => 'Suitable for marriage, property, and family harmony.'],
        ['name' => 'Gara', 'type' => 'Movable (Char)', 'deity' => 'Bhumi (Earth)', 'nature' => 'Auspicious', 'best' => 'Best for agriculture, land deals, and house construction.'],
        ['name' => 'Vanija', 'type' => 'Movable (Char)', 'deity' => 'Lakshmi', 'nature' => 'Auspicious', 'best' => 'Excellent for business, trade, and financial ventures.'],
        ['name' => 'Vishti (Bhadra)', 'type' => 'Movable (Char)', 'deity' => 'Yama', 'nature' => 'Avoid', 'best' => 'Caution: Avoid auspicious ceremonies, weddings, and new launches.'],
        ['name' => 'Shakuni', 'type' => 'Fixed (Sthira)', 'deity' => 'Kali', 'nature' => 'Neutral', 'best' => 'Used for healing, herbs, and resolving disputes.'],
        ['name' => 'Chatushpada', 'type' => 'Fixed (Sthira)', 'deity' => 'Rudra', 'nature' => 'Neutral', 'best' => 'Good for cattle, ancestors (Pitru) rituals, and charity.'],
        ['name' => 'Naga', 'type' => 'Fixed (Sthira)', 'deity' => 'Naga', 'nature' => 'Neutral', 'best' => 'Favorable for perseverance, spiritual practice, and remedies.'],
        ['name' => 'Kimstughna', 'type' => 'Fixed (Sthira)', 'deity' => 'Vayu', 'nature' => 'Auspicious', 'best' => 'Auspicious for ceremonies, charity, and fresh beginnings.'],
    ];

    // Check if DB has FAQs for this page
    $faqSlug = $translation->slug ?: ltrim($currentBase, '/');
    $hasDbFaqs = false;
    try {
        $hasDbFaqs = \App\Models\SeoPageFaq::where('page_key', $faqSlug)->where('is_active', true)->exists();
    } catch (\Throwable) {
    }

    // Fallback FAQs per page so EVERY one of the 7 Panchang pages has rich accordions
    $pageFaqs = match ($activeElement ?? $activeMode) {
        'rahu-kaal' => [
            ['q' => 'What is Rahu Kaal and why is it avoided?', 'a' => 'Rahu Kaal is an approximately 90-minute period each day ruled by the shadow planet Rahu. In Vedic astrology, starting new ventures, signing agreements, weddings, or important travel during Rahu Kaal is traditionally avoided to prevent unnecessary obstacles or delays.'],
            ['q' => 'Does Rahu Kaal change for every city?', 'a' => 'Yes. Rahu Kaal is one-eighth of the duration between local sunrise and local sunset. Since sunrise and sunset differ by latitude and longitude, Rahu Kaal shifts slightly for every city.'],
            ['q' => 'What can I do during Rahu Kaal?', 'a' => 'Routine work, completing ongoing tasks, spiritual chanting, meditation, and worship of Lord Durga or Lord Ganesha are fine during Rahu Kaal. Avoid launching completely new auspicious projects.'],
            ['q' => 'How is Rahu Kaal different from Gulika and Yamaganda Kaal?', 'a' => 'All three are 1/8th daylight slots. Rahu Kaal is avoided for new beginnings, Yamaganda Kaal for journeys and important decisions, and Gulika Kaal is considered neutral to mixed for repeating actions.'],
        ],
        'choghadiya' => [
            ['q' => 'What are the 7 types of Choghadiya?', 'a' => 'There are 7 Choghadiyas: Amrit (Best/Moon), Shubh (Good/Jupiter), Labh (Gain/Mercury), Char (Neutral/Venus), Rog (Bad/Mars), Kaal (Loss/Saturn), and Udveg (Inauspicious/Sun).'],
            ['q' => 'How many Choghadiya slots are in a day and night?', 'a' => 'There are 8 Day Choghadiya slots (between sunrise and sunset) and 8 Night Choghadiya slots (between sunset and the next sunrise), each lasting roughly 90 minutes.'],
            ['q' => 'Which Choghadiya is best for starting a business or travel?', 'a' => 'Amrit, Shubh, and Labh are considered the most auspicious for starting businesses, purchases, and ceremonies. Char Choghadiya is especially favorable for travel.'],
            ['q' => 'How do I check the active Choghadiya right now?', 'a' => 'When viewing Today’s date, the currently active Day or Night Choghadiya slot is highlighted automatically with a “Now” badge in the table above.'],
        ],
        'hora' => [
            ['q' => 'What is Hora in Vedic astrology?', 'a' => 'Hora refers to planetary hours. Each day from sunrise to sunset is divided into 12 Day Horas, and sunset to the next sunrise into 12 Night Horas—each ruled by one of the seven classical planets in Chaldean order.'],
            ['q' => 'How is the first Hora of the day decided?', 'a' => 'The first Hora after sunrise is always ruled by the weekday’s planetary lord (Vaar Lord)—for example, Sun on Sunday, Moon on Monday, Mars on Tuesday, and so on.'],
            ['q' => 'Which Hora is best for financial or business tasks?', 'a' => 'Jupiter Hora is best for finance, investments, wisdom, and auspicious beginnings. Mercury Hora favors trade, contracts, communication, and education.'],
            ['q' => 'Why do Hora durations vary slightly across seasons?', 'a' => 'Unlike fixed 60-minute clock hours, Vedic Hora divides actual daylight and nighttime separately by 12. In summer Day Horas are longer than 60 minutes, while in winter they are slightly shorter.'],
        ],
        'karana' => [
            ['q' => 'What is a Karana in Panchang?', 'a' => 'A Karana is half of a Tithi—equal to a 6-degree angular separation between the Moon and the Sun. Every Tithi contains two Karanas, making 60 Karanas per lunar month.'],
            ['q' => 'How many types of Karanas exist?', 'a' => 'There are 11 Karanas in total: 7 Movable (Char) Karanas (Bava, Balava, Kaulava, Taitila, Gara, Vanija, Vishti) that repeat 8 times a month, and 4 Fixed (Sthira) Karanas (Shakuni, Chatushpada, Naga, Kimstughna) that occur once per month.'],
            ['q' => 'Why is Vishti (Bhadra) Karana considered inauspicious?', 'a' => 'Vishti Karana, also known as Bhadra, is traditionally avoided for marriages, housewarmings, and launching auspicious ceremonies because it can bring delays or restlessness.'],
            ['q' => 'Which Karanas are best for business and ceremonies?', 'a' => 'Bava, Balava, Kaulava, Taitila, Gara, Vanija, and Kimstughna are generally considered auspicious for daily undertakings, trade, travel, and family events.'],
        ],
        'vaar' => [
            ['q' => 'What is Vaar in Hindu Panchang?', 'a' => 'Vaar is the Vedic weekday, which runs from one sunrise to the next sunrise rather than midnight to midnight. Each of the 7 Vaars is ruled by a specific planet and presiding deity.'],
            ['q' => 'Why is wearing the weekday’s lucky color recommended?', 'a' => 'Aligning your attire with the ruling planet’s color is a gentle Vedic practice believed to harmonize your energy with the day’s planetary vibration.'],
            ['q' => 'How does Vaar work with Tithi and Nakshatra?', 'a' => 'Together, Vaar, Tithi, Nakshatra, Yoga, and Karana form the five limbs (Panch-Anga) of the Vedic calendar used to select auspicious Muhurat timings.'],
            ['q' => 'Which Vaar is best for new beginnings?', 'a' => 'Thursday (Jupiter) and Wednesday (Mercury) are widely favored for education, business, and finance; Monday (Moon) and Friday (Venus) suit creative, family, and relationship matters.'],
        ],
        'tomorrow' => [
            ['q' => 'Why check Tomorrow Panchang in advance?', 'a' => 'Checking Tomorrow’s Tithi, Nakshatra, Abhijit Muhurat, and Rahu Kaal in advance helps you schedule meetings, travel, purchases, and pujas without rushing.'],
            ['q' => 'Does Tomorrow Panchang show accurate Rahu Kaal for tomorrow’s weekday?', 'a' => 'Yes. All inauspicious windows (Rahu Kaal, Gulika Kaal, Yamaganda Kaal), Choghadiya, and Hora are calculated strictly using tomorrow’s actual sunrise, sunset, and weekday.'],
            ['q' => 'How can I compare Panchang for another city?', 'a' => 'Use the city dropdown in the filter bar above or click any city chip below the cards to view localized timings for your exact city.'],
            ['q' => 'What is the difference between Shukla Paksha and Krishna Paksha?', 'a' => 'Shukla Paksha is the bright fortnight from New Moon (Amavasya) to Full Moon (Purnima), while Krishna Paksha is the dark fortnight from Full Moon to New Moon.'],
        ],
        default => [
            ['q' => 'What are the five limbs of Today Panchang?', 'a' => 'Panchang literally means “five limbs”: Tithi (lunar day), Vaar (weekday), Nakshatra (lunar mansion), Yoga (Sun-Moon combination), and Karana (half-Tithi).'],
            ['q' => 'Why do Panchang timings differ by city?', 'a' => 'Every Vedic day begins at local sunrise. Because sunrise, sunset, moonrise, and moonset vary with geographic coordinates, Tithi end times, Rahu Kaal, and Choghadiya shift for each city.'],
            ['q' => 'What is Abhijit Muhurat?', 'a' => 'Abhijit Muhurat is the 8th of 15 daylight muhurtas centered around solar noon—about 48 minutes long. It is considered one of the most auspicious daily windows for important tasks.'],
            ['q' => 'Which times should be avoided for new work today?', 'a' => 'Avoid starting major new ventures, signing important agreements, or undertaking auspicious ceremonies during Rahu Kaal, Yamaganda Kaal, and Vishti (Bhadra) Karana.'],
        ],
    };
    $pageFaqs = array_values(array_filter($pageFaqs, fn ($f) => isset($f['q'], $f['a'])));

    $activeKey = $activeElement ?? $activeMode;
@endphp

<!-- Compact Calculator-Parity Hero Banner -->
<section class="relative mb-6 rounded-2xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/50 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-5 py-4 sm:px-6 sm:py-5 shadow-sm overflow-hidden">
    <svg class="hidden md:block absolute -right-12 -top-12 w-56 h-56 text-surya-gold/20 animate-spin-slow pointer-events-none select-none" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.9">
        <circle cx="100" cy="100" r="95" /><circle cx="100" cy="100" r="70" /><circle cx="100" cy="100" r="32" />
        <polygon points="100,28 118,82 172,100 118,118 100,172 82,118 28,100 82,82" />
    </svg>
    <div class="relative z-10 max-w-3xl">
        <div class="flex flex-wrap items-center gap-2 mb-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100/80 dark:bg-surya-gold/15 border border-amber-300/70 dark:border-surya-gold/30 text-amber-900 dark:text-amber-200 text-[11px] font-semibold">
                <i class="fa-solid fa-location-dot text-[10px]"></i>
                {{ $city?->name ?? 'Mumbai' }}{{ $city?->state ? ', ' . $city->state : '' }} · {{ $dateLabel }}
            </span>
            @if($isLiveApi)
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">● Live Panchang</span>
            @else
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100/90 text-amber-900 dark:bg-amber-900/40 dark:text-amber-200">● Vedic Ephemeris</span>
            @endif
        </div>
        <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
            @if($hRest)
                {{ $hFirst }} <span class="surya-headline-gradient">{{ $hRest }}</span>
            @else
                <span class="surya-headline-gradient">{{ $hFirst }}</span>
            @endif
        </h1>
        @if($heroSubtitle !== '')
            <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-2 leading-snug line-clamp-2">{{ $heroSubtitle }}</p>
        @endif
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Left Content Column (8 cols) -->
    <div class="lg:col-span-8 space-y-6">

        {{-- Filter & Controls Card --}}
        <section id="panchang-filter" class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-4 sm:p-5 shadow-sm">
            <form method="GET" action="{{ $currentBase }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                    <label for="panchang-city" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70 mb-1">City</label>
                    <div class="relative">
                        <select id="panchang-city" name="city" style="-webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: none;" class="w-full appearance-none rounded-xl pl-4 pr-10 py-2.5 text-sm font-semibold bg-stone-50 dark:bg-[#1C1217] text-slate-900 dark:text-white border border-stone-200 dark:border-surya-gold/30 focus:border-surya-red focus:outline-none">
                            @foreach($cities as $c)
                                @if(strtolower($c->name) !== 'odisha' && strtolower($c->slug) !== 'odisha')
                                    <option value="{{ $c->slug }}" @selected($city && $city->id === $c->id)>{{ $c->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down text-[11px] text-surya-red dark:text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="sm:col-span-4">
                    <label for="panchang-date" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70 mb-1">Date</label>
                    <input id="panchang-date" type="date" name="date" value="{{ $date }}" class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold bg-stone-50 dark:bg-[#1C1217] text-slate-900 dark:text-white border border-stone-200 dark:border-surya-gold/30 focus:border-surya-red focus:outline-none">
                </div>
                <div class="sm:col-span-3">
                    <button type="submit" class="w-full px-5 py-2.5 rounded-xl bg-surya-red hover:bg-surya-red-dark text-white text-sm font-bold shadow-sm transition cursor-pointer">
                        {{ $pl['get_btn'] }}
                    </button>
                </div>
            </form>
        </section>

        {{-- Day Navigation Bar (Active date ALWAYS visible on mobile 375px too) --}}
        <div class="flex items-center justify-between gap-2 bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl px-3 sm:px-4 py-2.5 shadow-sm">
            <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $prevDate }}" class="type-button-12 text-slate-700 dark:text-amber-100 hover:text-surya-red dark:hover:text-surya-gold transition whitespace-nowrap">{{ $pl['prev'] }}</a>
            <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-2 text-center min-w-0">
                <span class="text-xs sm:text-[13px] font-bold text-slate-900 dark:text-white truncate">{{ $dateLabel }}</span>
                @if($isViewingToday)
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/40 text-[10px] font-bold uppercase tracking-wide text-surya-red dark:text-surya-gold">{{ $pl['today'] }}</span>
                @elseif($isViewingTomorrow)
                    <span class="px-2.5 py-0.5 rounded-full bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-700/50 text-[10px] font-bold uppercase tracking-wide text-surya-red dark:text-rose-200">{{ $pl['tomorrow'] }}</span>
                @else
                    <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $todayStr }}" class="px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/40 text-[10px] font-bold uppercase tracking-wide text-surya-red dark:text-surya-gold hover:bg-amber-100 transition">Go to {{ $pl['today'] }}</a>
                @endif
            </div>
            <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $nextDate }}" class="type-button-12 text-slate-700 dark:text-amber-100 hover:text-surya-red dark:hover:text-surya-gold transition whitespace-nowrap">{{ $pl['next'] }}</a>
        </div>

        @if(!empty($panchang['success']))

            {{-- ============================== --}}
            {{-- 1. RAHU KAAL PAGE              --}}
            {{-- ============================== --}}
            @if($activeElement === 'rahu-kaal')
                <section class="bg-white dark:bg-[#25101A]/95 border border-rose-200 dark:border-rose-700/40 rounded-3xl p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0"><i class="fa-solid fa-clock"></i></span>
                            {{ $pl['rahu'] }} — {{ $weekdayName }}, {{ $city?->name ?? 'Mumbai' }}
                        </h2>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200">Avoid New Work</span>
                    </div>

                    <div class="rounded-2xl p-5 sm:p-6 bg-gradient-to-br from-rose-50 via-white to-amber-50/40 dark:from-rose-950/40 dark:via-[#1E0C15] dark:to-[#25101A] border border-rose-200 dark:border-rose-800/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-rose-700 dark:text-rose-300">Today’s {{ $pl['rahu'] }} Window</div>
                            <div class="text-2xl sm:text-3xl font-extrabold type-numeric text-rose-900 dark:text-rose-100 mt-1">{{ $fmtRange($pd['rahu_kaal'] ?? null) }}</div>
                            <div class="text-xs text-slate-600 dark:text-amber-100/75 mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1">
                                <span><i class="fa-solid fa-hourglass-half text-rose-500 mr-1"></i>Duration: <strong>{{ $durationLabel($pd['rahu_kaal'] ?? null) }}</strong></span>
                                <span><i class="fa-solid fa-sun text-amber-500 mr-1"></i>Sunrise: <strong>{{ $fmtTime($pd['sunrise'] ?? null) }}</strong></span>
                                <span><i class="fa-solid fa-cloud-sun text-orange-500 mr-1"></i>Sunset: <strong>{{ $fmtTime($pd['sunset'] ?? null) }}</strong></span>
                            </div>
                        </div>
                        <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-700/40 px-4 py-3 sm:text-right shrink-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ $pl['abhijit'] }}</div>
                            <div class="text-sm font-extrabold type-numeric text-emerald-900 dark:text-emerald-100 mt-0.5">{{ $fmtRange($pd['abhijit_muhurat'] ?? null) }}</div>
                            <div class="text-[10px] text-emerald-700/80 dark:text-emerald-200/70">Best Auspicious Time</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">{{ $pl['yama'] }}</div>
                            <div class="text-lg font-bold type-numeric text-slate-900 dark:text-white mt-1">{{ $fmtRange($pd['yamaganda_kaal'] ?? null) }}</div>
                            <p class="text-xs text-slate-500 dark:text-amber-100/65 mt-0.5">Avoid travel start &amp; major decisions.</p>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">{{ $pl['gulika'] }}</div>
                            <div class="text-lg font-bold type-numeric text-slate-900 dark:text-white mt-1">{{ $fmtRange($pd['gulika_kaal'] ?? null) }}</div>
                            <p class="text-xs text-slate-500 dark:text-amber-100/65 mt-0.5">Neutral window; actions tend to repeat.</p>
                        </div>
                    </div>
                </section>

                {{-- Weekly Mon-Sun Reference Table --}}
                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
                    <div>
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Weekly Rahu Kaal, Gulika &amp; Yamaganda Table</h2>
                        <p class="text-xs text-slate-500 dark:text-amber-100/70 mt-1">Standard 6:00 AM–6:00 PM daylight reference. Exact timings shift slightly with local sunrise and sunset.</p>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-surya-red text-white text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-3">Day</th>
                                    <th class="px-4 py-3">Rahu Kaal</th>
                                    <th class="px-4 py-3">Gulika Kaal</th>
                                    <th class="px-4 py-3">Yamaganda Kaal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5">
                                @foreach($weeklyRahuRef as $row)
                                    @php $isTodayRow = $row['idx'] === $weekdayIdx; @endphp
                                    <tr class="{{ $isTodayRow ? 'bg-amber-50/90 dark:bg-surya-gold/15 font-bold' : 'hover:bg-stone-50/70 dark:hover:bg-white/5' }}">
                                        <td class="px-4 py-2.5 text-slate-900 dark:text-white whitespace-nowrap">
                                            {{ $row['day'] }}
                                            @if($isTodayRow)<span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] bg-surya-red text-white">Selected</span>@endif
                                        </td>
                                        <td class="px-4 py-2.5 type-numeric text-rose-700 dark:text-rose-300 whitespace-nowrap">{{ $row['rahu'] }}</td>
                                        <td class="px-4 py-2.5 type-numeric text-slate-700 dark:text-amber-100/80 whitespace-nowrap">{{ $row['gulika'] }}</td>
                                        <td class="px-4 py-2.5 type-numeric text-slate-700 dark:text-amber-100/80 whitespace-nowrap">{{ $row['yama'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- What to Avoid During Rahu Kaal --}}
                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-3">
                    <h2 class="type-h2-20-600 text-slate-900 dark:text-white">What to Avoid During Rahu Kaal</h2>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-slate-700 dark:text-amber-100/85">
                        @foreach([
                            'Starting a new business, shop, or project launch',
                            'Weddings, engagement ceremonies, and Griha Pravesh',
                            'Signing important property or financial contracts',
                            'Purchasing vehicles, gold, or high-value assets',
                            'Beginning long or critical journeys',
                            'Performing auspicious havans or new puja sankalpas',
                        ] as $avoidItem)
                            <li class="flex items-start gap-2.5 p-3 rounded-xl bg-rose-50/60 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-800/30">
                                <i class="fa-solid fa-circle-xmark text-rose-600 mt-0.5 shrink-0"></i>
                                <span>{{ $avoidItem }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

            {{-- ============================== --}}
            {{-- 2. CHOGHADIYA PAGE             --}}
            {{-- ============================== --}}
            @elseif($activeElement === 'choghadiya')
                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Day &amp; Night Choghadiya — {{ $city?->name ?? 'Mumbai' }}</h2>
                            <p class="text-xs text-slate-500 dark:text-amber-100/70 mt-0.5">Sunrise {{ $fmtTime($pd['sunrise'] ?? null) }} · Sunset {{ $fmtTime($pd['sunset'] ?? null) }} · {{ $weekdayName }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-semibold">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">Auspicious</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">Neutral</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200">Inauspicious</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([[$pl['day_chog'], $choghadiyaDay, 'fa-sun'], [$pl['night_chog'], $choghadiyaNight, 'fa-moon']] as [$cTitle, $cRows, $cIcon])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white font-semibold text-sm flex items-center justify-between">
                                    <span class="flex items-center gap-2"><i class="fa-solid {{ $cIcon }} text-surya-gold"></i> {{ $cTitle }}</span>
                                    <span class="text-[11px] text-amber-100/85">{{ count($cRows) }} Slots</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-[300px] text-sm">
                                        <tbody>
                                            @forelse($cRows as $slot)
                                                @php $isActiveSlot = $isSlotActive($slot['start'] ?? null, $slot['end'] ?? null); @endphp
                                                <tr class="border-t border-stone-100 dark:border-white/5 transition {{ $isActiveSlot ? 'bg-amber-50 dark:bg-surya-gold/20 ring-1 ring-inset ring-surya-gold/60' : 'hover:bg-stone-50/70 dark:hover:bg-white/5' }}">
                                                    <td class="px-3 py-2.5 font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                                        <span class="flex items-center gap-1.5">
                                                            {{ $slot['name'] }}
                                                            @if($isActiveSlot)<span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-surya-red text-white">Now</span>@endif
                                                        </span>
                                                        <span class="block text-[11px] font-normal text-slate-400">{{ $slot['ruler'] ?? '' }}</span>
                                                    </td>
                                                    <td class="px-2 py-2.5 text-xs text-slate-700 dark:text-amber-100/85 whitespace-nowrap type-numeric font-medium">
                                                        {{ $fmtTime($slot['start'] ?? null) }} – {{ $fmtTime($slot['end'] ?? null) }}
                                                    </td>
                                                    <td class="px-3 py-2.5 text-right whitespace-nowrap">
                                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $qualityBadge($slot['quality'] ?? 'neutral') }}">{{ $slot['nature'] ?? ucfirst($slot['quality'] ?? '') }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="3" class="px-4 py-6 text-center text-xs text-slate-500">Choghadiya timings unavailable for this date.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/25 border border-emerald-200/70 dark:border-emerald-800/40">
                            <strong class="text-emerald-800 dark:text-emerald-200 block mb-0.5">Amrit · Shubh · Labh</strong>
                            <span class="text-emerald-900/80 dark:text-emerald-100/75">Best for new beginnings, purchases, marriage &amp; financial decisions.</span>
                        </div>
                        <div class="p-3 rounded-xl bg-amber-50/70 dark:bg-amber-950/25 border border-amber-200/70 dark:border-amber-800/40">
                            <strong class="text-amber-800 dark:text-amber-200 block mb-0.5">Char (Neutral)</strong>
                            <span class="text-amber-900/80 dark:text-amber-100/75">Dynamic and movable; especially suitable for travel and shifting.</span>
                        </div>
                        <div class="p-3 rounded-xl bg-rose-50/70 dark:bg-rose-950/25 border border-rose-200/70 dark:border-rose-800/40">
                            <strong class="text-rose-800 dark:text-rose-200 block mb-0.5">Rog · Kaal · Udveg</strong>
                            <span class="text-rose-900/80 dark:text-rose-100/75">Avoid launching auspicious tasks; reserve for routine work only.</span>
                        </div>
                    </div>
                </section>

            {{-- ============================== --}}
            {{-- 3. HORA PAGE                   --}}
            {{-- ============================== --}}
            @elseif($activeElement === 'hora')
                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Day &amp; Night Hora Timings — {{ $city?->name ?? 'Mumbai' }}</h2>
                            <p class="text-xs text-slate-500 dark:text-amber-100/70 mt-0.5">Sunrise {{ $fmtTime($pd['sunrise'] ?? null) }} · Sunset {{ $fmtTime($pd['sunset'] ?? null) }} · Day Lord: <strong>{{ $pd['vaar_lord'] ?? $todayVaarInfo['planet'] }}</strong></p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 dark:bg-surya-gold/20 dark:text-amber-200">12 Day + 12 Night Hours</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([[$pl['day_hora'], $horaDay, 'fa-sun'], [$pl['night_hora'], $horaNight, 'fa-moon']] as [$hTitle, $hRows, $hIcon])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white font-semibold text-sm flex items-center justify-between">
                                    <span class="flex items-center gap-2"><i class="fa-solid {{ $hIcon }} text-surya-gold"></i> {{ $hTitle }}</span>
                                    <span class="text-[11px] text-amber-100/85">{{ count($hRows) }} Hours</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-[300px] text-sm">
                                        <tbody>
                                            @forelse($hRows as $slot)
                                                @php $isActiveSlot = $isSlotActive($slot['start'] ?? null, $slot['end'] ?? null); @endphp
                                                <tr class="border-t border-stone-100 dark:border-white/5 transition {{ $isActiveSlot ? 'bg-amber-50 dark:bg-surya-gold/20 ring-1 ring-inset ring-surya-gold/60' : 'hover:bg-stone-50/70 dark:hover:bg-white/5' }}">
                                                    <td class="px-3 py-2.5 font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                                        {{ $slot['planet'] }}
                                                        @if($isActiveSlot)<span class="ml-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-surya-red text-white">Now</span>@endif
                                                    </td>
                                                    <td class="px-2 py-2.5 text-xs text-slate-700 dark:text-amber-100/85 whitespace-nowrap type-numeric">
                                                        {{ $fmtTime($slot['start'] ?? null) }} – {{ $fmtTime($slot['end'] ?? null) }}
                                                    </td>
                                                    <td class="px-3 py-2.5 text-[11px] text-slate-500 dark:text-amber-100/70 leading-snug">{{ $slot['guidance'] ?? '' }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="3" class="px-4 py-6 text-center text-xs text-slate-500">Hora timings unavailable for this date.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                        @foreach([
                            ['Sun', 'Authority, govt. work'],
                            ['Moon', 'Travel, nurturing'],
                            ['Mars', 'Property, courage'],
                            ['Mercury', 'Business, study'],
                            ['Jupiter', 'Finance, marriage'],
                            ['Venus', 'Arts, luxury, love'],
                            ['Saturn', 'Planning, real estate'],
                        ] as [$pName, $pUse])
                            <div class="p-2.5 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/80 dark:border-white/10">
                                <strong class="text-surya-red dark:text-surya-gold block">{{ $pName }}</strong>
                                <span class="text-slate-600 dark:text-amber-100/70">{{ $pUse }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

            {{-- ============================== --}}
            {{-- 4. KARANA PAGE                 --}}
            {{-- ============================== --}}
            @elseif($activeElement === 'karana')
                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Active Karana — {{ $dateLabel }}</h2>
                        @if(stripos($karanaName, 'Vishti') !== false)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">⚠ Bhadra Caution</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Active Today</span>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl p-4 bg-gradient-to-br from-amber-50 to-white dark:from-surya-gold/15 dark:to-white/5 border border-surya-gold/40">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-surya-red dark:text-surya-gold">Current Karana</div>
                            <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $karanaName }}</div>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">Ends At</div>
                            <div class="text-xl font-bold type-numeric text-slate-900 dark:text-white mt-1">{{ $karanaEnd ? $fmtTime($karanaEnd) : '—' }}</div>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">Next Karana</div>
                            <div class="text-xl font-bold text-slate-900 dark:text-white mt-1">{{ $karanaNext ?: '—' }}</div>
                        </div>
                    </div>
                    @if(stripos($karanaName, 'Vishti') !== false)
                        <div class="p-3.5 rounded-2xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/40 text-xs text-rose-800 dark:text-rose-200 flex items-start gap-2">
                            <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0"></i>
                            <span><strong>Vishti (Bhadra) Karana Caution:</strong> Avoid auspicious ceremonies, marriages, housewarmings, and launching new ventures while Vishti is active.</span>
                        </div>
                    @endif
                </section>

                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
                    <div>
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white">All 11 Karanas Reference Table</h2>
                        <p class="text-xs text-slate-500 dark:text-amber-100/70 mt-1">7 Movable (Char) Karanas cycle 8 times each month, plus 4 Fixed (Sthira) Karanas that occur once.</p>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-surya-red text-white text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-3">Karana</th>
                                    <th class="px-4 py-3">Type</th>
                                    <th class="px-4 py-3">Nature</th>
                                    <th class="px-4 py-3">Guidance</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5">
                                @foreach($karanasReference as $kRow)
                                    @php
                                        $isCurrK = stripos($karanaName, explode(' ', $kRow['name'])[0]) !== false;
                                        $kBadge = match($kRow['nature']) {
                                            'Auspicious' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                            'Avoid' => 'bg-rose-100 text-rose-800 border-rose-200',
                                            default => 'bg-amber-100 text-amber-800 border-amber-200',
                                        };
                                    @endphp
                                    <tr class="{{ $isCurrK ? 'bg-amber-50/90 dark:bg-surya-gold/15 font-semibold' : 'hover:bg-stone-50/70 dark:hover:bg-white/5' }}">
                                        <td class="px-4 py-2.5 text-slate-900 dark:text-white whitespace-nowrap">
                                            {{ $kRow['name'] }}
                                            @if($isCurrK)<span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] bg-surya-red text-white">Today</span>@endif
                                        </td>
                                        <td class="px-4 py-2.5 text-xs text-slate-600 dark:text-amber-100/75 whitespace-nowrap">{{ $kRow['type'] }}</td>
                                        <td class="px-4 py-2.5 whitespace-nowrap"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $kBadge }}">{{ $kRow['nature'] }}</span></td>
                                        <td class="px-4 py-2.5 text-xs text-slate-600 dark:text-amber-100/80">{{ $kRow['best'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

            {{-- ============================== --}}
            {{-- 5. VAAR PAGE                   --}}
            {{-- ============================== --}}
            @elseif($activeElement === 'vaar')
                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white">{{ $todayVaarInfo['day'] }} ({{ $todayVaarInfo['hindi'] }}) — {{ $dateLabel }}</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200">{{ $todayVaarInfo['planet'] }}</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="rounded-2xl p-4 bg-amber-50/70 dark:bg-surya-gold/15 border border-surya-gold/40">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-surya-red dark:text-surya-gold">Ruling Planet</div>
                            <div class="text-base font-extrabold text-slate-900 dark:text-white mt-1">{{ $todayVaarInfo['planet'] }}</div>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">Presiding Deity</div>
                            <div class="text-base font-bold text-slate-900 dark:text-white mt-1">{{ $todayVaarInfo['deity'] }}</div>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">Lucky Color</div>
                            <div class="text-base font-bold text-slate-900 dark:text-white mt-1">{{ $todayVaarInfo['color'] }}</div>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">Fasting / Vrat</div>
                            <div class="text-xs font-semibold text-slate-800 dark:text-amber-100 mt-1">{{ $todayVaarInfo['vrat'] }}</div>
                        </div>
                    </div>
                </section>

                <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
                    <h2 class="type-h2-20-600 text-slate-900 dark:text-white">7-Day Vaar Reference Table</h2>
                    <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-surya-red text-white text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-3">Vaar</th>
                                    <th class="px-4 py-3">Planet</th>
                                    <th class="px-4 py-3">Deity</th>
                                    <th class="px-4 py-3">Lucky Color</th>
                                    <th class="px-4 py-3">Fasting / Vrat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5">
                                @foreach($vaarReference as $vRow)
                                    @php $isTodayV = $vRow['idx'] === $weekdayIdx; @endphp
                                    <tr class="{{ $isTodayV ? 'bg-amber-50/90 dark:bg-surya-gold/15 font-semibold' : 'hover:bg-stone-50/70 dark:hover:bg-white/5' }}">
                                        <td class="px-4 py-2.5 text-slate-900 dark:text-white whitespace-nowrap">
                                            {{ $vRow['day'] }} <span class="text-xs text-slate-500">({{ $vRow['hindi'] }})</span>
                                            @if($isTodayV)<span class="ml-1 px-1.5 py-0.5 rounded-full text-[9px] bg-surya-red text-white">Today</span>@endif
                                        </td>
                                        <td class="px-4 py-2.5 text-xs text-slate-700 dark:text-amber-100/85 whitespace-nowrap">{{ $vRow['planet'] }}</td>
                                        <td class="px-4 py-2.5 text-xs text-slate-700 dark:text-amber-100/85 whitespace-nowrap">{{ $vRow['deity'] }}</td>
                                        <td class="px-4 py-2.5 text-xs text-slate-700 dark:text-amber-100/85 whitespace-nowrap">{{ $vRow['color'] }}</td>
                                        <td class="px-4 py-2.5 text-xs text-slate-600 dark:text-amber-100/75">{{ $vRow['vrat'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

            {{-- ============================== --}}
            {{-- 6. TODAY / TOMORROW / OTHERS   --}}
            {{-- ============================== --}}
            @else
                @if($activeElement === 'tithi')
                    <section class="crimson-gradient-bg rounded-3xl p-5 sm:p-6 text-white border border-surya-gold/40 shadow-md">
                        <div class="type-small-11 uppercase text-surya-gold">{{ $pl['tithi'] }} · {{ $valText($pd['paksha'] ?? null) }}</div>
                        <div class="text-3xl font-bold mt-1">{{ $valText($pd['tithi'] ?? null) }}</div>
                        @if($tithiEnd)<p class="type-body-14 text-amber-100/90 mt-2">Active until <strong>{{ $fmtTime($tithiEnd) }}</strong> ({{ $tzName }})</p>@endif
                    </section>
                @elseif($activeElement === 'yoga')
                    <section class="crimson-gradient-bg rounded-3xl p-5 sm:p-6 text-white border border-surya-gold/40 shadow-md">
                        <div class="type-small-11 uppercase text-surya-gold">{{ $pl['yoga'] }}</div>
                        <div class="text-3xl font-bold mt-1">{{ $valText($pd['yoga'] ?? null) }}</div>
                        @if($yogaEnd)<p class="type-body-14 text-amber-100/90 mt-2">Active until <strong>{{ $fmtTime($yogaEnd) }}</strong></p>@endif
                    </section>
                @elseif($activeElement === 'gowri-panchangam' && (!empty($gowriDay) || !empty($gowriNight)))
                    <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-5">
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Gowri Panchangam — {{ $city?->name ?? 'Mumbai' }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach([['Day', $gowriDay], ['Night', $gowriNight]] as [$gLabel, $gRows])
                                <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                    <div class="px-4 py-2.5 bg-surya-red text-white font-semibold text-sm">{{ $gLabel }} Gowri</div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full min-w-[300px] text-sm">
                                            <tbody>
                                                @foreach($gRows as $slot)
                                                    <tr class="border-t border-stone-100 dark:border-white/5">
                                                        <td class="px-3 py-2 font-semibold text-slate-900 dark:text-white whitespace-nowrap">{{ $slot['name'] }}</td>
                                                        <td class="px-2 py-2 text-xs text-slate-600 dark:text-amber-100/80 whitespace-nowrap type-numeric">{{ $fmtTime($slot['start'] ?? null) }} – {{ $fmtTime($slot['end'] ?? null) }}</td>
                                                        <td class="px-3 py-2 text-right whitespace-nowrap">
                                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $qualityBadge($slot['quality'] ?? 'neutral') }}">{{ ucfirst($slot['quality'] ?? 'neutral') }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Core 12-Card Panchang Grid (12-hour human formatted times) --}}
                <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach([
                        ['fa-book-open', $pl['tithi'], $valText($pd['tithi'] ?? null), $tithiEnd ? 'Till ' . $fmtTime($tithiEnd) : $valText($pd['paksha'] ?? null), 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-star', $pl['nakshatra'], $valText($pd['nakshatra'] ?? null), $nakEnd ? 'Till ' . $fmtTime($nakEnd) : null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-om', $pl['yoga'], $valText($pd['yoga'] ?? null), $yogaEnd ? 'Till ' . $fmtTime($yogaEnd) : null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-circle-half-stroke', $pl['karana'], $karanaName, $karanaEnd ? 'Till ' . $fmtTime($karanaEnd) : null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-calendar-day', $pl['vaar'], $valText($pd['vaar'] ?? ($pd['weekday'] ?? $weekdayName)), $valText($pd['paksha'] ?? null) !== '—' ? $valText($pd['paksha'] ?? null) : null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-sun', $pl['sun'], $fmtTime($pd['sunrise'] ?? null) . ' / ' . $fmtTime($pd['sunset'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-moon', $pl['moon'], $fmtTime($pd['moonrise'] ?? null) . ' / ' . $fmtTime($pd['moonset'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-hands-praying', $pl['abhijit'], $fmtRange($pd['abhijit_muhurat'] ?? null), 'Auspicious', 'border-emerald-300/80 dark:border-emerald-700/50'],
                        ['fa-clock', $pl['rahu'], $fmtRange($pd['rahu_kaal'] ?? null), 'Avoid New Work', 'border-rose-300/80 dark:border-rose-700/50'],
                        ['fa-hourglass-half', $pl['gulika'], $fmtRange($pd['gulika_kaal'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-triangle-exclamation', $pl['yama'], $fmtRange($pd['yamaganda_kaal'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                        ['fa-globe', $pl['tz'], $tzName, $dateLabel, 'border-stone-200/80 dark:border-surya-red/30'],
                    ] as [$icon, $label, $val, $sub, $borderCls])
                        <div class="bg-white dark:bg-[#25101A]/90 border {{ $borderCls }} rounded-2xl p-4 shadow-sm flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-surya-red text-surya-gold flex items-center justify-center shrink-0"><i class="fa-solid {{ $icon }} text-sm"></i></div>
                            <div class="min-w-0">
                                <div class="type-small-10 uppercase text-surya-gold">{{ $label }}</div>
                                <div class="type-subheading-14 text-slate-900 dark:text-white mt-0.5 break-words type-numeric">{{ $val }}</div>
                                @if($sub)<div class="type-small-10 text-slate-500 dark:text-amber-100/60 mt-0.5">{{ $sub }}</div>@endif
                            </div>
                        </div>
                    @endforeach
                </section>

                {{-- Day & Night Choghadiya on Today / Tomorrow pages --}}
                @if($activeElement === null && (!empty($choghadiyaDay) || !empty($choghadiyaNight)))
                    <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Choghadiya Muhurat</h2>
                            <a href="/panchang/choghadiya?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $date }}" class="text-xs font-bold text-surya-red dark:text-surya-gold hover:underline">Full Choghadiya &rarr;</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach([[$pl['day_chog'], $choghadiyaDay, 'fa-sun'], [$pl['night_chog'], $choghadiyaNight, 'fa-moon']] as [$cTitle, $cRows, $cIcon])
                                <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                    <div class="px-4 py-2 bg-surya-red text-white font-semibold text-xs flex items-center gap-2">
                                        <i class="fa-solid {{ $cIcon }} text-surya-gold"></i> {{ $cTitle }}
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full min-w-[300px] text-xs">
                                            <tbody>
                                                @foreach($cRows as $slot)
                                                    @php $isActiveSlot = $isSlotActive($slot['start'] ?? null, $slot['end'] ?? null); @endphp
                                                    <tr class="border-t border-stone-100 dark:border-white/5 {{ $isActiveSlot ? 'bg-amber-50 dark:bg-surya-gold/20' : '' }}">
                                                        <td class="px-3 py-2 font-semibold text-slate-900 dark:text-white whitespace-nowrap">{{ $slot['name'] }}@if($isActiveSlot) <span class="px-1 rounded bg-surya-red text-white text-[9px]">Now</span>@endif</td>
                                                        <td class="px-2 py-2 text-slate-600 dark:text-amber-100/80 whitespace-nowrap type-numeric">{{ $fmtTime($slot['start'] ?? null) }} – {{ $fmtTime($slot['end'] ?? null) }}</td>
                                                        <td class="px-2.5 py-2 text-right whitespace-nowrap"><span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $qualityBadge($slot['quality'] ?? 'neutral') }}">{{ $slot['nature'] ?? ucfirst($slot['quality'] ?? '') }}</span></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif

            {{-- Compact Disclaimer Footer --}}
            <div class="px-4 py-2.5 rounded-2xl bg-amber-50/70 dark:bg-surya-maroon/30 border border-surya-gold/30 type-caption-12-500 text-amber-900/90 dark:text-amber-100/80 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-surya-gold shrink-0"></i>
                <span>{{ $isLiveApi ? $pl['note_live'] : $pl['note_fallback'] }}</span>
            </div>
        @else
            <section class="bg-white dark:bg-[#25101A]/90 border border-amber-200 dark:border-surya-red/30 rounded-3xl p-8 text-center shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-2xl text-surya-gold mb-2"></i>
                <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Panchang temporarily unavailable</h2>
                <p class="type-body-14 text-slate-600 dark:text-amber-100/75 mt-1">Please try another city/date or refresh in a moment.</p>
            </section>
        @endif

        {{-- Panchang in Major Cities --}}
        <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-5 sm:p-6 shadow-sm">
            <h2 class="type-h2-20-600 text-slate-900 dark:text-white mb-4">{{ $pl['cities_h'] }}</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($cities as $c)
                    @if(strtolower($c->name) !== 'odisha' && strtolower($c->slug) !== 'odisha')
                        <a href="{{ $currentBase }}?city={{ $c->slug }}&amp;date={{ $date }}"
                           class="px-3.5 py-1.5 rounded-full type-caption-12-600 border transition {{ $city && $city->id === $c->id ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-white/5 border-stone-200 dark:border-white/10 text-slate-800 dark:text-amber-100 hover:border-surya-gold' }}">
                            {{ $c->name }}
                        </a>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Educational Article Card (inside left column for ALL 7 Panchang pages) --}}
        <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
            @if(!empty($translation->body_html))
                {!! $translation->body_html !!}
            @elseif($activeKey === 'rahu-kaal')
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Understanding Rahu Kaal in Vedic Astrology</h2>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Rahu Kaal is considered one of the daily inauspicious periods in the Hindu Panchang, lasting roughly 90 minutes (one-eighth of the daylight duration between local sunrise and sunset). It is ruled by the shadow planet Rahu, which symbolizes illusion, sudden shifts, and delays.</p>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Because Rahu Kaal depends strictly on local sunrise and sunset, checking it for your exact city ensures you avoid launching new businesses, signing contracts, or starting auspicious ceremonies during this window. Existing routines, prayers, and meditation remain completely fine.</p>
            @elseif($activeKey === 'choghadiya')
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">How to Use Choghadiya Muhurat</h2>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">The word <em>Choghadiya</em> comes from “Chau” (four) and “Ghadi” (24 minutes), representing periods of approximately 90 minutes. Vedic tradition divides daytime and nighttime into 8 Choghadiya slots each, governed by the seven classical planets.</p>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Prioritize <strong>Amrit</strong>, <strong>Shubh</strong>, and <strong>Labh</strong> for important purchases, business launches, and ceremonies. <strong>Char</strong> is ideal for travel and movement, while <strong>Rog</strong>, <strong>Kaal</strong>, and <strong>Udveg</strong> are best kept for routine duties.</p>
            @elseif($activeKey === 'hora')
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Understanding Planetary Hora (Vedic Hours)</h2>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Hora divides the day into 12 Day Horas (sunrise to sunset) and 12 Night Horas (sunset to next sunrise). The sequence follows the Chaldean planetary order: Sun, Venus, Mercury, Moon, Saturn, Jupiter, and Mars, beginning with the weekday’s ruling planet at sunrise.</p>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Choosing the right Hora harmonizes your actions with the planet currently guiding the hour—for instance, using Jupiter Hora for financial planning or education, Mercury Hora for business communication, and Venus Hora for creative or celebratory occasions.</p>
            @elseif($activeKey === 'karana')
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">What Is Karana in Vedic Panchang?</h2>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">A Karana equals half of a Tithi—a 6-degree angular distance between the Sun and Moon. With 30 Tithis in a lunar month, there are 60 Karanas in total, divided among 7 Movable (Char) Karanas that repeat eight times and 4 Fixed (Sthira) Karanas that occur once.</p>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Karanas reflect the energy of action. Most Karanas support everyday progress and commerce, while <strong>Vishti (Bhadra)</strong> is traditionally avoided for marriages, housewarmings, and fresh auspicious launches.</p>
            @elseif($activeKey === 'vaar')
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Significance of Vaar (Vedic Weekdays)</h2>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">In Hindu astrology, a <em>Vaar</em> begins at local sunrise and ends at the next sunrise. Each of the seven days is governed by a classical planet (Graha) and associated with a specific deity, lucky color, and traditional fasting (Vrat) practice.</p>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Aligning weekly rituals, donations, and intentions with the day’s Vaar lord helps cultivate balance, clarity, and consistency alongside Tithi, Nakshatra, Yoga, and Karana.</p>
            @elseif($activeKey === 'tomorrow')
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Plan Ahead with Tomorrow’s Panchang</h2>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">Reviewing Tomorrow’s Panchang lets you organize travel, meetings, purchases, and spiritual rituals in advance around favorable windows like <strong>Abhijit Muhurat</strong> and auspicious Choghadiyas while avoiding Rahu Kaal and Yamaganda Kaal.</p>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">All five Panchang elements—Tithi, Vaar, Nakshatra, Yoga, and Karana—along with sunrise, sunset, moonrise, and moonset are computed strictly for tomorrow’s date and your selected city.</p>
            @else
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">How to Read Today’s Panchang</h2>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed"><em>Panchang</em> means “five limbs” in Sanskrit: <strong>Tithi</strong> (lunar day), <strong>Vaar</strong> (weekday), <strong>Nakshatra</strong> (lunar star), <strong>Yoga</strong> (Sun–Moon angular combination), and <strong>Karana</strong> (half of a Tithi). Together with local sunrise and sunset, they guide daily Muhurat selection.</p>
                <p class="text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed">For important tasks, prioritize <strong>Abhijit Muhurat</strong> and auspicious <strong>Amrit / Shubh / Labh Choghadiyas</strong> while keeping new launches outside <strong>Rahu Kaal</strong> and <strong>Yamaganda Kaal</strong>.</p>
            @endif
        </article>

        {{-- FAQ Accordion (inside left column for ALL 7 Panchang pages) --}}
        @php
            $inlineJsonFaqs = (!empty($translation->faqs_json) && is_array($translation->faqs_json))
                ? array_values(array_filter($translation->faqs_json, fn ($f) => !empty($f['q']) && !empty($f['a'])))
                : [];
            $resolvedFaqs = !empty($inlineJsonFaqs) ? $inlineJsonFaqs : $pageFaqs;
        @endphp
        @if($hasDbFaqs)
            <x-seo-page-faqs :page-key="$faqSlug" :title="$heading . ' FAQs'" />
        @else
            <section class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-7 shadow-sm space-y-4">
                <h2 class="type-h2-20-600 text-slate-900 dark:text-white">{{ $heading }} FAQs</h2>
                <div class="divide-y divide-stone-100 dark:divide-white/10">
                    @foreach($resolvedFaqs as $idx => $faq)
                        <div x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }} }" class="py-3 first:pt-0 last:pb-0">
                            <button type="button" @click="open = !open" :aria-expanded="open" class="w-full flex items-center justify-between gap-4 text-left py-1 cursor-pointer">
                                <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $faq['q'] }}</span>
                                <span class="w-6 h-6 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/40 text-surya-red dark:text-surya-gold flex items-center justify-center shrink-0 text-xs transition" :class="open ? 'rotate-45' : ''">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                            </button>
                            <div x-show="open" x-cloak class="pt-2 pr-8 text-xs sm:text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <!-- Right Sticky Sidebar (4 cols — matching Calculator template) -->
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 shadow-sm">
            <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Astrology &amp; Numerology experts</h3>
            <div class="space-y-3">
                @foreach($sidebarAstrologers as $exp)
                @php
                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                    $expPhoto = $exp->profile_photo_url ?? null;
                    $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 5), 1);
                    $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                    $expSkills = is_array($exp->areas_of_expertise) ? implode(', ', array_slice($exp->areas_of_expertise, 0, 3)) : 'Vedic, Numerology';
                @endphp
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-amber-50/40 dark:bg-white/5 border border-stone-100 dark:border-white/10">
                    @if($expPhoto)
                        <img src="{{ $expPhoto }}" alt="{{ $expName }}" class="w-12 h-12 rounded-full object-cover border-2 border-emerald-500/80 shrink-0" loading="lazy">
                    @else
                        <div class="w-12 h-12 rounded-full bg-surya-red text-surya-gold border-2 border-emerald-500/80 flex items-center justify-center type-button-14 shrink-0">
                            {{ strtoupper(substr($expName, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="type-subheading-14 text-slate-900 dark:text-white truncate">{{ $expName }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-amber-100/60 truncate">{{ $expSkills }}</div>
                        <div class="text-[11px] text-amber-600 dark:text-amber-300 font-semibold flex items-center gap-1.5 mt-0.5">
                            <span><i class="fa-solid fa-star text-[9px]"></i> {{ $expRating }}</span>
                            @if($expRate)<span class="text-slate-400">·</span><span class="type-numeric">₹{{ (int) $expRate }}/min</span>@endif
                        </div>
                    </div>
                    <a href="/chat-with-astrologer" class="px-4 py-1.5 rounded-xl bg-white dark:bg-white/10 border border-emerald-500/70 text-emerald-700 dark:text-emerald-300 type-button-12 font-semibold hover:bg-emerald-50 transition shrink-0">Chat</a>
                </div>
                @endforeach
            </div>
            <a href="/astrologers" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl border border-amber-300/80 dark:border-surya-gold/40 text-slate-800 dark:text-amber-100 type-button-12 font-semibold hover:bg-amber-50 dark:hover:bg-white/5 transition">
                View all astrologers
            </a>
        </div>
        @endif

        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-3">{{ $pl['elements'] }}</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/panchang/today-panchang', 'Today Panchang', null, 'today'],
                    ['/panchang/tomorrow-panchang', 'Tomorrow Panchang', null, 'tomorrow'],
                    ['/panchang/rahu-kaal', 'Rahu Kaal', 'rahu-kaal', 'element'],
                    ['/panchang/choghadiya', 'Choghadiya', 'choghadiya', 'element'],
                    ['/panchang/tithi', 'Tithi', 'tithi', 'element'],
                    ['/panchang/vaar', 'Vaar', 'vaar', 'element'],
                    ['/panchang/hora', 'Hora', 'hora', 'element'],
                    ['/panchang/karana', 'Karana', 'karana', 'element'],
                    ['/panchang/yoga', 'Yoga', 'yoga', 'element'],
                    ['/panchang/gowri-panchangam', 'Gowri Panchangam', 'gowri-panchangam', 'element'],
                    ['/shubh-muhurat', 'Shubh Muhurat 2027', 'shubh-muhurat', 'other'],
                ] as [$pUrl, $pLbl, $pEl, $pMode])
                    @php
                        $isActiveLink = ($pMode === 'element' && $activeElement === $pEl)
                            || ($pMode === 'today' && $activeMode === 'today' && $activeElement === null)
                            || ($pMode === 'tomorrow' && $activeMode === 'tomorrow' && $activeElement === null);
                    @endphp
                    <li>
                        <a href="{{ $pUrl }}" class="flex items-center justify-between px-4 py-2 rounded-xl transition {{ $isActiveLink ? 'bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/50 text-surya-red dark:text-surya-gold font-semibold' : 'text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                            <span>{{ $pLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] {{ $isActiveLink ? 'text-surya-gold' : 'text-slate-400' }}"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
            <h3 class="type-subheading-15-600 mb-1.5">Find Your Auspicious Time</h3>
            <p class="type-caption-12-400 text-amber-100/85 mb-4">Consult a Vedic astrologer for personalized Muhurat &amp; Kundli guidance.</p>
            <a href="/chat-with-astrologer" class="block text-center py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13">Consult Now &rarr;</a>
        </div>
    </aside>
</div>
@endsection
