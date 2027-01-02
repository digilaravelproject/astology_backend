@extends('seo.layouts.app')

@section('inline_seo_body', '1')
@section('inline_seo_faqs', '1')

@section('content')
@php
    $tzName = $city?->timezone ?: 'Asia/Kolkata';
    $dateObj = \Carbon\Carbon::parse($date, $tzName);
    $dateLabel = $dateObj->format('l, j F Y');
    $shortDateLabel = $dateObj->format('D, j M Y');
    $weekdayName = $dateObj->format('l');
    $weekdayIdx = $dateObj->dayOfWeek; // 0=Sun..6=Sat
    $todayObj = \Carbon\Carbon::now($tzName);
    $todayStr = $todayObj->toDateString();
    $nowMinutes = ($todayObj->hour * 60) + $todayObj->minute;
    $isViewingToday = $date === $todayStr;

    $currentBase = $canonicalPanchangBase ?? ('/' . ltrim(request()->path(), '/'));
    $activeMode = $panchangMode ?? 'today';
    $activeElement = $panchangElement ?? null;
    $loc = strtolower($localeCode ?? 'en');
    $activeKey = $activeElement ?? $activeMode;

    $initialCityName = $city?->name ?? 'Mumbai';
    $initialCityState = $city?->state ?? 'Maharashtra';
    $initialCityLabel = $initialCityState !== '' ? "{$initialCityName}, {$initialCityState}" : $initialCityName;
    $initialLat = (float) ($city?->latitude ?? 19.0760);
    $initialLng = (float) ($city?->longitude ?? 72.8777);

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
        if (!$isViewingToday) return false;
        $sm = $toMinutes($start);
        $em = $toMinutes($end);
        if ($sm === null || $em === null) return false;
        return $em < $sm ? ($nowMinutes >= $sm || $nowMinutes < $em) : ($nowMinutes >= $sm && $nowMinutes < $em);
    };

    $pd = is_array($panchang['data'] ?? null) ? $panchang['data'] : [];
    $valText = function ($v): string {
        if (is_array($v)) return (string) ($v['name'] ?? '—');
        return (string) ($v ?: '—');
    };

    $tithiName = $valText($pd['tithi'] ?? null);
    $tithiNum = (int) ($pd['tithi']['number'] ?? 1);
    $tithiPakshaNum = $tithiNum >= 1 ? (($tithiNum - 1) % 15) + 1 : 1;
    $tithiProgressPct = min(100, max(5, (int) round(($tithiPakshaNum / 15) * 100)));
    $tithiEnd = is_array($pd['tithi'] ?? null) ? ($pd['tithi']['ends_at'] ?? null) : null;
    $pakshaRaw = (string) ($pd['paksha'] ?? ($pd['tithi']['paksha'] ?? 'Shukla Paksha'));
    $pakshaShort = str_contains(strtolower($pakshaRaw), 'krishna') ? 'Krishna' : 'Shukla';
    $pakshaFull = $pakshaShort === 'Krishna' ? 'Krishna · waning Moon' : 'Shukla · waxing Moon';
    $tithiBaseName = trim((string) preg_replace('/^(krishna|shukla)(\s+paksha)?\s+/i', '', trim($tithiName)));
    $tithiDisplay = $tithiBaseName !== '' && $tithiBaseName !== '—'
        ? "{$pakshaShort} {$tithiBaseName}"
        : $tithiName;

    $tithiSeqShukla = ['Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami', 'Shashthi', 'Saptami', 'Ashtami', 'Navami', 'Dashami', 'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Purnima'];
    $tithiSeqKrishna = ['Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami', 'Shashthi', 'Saptami', 'Ashtami', 'Navami', 'Dashami', 'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Amavasya'];
    $tithiAbsIdx = ($pakshaShort === 'Krishna' ? 15 : 0) + ($tithiPakshaNum - 1);
    $tithiNextAbsIdx = ($tithiAbsIdx + 1) % 30;
    $tithiNextName = $tithiNextAbsIdx < 15 ? $tithiSeqShukla[$tithiNextAbsIdx] : $tithiSeqKrishna[$tithiNextAbsIdx - 15];
    $tithiPhaseAngle = $pakshaShort === 'Shukla'
        ? ($tithiPakshaNum / 15.0) * M_PI
        : M_PI + ($tithiPakshaNum / 15.0) * M_PI;
    $tithiLitPct = (int) round(((1 - cos($tithiPhaseAngle)) / 2) * 100);
    $tithiPhaseFrac = $pakshaShort === 'Shukla' ? ($tithiPakshaNum / 30.0) : (0.5 + ($tithiPakshaNum / 30.0));

    $renderMoonSvg = function (float $phaseFrac, int $size = 56, string $idSuffix = 'a'): string {
        $f = fmod(fmod($phaseFrac, 1.0) + 1.0, 1.0);
        $r = 44;
        $cx = 50;
        $cy = 50;
        $rx = abs(cos(2 * M_PI * $f)) * $r;
        $waxing = $f <= 0.5;
        $rightSweep = $waxing ? 1 : 0;
        $termSweep = $waxing ? ($f < 0.25 ? 0 : 1) : ($f < 0.75 ? 0 : 1);
        $d = sprintf(
            'M %.2f %.2f A %.2f %.2f 0 0 %d %.2f %.2f A %.2f %.2f 0 0 %d %.2f %.2f Z',
            $cx, $cy - $r,
            $r, $r, $rightSweep, $cx, $cy + $r,
            max(0.01, $rx), $r, $termSweep, $cx, $cy - $r
        );
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 100 100" role="img" aria-label="Moon phase" class="shrink-0">'
            . '<defs><radialGradient id="mp-lit-' . $idSuffix . '" cx="38%" cy="35%" r="68%">'
            . '<stop offset="0%" stop-color="#fff8d6"/><stop offset="65%" stop-color="#f5e3a3"/><stop offset="100%" stop-color="#d9bd6e"/>'
            . '</radialGradient></defs>'
            . '<circle cx="50" cy="50" r="44" fill="#1e293b" stroke="#cbd5e1" stroke-width="2"/>'
            . ($f > 0.008 && $f < 0.992 ? '<path d="' . $d . '" fill="url(#mp-lit-' . $idSuffix . ')"/>' : '')
            . '</svg>';
    };

    // Rahu Kaal weekday slot helpers (1-indexed part of 8 daylight segments)
    $rahuSlotParts = [0 => 8, 1 => 2, 2 => 7, 3 => 5, 4 => 6, 5 => 4, 6 => 3];
    $weekdayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $srMinSsr = $toMinutes($pd['sunrise'] ?? null) ?? 360;
    $ssMinSsr = $toMinutes($pd['sunset'] ?? null) ?? 1080;
    $dayLenMinSsr = max(60, $ssMinSsr - $srMinSsr);
    $partLenMinSsr = $dayLenMinSsr / 8.0;
    $fmtMin12 = function (float $m): string {
        $total = ((int) round($m) % 1440 + 1440) % 1440;
        $h = intdiv($total, 60);
        $min = $total % 60;
        $ap = $h >= 12 ? 'PM' : 'AM';
        $h12 = $h % 12 ?: 12;
        return sprintf('%02d:%02d %s', $h12, $min, $ap);
    };
    $fmtDur = function (int $mins): string {
        $m = max(0, $mins);
        $h = intdiv($m, 60);
        $r = $m % 60;
        if ($h > 0 && $r > 0) return "{$h}h {$r}m";
        if ($h > 0) return "{$h}h";
        return "{$r}m";
    };
    $rkStartMin = $toMinutes($pd['rahu_kaal']['start'] ?? null);
    $rkEndMin = $toMinutes($pd['rahu_kaal']['end'] ?? null);
    $rkDurMin = ($rkStartMin !== null && $rkEndMin !== null) ? max(0, $rkEndMin - $rkStartMin) : (int) round($partLenMinSsr);
    $abhStartMin = $toMinutes($pd['abhijit_muhurat']['start'] ?? null);
    $abhEndMin = $toMinutes($pd['abhijit_muhurat']['end'] ?? null);
    $abhDurMin = ($abhStartMin !== null && $abhEndMin !== null) ? max(0, $abhEndMin - $abhStartMin) : 48;
    $rkPartNum = $rahuSlotParts[$weekdayIdx] ?? 3;
    $rkStatus = 'UPCOMING';
    $rkBadge = '';
    $rkDotClass = 'bg-amber-500';
    $rkPillClass = 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-900/40 dark:text-amber-200 dark:border-amber-700/40';
    $rkGuidance = 'Plan major new beginnings outside this window, or use Abhijit Muhurat for important work.';
    if ($rkStartMin !== null && $rkEndMin !== null) {
        if ($isViewingToday) {
            if ($nowMinutes >= $rkStartMin && $nowMinutes < $rkEndMin) {
                $rkStatus = 'ACTIVE NOW';
                $rkBadge = 'Ends in ' . $fmtDur($rkEndMin - $nowMinutes);
                $rkDotClass = 'bg-rose-500 animate-pulse';
                $rkPillClass = 'bg-rose-100 text-rose-800 border-rose-200 dark:bg-rose-900/40 dark:text-rose-200 dark:border-rose-700/40';
                $rkGuidance = 'Routine work and prayers are fine; avoid starting new ventures, contracts, or important travel right now.';
            } elseif ($nowMinutes >= $rkEndMin) {
                $rkStatus = 'OVER FOR TODAY';
                $rkBadge = 'Ended ' . $fmtDur($nowMinutes - $rkEndMin) . ' ago';
                $rkDotClass = 'bg-slate-400';
                $rkPillClass = 'bg-stone-100 text-slate-700 border-stone-200 dark:bg-white/10 dark:text-slate-200 dark:border-white/15';
                $rkGuidance = 'Rahu Kaal has passed for today — regular auspicious windows are open for new starts.';
            } else {
                $rkStatus = 'UPCOMING';
                $rkBadge = 'Starts in ' . $fmtDur($rkStartMin - $nowMinutes);
                $rkDotClass = 'bg-amber-500';
                $rkPillClass = 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-900/40 dark:text-amber-200 dark:border-amber-700/40';
                $rkGuidance = 'Complete or schedule important launches before this window begins, or after it concludes.';
            }
        } else {
            $rkStatus = $date > $todayStr ? 'UPCOMING' : 'PAST DATE';
            $rkBadge = $dateObj->format('j M');
            $rkDotClass = 'bg-rose-400';
            $rkPillClass = 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-200 dark:border-rose-700/40';
        }
    }
    $rkSegLeft = $rkStartMin !== null ? max(0, min(100, (($rkStartMin - $srMinSsr) / $dayLenMinSsr) * 100)) : 25;
    $rkSegWidth = $rkStartMin !== null && $rkEndMin !== null ? max(2, min(100 - $rkSegLeft, (($rkEndMin - $rkStartMin) / $dayLenMinSsr) * 100)) : 12.5;
    $abhSegLeft = $abhStartMin !== null ? max(0, min(100, (($abhStartMin - $srMinSsr) / $dayLenMinSsr) * 100)) : 47;
    $abhSegWidth = $abhStartMin !== null && $abhEndMin !== null ? max(2, min(100 - $abhSegLeft, (($abhEndMin - $abhStartMin) / $dayLenMinSsr) * 100)) : 6;
    $nowBarLeft = ($isViewingToday && $nowMinutes >= $srMinSsr && $nowMinutes <= $ssMinSsr)
        ? max(0, min(100, (($nowMinutes - $srMinSsr) / $dayLenMinSsr) * 100))
        : null;

    $chogShortLabel = [
        'Amrit' => 'Best',
        'Shubh' => 'Good',
        'Labh' => 'Gain',
        'Char' => 'Neutral',
        'Rog' => 'Bad',
        'Kaal' => 'Loss',
        'Udveg' => 'Evil',
    ];

    $vaarDetails = [
        0 => ['en' => 'Sunday', 'hi' => 'Ravivar', 'glyph' => '☉', 'planet' => 'Sun', 'color' => 'bg-amber-100 text-amber-800 border-amber-300', 'summary' => 'A bright day of vitality, leadership, honour, and spiritual clarity under Surya Dev.', 'do' => ['Offer water (Arghya) to the rising Sun', 'Meet mentors, elders, or authorities', 'Plan leadership goals and health routines', 'Wear warm shades like gold, orange, or copper'], 'avoid' => ['Starting heated arguments with elders', 'Neglecting rest, eyes, or hydration', 'Overcommitting out of pride or ego']],
        1 => ['en' => 'Monday', 'hi' => 'Somwar', 'glyph' => '☽', 'planet' => 'Moon', 'color' => 'bg-slate-100 text-slate-700 border-slate-300', 'summary' => 'A gentle, intuitive day for emotional balance, family harmony, and Lord Shiva worship.', 'do' => ['Pray to Lord Shiva or chant Om Namah Shivaya', 'Spend time with family and loved ones', 'Start creative, healing, or travel plans', 'Keep surroundings calm, neat, and peaceful'], 'avoid' => ['Making impulsive decisions while upset', 'Skipping sleep or ignoring emotional stress', 'Unnecessary disputes at home']],
        2 => ['en' => 'Tuesday', 'hi' => 'Mangalwar', 'glyph' => '♂', 'planet' => 'Mars', 'color' => 'bg-rose-100 text-rose-800 border-rose-300', 'summary' => 'An energetic day for courage, discipline, physical effort, and overcoming obstacles.', 'do' => ['Visit a Hanuman temple or recite Hanuman Chalisa', 'Tackle physically demanding or delayed tasks', 'Exercise, train, or focus on strength routines', 'Handle technical, property, or courage-based work'], 'avoid' => ['Lending money casually or taking hasty loans', 'Speaking harshly or picking arguments', 'Rushing into risky physical activities']],
        3 => ['en' => 'Wednesday', 'hi' => 'Budhwar', 'glyph' => '☿', 'planet' => 'Mercury', 'color' => 'bg-emerald-100 text-emerald-800 border-emerald-300', 'summary' => 'A sharp, adaptable day ideal for learning, communication, accounts, and trade.', 'do' => ['Review contracts, accounts, and budgets', 'Begin new courses, writing, or study plans', 'Hold meetings, pitches, and negotiations', 'Offer green moong or pray to Lord Ganesha'], 'avoid' => ['Spreading rumours or speaking carelessly', 'Signing documents without reading the fine print', 'Leaving important messages unanswered']],
        4 => ['en' => 'Thursday', 'hi' => 'Guruwar', 'glyph' => '♃', 'planet' => 'Jupiter', 'color' => 'bg-yellow-100 text-yellow-800 border-yellow-300', 'summary' => 'One of the most auspicious weekdays for wisdom, dharma, education, and financial growth.', 'do' => ['Start education, spiritual study, or mentorship', 'Plan long-term investments, marriage, or charity', 'Seek blessings from teachers and elders', 'Chant Brihaspati or Vishnu mantras'], 'avoid' => ['Disrespecting teachers, elders, or commitments', 'Wasting money on fleeting indulgences', 'Procrastinating on righteous duties']],
        5 => ['en' => 'Friday', 'hi' => 'Shukrawar', 'glyph' => '♀', 'planet' => 'Venus', 'color' => 'bg-pink-100 text-pink-800 border-pink-300', 'summary' => 'A harmonious day for creativity, beauty, relationships, comfort, and Goddess Lakshmi grace.', 'do' => ['Appreciate art, music, design, and loved ones', 'Shop for garments, decor, or quality essentials', 'Worship Goddess Lakshmi or practice gratitude', 'Nurture partnerships and social bonds'], 'avoid' => ['Excessive spending or luxury impulse buys', 'Ignoring practical budgets for appearances', 'Letting jealousy spoil close relationships']],
        6 => ['en' => 'Saturday', 'hi' => 'Shanivar', 'glyph' => '♄', 'planet' => 'Saturn', 'color' => 'bg-indigo-100 text-indigo-800 border-indigo-300', 'summary' => 'A grounded day for patience, discipline, clearing pending work, and humble service.', 'do' => ['Finish pending chores and long-term maintenance', 'Donate food, oil, or help those in need', 'Light a sesame oil lamp near a Peepal tree', 'Practice patience, structure, and honest effort'], 'avoid' => ['Cutting corners or acting impatiently', 'Starting frivolous or high-risk ventures', 'Speaking unkindly to helpers or workers']],
    ];

    $nakName = $valText($pd['nakshatra'] ?? null);
    $nakEnd = is_array($pd['nakshatra'] ?? null) ? ($pd['nakshatra']['ends_at'] ?? null) : null;
    $yogaName = $valText($pd['yoga'] ?? null);
    $yogaEnd = is_array($pd['yoga'] ?? null) ? ($pd['yoga']['ends_at'] ?? null) : null;
    $karanaName = $valText($pd['karana'] ?? null);
    $karanaNext = is_array($pd['karana'] ?? null) ? ($pd['karana']['next'] ?? null) : null;
    $karanaEnd = is_array($pd['karana'] ?? null) ? ($pd['karana']['ends_at'] ?? null) : null;

    $choghadiyaDay = $pd['choghadiya']['day'] ?? [];
    $choghadiyaNight = $pd['choghadiya']['night'] ?? [];
    $horaDay = $pd['hora']['day'] ?? [];
    $horaNight = $pd['hora']['night'] ?? [];
    $gowriDay = $pd['gowri_panchangam']['day'] ?? [];
    $gowriNight = $pd['gowri_panchangam']['night'] ?? [];
    $doGhatiDay = $pd['do_ghati_muhurta']['day'] ?? [];
    $doGhatiNight = $pd['do_ghati_muhurta']['night'] ?? [];
    $planetaryPositions = $pd['planetary_positions'] ?? [];
    $lagnaHouses = $pd['lagna_chart_houses'] ?? [];
    $tarabalam = $pd['tarabalam'] ?? [];
    $chandrabalam = $pd['chandrabalam'] ?? [];

    $heading = trim((string) str_replace('{date}', $dateObj->format('j F Y'), $translation->h1 ?: $translation->title));
    if ($activeElement === null) {
        if ($activeMode === 'tomorrow') {
            $heading = 'Tomorrow Panchang';
        } elseif ($activeMode === 'today') {
            $heading = "Today's Panchang";
        }
    }

    // Active running right now defaults (SSR before JS updates live)
    $activeChog = collect(array_merge($choghadiyaDay, $choghadiyaNight))->first(fn ($s) => $isSlotActive($s['start'] ?? null, $s['end'] ?? null)) ?? ($choghadiyaDay[0] ?? null);
    $activeHora = collect(array_merge($horaDay, $horaNight))->first(fn ($s) => $isSlotActive($s['start'] ?? null, $s['end'] ?? null)) ?? ($horaDay[0] ?? null);

    // Quality badge style
    $qualityBadge = fn (string $q): string => match ($q) {
        'auspicious' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-700/40',
        'neutral' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-700/40',
        default => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-700/40',
    };

    // North Indian diamond chart house text coordinates (viewBox 0 0 320 320)
    $houseCoords = [
        1  => ['r' => [160, 118], 'p' => [160, 82]],
        2  => ['r' => [96, 56],   'p' => [80, 32]],
        3  => ['r' => [54, 98],   'p' => [34, 82]],
        4  => ['r' => [118, 160], 'p' => [76, 160]],
        5  => ['r' => [54, 222],  'p' => [34, 240]],
        6  => ['r' => [96, 266],  'p' => [80, 290]],
        7  => ['r' => [160, 206], 'p' => [160, 242]],
        8  => ['r' => [224, 266], 'p' => [240, 290]],
        9  => ['r' => [266, 222], 'p' => [286, 240]],
        10 => ['r' => [202, 160], 'p' => [244, 160]],
        11 => ['r' => [266, 98],  'p' => [286, 82]],
        12 => ['r' => [224, 56],  'p' => [240, 32]],
    ];

    // FAQs
    $faqSlug = $translation->slug ?: ltrim($currentBase, '/');
    $hasDbFaqs = false;
    try {
        $hasDbFaqs = \App\Models\SeoPageFaq::where('page_key', $faqSlug)->where('is_active', true)->exists();
    } catch (\Throwable) {
    }
    $pageFaqs = match ($activeKey) {
        'rahu-kaal' => [
            ['q' => 'What is Rahu Kaal and why is it avoided?', 'a' => 'Rahu Kaal is an approximately 90-minute daily window ruled by Rahu. Starting new ventures, weddings, agreements, or important journeys during Rahu Kaal is traditionally avoided to prevent obstacles or delays.'],
            ['q' => 'Does Rahu Kaal change for every city?', 'a' => 'Yes. Rahu Kaal is one-eighth of the daylight duration between local sunrise and sunset, so it shifts slightly for every city and season.'],
            ['q' => 'What can I do during Rahu Kaal?', 'a' => 'Routine work, completing ongoing tasks, prayers, meditation, and chanting are completely fine during Rahu Kaal.'],
        ],
        'choghadiya' => [
            ['q' => 'Which Choghadiya is best for new beginnings?', 'a' => 'Amrit (Best), Shubh (Good), and Labh (Gain) are the most auspicious Choghadiyas for starting businesses, purchases, and ceremonies. Char is favorable for travel.'],
            ['q' => 'How many Choghadiya slots are in a day?', 'a' => 'There are 8 Day Choghadiya slots (sunrise to sunset) and 8 Night Choghadiya slots (sunset to next sunrise), each roughly 90 minutes long.'],
        ],
        'tithi' => [
            ['q' => 'What is a Tithi in the Hindu calendar?', 'a' => 'A Tithi is a lunar day measured by every 12° of angular separation between the Moon and the Sun. There are 15 Tithis in Shukla Paksha (waxing) and 15 in Krishna Paksha (waning).'],
            ['q' => 'What is the difference between Shukla Paksha and Krishna Paksha?', 'a' => 'Shukla Paksha is the bright waxing fortnight from after Amavasya to Purnima, traditionally favored for growth and auspicious starts. Krishna Paksha is the waning fortnight from after Purnima to Amavasya, often used for reflection, completion, and ancestral rites.'],
        ],
        'vaar' => [
            ['q' => 'What is Vaar in Panchang?', 'a' => 'Vaar is the Vedic weekday running from one local sunrise to the next. Each of the 7 Vaars is ruled by one of the seven classical planets (Sun through Saturn).'],
            ['q' => 'How does the Vedic weekday differ from midnight-to-midnight?', 'a' => 'In the Hindu calendar, a new Vaar begins at local sunrise rather than 12:00 AM midnight. So early morning hours before sunrise still belong to the previous Vaar.'],
        ],
        'hora' => [
            ['q' => 'What is Hora in Vedic astrology?', 'a' => 'Hora divides daytime and nighttime into 12 planetary hours each, ruled sequentially in Chaldean order starting from the weekday lord at sunrise.'],
            ['q' => 'Which Hora is best for finance or business?', 'a' => 'Jupiter Hora supports finance, education, and auspicious starts, while Mercury Hora favors business, contracts, and communication.'],
        ],
        default => [
            ['q' => 'What are the five limbs of Today Panchang?', 'a' => 'Panchang literally means “five limbs”: Tithi (lunar day), Vaar (weekday), Nakshatra (lunar star), Yoga (Sun–Moon combination), and Karana (half-Tithi).'],
            ['q' => 'Why do Panchang timings differ by city?', 'a' => 'Every Vedic day starts at local sunrise. Because sunrise, sunset, moonrise, and moonset depend on latitude and longitude, all timings are computed precisely for your selected city.'],
            ['q' => 'What is the Vedic Clock (Ghati, Pala, Vipala)?', 'a' => 'A full Vedic day (sunrise to next sunrise) is divided into 60 Ghati (1 Ghati = 24 minutes), each Ghati into 60 Pala (24 seconds), and each Pala into 60 Vipala (0.4 seconds).'],
            ['q' => 'What is Abhijit Muhurat?', 'a' => 'Abhijit Muhurat is the 8th of 15 daylight muhurtas centered around solar noon (~44–48 minutes), considered one of the most auspicious daily times for important tasks.'],
        ],
    };
    $inlineJsonFaqs = (!empty($translation->faqs_json) && is_array($translation->faqs_json))
        ? array_values(array_filter($translation->faqs_json, fn ($f) => !empty($f['q']) && !empty($f['a'])))
        : [];
    $resolvedFaqs = !empty($inlineJsonFaqs) ? $inlineJsonFaqs : $pageFaqs;

    $initialBootstrapJson = [
        'mode' => $activeMode,
        'element' => $activeElement,
        'basePath' => $currentBase,
        'date' => $date,
        'location' => [
            'city' => $initialCityName,
            'state' => $initialCityState,
            'country' => $city?->country ?? 'India',
            'label' => $initialCityLabel,
            'lat' => $initialLat,
            'lng' => $initialLng,
            'timezone' => $tzName,
        ],
        'data' => $pd,
    ];
@endphp

<style>
    .pc-planets-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
        align-items: start;
    }
    @media (min-width: 1280px) {
        .pc-planets-grid {
            grid-template-columns: minmax(0, 1fr) 248px;
        }
    }
    /* ===== Panchang pages: desktop split-pane layout =====
       On desktop (>= 1024px), the right sidebar stays fixed in its column
       while only the left main column scrolls independently. Both panes hide
       visible scrollbars for a clean look. `overscroll-behavior: auto` lets
       scrolling continue smoothly to the author strip/footer after reaching
       the end of the left column. Mobile/tablet keep normal single-column flow. */
    .pc-right-pane {
        align-self: start;
    }
    @media (min-width: 1024px) {
        .pc-split-root {
            height: calc(100vh - 108px);
            min-height: 620px;
            align-items: stretch;
            overflow: hidden;
        }
        .pc-left-pane,
        .pc-right-pane {
            height: 100%;
            overflow-y: auto;
            overscroll-behavior: auto;
            padding-bottom: 1.5rem;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .pc-left-pane {
            padding-right: 0.375rem;
        }
        .pc-left-pane::-webkit-scrollbar,
        .pc-right-pane::-webkit-scrollbar {
            display: none;
        }
    }
    .pc-card {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .dark .pc-card {
        background: rgba(37, 16, 26, 0.94);
        border-color: rgba(212, 175, 55, 0.25);
    }
    .pc-vedic-bar {
        background: linear-gradient(90deg, #fbbf24 0%, #fcd34d 24%, #fde68a 44%, #e9d5ff 52%, #ddd6fe 76%, #c4b5fd 100%);
    }
    .pc-table-row:not(:last-child) {
        border-bottom: 1px solid #f1f5f9;
    }
    .dark .pc-table-row:not(:last-child) {
        border-bottom-color: rgba(255, 255, 255, 0.07);
    }
    .pc-toggle-pill {
        display: inline-flex;
        padding: 3px;
        border-radius: 9999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }
    .dark .pc-toggle-pill {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.12);
    }
    .pc-toggle-btn {
        padding: 5px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .pc-toggle-btn.is-active {
        background: #9f1239;
        color: #ffffff;
        box-shadow: 0 1px 2px rgba(0,0,0,0.12);
    }
    .dark .pc-toggle-btn.is-active {
        background: #d4af37;
        color: #1a0b12;
    }
    .pc-loading {
        opacity: 0.55;
        pointer-events: none;
        transition: opacity 0.2s ease;
    }
    @media (max-width: 640px) {
        .pc-control-bar { border-radius: 1.25rem; }
    }
</style>

{{-- Compact Clean Header --}}
<header class="mb-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-tight">
                {{ $heading }}
            </h1>
            <p id="pc-header-meta" class="text-xs sm:text-sm text-slate-500 dark:text-amber-100/70 mt-1 flex flex-wrap items-center gap-1.5">
                <i class="fa-solid fa-location-dot text-surya-red dark:text-surya-gold text-[11px]"></i>
                <span id="pc-meta-location">{{ $initialCityLabel }}</span>
                <span>·</span>
                <span id="pc-meta-date">{{ $dateLabel }}</span>
            </p>
            @if(!empty($translation->subtitle))
                <p class="text-xs sm:text-sm text-slate-600 dark:text-amber-100/75 mt-1 max-w-2xl">{{ $translation->subtitle }}</p>
            @endif
        </div>
        <div id="pc-status-pill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 dark:bg-surya-gold/10 border border-amber-200 dark:border-surya-gold/30 text-[11px] font-semibold text-amber-900 dark:text-amber-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            Lahiri Ayanamsha · Live
        </div>
    </div>
</header>

<div id="pc-root" class="pc-split-root grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    {{-- LEFT MAIN COLUMN (8 cols — scrolls independently on desktop) --}}
    <div class="lg:col-span-8 min-w-0 space-y-6 pc-left-pane">

        {{-- SCREENSHOT 2: Single-Row Pill Control Bar (NO hardcoded dropdown list, NO query params in URL) --}}
        <section class="pc-card pc-control-bar p-2.5 rounded-2xl sm:rounded-full shadow-sm" aria-label="Panchang location and date controls">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                {{-- Google Maps City, State Autocomplete --}}
                <div class="relative flex-1 min-w-0">
                    <label for="pc-city-input" class="sr-only">Search city</label>
                    <i class="fa-solid fa-location-dot text-surya-red dark:text-surya-gold text-sm absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input
                        id="pc-city-input"
                        type="text"
                        autocomplete="off"
                        value="{{ $initialCityLabel }}"
                        placeholder="Search city (e.g. Mumbai, Delhi, Patna)..."
                        aria-autocomplete="list"
                        aria-controls="pc-city-suggestions"
                        class="w-full h-11 rounded-full pl-10 pr-9 text-sm font-medium bg-stone-50 dark:bg-[#1C1217] text-slate-900 dark:text-white border border-stone-200 dark:border-surya-gold/30 focus:border-surya-red focus:outline-none focus:ring-2 focus:ring-surya-red/15"
                    />
                    <button id="pc-gps-btn" type="button" title="Use my current location" aria-label="Use my current location" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:text-surya-red dark:hover:text-surya-gold hover:bg-amber-50 dark:hover:bg-white/10 transition absolute right-1.5 top-1/2 -translate-y-1/2 cursor-pointer">
                        <i class="fa-solid fa-crosshairs text-xs"></i>
                    </button>
                    <ul id="pc-city-suggestions" role="listbox" class="hidden absolute z-40 left-0 right-0 mt-2 bg-white dark:bg-[#25101A] border border-stone-200 dark:border-surya-gold/30 rounded-2xl shadow-xl overflow-hidden divide-y divide-stone-100 dark:divide-white/5"></ul>
                </div>

                {{-- Date Stepper Pill --}}
                <div class="flex items-center justify-between h-11 px-1.5 rounded-full bg-stone-50 dark:bg-[#1C1217] border border-stone-200 dark:border-surya-gold/30 shrink-0">
                    <button id="pc-prev-day" type="button" aria-label="Previous day" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-600 dark:text-amber-100 hover:bg-white dark:hover:bg-white/10 hover:text-surya-red transition cursor-pointer">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <label for="pc-date-input" class="relative flex items-center gap-2 px-2 cursor-pointer">
                        <i class="fa-regular fa-calendar text-surya-red dark:text-surya-gold text-xs"></i>
                        <span id="pc-date-display" class="text-sm font-semibold text-slate-900 dark:text-white whitespace-nowrap">{{ $shortDateLabel }}</span>
                        <input id="pc-date-input" type="date" value="{{ $date }}" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" aria-label="Choose date">
                    </label>
                    <button id="pc-next-day" type="button" aria-label="Next day" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-600 dark:text-amber-100 hover:bg-white dark:hover:bg-white/10 hover:text-surya-red transition cursor-pointer">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>

                {{-- CTA Button --}}
                <button id="pc-submit-btn" type="button" class="h-11 px-6 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-sm font-bold shadow-sm transition whitespace-nowrap cursor-pointer shrink-0">
                    Get Panchang
                </button>
            </div>
        </section>

        {{-- Dynamic Main Content Container --}}
        <div id="pc-dynamic-content" class="space-y-6">

            @if($activeElement === null || $activeElement === 'yoga')
                {{-- SCREENSHOT 1: VEDIC CLOCK CARD --}}
                <section id="pc-vedic-clock" class="pc-card p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400 dark:text-amber-200/60">Vedic Clock</div>
                            <div class="flex flex-wrap items-baseline gap-2.5 mt-1">
                                <span id="vc-time" class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white tabular-nums">--:--:--</span>
                                <span id="vc-unit" class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 dark:text-amber-200/60">Ghati · Pala · Vipala</span>
                            </div>
                        </div>
                        <div class="pc-toggle-pill" role="tablist" aria-label="Vedic clock scale">
                            <button type="button" data-vc-mode="60" class="pc-toggle-btn is-active" role="tab" aria-selected="true">60 Ghati</button>
                            <button type="button" data-vc-mode="30" class="pc-toggle-btn" role="tab" aria-selected="false">30 Ghati</button>
                        </div>
                    </div>

                    {{-- Horizontal Bar --}}
                    <div class="pt-4 pb-1">
                        <div class="relative h-8 rounded-xl pc-vedic-bar overflow-visible shadow-inner border border-amber-200/60 dark:border-white/10">
                            {{-- Day/Night divider subtle line --}}
                            <div id="vc-sunset-divider" class="absolute top-0 bottom-0 w-px bg-slate-900/20" style="left: 46%;"></div>
                            {{-- Colored markers on bottom edge --}}
                            <div id="vc-rahu-marker" class="absolute bottom-0 h-2 bg-rose-500 rounded-b-sm" style="left: 11%; width: 6%;" title="Rahu Kaal"></div>
                            <div id="vc-abhijit-marker" class="absolute bottom-0 h-2 bg-emerald-500 rounded-b-sm" style="left: 21%; width: 3.5%;" title="Abhijit Muhurat"></div>
                            {{-- Live Sun Needle Badge --}}
                            <div id="vc-needle" class="absolute -top-2.5 bottom-0 w-0.5 bg-slate-900 dark:bg-white transition-all duration-300" style="left: 25%;">
                                <span id="vc-needle-icon" class="absolute -top-2 left-1/2 -translate-x-1/2 w-6 h-6 rounded-full bg-amber-400 border-2 border-white dark:border-[#25101A] shadow-md flex items-center justify-center text-amber-950 text-[10px]">
                                    <i class="fa-solid fa-sun"></i>
                                </span>
                            </div>
                        </div>

                        {{-- Tick Ruler --}}
                        <div id="vc-ruler" class="flex items-center justify-between text-[10px] font-medium text-slate-400 dark:text-amber-200/50 mt-2 tabular-nums px-0.5">
                            <span>0</span><span>10</span><span>20</span><span>30</span><span>40</span><span>50</span><span>60</span>
                        </div>
                    </div>

                    {{-- Legend + Sunrise Labels + Live Status --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1 border-t border-stone-100 dark:border-white/5 text-xs">
                        <div class="text-slate-500 dark:text-amber-100/70">
                            <span class="uppercase text-[10px] font-bold tracking-wider text-slate-400 mr-1">Sunrise</span>
                            <strong id="vc-sunrise" class="text-slate-800 dark:text-white tabular-nums">{{ $fmtTime($pd['sunrise'] ?? null) }}</strong>
                        </div>
                        <div class="flex items-center gap-4 text-[11px] font-medium text-slate-600 dark:text-amber-100/80">
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>Rahu Kaal</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Abhijit</span>
                        </div>
                        <div class="text-slate-500 dark:text-amber-100/70">
                            <span class="uppercase text-[10px] font-bold tracking-wider text-slate-400 mr-1">Next Sunrise</span>
                            <strong id="vc-next-sunrise" class="text-slate-800 dark:text-white tabular-nums">{{ $fmtTime($pd['next_sunrise'] ?? ($pd['sunrise'] ?? null)) }}</strong>
                        </div>
                    </div>
                    <div id="vc-status" class="text-center text-xs font-medium text-slate-600 dark:text-amber-100/80 bg-stone-50 dark:bg-white/5 rounded-xl py-2 px-3">
                        Calculating current Vedic phase...
                    </div>
                </section>

                {{-- SCREENSHOT 2: TODAY'S PANCHANG DETAILS (2 Key-Value Tables) --}}
                <section class="space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $activeMode === 'tomorrow' ? "Tomorrow's Panchang details" : "Today's Panchang details" }}
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Left Table --}}
                        <div class="pc-card overflow-hidden">
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Tithi</span>
                                <span id="pd-tithi" class="text-sm font-semibold text-slate-900 dark:text-white text-right">
                                    {{ $tithiDisplay }}@if($tithiEnd)<span class="block text-[11px] font-normal text-slate-400">till {{ $fmtTime($tithiEnd) }}</span>@endif
                                </span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Nakshatra</span>
                                <span id="pd-nakshatra" class="text-sm font-semibold text-slate-900 dark:text-white text-right">
                                    {{ $nakName }}@if($nakEnd)<span class="block text-[11px] font-normal text-slate-400">till {{ $fmtTime($nakEnd) }}</span>@endif
                                </span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Yoga</span>
                                <span id="pd-yoga" class="text-sm font-semibold text-slate-900 dark:text-white text-right">
                                    {{ $yogaName }}@if($yogaEnd)<span class="block text-[11px] font-normal text-slate-400">till {{ $fmtTime($yogaEnd) }}</span>@endif
                                </span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Karana</span>
                                <span id="pd-karana" class="text-sm font-semibold text-slate-900 dark:text-white text-right">
                                    {{ $karanaName }}@if($karanaEnd)<span class="block text-[11px] font-normal text-slate-400">till {{ $fmtTime($karanaEnd) }}</span>@endif
                                </span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Paksha</span>
                                <span id="pd-paksha" class="text-sm font-semibold text-slate-900 dark:text-white text-right">{{ $pakshaFull }}</span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Weekday</span>
                                <span id="pd-weekday" class="text-sm font-semibold text-slate-900 dark:text-white text-right">{{ $pd['weekday'] ?? $weekdayName }}</span>
                            </div>
                        </div>

                        {{-- Right Table --}}
                        <div class="pc-card overflow-hidden">
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Shaka Samvat</span>
                                <span id="pd-shaka" class="text-sm font-semibold text-slate-900 dark:text-white text-right">{{ $pd['shaka_samvat'] ?? '1948' }} · {{ $pd['samvatsara'] ?? 'Vishwavasu' }}</span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Vikram Samvat</span>
                                <span id="pd-vikram" class="text-sm font-semibold text-slate-900 dark:text-white text-right">{{ $pd['vikram_samvat'] ?? '2083' }} · {{ $pd['samvatsara'] ?? 'Vishwavasu' }}</span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Ritu (Season)</span>
                                <span id="pd-ritu" class="text-sm font-semibold text-slate-900 dark:text-white text-right">{{ $pd['ritu'] ?? 'Hemant' }}</span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Maasa (Amanta)</span>
                                <span id="pd-maasa-amanta" class="text-sm font-semibold text-slate-900 dark:text-white text-right">{{ $pd['maasa_amanta'] ?? '—' }}</span>
                            </div>
                            <div class="px-5 py-3.5 pc-table-row flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-amber-100/70">Maasa (Purnimanta)</span>
                                <span id="pd-maasa-purnimanta" class="text-sm font-semibold text-slate-900 dark:text-white text-right">{{ $pd['maasa_purnimanta'] ?? '—' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- 4 Crisp Horizontal Rise/Set Cards --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-sun text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunrise</div>
                                <div id="rs-sunrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunrise'] ?? null) }}</div>
                            </div>
                        </div>
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-cloud-sun text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunset</div>
                                <div id="rs-sunset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunset'] ?? null) }}</div>
                            </div>
                        </div>
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-moon text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonrise</div>
                                <div id="rs-moonrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonrise'] ?? null) }}</div>
                            </div>
                        </div>
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0"><i class="fa-regular fa-moon text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonset</div>
                                <div id="rs-moonset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonset'] ?? null) }}</div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- SCREENSHOT 3: AUSPICIOUS vs INAUSPICIOUS TIMINGS (2-col side-by-side) --}}
                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Left: Auspicious --}}
                    <div class="pc-card overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-stone-100 dark:border-white/10 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Auspicious timings <span class="font-normal text-slate-400">(Shubh Muhurat)</span></h3>
                        </div>
                        <div class="p-5 bg-emerald-50/70 dark:bg-emerald-950/30 border-b border-emerald-100 dark:border-emerald-900/40">
                            <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-emerald-700 dark:text-emerald-300">Abhijit Muhurat</div>
                            <div id="tm-abhijit" class="text-xl sm:text-2xl font-extrabold text-emerald-900 dark:text-emerald-100 tabular-nums mt-1">{{ $fmtRange($pd['abhijit_muhurat'] ?? null) }}</div>
                        </div>
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3 text-sm">
                            <span class="text-slate-600 dark:text-amber-100/75">Brahma Muhurat</span>
                            <strong id="tm-brahma" class="text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['brahma_muhurat'] ?? null) }}</strong>
                        </div>
                    </div>

                    {{-- Right: Inauspicious --}}
                    <div class="pc-card overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-stone-100 dark:border-white/10 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Inauspicious timings <span class="font-normal text-slate-400">(Ashubha Muhurat)</span></h3>
                        </div>
                        <div class="p-5 bg-rose-50/70 dark:bg-rose-950/30 border-b border-rose-100 dark:border-rose-900/40">
                            <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-rose-700 dark:text-rose-300">Rahu Kaal</div>
                            <div id="tm-rahu" class="text-xl sm:text-2xl font-extrabold text-rose-900 dark:text-rose-100 tabular-nums mt-1">{{ $fmtRange($pd['rahu_kaal'] ?? null) }}</div>
                        </div>
                        <div class="divide-y divide-stone-100 dark:divide-white/5 text-sm">
                            <div class="px-5 py-2.5 flex items-center justify-between gap-3">
                                <span class="text-slate-600 dark:text-amber-100/75">Yamaganda</span>
                                <strong id="tm-yamaganda" class="text-slate-900 dark:text-white tabular-nums text-xs sm:text-sm">{{ $fmtRange($pd['yamaganda_kaal'] ?? null) }}</strong>
                            </div>
                            <div class="px-5 py-2.5 flex items-center justify-between gap-3">
                                <span class="text-slate-600 dark:text-amber-100/75">Gulika Kaal</span>
                                <strong id="tm-gulika" class="text-slate-900 dark:text-white tabular-nums text-xs sm:text-sm">{{ $fmtRange($pd['gulika_kaal'] ?? null) }}</strong>
                            </div>
                            <div class="px-5 py-2.5 flex items-center justify-between gap-3">
                                <span class="text-slate-600 dark:text-amber-100/75">Kulika Kaal</span>
                                <strong id="tm-kulika" class="text-slate-900 dark:text-white tabular-nums text-xs sm:text-sm">{{ $fmtRange($pd['kulika_kaal'] ?? ($pd['gulika_kaal'] ?? null)) }}</strong>
                            </div>
                            <div class="px-5 py-2.5 flex items-center justify-between gap-3">
                                <span class="text-slate-600 dark:text-amber-100/75">Yamaghanta</span>
                                <strong id="tm-yamaghanta" class="text-slate-900 dark:text-white tabular-nums text-xs sm:text-sm">{{ $fmtRange($pd['yamaghanta'] ?? ($pd['yamaganda_kaal'] ?? null)) }}</strong>
                            </div>
                            <div class="px-5 py-2.5 flex items-center justify-between gap-3">
                                <span class="text-slate-600 dark:text-amber-100/75">Kaalvela / Ardhayaam</span>
                                <strong id="tm-kaalvela" class="text-slate-900 dark:text-white tabular-nums text-xs sm:text-sm">{{ $fmtRange($pd['kaalvela_ardhayaam'] ?? null) }}</strong>
                            </div>
                            <div class="px-5 py-2.5 flex items-center justify-between gap-3">
                                <span class="text-slate-600 dark:text-amber-100/75">Kantaka / Mrityu</span>
                                <strong id="tm-kantaka" class="text-slate-900 dark:text-white tabular-nums text-xs sm:text-sm">{{ $fmtRange($pd['kantaka_mrityu'] ?? null) }}</strong>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- SCREENSHOT 4: RUNNING RIGHT NOW (3 Progress Bar Cards) --}}
                <section class="space-y-3">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Running right now</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="pc-card p-4 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tithi</span>
                                <span id="rn-tithi-meta" class="text-[11px] font-medium text-slate-500">{{ $tithiPakshaNum }} of 15 in this paksha</span>
                            </div>
                            <div id="rn-tithi-name" class="text-base font-bold text-slate-900 dark:text-white">{{ $tithiDisplay }}</div>
                            <div class="h-1.5 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                                <div id="rn-tithi-bar" class="h-full rounded-full bg-surya-red dark:bg-surya-gold transition-all" style="width: {{ $tithiProgressPct }}%;"></div>
                            </div>
                        </div>
                        <div class="pc-card p-4 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Choghadiya</span>
                                <span id="rn-chog-meta" class="text-[11px] font-medium text-slate-500">{{ $activeChog['nature'] ?? '—' }}</span>
                            </div>
                            <div id="rn-chog-name" class="text-base font-bold text-slate-900 dark:text-white">{{ $activeChog['name'] ?? '—' }}</div>
                            <div class="h-1.5 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                                <div id="rn-chog-bar" class="h-full rounded-full bg-emerald-500 transition-all" style="width: 45%;"></div>
                            </div>
                        </div>
                        <div class="pc-card p-4 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Hora</span>
                                <span id="rn-hora-meta" class="text-[11px] font-medium text-slate-500">{{ $activeHora ? $fmtTime($activeHora['end'] ?? '') : '—' }}</span>
                            </div>
                            <div id="rn-hora-name" class="text-base font-bold text-slate-900 dark:text-white">{{ $activeHora['planet'] ?? '—' }} Hora</div>
                            <div class="h-1.5 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                                <div id="rn-hora-bar" class="h-full rounded-full bg-amber-500 transition-all" style="width: 55%;"></div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- SCREENSHOT 4: PLANETARY POSITIONS + NORTH INDIAN LAGNA CHART SVG --}}
                <section class="pc-card min-w-0 p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Planetary Positions</h2>
                    <div class="grid grid-cols-1 gap-5 items-start min-w-0" style="grid-template-columns: minmax(0, 1fr);">
                        <div class="pc-planets-grid">
                        <div class="min-w-0 overflow-x-auto xl:overflow-x-visible rounded-2xl border border-stone-200 dark:border-white/10">
                            <table class="w-full text-xs sm:text-[13px] text-left" style="border-collapse: collapse;">
                                <thead class="bg-stone-50 dark:bg-white/5 text-[11px] uppercase tracking-wider text-slate-500 dark:text-amber-200/70">
                                    <tr>
                                        <th class="px-3 py-2.5">Planet</th>
                                        <th class="px-2.5 py-2.5">Rashi</th>
                                        <th class="px-2.5 py-2.5">Longitude</th>
                                        <th class="px-2.5 py-2.5">Nakshatra</th>
                                        <th class="px-2 py-2.5 text-center">Pada</th>
                                    </tr>
                                </thead>
                                <tbody id="pc-planets-body" class="divide-y divide-stone-100 dark:divide-white/5">
                                    @foreach($planetaryPositions as $p)
                                        <tr class="hover:bg-amber-50/40 dark:hover:bg-white/5">
                                            <td class="px-3 py-2.5 font-semibold text-slate-900 dark:text-white whitespace-nowrap">{{ $p['name'] }}</td>
                                            <td class="px-2.5 py-2.5 text-slate-700 dark:text-amber-100/85 whitespace-nowrap">{{ $p['rashi'] }}</td>
                                            <td class="px-2.5 py-2.5 font-mono text-xs text-slate-600 dark:text-amber-100/75 whitespace-nowrap">{{ $p['longitude_dms'] }}</td>
                                            <td class="px-2.5 py-2.5 text-slate-700 dark:text-amber-100/85 whitespace-nowrap">{{ $p['nakshatra'] }}</td>
                                            <td class="px-2.5 py-2.5 text-center text-slate-600 dark:text-amber-100/75">{{ $p['pada'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">North Indian Lagna Chart</div>
                            <svg id="pc-lagna-svg" viewBox="0 0 320 320" class="w-full max-w-[260px] aspect-square rounded-2xl bg-amber-50/40 dark:bg-[#1C1217] border border-amber-200/80 dark:border-surya-gold/35" role="img" aria-label="North Indian Lagna Chart">
                                <rect x="8" y="8" width="304" height="304" fill="none" stroke="#b45309" stroke-width="1.5"/>
                                <line x1="8" y1="8" x2="312" y2="312" stroke="#b45309" stroke-width="1.2"/>
                                <line x1="312" y1="8" x2="8" y2="312" stroke="#b45309" stroke-width="1.2"/>
                                <polygon points="160,8 312,160 160,312 8,160" fill="none" stroke="#b45309" stroke-width="1.5"/>
                                <g id="pc-lagna-labels">
                                    @foreach($lagnaHouses as $h)
                                        @php
                                            $hc = $houseCoords[$h['house']] ?? null;
                                            if (!$hc) continue;
                                            $pText = implode(' ', $h['planets'] ?? []);
                                        @endphp
                                        <text x="{{ $hc['r'][0] }}" y="{{ $hc['r'][1] }}" text-anchor="middle" font-size="11" font-weight="700" fill="#9f1239">{{ $h['rashi_num'] }}</text>
                                        @if($pText !== '')
                                            <text x="{{ $hc['p'][0] }}" y="{{ $hc['p'][1] }}" text-anchor="middle" font-size="11" font-weight="600" fill="#1e293b">{{ $pText }}</text>
                                        @endif
                                    @endforeach
                                </g>
                            </svg>
                        </div>
                        </div>
                    </div>
                </section>

                {{-- SCREENSHOT 5: TARABALAM & CHANDRABALAM + DAY ESSENTIALS --}}
                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="pc-card p-5 space-y-2.5">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-star text-surya-gold text-xs"></i> Tarabalam <span class="text-xs font-normal text-slate-400">(Favoured nakshatras)</span>
                        </h3>
                        <p id="pc-tarabalam" class="text-xs sm:text-sm leading-relaxed text-slate-700 dark:text-amber-100/85">
                            {{ !empty($tarabalam) ? implode(', ', $tarabalam) : '—' }}
                        </p>
                    </div>
                    <div class="pc-card p-5 space-y-2.5">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-moon text-indigo-500 text-xs"></i> Chandrabalam <span class="text-xs font-normal text-slate-400">(Favoured signs)</span>
                        </h3>
                        <p id="pc-chandrabalam" class="text-xs sm:text-sm leading-relaxed text-slate-700 dark:text-amber-100/85">
                            {{ !empty($chandrabalam) ? implode(', ', $chandrabalam) : '—' }}
                        </p>
                    </div>
                </section>

                <section class="space-y-3">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Day essentials</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="pc-card p-4">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moon Sign</div>
                            <div id="de-moon-sign" class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $pd['moon_sign']['name'] ?? '—' }}</div>
                        </div>
                        <div class="pc-card p-4">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Disha Shool</div>
                            <div id="de-disha-shool" class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $pd['disha_shool'] ?? '—' }}</div>
                        </div>
                        <div class="pc-card p-4">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Ritu</div>
                            <div id="de-ritu" class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $pd['ritu'] ?? '—' }}</div>
                        </div>
                        <div class="pc-card p-4">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sun Sign</div>
                            <div id="de-sun-sign" class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $pd['sun_sign']['name'] ?? '—' }}</div>
                        </div>
                    </div>
                </section>

                {{-- SCREENSHOT 6: DO GHATI MUHURTA (15 Day / 15 Night) --}}
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Do Ghati Muhurta</h2>
                            <div class="flex items-center gap-3 text-[11px] font-medium text-slate-500 mt-0.5">
                                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Favourable</span>
                                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-rose-500"></span>Avoid</span>
                            </div>
                        </div>
                        <div class="pc-toggle-pill" role="tablist" aria-label="Do Ghati period">
                            <button type="button" data-dg-tab="day" class="pc-toggle-btn is-active" role="tab" aria-selected="true">Day (15)</button>
                            <button type="button" data-dg-tab="night" class="pc-toggle-btn" role="tab" aria-selected="false">Night (15)</button>
                        </div>
                    </div>
                    <div id="pc-doghati-list" class="divide-y divide-stone-100 dark:divide-white/5 rounded-2xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                        @foreach($doGhatiDay as $m)
                            @php $isNow = $isSlotActive($m['start'] ?? null, $m['end'] ?? null); @endphp
                            <div class="px-4 py-2.5 flex items-center justify-between gap-3 text-xs sm:text-sm {{ $isNow ? 'bg-amber-50 dark:bg-surya-gold/15' : 'bg-white dark:bg-transparent' }}">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="text-[11px] font-mono text-slate-400 w-5">{{ $m['index'] }}</span>
                                    <span class="w-2 h-2 rounded-full shrink-0 {{ !empty($m['favourable']) ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    <span class="font-semibold text-slate-900 dark:text-white truncate">{{ $m['name'] }}</span>
                                    <span class="text-[11px] text-slate-400 hidden sm:inline">{{ $m['period'] }}</span>
                                    @if($isNow)<span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-surya-red text-white">Now</span>@endif
                                </div>
                                <span class="font-mono text-xs text-slate-600 dark:text-amber-100/80 whitespace-nowrap">{{ $fmtTime($m['start']) }} – {{ $fmtTime($m['end']) }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- SPECIALIZED ELEMENT SECTIONS (Rahu Kaal / Choghadiya / Tithi / Vaar / Hora / Karana / Gowri) --}}
            @if($activeElement === 'rahu-kaal')
                {{-- 1. Top 2-col Hero Cards --}}
                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Left Card: Rahu Kaal --}}
                    <div class="pc-card border-t-4 border-t-rose-500 p-5 sm:p-6 flex flex-col justify-between gap-4">
                        <div class="space-y-3.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span id="rk-status-pill" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[10px] font-bold uppercase tracking-wider {{ $rkPillClass }}">
                                    <span id="rk-status-dot" class="w-1.5 h-1.5 rounded-full {{ $rkDotClass }}"></span>
                                    <span id="rk-status-text">{{ $rkStatus }}</span>
                                </span>
                                <span id="rk-badge-text" class="px-2.5 py-0.5 rounded-full bg-stone-100 dark:bg-white/10 text-[11px] font-semibold text-slate-600 dark:text-amber-100/80 {{ $rkBadge === '' ? 'hidden' : '' }}">{{ $rkBadge }}</span>
                            </div>

                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-rose-600 dark:text-rose-400">Rahu Kaal</div>
                                <div class="mt-1 flex flex-wrap items-baseline gap-2 tabular-nums">
                                    <div class="min-w-0">
                                        <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">From</span>
                                        <span id="rk-from" class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white">{{ $fmtTime($pd['rahu_kaal']['start'] ?? null) }}</span>
                                    </div>
                                    <span class="text-slate-300 dark:text-slate-600 text-lg font-bold">→</span>
                                    <div class="min-w-0">
                                        <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">To</span>
                                        <span id="rk-to" class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white">{{ $fmtTime($pd['rahu_kaal']['end'] ?? null) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <div class="rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/70 dark:bg-white/5 px-2.5 py-2">
                                    <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Duration</div>
                                    <div id="rk-duration" class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtDur($rkDurMin) }}</div>
                                </div>
                                <div class="rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/70 dark:bg-white/5 px-2.5 py-2">
                                    <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Day Part</div>
                                    <div id="rk-day-part" class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white mt-0.5">Part {{ $rkPartNum }} of 8</div>
                                </div>
                                <div class="rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/70 dark:bg-white/5 px-2.5 py-2">
                                    <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Weekday</div>
                                    <div id="rk-weekday" class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate mt-0.5">{{ $pd['weekday'] ?? $weekdayName }}</div>
                                </div>
                            </div>

                            <p id="rk-guidance" class="text-xs text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $rkGuidance }}</p>
                        </div>

                        {{-- Mini Horizontal Daylight Timeline Bar --}}
                        <div class="pt-3 border-t border-stone-100 dark:border-white/10 space-y-2">
                            <div class="flex items-center justify-between text-[10px] text-slate-400 font-medium tabular-nums">
                                <span>Sunrise <strong id="rk-bar-sr" class="text-slate-700 dark:text-amber-100">{{ $fmtTime($pd['sunrise'] ?? null) }}</strong></span>
                                <span>Sunset <strong id="rk-bar-ss" class="text-slate-700 dark:text-amber-100">{{ $fmtTime($pd['sunset'] ?? null) }}</strong></span>
                            </div>
                            <div class="relative h-3 rounded-full bg-amber-100/80 dark:bg-white/10 overflow-visible">
                                <div id="rk-bar-rahu" class="absolute top-0 bottom-0 rounded-full bg-rose-500" style="left: {{ number_format($rkSegLeft, 2) }}%; width: {{ number_format($rkSegWidth, 2) }}%;" title="Rahu Kaal"></div>
                                <div id="rk-bar-abhijit" class="absolute top-0 bottom-0 rounded-full bg-emerald-500" style="left: {{ number_format($abhSegLeft, 2) }}%; width: {{ number_format($abhSegWidth, 2) }}%;" title="Abhijit Muhurat"></div>
                                <div id="rk-bar-now" class="absolute -top-1 -bottom-1 w-0.5 bg-slate-900 dark:bg-white rounded-full {{ $nowBarLeft === null ? 'hidden' : '' }}" style="left: {{ number_format($nowBarLeft ?? 0, 2) }}%;" title="Now">
                                    <span class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 rounded-full bg-slate-900 dark:bg-white"></span>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[10px] font-medium text-slate-500 dark:text-amber-100/70">
                                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-rose-500"></span>Rahu Kaal</span>
                                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Abhijit Muhurat (Shubh)</span>
                                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-slate-900 dark:bg-white"></span>Now</span>
                            </div>
                        </div>
                    </div>

                    {{-- Right Card: Abhijit Muhurat (Best Window) --}}
                    <div class="pc-card border-t-4 border-t-emerald-500 p-5 sm:p-6 flex flex-col justify-between gap-4">
                        <div class="space-y-3.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-900/35 border border-emerald-200 dark:border-emerald-700/40 text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">
                                    <i class="fa-solid fa-check text-[9px]"></i> Best Window
                                </span>
                                <span id="rk-abh-dur" class="px-2.5 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-[11px] font-semibold text-emerald-800 dark:text-emerald-200 tabular-nums">{{ $fmtDur($abhDurMin) }}</span>
                            </div>

                            <div>
                                <div class="text-sm font-bold text-slate-900 dark:text-white">Abhijit Muhurat (Shubh)</div>
                                <div class="mt-1.5 flex flex-wrap items-baseline gap-2 tabular-nums">
                                    <div class="min-w-0">
                                        <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">From</span>
                                        <span id="rk-abh-from" class="text-xl sm:text-2xl font-extrabold text-emerald-800 dark:text-emerald-200">{{ $fmtTime($pd['abhijit_muhurat']['start'] ?? null) }}</span>
                                    </div>
                                    <span class="text-slate-300 dark:text-slate-600 text-lg font-bold">→</span>
                                    <div class="min-w-0">
                                        <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">To</span>
                                        <span id="rk-abh-to" class="text-xl sm:text-2xl font-extrabold text-emerald-800 dark:text-emerald-200">{{ $fmtTime($pd['abhijit_muhurat']['end'] ?? null) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @foreach(['Signing', 'Launching', 'Puja', 'Starting travel'] as $chip)
                                    <span class="px-3 py-1 rounded-full bg-emerald-50/70 dark:bg-emerald-900/25 border border-emerald-200/70 dark:border-emerald-700/40 text-[11px] font-semibold text-emerald-800 dark:text-emerald-200">{{ $chip }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-3 border-t border-stone-100 dark:border-white/10 space-y-2">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Other Windows to Avoid</div>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="text-slate-600 dark:text-amber-100/75">Yamaganda</span>
                                <strong id="rk-other-yama" class="text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['yamaganda_kaal'] ?? null) }}</strong>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="text-slate-600 dark:text-amber-100/75">Gulika Kaal</span>
                                <strong id="rk-other-gulika" class="text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['gulika_kaal'] ?? null) }}</strong>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 2. 4-Card Rise/Set Strip --}}
                <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunrise</div>
                            <div id="rs-sunrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-cloud-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunset</div>
                            <div id="rs-sunset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunset'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonrise</div>
                            <div id="rs-moonrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0"><i class="fa-regular fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonset</div>
                            <div id="rs-moonset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonset'] ?? null) }}</div>
                        </div>
                    </div>
                </section>

                {{-- 3. Rahu Kaal & Inauspicious Timings (2-col) --}}
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Rahu Kaal &amp; inauspicious timings</h2>
                        <span class="text-xs text-slate-500 dark:text-amber-100/65">Based on local sunrise to sunset</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        {{-- Left: 7-day Sun–Sat list --}}
                        <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                            <div class="px-4 py-2.5 bg-stone-50 dark:bg-white/5 border-b border-stone-200 dark:border-white/10 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">
                                Rahu Kaal by Weekday
                            </div>
                            <div id="rk-week-list" class="divide-y divide-stone-100 dark:divide-white/5">
                                @foreach($rahuSlotParts as $dIdx => $pNum)
                                    @php
                                        $wStart = $srMinSsr + (($pNum - 1) * $partLenMinSsr);
                                        $wEnd = $wStart + $partLenMinSsr;
                                        $isDayMatch = $dIdx === $weekdayIdx;
                                    @endphp
                                    <div class="px-4 py-2.5 flex items-center justify-between gap-2 text-xs sm:text-[13px] {{ $isDayMatch ? 'bg-rose-50/80 dark:bg-rose-950/35' : 'bg-white dark:bg-transparent' }}">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="font-semibold {{ $isDayMatch ? 'text-rose-800 dark:text-rose-200' : 'text-slate-800 dark:text-white' }}">{{ $weekdayNames[$dIdx] }}</span>
                                            @if($isDayMatch)
                                                <span class="px-1.5 py-0.5 rounded bg-rose-600 text-white text-[9px] font-bold uppercase">{{ $isViewingToday ? 'TODAY' : 'ACTIVE' }}</span>
                                            @endif
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="font-mono text-xs {{ $isDayMatch ? 'font-bold text-rose-900 dark:text-rose-100' : 'text-slate-600 dark:text-amber-100/80' }}">{{ $fmtMin12($wStart) }} – {{ $fmtMin12($wEnd) }}</span>
                                            <span class="hidden sm:inline text-[10px] text-slate-400 ml-1">· P{{ $pNum }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Right: 7 inauspicious rows --}}
                        <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                            <div class="px-4 py-2.5 bg-stone-50 dark:bg-white/5 border-b border-stone-200 dark:border-white/10 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-amber-200/70">
                                Inauspicious Windows (Ashubha)
                            </div>
                            <div class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3 bg-rose-50/50 dark:bg-rose-950/20">
                                    <span class="font-semibold text-rose-800 dark:text-rose-200">Rahu Kaal</span>
                                    <strong id="rk-list-rahu" class="font-mono text-xs text-rose-900 dark:text-rose-100 tabular-nums">{{ $fmtRange($pd['rahu_kaal'] ?? null) }}</strong>
                                </div>
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                                    <span class="text-slate-700 dark:text-amber-100/80">Yamaganda</span>
                                    <strong id="rk-list-yamaganda" class="font-mono text-xs text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['yamaganda_kaal'] ?? null) }}</strong>
                                </div>
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                                    <span class="text-slate-700 dark:text-amber-100/80">Gulika Kaal</span>
                                    <strong id="rk-list-gulika" class="font-mono text-xs text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['gulika_kaal'] ?? null) }}</strong>
                                </div>
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                                    <span class="text-slate-700 dark:text-amber-100/80">Kulika Kaal</span>
                                    <strong id="rk-list-kulika" class="font-mono text-xs text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['kulika_kaal'] ?? ($pd['gulika_kaal'] ?? null)) }}</strong>
                                </div>
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                                    <span class="text-slate-700 dark:text-amber-100/80">Yamaghanta</span>
                                    <strong id="rk-list-yamaghanta" class="font-mono text-xs text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['yamaghanta'] ?? ($pd['yamaganda_kaal'] ?? null)) }}</strong>
                                </div>
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                                    <span class="text-slate-700 dark:text-amber-100/80">Kaalvela / Ardhayaam</span>
                                    <strong id="rk-list-kaalvela" class="font-mono text-xs text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['kaalvela_ardhayaam'] ?? null) }}</strong>
                                </div>
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                                    <span class="text-slate-700 dark:text-amber-100/80">Kantaka / Mrityu</span>
                                    <strong id="rk-list-kantaka" class="font-mono text-xs text-slate-900 dark:text-white tabular-nums">{{ $fmtRange($pd['kantaka_mrityu'] ?? null) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @elseif($activeElement === 'choghadiya')
                @php
                    $cQual = $activeChog['quality'] ?? 'neutral';
                    $cCardTint = match ($cQual) {
                        'auspicious' => 'bg-emerald-50/80 border-emerald-200 dark:bg-emerald-950/35 dark:border-emerald-700/40',
                        'neutral' => 'bg-amber-50/80 border-amber-200 dark:bg-amber-950/35 dark:border-amber-700/40',
                        default => 'bg-rose-50/80 border-rose-200 dark:bg-rose-950/35 dark:border-rose-700/40',
                    };
                    $cLabelTint = match ($cQual) {
                        'auspicious' => 'text-emerald-700 dark:text-emerald-300',
                        'neutral' => 'text-amber-700 dark:text-amber-300',
                        default => 'text-rose-700 dark:text-rose-300',
                    };
                    $cDot = fn (string $q): string => match ($q) {
                        'auspicious' => 'bg-emerald-500',
                        'neutral' => 'bg-amber-500',
                        default => 'bg-rose-500',
                    };
                    $cShort = fn (array $s): string => $chogShortLabel[$s['name'] ?? ''] ?? ($s['nature'] ?? ucfirst($s['quality'] ?? ''));
                @endphp

                {{-- 1. Top 2-col Currently Running + Legend --}}
                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div id="chog-now-card" class="rounded-2xl border p-5 sm:p-6 shadow-sm {{ $cCardTint }}">
                        <div id="chog-now-label" class="text-[10px] font-bold uppercase tracking-[0.12em] {{ $cLabelTint }}">{{ $isViewingToday ? 'Currently Running' : 'First Slot of Day' }}</div>
                        <div class="mt-1.5 flex flex-wrap items-baseline gap-2">
                            <span id="chog-now-name" class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $activeChog['name'] ?? '—' }}</span>
                            <span id="chog-now-short" class="text-sm font-bold {{ $cLabelTint }}">{{ $activeChog ? $cShort($activeChog) : '' }}</span>
                        </div>
                        <div id="chog-now-meta" class="mt-1.5 text-xs sm:text-sm text-slate-600 dark:text-amber-100/80 tabular-nums">
                            @if($activeChog)
                                Ruled by {{ $activeChog['ruler'] ?? '—' }} · {{ $fmtTime($activeChog['start'] ?? null) }} – {{ $fmtTime($activeChog['end'] ?? null) }}
                            @else
                                —
                            @endif
                        </div>
                    </div>

                    <div class="pc-card p-5 sm:p-6 flex flex-col justify-center gap-2.5">
                        <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400 dark:text-amber-200/60">Legend</div>
                        <ul class="space-y-1.5 text-xs sm:text-sm text-slate-700 dark:text-amber-100/85">
                            <li class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span><span><strong>Auspicious:</strong> Amrit, Shubh, Labh</span></li>
                            <li class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span><span><strong>Neutral:</strong> Char</span></li>
                            <li class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0"></span><span><strong>Inauspicious:</strong> Udveg, Kaal, Rog</span></li>
                        </ul>
                    </div>
                </section>

                {{-- 2. Side-by-side Day & Night Choghadiya (8 slots each) --}}
                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach([['Day Choghadiya', 'Sunrise to Sunset', $choghadiyaDay, 'el-chog-day'], ['Night Choghadiya', 'Sunset to Next Sunrise', $choghadiyaNight, 'el-chog-night']] as [$ct, $cSub, $cRows, $cid])
                        <div class="pc-card overflow-hidden min-w-0">
                            <div class="px-4 py-3 bg-surya-red text-white flex items-center justify-between gap-2">
                                <span class="text-sm font-bold">{{ $ct }}</span>
                                <span class="text-[10px] font-medium text-white/80">{{ $cSub }}</span>
                            </div>
                            <div id="{{ $cid }}" class="divide-y divide-stone-100 dark:divide-white/5">
                                @foreach($cRows as $slot)
                                    @php
                                        $slotNow = $isSlotActive($slot['start'] ?? null, $slot['end'] ?? null);
                                        $sq = $slot['quality'] ?? 'neutral';
                                    @endphp
                                    <div class="px-3.5 sm:px-4 py-2.5 flex items-center justify-between gap-2 min-w-0 {{ $slotNow ? 'bg-emerald-50/80 dark:bg-emerald-950/30' : 'bg-white dark:bg-transparent' }}">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $cDot($sq) }}"></span>
                                            <span class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $slot['name'] }}</span>
                                            <span class="text-[11px] font-medium text-slate-400 shrink-0">{{ $cShort($slot) }}</span>
                                            @if($slotNow)
                                                <span class="px-1.5 py-0.5 rounded bg-emerald-600 text-white text-[9px] font-bold uppercase shrink-0">NOW</span>
                                            @endif
                                        </div>
                                        <span class="font-mono text-[11px] sm:text-xs text-slate-600 dark:text-amber-100/80 whitespace-nowrap tabular-nums shrink-0">{{ $fmtTime($slot['start']) }} – {{ $fmtTime($slot['end']) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </section>

                {{-- 3. 4-Card Rise/Set Strip --}}
                <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunrise</div>
                            <div id="rs-sunrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-cloud-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunset</div>
                            <div id="rs-sunset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunset'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonrise</div>
                            <div id="rs-moonrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0"><i class="fa-regular fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonset</div>
                            <div id="rs-moonset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonset'] ?? null) }}</div>
                        </div>
                    </div>
                </section>
            @elseif($activeElement === 'tithi')
                {{-- 1. Top 2-col Tithi + Paksha Cards --}}
                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Left Card: TITHI --}}
                    <div class="pc-card p-5 sm:p-6 flex flex-col justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div id="tithi-svg-sm" class="shrink-0">{!! $renderMoonSvg($tithiPhaseFrac, 56, 't1') !!}</div>
                            <div class="min-w-0 flex-1">
                                <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400 dark:text-amber-200/60">Tithi</div>
                                <div id="ti-title" class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white leading-tight mt-0.5">{{ $tithiDisplay }}</div>
                                <div id="ti-samvat" class="text-xs text-slate-500 dark:text-amber-100/70 mt-1">Vikram Samvat {{ $pd['vikram_samvat'] ?? '2083' }} · {{ $pd['samvatsara'] ?? 'Vishwavasu' }}</div>
                                <div id="ti-sub" class="text-xs font-medium text-slate-700 dark:text-amber-100/85 mt-1">lunar day {{ $tithiPakshaNum }} of 15 · After it ends, {{ $tithiNextName }}</div>
                                @if($tithiEnd)
                                    <div id="ti-end" class="text-[11px] text-amber-700 dark:text-amber-300 font-semibold mt-0.5">Ends at {{ $fmtTime($tithiEnd) }}</div>
                                @else
                                    <div id="ti-end" class="text-[11px] text-amber-700 dark:text-amber-300 font-semibold mt-0.5 hidden"></div>
                                @endif
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <div class="h-2 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                                <div id="ti-bar" class="h-full rounded-full bg-surya-red dark:bg-surya-gold transition-all" style="width: {{ $tithiProgressPct }}%;"></div>
                            </div>
                            <div class="flex items-center justify-between text-[10px] font-medium text-slate-400">
                                <span>Pratipada</span>
                                <span id="ti-bar-label" class="font-semibold text-slate-600 dark:text-amber-100/80">{{ $tithiPakshaNum }} of 15 in this paksha</span>
                                <span id="ti-bar-end">{{ $pakshaShort === 'Krishna' ? 'Amavasya' : 'Purnima' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Right Card: PAKSHA --}}
                    <div class="pc-card p-5 sm:p-6 flex flex-col justify-between gap-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400 dark:text-amber-200/60">Paksha</div>
                                <div id="pk-title" class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white leading-tight mt-0.5">{{ $pakshaShort }}</div>
                                <div class="mt-1.5">
                                    <span id="pk-pill" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-amber-200 dark:border-surya-gold/30 text-[11px] font-semibold text-amber-800 dark:text-amber-200">
                                        {{ $pakshaShort === 'Krishna' ? 'Waning Moon' : 'Waxing Moon' }} · ~{{ $tithiLitPct }}% lit
                                    </span>
                                </div>
                                <p id="pk-desc" class="text-xs text-slate-600 dark:text-amber-100/80 leading-relaxed mt-2">
                                    {{ $pakshaShort === 'Krishna'
                                        ? 'The dark fortnight as the Moon wanes from Purnima toward Amavasya — suited for reflection, completion, and letting go.'
                                        : 'The bright fortnight as the Moon waxes from Amavasya toward Purnima — traditionally favoured for growth and auspicious starts.' }}
                                </p>
                            </div>
                            <div id="tithi-svg-lg" class="shrink-0">{!! $renderMoonSvg($tithiPhaseFrac, 72, 't2') !!}</div>
                        </div>
                        <div class="space-y-1.5">
                            <div class="h-2 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                                <div id="pk-bar" class="h-full rounded-full bg-indigo-500 dark:bg-indigo-400 transition-all" style="width: {{ $tithiProgressPct }}%;"></div>
                            </div>
                            <div class="flex items-center justify-between text-[10px] font-medium text-slate-400">
                                <span id="pk-bar-start">{{ $pakshaShort === 'Krishna' ? 'Purnima' : 'Amavasya' }}</span>
                                <span id="pk-bar-label" class="font-semibold text-slate-600 dark:text-amber-100/80">Tithi {{ $tithiPakshaNum }} of 15</span>
                                <span id="pk-bar-end">{{ $pakshaShort === 'Krishna' ? 'Amavasya' : 'Purnima' }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 2. 4-Card Rise/Set Strip --}}
                <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunrise</div>
                            <div id="rs-sunrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-cloud-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunset</div>
                            <div id="rs-sunset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunset'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonrise</div>
                            <div id="rs-moonrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0"><i class="fa-regular fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonset</div>
                            <div id="rs-moonset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonset'] ?? null) }}</div>
                        </div>
                    </div>
                </section>

                {{-- 3. The 30 Tithis of a Lunar Month --}}
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">The 30 tithis of a lunar month</h2>
                    <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
                        <table class="w-full text-xs sm:text-sm text-left" style="border-collapse: collapse;">
                            <thead class="bg-stone-50 dark:bg-white/5 text-[11px] uppercase tracking-wider text-slate-500 dark:text-amber-200/70">
                                <tr>
                                    <th class="px-3 py-2.5 w-10 text-center">#</th>
                                    <th class="px-3.5 py-2.5">Shukla Paksha · Waxing</th>
                                    <th class="px-3.5 py-2.5">Krishna Paksha · Waning</th>
                                </tr>
                            </thead>
                            <tbody id="ti-month-body" class="divide-y divide-stone-100 dark:divide-white/5">
                                @for($ti = 0; $ti < 15; $ti++)
                                    @php
                                        $isShuklaCur = $pakshaShort === 'Shukla' && $tithiPakshaNum === ($ti + 1);
                                        $isKrishnaCur = $pakshaShort === 'Krishna' && $tithiPakshaNum === ($ti + 1);
                                    @endphp
                                    <tr>
                                        <td class="px-3 py-2.5 text-center font-mono text-xs text-slate-400">{{ $ti + 1 }}</td>
                                        <td class="px-3.5 py-2.5 {{ $isShuklaCur ? 'bg-amber-50/90 dark:bg-surya-gold/15 font-bold text-surya-red dark:text-surya-gold' : 'text-slate-700 dark:text-amber-100/85' }}">
                                            <span>{{ $tithiSeqShukla[$ti] }}</span>
                                            @if($isShuklaCur)<span class="ml-2 px-1.5 py-0.5 rounded bg-surya-red text-white text-[9px] font-bold uppercase align-middle">CURRENT</span>@endif
                                        </td>
                                        <td class="px-3.5 py-2.5 {{ $isKrishnaCur ? 'bg-amber-50/90 dark:bg-surya-gold/15 font-bold text-surya-red dark:text-surya-gold' : 'text-slate-700 dark:text-amber-100/85' }}">
                                            <span>{{ $tithiSeqKrishna[$ti] }}</span>
                                            @if($isKrishnaCur)<span class="ml-2 px-1.5 py-0.5 rounded bg-surya-red text-white text-[9px] font-bold uppercase align-middle">CURRENT</span>@endif
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </section>
            @elseif($activeElement === 'vaar')
                @php
                    $todayVaar = $vaarDetails[$weekdayIdx] ?? $vaarDetails[0];
                @endphp
                <div
                    x-data='{
                        days: {!! json_encode(array_values($vaarDetails), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!},
                        todayIdx: {{ $weekdayIdx }},
                        selectedIdx: {{ $weekdayIdx }},
                        get current() { return this.days[this.selectedIdx] || this.days[0]; }
                    }'
                    @pc-vaar-updated.window="todayIdx = $event.detail.weekdayIdx; selectedIdx = $event.detail.weekdayIdx;"
                    class="space-y-6"
                >
                    {{-- 1. Warm Cream Hero Card --}}
                    <section class="rounded-2xl border border-amber-200/90 bg-gradient-to-br from-amber-50/90 via-[#fffbf0] to-orange-50/60 dark:from-[#2c1520] dark:via-[#25101a] dark:to-[#1f0e16] dark:border-surya-gold/30 p-5 sm:p-6 space-y-4 shadow-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <span id="vr-hero-badge" class="px-2.5 py-0.5 rounded-full bg-surya-red text-white text-[10px] font-bold uppercase tracking-wider">{{ $isViewingToday ? 'TODAY' : 'SELECTED DAY' }}</span>
                            <span id="vr-hero-date" class="text-xs font-medium text-slate-600 dark:text-amber-100/75">{{ $dateLabel }}</span>
                        </div>
                        <div>
                            <h2 id="vr-hero-title" class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white leading-tight">{{ $todayVaar['en'] }} ({{ $todayVaar['hi'] }})</h2>
                            <p id="vr-hero-sub" class="text-xs sm:text-sm text-slate-600 dark:text-amber-100/80 mt-1">{{ $pakshaShort }} · Vikram Samvat {{ $pd['vikram_samvat'] ?? '2083' }}</p>
                        </div>
                        <div class="pt-4 border-t border-amber-200/70 dark:border-white/10 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-amber-800/70 dark:text-amber-300/70">Tithi</div>
                                <div id="vr-hero-tithi" class="text-sm sm:text-base font-bold text-slate-900 dark:text-white mt-0.5">{{ $tithiDisplay }}@if($tithiEnd) <span class="text-xs font-normal text-slate-500">till {{ $fmtTime($tithiEnd) }}</span>@endif</div>
                            </div>
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-amber-800/70 dark:text-amber-300/70">Nakshatra</div>
                                <div id="vr-hero-nak" class="text-sm sm:text-base font-bold text-slate-900 dark:text-white mt-0.5">{{ $nakName }}@if($nakEnd) <span class="text-xs font-normal text-slate-500">till {{ $fmtTime($nakEnd) }}</span>@endif</div>
                            </div>
                        </div>
                    </section>

                    {{-- 2. Interactive Weekday Detail Card --}}
                    <section class="pc-card p-5 sm:p-6 space-y-4">
                        <div class="flex flex-wrap items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl border flex items-center justify-center text-2xl font-bold shrink-0" :class="current.color" x-text="current.glyph"></div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white" x-text="current.en + ' (' + current.hi + ')'"></h3>
                                    <span x-show="selectedIdx === todayIdx" class="px-2 py-0.5 rounded-full bg-amber-100 dark:bg-surya-gold/20 border border-amber-300/70 text-amber-900 dark:text-amber-200 text-[9px] font-bold uppercase tracking-wider">TODAY</span>
                                </div>
                                <div class="text-xs sm:text-sm font-medium text-slate-500 dark:text-amber-100/70" x-text="'Ruled by ' + current.planet"></div>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-slate-700 dark:text-amber-100/85 leading-relaxed" x-text="current.summary"></p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/70 dark:border-emerald-800/40 p-4 space-y-2">
                                <div class="text-xs font-bold text-emerald-800 dark:text-emerald-300 flex items-center gap-1.5">
                                    <i class="fa-solid fa-check"></i> What to do
                                </div>
                                <ul class="space-y-1.5 text-xs text-slate-700 dark:text-emerald-100/85">
                                    <template x-for="item in current.do" :key="item">
                                        <li class="flex items-start gap-2">
                                            <span class="text-emerald-600 mt-0.5">•</span>
                                            <span x-text="item"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <div class="rounded-2xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/70 dark:border-rose-800/40 p-4 space-y-2">
                                <div class="text-xs font-bold text-rose-800 dark:text-rose-300 flex items-center gap-1.5">
                                    <i class="fa-solid fa-xmark"></i> What to avoid
                                </div>
                                <ul class="space-y-1.5 text-xs text-slate-700 dark:text-rose-100/85">
                                    <template x-for="item in current.avoid" :key="item">
                                        <li class="flex items-start gap-2">
                                            <span class="text-rose-600 mt-0.5">•</span>
                                            <span x-text="item"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </section>

                    {{-- 3. Every Weekday and its Ruling Planet (7 clickable tiles) --}}
                    <section class="pc-card p-5 sm:p-6 space-y-3.5">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Every weekday and its ruling planet</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2.5">
                            <template x-for="(day, idx) in days" :key="day.en">
                                <button
                                    type="button"
                                    @click="selectedIdx = idx"
                                    class="rounded-2xl border p-3 text-center transition cursor-pointer flex flex-col items-center gap-1"
                                    :class="selectedIdx === idx
                                        ? 'bg-amber-50/90 dark:bg-surya-gold/15 border-surya-red dark:border-surya-gold ring-2 ring-surya-red/15'
                                        : 'bg-stone-50/60 dark:bg-white/5 border-stone-200 dark:border-white/10 hover:border-amber-300'"
                                >
                                    <span class="text-xl leading-none" x-text="day.glyph"></span>
                                    <span class="text-xs font-bold text-slate-900 dark:text-white" x-text="day.en"></span>
                                    <span class="text-[10px] text-slate-500 dark:text-amber-100/70" x-text="day.planet"></span>
                                    <span x-show="idx === todayIdx" class="mt-0.5 px-1.5 py-0.5 rounded bg-surya-red text-white text-[8px] font-bold uppercase tracking-wider">TODAY</span>
                                </button>
                            </template>
                        </div>
                    </section>

                    {{-- 4. 4-Card Rise/Set Strip --}}
                    <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-sun text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunrise</div>
                                <div id="rs-sunrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunrise'] ?? null) }}</div>
                            </div>
                        </div>
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-cloud-sun text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunset</div>
                                <div id="rs-sunset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunset'] ?? null) }}</div>
                            </div>
                        </div>
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-moon text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonrise</div>
                                <div id="rs-moonrise" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonrise'] ?? null) }}</div>
                            </div>
                        </div>
                        <div class="pc-card p-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0"><i class="fa-regular fa-moon text-sm"></i></span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonset</div>
                                <div id="rs-moonset" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonset'] ?? null) }}</div>
                            </div>
                        </div>
                    </section>
                </div>
            @elseif($activeElement === 'hora')
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Day &amp; Night Hora (Planetary Hours)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([['Day Hora', $horaDay, 'el-hora-day'], ['Night Hora', $horaNight, 'el-hora-night']] as [$ht, $hRows, $hid])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white text-xs font-bold">{{ $ht }}</div>
                                <div id="{{ $hid }}" class="divide-y divide-stone-100 dark:divide-white/5">
                                    @foreach($hRows as $slot)
                                        <div class="px-3.5 py-2 flex items-center justify-between gap-2 text-xs">
                                            <span class="font-semibold text-slate-900 dark:text-white">{{ $slot['planet'] }}</span>
                                            <span class="font-mono text-slate-600 dark:text-amber-100/80">{{ $fmtTime($slot['start']) }} – {{ $fmtTime($slot['end']) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @elseif($activeElement === 'karana')
                @php
                    $tithiBare = trim(preg_replace('/^(krishna|shukla)\s+/i', '', (string) $tithiName));
                    $karanaRefList = [
                        ['name' => 'Bava', 'type' => 'Movable (Chara)', 'symbol' => 'Lion', 'nature' => 'Auspicious', 'note' => 'Bold, courageous, spiritual, good for steady new beginnings'],
                        ['name' => 'Balava', 'type' => 'Movable (Chara)', 'symbol' => 'Tiger', 'nature' => 'Auspicious', 'note' => 'Energetic, righteous, favourable for religious & creative work'],
                        ['name' => 'Kaulava', 'type' => 'Movable (Chara)', 'symbol' => 'Boar', 'nature' => 'Auspicious', 'note' => 'Sociable, friendly, supportive for teamwork & relationships'],
                        ['name' => 'Taitila', 'type' => 'Movable (Chara)', 'symbol' => 'Donkey', 'nature' => 'Auspicious', 'note' => 'Patient, respected, good for authority & property matters'],
                        ['name' => 'Gara', 'type' => 'Movable (Chara)', 'symbol' => 'Elephant', 'nature' => 'Auspicious', 'note' => 'Determined, resourceful, supportive for agriculture & building'],
                        ['name' => 'Vanija', 'type' => 'Movable (Chara)', 'symbol' => 'Bull', 'nature' => 'Auspicious', 'note' => 'Trade-minded, practical, ideal for business & commerce'],
                        ['name' => 'Vishti', 'type' => 'Movable (Chara)', 'symbol' => 'Bird / Bhadra', 'nature' => 'Avoid', 'note' => 'Also called Bhadra — avoid weddings, launches & travel'],
                        ['name' => 'Shakuni', 'type' => 'Fixed (Sthira)', 'symbol' => 'Bird', 'nature' => 'Neutral', 'note' => 'Intuitive, strategic, suited for remedies & research'],
                        ['name' => 'Chatushpada', 'type' => 'Fixed (Sthira)', 'symbol' => 'Cattle', 'nature' => 'Neutral', 'note' => 'Grounded, charitable, suited for ancestral rites & service'],
                        ['name' => 'Naga', 'type' => 'Fixed (Sthira)', 'symbol' => 'Snake', 'nature' => 'Neutral', 'note' => 'Transformative, disciplined, suited for tantra/inner study'],
                        ['name' => 'Kimstughna', 'type' => 'Fixed (Sthira)', 'symbol' => 'Worm / Breeze', 'nature' => 'Auspicious', 'note' => 'Optimistic, fresh-start energy, supports auspicious beginnings'],
                    ];
                    $activeKaranaKey = strtolower((string) $karanaName);
                    if ($activeKaranaKey === 'vashti' || $activeKaranaKey === 'bhadra') $activeKaranaKey = 'vishti';
                @endphp

                {{-- Karana Main Hero Card (Astrotalk Screenshot Parity) --}}
                <section class="pc-card p-5 sm:p-6 space-y-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider {{ $activeKaranaKey === 'vishti' ? 'text-rose-600 dark:text-rose-300' : 'text-emerald-700 dark:text-emerald-300' }}">
                                <span class="w-2 h-2 rounded-full {{ $activeKaranaKey === 'vishti' ? 'bg-rose-500' : 'bg-emerald-500' }}"></span>
                                Karana
                            </div>
                            <div id="el-karana-name" class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-1.5">{{ $karanaName }}</div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 dark:text-amber-100/70 mt-1.5">
                                <span id="el-karana-end">{{ $karanaEnd ? 'Till ' . $fmtTime($karanaEnd) : 'Active through solar day' }}</span>
                                <span class="text-slate-300 dark:text-white/20">·</span>
                                <span>Next: <strong id="el-karana-next" class="text-slate-800 dark:text-amber-100">{{ $karanaNext ?: '—' }}</strong></span>
                            </div>
                        </div>
                        @if($activeKaranaKey === 'vishti')
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-200 border border-rose-200 dark:border-rose-500/40">
                                <i class="fa-solid fa-triangle-exclamation mr-1"></i> Bhadra — Avoid New Starts
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-200 border border-emerald-200 dark:border-emerald-500/40">
                                <i class="fa-solid fa-check-circle mr-1"></i> Supportive Karana
                            </span>
                        @endif
                    </div>

                    {{-- 3-Column Summary Strip --}}
                    <div class="rounded-2xl border border-stone-200 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.03] grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-stone-200 dark:divide-white/10">
                        <div class="px-4 py-3.5">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tithi</div>
                            <div id="el-karana-tithi" class="text-sm font-bold text-slate-900 dark:text-white mt-0.5">
                                {{ $tithiBare ?: $tithiName }}
                                @if($pakshaShort)<span class="font-normal text-slate-500 dark:text-amber-100/60">({{ $pakshaShort }})</span>@endif
                            </div>
                        </div>
                        <div class="px-4 py-3.5">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nakshatra</div>
                            <div id="el-karana-nak" class="text-sm font-bold text-slate-900 dark:text-white mt-0.5">{{ $nakName }}</div>
                        </div>
                        <div class="px-4 py-3.5">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Weekday</div>
                            <div id="el-karana-weekday" class="text-sm font-bold text-slate-900 dark:text-white mt-0.5">{{ $pd['weekday'] ?? $weekdayName }}</div>
                        </div>
                    </div>

                    {{-- Movable vs Fixed Footer Legend --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 text-xs text-slate-600 dark:text-amber-100/75">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                            <span><strong class="text-slate-900 dark:text-white">7 movable</strong> (chara) repeat through the month</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-slate-400 shrink-0"></span>
                            <span><strong class="text-slate-900 dark:text-white">4 fixed</strong> (sthira) occur once each cycle</span>
                        </div>
                    </div>
                </section>

                {{-- Rise / Set 4-Card Strip --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunrise</div>
                            <div id="el-karana-sr" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-cloud-sun text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sunset</div>
                            <div id="el-karana-ss" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['sunset'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonrise</div>
                            <div id="el-karana-mr" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonrise'] ?? null) }}</div>
                        </div>
                    </div>
                    <div class="pc-card p-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0"><i class="fa-regular fa-moon text-sm"></i></span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moonset</div>
                            <div id="el-karana-ms" class="text-sm font-bold text-slate-900 dark:text-white tabular-nums mt-0.5">{{ $fmtTime($pd['moonset'] ?? null) }}</div>
                        </div>
                    </div>
                </div>

                {{-- 11 Karanas Reference Table --}}
                <section class="pc-card min-w-0 p-5 sm:p-6 space-y-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">All 11 Karanas in Vedic Astrology</h2>
                        <p class="text-xs text-slate-500 dark:text-amber-100/70 mt-0.5">7 movable (Chara) Karanas repeat 8 times per lunar month; 4 fixed (Sthira) Karanas appear once near Amavasya.</p>
                    </div>
                    <div class="min-w-0 overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10">
                        <table class="w-full min-w-[520px] text-xs sm:text-sm text-left">
                            <thead class="bg-stone-50 dark:bg-white/5 text-[11px] uppercase tracking-wider text-slate-500 dark:text-amber-200/70">
                                <tr>
                                    <th class="px-3.5 py-2.5">Karana</th>
                                    <th class="px-3 py-2.5">Type</th>
                                    <th class="px-3 py-2.5">Symbol</th>
                                    <th class="px-3 py-2.5">Nature</th>
                                    <th class="px-3 py-2.5">Significance</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5">
                                @foreach($karanaRefList as $kr)
                                    @php
                                        $isCurrKarana = strtolower($kr['name']) === $activeKaranaKey;
                                        $krBadge = $kr['nature'] === 'Avoid'
                                            ? 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/40 dark:text-rose-200 dark:border-rose-500/40'
                                            : ($kr['nature'] === 'Auspicious'
                                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-200 dark:border-emerald-500/40'
                                                : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/30 dark:text-amber-200 dark:border-amber-500/40');
                                    @endphp
                                    <tr class="{{ $isCurrKarana ? 'bg-amber-50/70 dark:bg-surya-gold/10' : 'hover:bg-stone-50/70 dark:hover:bg-white/5' }}">
                                        <td class="px-3.5 py-2.5 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                            {{ $kr['name'] }}
                                            @if($isCurrKarana)
                                                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-amber-500 text-white">Today</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 text-slate-600 dark:text-amber-100/75 whitespace-nowrap">{{ $kr['type'] }}</td>
                                        <td class="px-3 py-2.5 text-slate-600 dark:text-amber-100/75 whitespace-nowrap">{{ $kr['symbol'] }}</td>
                                        <td class="px-3 py-2.5 whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $krBadge }}">{{ $kr['nature'] }}</span>
                                        </td>
                                        <td class="px-3 py-2.5 text-slate-600 dark:text-amber-100/75">{{ $kr['note'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @elseif($activeElement === 'gowri-panchangam')
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Gowri Panchangam (Day &amp; Night)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([['Day Gowri', $gowriDay, 'el-gowri-day'], ['Night Gowri', $gowriNight, 'el-gowri-night']] as [$gt, $gRows, $gid])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white text-xs font-bold">{{ $gt }}</div>
                                <div id="{{ $gid }}" class="divide-y divide-stone-100 dark:divide-white/5">
                                    @foreach($gRows as $slot)
                                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
                                            <span class="font-semibold text-slate-900 dark:text-white">{{ $slot['name'] }}</span>
                                            <span class="font-mono text-slate-600 dark:text-amber-100/80">{{ $fmtTime($slot['start']) }} – {{ $fmtTime($slot['end']) }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $qualityBadge($slot['quality'] ?? 'neutral') }}">{{ ucfirst($slot['quality'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- SCREENSHOT 7: EDUCATIONAL ARTICLE --}}
        <article class="pc-card p-6 sm:p-7 space-y-4 sp-seo-guide">
            @if(!empty($translation->body_html))
                {!! $translation->body_html !!}
            @elseif($activeElement === 'rahu-kaal')
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">How to Calculate Rahu Kal Today in My Location?</h2>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    Rahu Kaal is calculated locally from your city’s sunrise and sunset. Because daylight length shifts by latitude and season, the exact start and end times change slightly every day.
                </p>
                <ol class="list-decimal pl-5 space-y-1.5 text-sm text-slate-700 dark:text-amber-100/85">
                    <li><strong>Find local sunrise and sunset</strong> for your city and date.</li>
                    <li><strong>Calculate total daylight duration</strong> (Sunset minus Sunrise).</li>
                    <li><strong>Divide daylight into 8 equal parts</strong> (each part is ~90 minutes on an equinox).</li>
                    <li><strong>Pick the weekday’s assigned part</strong> from the Sunday–Saturday table below.</li>
                </ol>
                <h3 class="text-base font-bold text-slate-900 dark:text-white pt-1">Rahu Kaal Part by Weekday</h3>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-sm text-slate-700 dark:text-amber-100/85">
                    <li><strong>Sunday:</strong> 8th part (4:30 PM – 6:00 PM)</li>
                    <li><strong>Monday:</strong> 2nd part (7:30 AM – 9:00 AM)</li>
                    <li><strong>Tuesday:</strong> 7th part (3:00 PM – 4:30 PM)</li>
                    <li><strong>Wednesday:</strong> 5th part (12:00 PM – 1:30 PM)</li>
                    <li><strong>Thursday:</strong> 6th part (1:30 PM – 3:00 PM)</li>
                    <li><strong>Friday:</strong> 4th part (10:30 AM – 12:00 PM)</li>
                    <li><strong>Saturday:</strong> 3rd part (9:00 AM – 10:30 AM)</li>
                </ul>
                <div class="rounded-xl bg-amber-50/70 dark:bg-white/5 border border-amber-200/70 dark:border-white/10 p-4 text-xs sm:text-sm text-slate-700 dark:text-amber-100/85">
                    <strong>Worked Example (Saturday):</strong> Suppose Sunrise is 6:00 AM and Sunset is 6:00 PM (12 hours = 720 min). Divide by 8 → <strong>90 minutes per part</strong>. For Saturday, Rahu Kaal is the <strong>3rd part</strong>: 6:00 AM + 2 × 90 min = <strong>9:00 AM to 10:30 AM</strong>.
                </div>
            @elseif($activeElement === 'choghadiya')
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">How to Calculate Choghadiya?</h2>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    Choghadiya divides both daytime (sunrise to sunset) and nighttime (sunset to next sunrise) into <strong>8 equal time slots</strong>, each roughly 90 minutes (4 Ghati) long.
                </p>
                <ol class="list-decimal pl-5 space-y-1.5 text-sm text-slate-700 dark:text-amber-100/85">
                    <li>Note the exact local <strong>sunrise</strong> and <strong>sunset</strong> times.</li>
                    <li>Subtract sunrise from sunset to get total <strong>daylight duration</strong>.</li>
                    <li>Divide the daylight duration by <strong>8</strong> to find the length of one Day Choghadiya.</li>
                    <li>Start from the <strong>weekday’s opening Choghadiya</strong> at sunrise and cycle in standard order.</li>
                    <li>Repeat the same process from sunset to next sunrise for the 8 <strong>Night Choghadiya</strong> slots.</li>
                </ol>
                <div class="rounded-xl bg-amber-50/70 dark:bg-white/5 border border-amber-200/70 dark:border-white/10 p-4 text-xs sm:text-sm text-slate-700 dark:text-amber-100/85">
                    <strong>Monday Worked Example:</strong> With Sunrise at 6:00 AM and Sunset at 6:00 PM (12 hrs ÷ 8 = 90 min/slot), Monday begins with <strong>Amrit</strong> (6:00–7:30 AM), followed by <strong>Kaal</strong> (7:30–9:00 AM), <strong>Shubh</strong> (9:00–10:30 AM), <strong>Rog</strong> (10:30 AM–12:00 PM), and so on.
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white pt-1">What Are Different Types of Choghadiya?</h3>
                <ul class="space-y-1.5 text-sm text-slate-700 dark:text-amber-100/85">
                    <li><strong>Amrit (Best · Moon):</strong> Most auspicious for vital work, ceremonies, and new ventures.</li>
                    <li><strong>Shubh (Good · Jupiter):</strong> Favourable for marriages, education, religious rites, and auspicious beginnings.</li>
                    <li><strong>Labh (Gain · Mercury):</strong> Ideal for business, trade, investments, and learning.</li>
                    <li><strong>Char (Neutral · Venus):</strong> Supportive for travel, relocation, and movement-related tasks.</li>
                    <li><strong>Udveg (Evil · Sun):</strong> Generally avoided for peaceful starts; routine or government work is okay.</li>
                    <li><strong>Kaal (Loss · Saturn):</strong> Avoid wealth-building ventures or major purchases.</li>
                    <li><strong>Rog (Bad · Mars):</strong> Unfavourable for health procedures or new agreements; avoid if possible.</li>
                </ul>
            @elseif($activeElement === 'tithi')
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">What Is Hindu Tithi Today and Why Is It Important?</h2>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    A <strong>Tithi</strong> is a lunar day in the traditional Vedic calendar. Astronomically, one Tithi completes each time the angular distance between the Moon and the Sun increases by <strong>12°</strong>. Because the Moon moves at varying speeds along its elliptical orbit, a Tithi can last between roughly 19 and 26 hours.
                </p>
                <h3 class="text-base font-bold text-slate-900 dark:text-white pt-1">Role in the Hindu Calendar</h3>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    Unlike the Gregorian calendar based strictly on solar dates, Hindu festivals, fasting days (<em>vrats</em>), and sacred observances follow the Tithi. For example, <strong>Ekadashi</strong> (11th Tithi), <strong>Purnima</strong> (full moon), and <strong>Amavasya</strong> (new moon) are determined directly by the Tithi prevailing at sunrise or the specified festival window.
                </p>
                <h3 class="text-base font-bold text-slate-900 dark:text-white pt-1">Determining Muhurat</h3>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    In electional astrology (<em>Muhurta</em>), Tithi is combined with Vaar, Nakshatra, Yoga, and Karana to pick auspicious windows for weddings, griha pravesh, business launches, and travel. Certain Tithis (like Dwitiya, Tritiya, Panchami, Saptami, Dashami, Ekadashi, and Trayodashi) are widely praised for constructive beginnings.
                </p>
                <h3 class="text-base font-bold text-slate-900 dark:text-white pt-1">Shukla Paksha vs Krishna Paksha</h3>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    Every lunar month has <strong>30 Tithis</strong> split into two 15-day fortnights. <strong>Shukla Paksha</strong> (waxing, bright half) runs from Pratipada after Amavasya to Purnima and symbolises growth and vitality. <strong>Krishna Paksha</strong> (waning, dark half) runs from Pratipada after Purnima to Amavasya and supports introspection, completion, and ancestral remembrance.
                </p>
            @elseif($activeElement === 'vaar')
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Today Vaar in Hindu Calendar</h2>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    <strong>Vaar</strong> refers to the Vedic weekday running from one local sunrise to the next. Unlike midnight-to-midnight civil days, early morning hours before sunrise still belong to the previous Vaar in traditional Panchang calculations.
                </p>
                <h3 class="text-base font-bold text-slate-900 dark:text-white pt-1">What Is Vaar in Panchang?</h3>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    Vaar is one of the five limbs (<em>Panchanga</em>) alongside Tithi, Nakshatra, Yoga, and Karana. Each weekday carries the energy of its ruling planet (<em>Navagraha</em>) and sets the first planetary hour (<strong>Hora</strong>) and opening <strong>Choghadiya</strong> at sunrise.
                </p>
                <h3 class="text-base font-bold text-slate-900 dark:text-white pt-1">A Complete Guide to All 7 Vaars of the Week</h3>
                <ul class="space-y-1.5 text-sm text-slate-700 dark:text-amber-100/85">
                    <li><strong>Somwar (Monday · Moon):</strong> Dedicated to Lord Shiva; favourable for peace, family, travel, and creative work.</li>
                    <li><strong>Mangalwar (Tuesday · Mars):</strong> Dedicated to Lord Hanuman; ideal for courage, discipline, and resolving pending tasks.</li>
                    <li><strong>Budhwar (Wednesday · Mercury):</strong> Dedicated to Lord Ganesha; supports business, accounts, learning, and communication.</li>
                    <li><strong>Guruwar (Thursday · Jupiter):</strong> Dedicated to Lord Vishnu / Brihaspati; highly auspicious for education, wisdom, and finance.</li>
                    <li><strong>Shukrawar (Friday · Venus):</strong> Dedicated to Goddess Lakshmi; suited for arts, relationships, comfort, and celebrations.</li>
                    <li><strong>Shanivar (Saturday · Saturn):</strong> Dedicated to Lord Shani; good for patience, charity, service, and clearing overdue work.</li>
                    <li><strong>Raviwar (Sunday · Sun):</strong> Dedicated to Surya Dev; great for leadership, vitality, honour, and spiritual clarity.</li>
                </ul>
            @else
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Understanding Today's Panchang</h2>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    <em>Panchang</em> means "five limbs" in Sanskrit: <strong>Tithi</strong> (lunar day), <strong>Vaar</strong> (weekday), <strong>Nakshatra</strong> (lunar mansion), <strong>Yoga</strong> (Sun–Moon combination), and <strong>Karana</strong> (half of a Tithi). Every Vedic day begins at local sunrise, so timings vary smoothly across cities.
                </p>
                <p class="text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">
                    Prioritize <strong>Abhijit Muhurat</strong> and auspicious <strong>Do Ghati</strong> or <strong>Choghadiya</strong> windows for important tasks, and avoid starting major new ventures during <strong>Rahu Kaal</strong> or <strong>Yamaganda</strong>.
                </p>
            @endif
        </article>

        {{-- SCREENSHOT 7: FAQ ACCORDION --}}
        @if($hasDbFaqs)
            <x-seo-page-faqs :page-key="$faqSlug" :title="$heading . ' FAQs'" />
        @else
            <section class="pc-card p-6 sm:p-7 space-y-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Frequently Asked Questions</h2>
                <div class="divide-y divide-stone-100 dark:divide-white/10">
                    @foreach($resolvedFaqs as $idx => $faq)
                        <div x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }} }" class="py-3 first:pt-0 last:pb-0">
                            <button type="button" @click="open = !open" :aria-expanded="open" class="w-full flex items-center justify-between gap-4 text-left py-1 cursor-pointer">
                                <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $faq['q'] }}</span>
                                <span class="w-6 h-6 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-amber-200 dark:border-surya-gold/40 text-surya-red dark:text-surya-gold flex items-center justify-center shrink-0 text-xs transition" :class="open ? 'rotate-45' : ''">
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

    {{-- RIGHT SIDEBAR (4 cols — stays in place on desktop) --}}
    <aside class="lg:col-span-4 space-y-5 pc-right-pane">
        {{-- Panchang Elements Nav --}}
        <div class="pc-card p-5">
            <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-amber-200/60 mb-3">Panchang Elements</h3>
            <ul class="space-y-1 text-sm">
                @foreach([
                    ['/panchang/today-panchang', 'Today Panchang', null, 'today'],
                    ['/panchang/rahu-kaal', 'Rahu Kaal', 'rahu-kaal', 'element'],
                    ['/panchang/choghadiya', 'Choghadiya', 'choghadiya', 'element'],
                    ['/panchang/tithi', 'Tithi', 'tithi', 'element'],
                    ['/panchang/vaar', 'Vaar', 'vaar', 'element'],
                    ['/panchang/hora', 'Hora', 'hora', 'element'],
                    ['/panchang/karana', 'Karana', 'karana', 'element'],
                    ['/panchang/tomorrow-panchang', 'Tomorrow Panchang', null, 'tomorrow'],
                    ['/shubh-muhurat', 'Shubh Muhurat', null, 'link'],
                    ['/numerology-introduction', 'Numerology Introduction', null, 'link'],
                ] as [$pUrl, $pLbl, $pEl, $pMode])
                    @php
                        $isActiveLink = ($pMode === 'element' && $activeElement === $pEl)
                            || ($pMode === 'today' && $activeMode === 'today' && $activeElement === null)
                            || ($pMode === 'tomorrow' && $activeMode === 'tomorrow' && $activeElement === null);
                    @endphp
                    <li>
                        <a href="{{ $pUrl }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl transition {{ $isActiveLink ? 'bg-amber-50 dark:bg-surya-gold/15 border border-amber-300/70 dark:border-surya-gold/40 text-surya-red dark:text-surya-gold font-semibold' : 'text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                            <span>{{ $pLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] {{ $isActiveLink ? 'text-surya-red dark:text-surya-gold' : 'text-slate-300' }}"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Popular Links --}}
        <div class="pc-card p-5">
            <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-amber-200/60 mb-3">Popular</h3>
            <ul class="space-y-1 text-sm">
                @foreach([
                    ['/horoscope/daily-horoscope', 'Today Horoscope', 'fa-sun'],
                    ['/panchang/today-panchang', 'Panchang', 'fa-calendar-days'],
                    ['/kundli', 'Free Kundli', 'fa-compass'],
                    ['/kundli-matching', 'Kundli Matching', 'fa-heart'],
                    ['/shubh-muhurat', 'Shubh Muhurat', 'fa-clock'],
                    ['/chat-with-astrologer', 'Chat with Astrologer', 'fa-comments'],
                ] as [$lUrl, $lLbl, $lIcon])
                    <li>
                        <a href="{{ $lUrl }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <i class="fa-solid {{ $lIcon }} text-xs text-surya-red/80 dark:text-surya-gold w-4 text-center"></i>
                            <span>{{ $lLbl }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Talk to Panchang Experts --}}
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
            <div class="pc-card p-5">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Talk to Panchang experts</h3>
                <div class="space-y-2.5">
                    @foreach($sidebarAstrologers as $exp)
                        @php
                            $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                            $expPhoto = $exp->profile_photo_url ?? null;
                            $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 5), 1);
                            $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                        @endphp
                        <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-stone-50/70 dark:bg-white/5 border border-stone-100 dark:border-white/10">
                            @if($expPhoto)
                                <img src="{{ $expPhoto }}" alt="{{ $expName }}" class="w-11 h-11 rounded-full object-cover border-2 border-emerald-500/80 shrink-0" loading="lazy">
                            @else
                                <div class="w-11 h-11 rounded-full bg-surya-red text-surya-gold flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ strtoupper(substr($expName, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $expName }}</div>
                                <div class="text-[11px] text-amber-600 dark:text-amber-300 font-semibold flex items-center gap-1 mt-0.5">
                                    <i class="fa-solid fa-star text-[9px]"></i>{{ $expRating }}
                                    @if($expRate)<span class="text-slate-400">·</span><span class="tabular-nums">₹{{ (int) $expRate }}/min</span>@endif
                                </div>
                            </div>
                            <a href="/chat-with-astrologer" class="px-3.5 py-1.5 rounded-full bg-white dark:bg-white/10 border border-emerald-500 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold hover:bg-emerald-50 transition shrink-0">Chat</a>
                        </div>
                    @endforeach
                </div>
                <a href="/astrologers" class="mt-3 w-full inline-flex items-center justify-center px-4 py-2 rounded-full border border-stone-200 dark:border-surya-gold/40 text-xs font-semibold text-slate-700 dark:text-amber-100 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                    View all astrologers
                </a>
            </div>
        @endif
    </aside>
</div>

<script>
(function () {
    'use strict';

    const STATE = @json($initialBootstrapJson);
    const STORAGE_KEY = 'sp_panchang_location_v1';
    const HOUSE_COORDS = {
        1: [[160,118],[160,82]], 2: [[96,56],[80,32]], 3: [[54,98],[34,82]],
        4: [[118,160],[76,160]], 5: [[54,222],[34,240]], 6: [[96,266],[80,290]],
        7: [[160,206],[160,242]], 8: [[224,266],[240,290]], 9: [[266,222],[286,240]],
        10: [[202,160],[244,160]], 11: [[266,98],[286,82]], 12: [[224,56],[240,32]]
    };

    let vcMode = 60;
    let dgTab = 'day';
    let searchTimer = null;
    let searchAbort = null;
    let vcInterval = null;

    const $ = (id) => document.getElementById(id);

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function parseMin(str) {
        const s = String(str || '').trim();
        const m = s.match(/(\d{1,2}):(\d{2})(?:\s*(AM|PM))?/i);
        if (!m) return null;
        let h = parseInt(m[1], 10);
        const min = parseInt(m[2], 10);
        if (m[3]) {
            const ap = m[3].toUpperCase();
            if (ap === 'PM' && h < 12) h += 12;
            if (ap === 'AM' && h === 12) h = 0;
        }
        return h * 60 + min;
    }

    function fmt12(raw) {
        const s = String(raw || '').trim();
        if (!s || s === '—' || /No Moon/i.test(s)) return s || '—';
        const m = s.match(/(\d{1,2}):(\d{2})(?::\d{2})?(?:\s*(AM|PM))?/i);
        if (!m) return s;
        let h = parseInt(m[1], 10);
        const min = parseInt(m[2], 10);
        if (m[3]) {
            const ap = m[3].toUpperCase();
            if (ap === 'PM' && h < 12) h += 12;
            if (ap === 'AM' && h === 12) h = 0;
        }
        const ap = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return String(h).padStart(2, '0') + ':' + String(min).padStart(2, '0') + ' ' + ap;
    }

    function fmtRange(v) {
        if (v && typeof v === 'object' && v.start && v.end) return fmt12(v.start) + ' → ' + fmt12(v.end);
        if (typeof v === 'string' && v.trim()) return v;
        return '—';
    }

    function fmtShortDate(iso) {
        const dt = new Date(iso + 'T12:00:00');
        return dt.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
    }

    function fmtLongDate(iso) {
        const dt = new Date(iso + 'T12:00:00');
        return dt.toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    }

    function addDays(iso, delta) {
        const dt = new Date(iso + 'T12:00:00');
        dt.setDate(dt.getDate() + delta);
        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function getCurrentTzSeconds(tz) {
        try {
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: tz || 'Asia/Kolkata',
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }).formatToParts(new Date());
            const get = (t) => parseInt((parts.find(p => p.type === t) || {}).value || '0', 10);
            const h = get('hour') % 24;
            return h * 3600 + get('minute') * 60 + get('second');
        } catch (e) {
            const now = new Date();
            return now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
        }
    }

    function qualityClass(q) {
        if (q === 'auspicious') return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        if (q === 'neutral') return 'bg-amber-50 text-amber-700 border-amber-200';
        return 'bg-rose-50 text-rose-700 border-rose-200';
    }

    function stripUrlParams() {
        try {
            if (window.location.search) {
                window.history.replaceState({}, document.title, STATE.basePath || window.location.pathname);
            }
        } catch (e) {}
    }

    function saveLocation(loc) {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(loc)); } catch (e) {}
    }

    function loadSavedLocation() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            if (parsed && parsed.city && Number.isFinite(Number(parsed.lat)) && Number.isFinite(Number(parsed.lng))) {
                return parsed;
            }
        } catch (e) {}
        return null;
    }

    function updateVedicClock() {
        const el = $('vc-time');
        if (!el) return;
        const d = STATE.data || {};
        const srMin = parseMin(d.sunrise) ?? 360;
        const ssMin = parseMin(d.sunset) ?? 1080;
        const srSec = srMin * 60;
        const ssSec = ssMin * 60;
        const nowSec = getCurrentTzSeconds(STATE.location.timezone);

        let elapsed = nowSec - srSec;
        if (elapsed < 0) elapsed += 86400;
        const dayLen = Math.max(3600, ssSec - srSec);
        const nightLen = Math.max(3600, 86400 - dayLen);
        const isDay = elapsed < dayLen;

        // 60 Ghati (1440s each) or 30 Ghati (scaled day/night half)
        const totalGhati = (elapsed / 86400) * 60;
        const dispVal = vcMode === 60 ? totalGhati : (isDay ? (elapsed / dayLen) * 30 : ((elapsed - dayLen) / nightLen) * 30);
        const g = Math.floor(dispVal);
        const pFloat = (dispVal - g) * 60;
        const p = Math.floor(pFloat);
        const v = Math.floor((pFloat - p) * 60);

        el.textContent = `${String(g).padStart(2,'0')}:${String(p).padStart(2,'0')}:${String(v).padStart(2,'0')}`;

        // Ruler ticks
        const ruler = $('vc-ruler');
        if (ruler) {
            ruler.innerHTML = vcMode === 60
                ? '<span>0</span><span>10</span><span>20</span><span>30</span><span>40</span><span>50</span><span>60</span>'
                : '<span>0</span><span>5</span><span>10</span><span>15</span><span>20</span><span>25</span><span>30</span>';
        }

        // Bar markers
        const pct = (secFromSr) => Math.max(0, Math.min(100, (secFromSr / 86400) * 100));
        const divider = $('vc-sunset-divider');
        if (divider) divider.style.left = pct(dayLen) + '%';

        const rahu = d.rahu_kaal;
        const rahuM = $('vc-rahu-marker');
        if (rahu && rahuM) {
            const rsRaw = (parseMin(rahu.start) ?? srMin) * 60 - srSec;
            const reRaw = (parseMin(rahu.end) ?? srMin) * 60 - srSec;
            const rs = rsRaw < 0 ? rsRaw + 86400 : rsRaw;
            const re = reRaw < 0 ? reRaw + 86400 : reRaw;
            const dur = re >= rs ? (re - rs) : (re - rs + 86400);
            rahuM.style.left = pct(rs) + '%';
            rahuM.style.width = Math.max(1.5, pct(dur)) + '%';
        }

        const abh = d.abhijit_muhurat;
        const abhM = $('vc-abhijit-marker');
        if (abh && abhM) {
            const asRaw = (parseMin(abh.start) ?? srMin) * 60 - srSec;
            const aeRaw = (parseMin(abh.end) ?? srMin) * 60 - srSec;
            const as = asRaw < 0 ? asRaw + 86400 : asRaw;
            const ae = aeRaw < 0 ? aeRaw + 86400 : aeRaw;
            const dur = ae >= as ? (ae - as) : (ae - as + 86400);
            abhM.style.left = pct(as) + '%';
            abhM.style.width = Math.max(1.5, pct(dur)) + '%';
        }

        const needle = $('vc-needle');
        const needleIcon = $('vc-needle-icon');
        if (needle) needle.style.left = pct(elapsed) + '%';
        if (needleIcon) {
            needleIcon.innerHTML = isDay ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
            needleIcon.className = isDay
                ? 'absolute -top-2 left-1/2 -translate-x-1/2 w-6 h-6 rounded-full bg-amber-400 border-2 border-white shadow-md flex items-center justify-center text-amber-950 text-[10px]'
                : 'absolute -top-2 left-1/2 -translate-x-1/2 w-6 h-6 rounded-full bg-indigo-500 border-2 border-white shadow-md flex items-center justify-center text-white text-[10px]';
        }

        const status = $('vc-status');
        if (status) {
            const remSec = isDay ? (dayLen - elapsed) : (86400 - elapsed);
            const remGhati = (remSec / 86400) * 60;
            const rg = Math.floor(remGhati);
            const rp = Math.floor((remGhati - rg) * 60);
            status.textContent = isDay
                ? `Day · ${rg} ghati ${rp} pala to sunset (${fmt12(d.sunset)})`
                : `Night · ${rg} ghati ${rp} pala to sunrise (${fmt12(d.next_sunrise || d.sunrise)})`;
        }
    }

    function renderDoGhati() {
        const list = $('pc-doghati-list');
        if (!list) return;
        const rows = ((STATE.data.do_ghati_muhurta || {})[dgTab]) || [];
        const nowMin = Math.floor(getCurrentTzSeconds(STATE.location.timezone) / 60);
        list.innerHTML = rows.map(m => {
            const sm = parseMin(m.start), em = parseMin(m.end);
            const isNow = sm !== null && em !== null && (em < sm ? (nowMin >= sm || nowMin < em) : (nowMin >= sm && nowMin < em));
            return `<div class="px-4 py-2.5 flex items-center justify-between gap-3 text-xs sm:text-sm ${isNow ? 'bg-amber-50 dark:bg-surya-gold/15' : 'bg-white dark:bg-transparent'}">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="text-[11px] font-mono text-slate-400 w-5">${esc(m.index)}</span>
                    <span class="w-2 h-2 rounded-full shrink-0 ${m.favourable ? 'bg-emerald-500' : 'bg-rose-500'}"></span>
                    <span class="font-semibold text-slate-900 dark:text-white truncate">${esc(m.name)}</span>
                    <span class="text-[11px] text-slate-400 hidden sm:inline">${esc(m.period)}</span>
                    ${isNow ? '<span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-surya-red text-white">Now</span>' : ''}
                </div>
                <span class="font-mono text-xs text-slate-600 dark:text-amber-100/80 whitespace-nowrap">${esc(fmt12(m.start))} – ${esc(fmt12(m.end))}</span>
            </div>`;
        }).join('');
    }

    function renderAll() {
        const d = STATE.data || {};
        const set = (id, html, isText = true) => {
            const el = $(id);
            if (!el) return;
            if (isText) el.textContent = html;
            else el.innerHTML = html;
        };

        set('pc-meta-location', STATE.location.label || STATE.location.city);
        set('pc-meta-date', fmtLongDate(STATE.date));
        set('pc-date-display', fmtShortDate(STATE.date));
        if ($('pc-date-input')) $('pc-date-input').value = STATE.date;
        if ($('pc-city-input') && document.activeElement !== $('pc-city-input')) {
            $('pc-city-input').value = STATE.location.label || STATE.location.city;
        }

        const pakshaShort = /krishna/i.test(d.paksha || (d.tithi && d.tithi.paksha) || '') ? 'Krishna' : 'Shukla';
        const tName = (d.tithi && d.tithi.name) || '—';
        const tBaseName = String(tName).trim().replace(/^(krishna|shukla)(\s+paksha)?\s+/i, '').trim();
        const tDisplay = (tBaseName !== '' && tBaseName !== '—')
            ? `${pakshaShort} ${tBaseName}`
            : tName;
        const nName = (d.nakshatra && d.nakshatra.name) || '—';
        const yName = (d.yoga && d.yoga.name) || '—';
        const kName = (d.karana && d.karana.name) || '—';

        set('vc-sunrise', fmt12(d.sunrise));
        set('vc-next-sunrise', fmt12(d.next_sunrise || d.sunrise));
        set('rs-sunrise', fmt12(d.sunrise));
        set('rs-sunset', fmt12(d.sunset));
        set('rs-moonrise', fmt12(d.moonrise));
        set('rs-moonset', fmt12(d.moonset));

        set('pd-tithi', `${esc(tDisplay)}${d.tithi && d.tithi.ends_at ? `<span class="block text-[11px] font-normal text-slate-400">till ${esc(fmt12(d.tithi.ends_at))}</span>` : ''}`, false);
        set('pd-nakshatra', `${esc(nName)}${d.nakshatra && d.nakshatra.ends_at ? `<span class="block text-[11px] font-normal text-slate-400">till ${esc(fmt12(d.nakshatra.ends_at))}</span>` : ''}`, false);
        set('pd-yoga', `${esc(yName)}${d.yoga && d.yoga.ends_at ? `<span class="block text-[11px] font-normal text-slate-400">till ${esc(fmt12(d.yoga.ends_at))}</span>` : ''}`, false);
        set('pd-karana', `${esc(kName)}${d.karana && d.karana.ends_at ? `<span class="block text-[11px] font-normal text-slate-400">till ${esc(fmt12(d.karana.ends_at))}</span>` : ''}`, false);
        set('pd-paksha', pakshaShort === 'Krishna' ? 'Krishna · waning Moon' : 'Shukla · waxing Moon');
        set('pd-weekday', d.weekday || '—');
        set('pd-shaka', `${d.shaka_samvat || '—'} · ${d.samvatsara || ''}`);
        set('pd-vikram', `${d.vikram_samvat || '—'} · ${d.samvatsara || ''}`);
        set('pd-ritu', d.ritu || '—');
        set('pd-maasa-amanta', d.maasa_amanta || '—');
        set('pd-maasa-purnimanta', d.maasa_purnimanta || '—');

        set('tm-abhijit', fmtRange(d.abhijit_muhurat));
        set('tm-brahma', fmtRange(d.brahma_muhurat));
        set('tm-rahu', fmtRange(d.rahu_kaal));
        set('tm-yamaganda', fmtRange(d.yamaganda_kaal));
        set('tm-gulika', fmtRange(d.gulika_kaal));
        set('tm-kulika', fmtRange(d.kulika_kaal || d.gulika_kaal));
        set('tm-yamaghanta', fmtRange(d.yamaghanta || d.yamaganda_kaal));
        set('tm-kaalvela', fmtRange(d.kaalvela_ardhayaam));
        set('tm-kantaka', fmtRange(d.kantaka_mrityu));

        // Running right now
        const rawTNum = Number((d.tithi && d.tithi.number) || 1);
        const tPakshaNum = rawTNum >= 1 ? (((Math.floor(rawTNum) - 1) % 15) + 1) : 1;
        set('rn-tithi-name', tDisplay);
        set('rn-tithi-meta', `${tPakshaNum} of 15 in this paksha`);
        if ($('rn-tithi-bar')) $('rn-tithi-bar').style.width = Math.min(100, Math.max(5, Math.round((tPakshaNum / 15) * 100))) + '%';

        const nowMin = Math.floor(getCurrentTzSeconds(STATE.location.timezone) / 60);
        const findNow = (arr) => (arr || []).find(s => {
            const sm = parseMin(s.start), em = parseMin(s.end);
            return sm !== null && em !== null && (em < sm ? (nowMin >= sm || nowMin < em) : (nowMin >= sm && nowMin < em));
        });
        const slotProgress = (slot) => {
            if (!slot) return { pct: 0, leftText: '' };
            const sm = parseMin(slot.start), em = parseMin(slot.end);
            if (sm === null || em === null) return { pct: 0, leftText: '' };
            const total = em >= sm ? (em - sm) : (em - sm + 1440);
            if (total <= 0) return { pct: 0, leftText: '' };
            const cur = em < sm && nowMin < sm ? (nowMin + 1440) : nowMin;
            const elapsed = Math.max(0, Math.min(total, cur - sm));
            const left = Math.max(0, total - elapsed);
            return {
                pct: Math.min(100, Math.max(4, Math.round((elapsed / total) * 100))),
                leftText: left > 0 ? `${left} min left` : 'ending soon'
            };
        };

        const allChog = [...((d.choghadiya && d.choghadiya.day) || []), ...((d.choghadiya && d.choghadiya.night) || [])];
        const actChog = findNow(allChog) || allChog[0];
        if (actChog) {
            const cp = slotProgress(actChog);
            set('rn-chog-name', actChog.name);
            set('rn-chog-meta', findNow(allChog) ? cp.leftText : (actChog.nature || actChog.quality || ''));
            if ($('rn-chog-bar')) $('rn-chog-bar').style.width = (findNow(allChog) ? cp.pct : 0) + '%';
        }
        const allHora = [...((d.hora && d.hora.day) || []), ...((d.hora && d.hora.night) || [])];
        const actHora = findNow(allHora) || allHora[0];
        if (actHora) {
            const hp = slotProgress(actHora);
            set('rn-hora-name', actHora.planet + ' Hora');
            set('rn-hora-meta', findNow(allHora) ? hp.leftText : ('till ' + fmt12(actHora.end)));
            if ($('rn-hora-bar')) $('rn-hora-bar').style.width = (findNow(allHora) ? hp.pct : 0) + '%';
        }

        // Planetary Positions & Lagna SVG
        const pBody = $('pc-planets-body');
        if (pBody && Array.isArray(d.planetary_positions)) {
            pBody.innerHTML = d.planetary_positions.map(p =>
                `<tr class="hover:bg-amber-50/40 dark:hover:bg-white/5">
                    <td class="px-3 py-2.5 font-semibold text-slate-900 dark:text-white whitespace-nowrap">${esc(p.name)}</td>
                    <td class="px-2.5 py-2.5 text-slate-700 dark:text-amber-100/85 whitespace-nowrap">${esc(p.rashi)}</td>
                    <td class="px-2.5 py-2.5 font-mono text-xs text-slate-600 dark:text-amber-100/75 whitespace-nowrap">${esc(p.longitude_dms)}</td>
                    <td class="px-2.5 py-2.5 text-slate-700 dark:text-amber-100/85 whitespace-nowrap">${esc(p.nakshatra)}</td>
                    <td class="px-2.5 py-2.5 text-center text-slate-600 dark:text-amber-100/75">${esc(p.pada)}</td>
                </tr>`
            ).join('');
        }
        const svgLabels = $('pc-lagna-labels');
        if (svgLabels && Array.isArray(d.lagna_chart_houses)) {
            svgLabels.innerHTML = d.lagna_chart_houses.map(h => {
                const c = HOUSE_COORDS[h.house];
                if (!c) return '';
                const pts = (h.planets || []).join(' ');
                return `<text x="${c[0][0]}" y="${c[0][1]}" text-anchor="middle" font-size="11" font-weight="700" fill="#9f1239">${esc(h.rashi_num)}</text>`
                    + (pts ? `<text x="${c[1][0]}" y="${c[1][1]}" text-anchor="middle" font-size="11" font-weight="600" fill="#1e293b">${esc(pts)}</text>` : '');
            }).join('');
        }

        // Tarabalam, Chandrabalam, Day essentials
        set('pc-tarabalam', Array.isArray(d.tarabalam) && d.tarabalam.length ? d.tarabalam.join(', ') : '—');
        set('pc-chandrabalam', Array.isArray(d.chandrabalam) && d.chandrabalam.length ? d.chandrabalam.join(', ') : '—');
        set('de-moon-sign', (d.moon_sign && d.moon_sign.name) || '—');
        set('de-disha-shool', d.disha_shool || '—');
        set('de-ritu', d.ritu || '—');
        set('de-sun-sign', (d.sun_sign && d.sun_sign.name) || '—');

        // Element pages
        set('el-rahu', fmtRange(d.rahu_kaal));
        set('el-abhijit', fmtRange(d.abhijit_muhurat));
        set('el-yama', fmtRange(d.yamaganda_kaal));
        set('el-gulika', fmtRange(d.gulika_kaal));
        set('el-karana-name', kName);
        set('el-karana-end', (d.karana && d.karana.ends_at) ? 'Till ' + fmt12(d.karana.ends_at) : 'Active through solar day');
        set('el-karana-next', (d.karana && d.karana.next) || '—');
        set('el-karana-tithi', (tName.replace(/^(krishna|shukla)\s+/i, '').trim() || tName) + (pakshaShort ? ' (' + pakshaShort + ')' : ''));
        set('el-karana-nak', nName);
        set('el-karana-weekday', d.weekday || '—');
        set('el-karana-sr', fmt12(d.sunrise));
        set('el-karana-ss', fmt12(d.sunset));
        set('el-karana-mr', fmt12(d.moonrise));
        set('el-karana-ms', fmt12(d.moonset));
        set('el-vaar', d.weekday || '—');
        set('el-vaar-lord', d.vaar_lord || '—');
        set('el-vaar-deity', d.vaar_deity || '—');

        const renderSlots = (id, rows, nameKey) => {
            const box = $(id);
            if (!box || !Array.isArray(rows)) return;
            box.innerHTML = rows.map(s => `<div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
                <span class="font-semibold text-slate-900 dark:text-white">${esc(s[nameKey])}</span>
                <span class="font-mono text-slate-600 dark:text-amber-100/80">${esc(fmt12(s.start))} – ${esc(fmt12(s.end))}</span>
                ${s.quality ? `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${qualityClass(s.quality)}">${esc(s.nature || s.quality)}</span>` : ''}
            </div>`).join('');
        };
        renderSlots('el-hora-day', d.hora && d.hora.day, 'planet');
        renderSlots('el-hora-night', d.hora && d.hora.night, 'planet');
        renderSlots('el-gowri-day', d.gowri_panchangam && d.gowri_panchangam.day, 'name');
        renderSlots('el-gowri-night', d.gowri_panchangam && d.gowri_panchangam.night, 'name');

        // Subpage live renderers
        const CHOG_SHORT = { Amrit: 'Best', Shubh: 'Good', Labh: 'Gain', Char: 'Neutral', Rog: 'Bad', Kaal: 'Loss', Udveg: 'Evil' };
        const RAHU_PARTS = [8, 2, 7, 5, 6, 4, 3];
        const WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const WEEKDAY_HI = ['Ravivar', 'Somwar', 'Mangalwar', 'Budhwar', 'Guruwar', 'Shukrawar', 'Shanivar'];
        const TITHI_SHUKLA = ['Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami', 'Shashthi', 'Saptami', 'Ashtami', 'Navami', 'Dashami', 'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Purnima'];
        const TITHI_KRISHNA = ['Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami', 'Shashthi', 'Saptami', 'Ashtami', 'Navami', 'Dashami', 'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Amavasya'];
        const dtObj = new Date(STATE.date + 'T12:00:00');
        const wIdx = dtObj.getDay();
        const todayIso = (() => {
            try {
                return new Intl.DateTimeFormat('en-CA', { timeZone: STATE.location.timezone || 'Asia/Kolkata' }).format(new Date());
            } catch (e) {
                return '';
            }
        })();
        const isTodayDate = todayIso !== '' && STATE.date === todayIso;
        const fmtDurJs = (mins) => {
            const m = Math.max(0, Math.round(mins));
            const h = Math.floor(m / 60), r = m % 60;
            if (h > 0 && r > 0) return `${h}h ${r}m`;
            if (h > 0) return `${h}h`;
            return `${r}m`;
        };
        const fmtMin12Js = (m) => {
            const total = ((Math.round(m) % 1440) + 1440) % 1440;
            const h = Math.floor(total / 60), min = total % 60;
            const ap = h >= 12 ? 'PM' : 'AM';
            const h12 = h % 12 || 12;
            return `${String(h12).padStart(2, '0')}:${String(min).padStart(2, '0')} ${ap}`;
        };
        const moonSvgJs = (frac, size, suffix) => {
            const f = ((frac % 1) + 1) % 1;
            const r = 44, cx = 50, cy = 50;
            const rx = Math.max(0.01, Math.abs(Math.cos(2 * Math.PI * f)) * r);
            const waxing = f <= 0.5;
            const rs = waxing ? 1 : 0;
            const ts = waxing ? (f < 0.25 ? 0 : 1) : (f < 0.75 ? 0 : 1);
            const path = `M ${cx} ${cy - r} A ${r} ${r} 0 0 ${rs} ${cx} ${cy + r} A ${rx.toFixed(2)} ${r} 0 0 ${ts} ${cx} ${cy - r} Z`;
            return `<svg width="${size}" height="${size}" viewBox="0 0 100 100" role="img" aria-label="Moon phase" class="shrink-0"><defs><radialGradient id="mp-lit-${suffix}" cx="38%" cy="35%" r="68%"><stop offset="0%" stop-color="#fff8d6"/><stop offset="65%" stop-color="#f5e3a3"/><stop offset="100%" stop-color="#d9bd6e"/></radialGradient></defs><circle cx="50" cy="50" r="44" fill="#1e293b" stroke="#cbd5e1" stroke-width="2"/>${f > 0.008 && f < 0.992 ? `<path d="${path}" fill="url(#mp-lit-${suffix})"/>` : ''}</svg>`;
        };

        // 1. Rahu Kaal subpage
        if ($('rk-from')) {
            const srM = parseMin(d.sunrise) ?? 360;
            const ssM = parseMin(d.sunset) ?? 1080;
            const dayLenM = Math.max(60, ssM - srM);
            const partM = dayLenM / 8;
            const rkS = parseMin(d.rahu_kaal && d.rahu_kaal.start);
            const rkE = parseMin(d.rahu_kaal && d.rahu_kaal.end);
            const abS = parseMin(d.abhijit_muhurat && d.abhijit_muhurat.start);
            const abE = parseMin(d.abhijit_muhurat && d.abhijit_muhurat.end);
            const rkPart = RAHU_PARTS[wIdx] || 3;

            set('rk-from', fmt12(d.rahu_kaal && d.rahu_kaal.start));
            set('rk-to', fmt12(d.rahu_kaal && d.rahu_kaal.end));
            set('rk-duration', fmtDurJs(rkS !== null && rkE !== null ? rkE - rkS : partM));
            set('rk-day-part', `Part ${rkPart} of 8`);
            set('rk-weekday', d.weekday || WEEKDAYS[wIdx]);
            set('rk-bar-sr', fmt12(d.sunrise));
            set('rk-bar-ss', fmt12(d.sunset));
            set('rk-abh-from', fmt12(d.abhijit_muhurat && d.abhijit_muhurat.start));
            set('rk-abh-to', fmt12(d.abhijit_muhurat && d.abhijit_muhurat.end));
            set('rk-abh-dur', fmtDurJs(abS !== null && abE !== null ? abE - abS : 48));
            set('rk-other-yama', fmtRange(d.yamaganda_kaal));
            set('rk-other-gulika', fmtRange(d.gulika_kaal));
            set('rk-list-rahu', fmtRange(d.rahu_kaal));
            set('rk-list-yamaganda', fmtRange(d.yamaganda_kaal));
            set('rk-list-gulika', fmtRange(d.gulika_kaal));
            set('rk-list-kulika', fmtRange(d.kulika_kaal || d.gulika_kaal));
            set('rk-list-yamaghanta', fmtRange(d.yamaghanta || d.yamaganda_kaal));
            set('rk-list-kaalvela', fmtRange(d.kaalvela_ardhayaam));
            set('rk-list-kantaka', fmtRange(d.kantaka_mrityu));

            // Status pill & countdown
            let stText = 'UPCOMING', stBadge = '', dotCls = 'bg-amber-500', pillCls = 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-900/40 dark:text-amber-200 dark:border-amber-700/40', guidance = 'Plan major new beginnings outside this window, or use Abhijit Muhurat for important work.';
            if (rkS !== null && rkE !== null) {
                if (isTodayDate) {
                    if (nowMin >= rkS && nowMin < rkE) {
                        stText = 'ACTIVE NOW'; stBadge = 'Ends in ' + fmtDurJs(rkE - nowMin);
                        dotCls = 'bg-rose-500 animate-pulse';
                        pillCls = 'bg-rose-100 text-rose-800 border-rose-200 dark:bg-rose-900/40 dark:text-rose-200 dark:border-rose-700/40';
                        guidance = 'Routine work and prayers are fine; avoid starting new ventures, contracts, or important travel right now.';
                    } else if (nowMin >= rkE) {
                        stText = 'OVER FOR TODAY'; stBadge = 'Ended ' + fmtDurJs(nowMin - rkE) + ' ago';
                        dotCls = 'bg-slate-400';
                        pillCls = 'bg-stone-100 text-slate-700 border-stone-200 dark:bg-white/10 dark:text-slate-200 dark:border-white/15';
                        guidance = 'Rahu Kaal has passed for today — regular auspicious windows are open for new starts.';
                    } else {
                        stText = 'UPCOMING'; stBadge = 'Starts in ' + fmtDurJs(rkS - nowMin);
                        guidance = 'Complete or schedule important launches before this window begins, or after it concludes.';
                    }
                } else {
                    stText = (todayIso && STATE.date > todayIso) ? 'UPCOMING' : 'PAST DATE';
                    stBadge = dtObj.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
                    dotCls = 'bg-rose-400';
                    pillCls = 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-200 dark:border-rose-700/40';
                }
            }
            const pillEl = $('rk-status-pill'), dotEl = $('rk-status-dot'), badgeEl = $('rk-badge-text');
            if (pillEl) pillEl.className = `inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[10px] font-bold uppercase tracking-wider ${pillCls}`;
            if (dotEl) dotEl.className = `w-1.5 h-1.5 rounded-full ${dotCls}`;
            set('rk-status-text', stText);
            if (badgeEl) { badgeEl.textContent = stBadge; badgeEl.classList.toggle('hidden', !stBadge); }
            set('rk-guidance', guidance);

            // Timeline bar
            const rBar = $('rk-bar-rahu'), aBar = $('rk-bar-abhijit'), nBar = $('rk-bar-now');
            if (rBar) {
                if (rkS !== null && rkE !== null) {
                    const l = Math.max(0, Math.min(100, ((rkS - srM) / dayLenM) * 100));
                    const w = Math.max(2, Math.min(100 - l, ((rkE - rkS) / dayLenM) * 100));
                    rBar.style.left = l + '%'; rBar.style.width = w + '%';
                    rBar.classList.remove('hidden');
                } else {
                    rBar.classList.add('hidden');
                }
            }
            if (aBar) {
                if (abS !== null && abE !== null) {
                    const l = Math.max(0, Math.min(100, ((abS - srM) / dayLenM) * 100));
                    const w = Math.max(2, Math.min(100 - l, ((abE - abS) / dayLenM) * 100));
                    aBar.style.left = l + '%'; aBar.style.width = w + '%';
                    aBar.classList.remove('hidden');
                } else {
                    aBar.classList.add('hidden');
                }
            }
            if (nBar) {
                const show = isTodayDate && nowMin >= srM && nowMin <= ssM;
                nBar.classList.toggle('hidden', !show);
                if (show) nBar.style.left = Math.max(0, Math.min(100, ((nowMin - srM) / dayLenM) * 100)) + '%';
            }

            // 7-day weekday list
            const wkList = $('rk-week-list');
            if (wkList) {
                wkList.innerHTML = RAHU_PARTS.map((pNum, i) => {
                    const ws = srM + (pNum - 1) * partM;
                    const we = ws + partM;
                    const active = i === wIdx;
                    return `<div class="px-4 py-2.5 flex items-center justify-between gap-2 text-xs sm:text-[13px] ${active ? 'bg-rose-50/80 dark:bg-rose-950/35' : 'bg-white dark:bg-transparent'}">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="font-semibold ${active ? 'text-rose-800 dark:text-rose-200' : 'text-slate-800 dark:text-white'}">${WEEKDAYS[i]}</span>
                            ${active ? `<span class="px-1.5 py-0.5 rounded bg-rose-600 text-white text-[9px] font-bold uppercase">${isTodayDate ? 'TODAY' : 'ACTIVE'}</span>` : ''}
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-mono text-xs ${active ? 'font-bold text-rose-900 dark:text-rose-100' : 'text-slate-600 dark:text-amber-100/80'}">${fmtMin12Js(ws)} – ${fmtMin12Js(we)}</span>
                            <span class="hidden sm:inline text-[10px] text-slate-400 ml-1">· P${pNum}</span>
                        </div>
                    </div>`;
                }).join('');
            }
        }

        // 2. Choghadiya subpage
        if ($('chog-now-card')) {
            const dotCls = (q) => q === 'auspicious' ? 'bg-emerald-500' : (q === 'neutral' ? 'bg-amber-500' : 'bg-rose-500');
            const cardTint = (q) => q === 'auspicious'
                ? 'rounded-2xl border p-5 sm:p-6 shadow-sm bg-emerald-50/80 border-emerald-200 dark:bg-emerald-950/35 dark:border-emerald-700/40'
                : (q === 'neutral'
                    ? 'rounded-2xl border p-5 sm:p-6 shadow-sm bg-amber-50/80 border-amber-200 dark:bg-amber-950/35 dark:border-amber-700/40'
                    : 'rounded-2xl border p-5 sm:p-6 shadow-sm bg-rose-50/80 border-rose-200 dark:bg-rose-950/35 dark:border-rose-700/40');
            const lblTint = (q) => q === 'auspicious' ? 'text-emerald-700 dark:text-emerald-300' : (q === 'neutral' ? 'text-amber-700 dark:text-amber-300' : 'text-rose-700 dark:text-rose-300');
            const runningChog = (isTodayDate ? findNow(allChog) : null) || allChog[0];
            if (runningChog) {
                const q = runningChog.quality || 'neutral';
                $('chog-now-card').className = cardTint(q);
                if ($('chog-now-label')) {
                    $('chog-now-label').className = `text-[10px] font-bold uppercase tracking-[0.12em] ${lblTint(q)}`;
                    $('chog-now-label').textContent = isTodayDate ? 'Currently Running' : 'First Slot of Day';
                }
                set('chog-now-name', runningChog.name || '—');
                if ($('chog-now-short')) {
                    $('chog-now-short').className = `text-sm font-bold ${lblTint(q)}`;
                    $('chog-now-short').textContent = CHOG_SHORT[runningChog.name] || runningChog.nature || q;
                }
                set('chog-now-meta', `Ruled by ${runningChog.ruler || '—'} · ${fmt12(runningChog.start)} – ${fmt12(runningChog.end)}`);
            }
            const renderChogTable = (id, rows) => {
                const box = $(id);
                if (!box || !Array.isArray(rows)) return;
                box.innerHTML = rows.map(s => {
                    const sm = parseMin(s.start), em = parseMin(s.end);
                    const isNow = isTodayDate && sm !== null && em !== null && (em < sm ? (nowMin >= sm || nowMin < em) : (nowMin >= sm && nowMin < em));
                    const q = s.quality || 'neutral';
                    return `<div class="px-3.5 sm:px-4 py-2.5 flex items-center justify-between gap-2 min-w-0 ${isNow ? 'bg-emerald-50/80 dark:bg-emerald-950/30' : 'bg-white dark:bg-transparent'}">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 ${dotCls(q)}"></span>
                            <span class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white truncate">${esc(s.name)}</span>
                            <span class="text-[11px] font-medium text-slate-400 shrink-0">${esc(CHOG_SHORT[s.name] || s.nature || q)}</span>
                            ${isNow ? '<span class="px-1.5 py-0.5 rounded bg-emerald-600 text-white text-[9px] font-bold uppercase shrink-0">NOW</span>' : ''}
                        </div>
                        <span class="font-mono text-[11px] sm:text-xs text-slate-600 dark:text-amber-100/80 whitespace-nowrap tabular-nums shrink-0">${esc(fmt12(s.start))} – ${esc(fmt12(s.end))}</span>
                    </div>`;
                }).join('');
            };
            renderChogTable('el-chog-day', d.choghadiya && d.choghadiya.day);
            renderChogTable('el-chog-night', d.choghadiya && d.choghadiya.night);
        }

        // 3. Tithi subpage
        if ($('ti-title')) {
            const absIdx = (pakshaShort === 'Krishna' ? 15 : 0) + (tPakshaNum - 1);
            const nextIdx = (absIdx + 1) % 30;
            const nextName = nextIdx < 15 ? TITHI_SHUKLA[nextIdx] : TITHI_KRISHNA[nextIdx - 15];
            const phaseAngle = pakshaShort === 'Shukla' ? (tPakshaNum / 15) * Math.PI : Math.PI + (tPakshaNum / 15) * Math.PI;
            const litPct = Math.round(((1 - Math.cos(phaseAngle)) / 2) * 100);
            const frac = pakshaShort === 'Shukla' ? (tPakshaNum / 30) : (0.5 + (tPakshaNum / 30));
            const pct = Math.min(100, Math.max(5, Math.round((tPakshaNum / 15) * 100)));

            set('ti-title', tDisplay);
            set('ti-samvat', `Vikram Samvat ${d.vikram_samvat || '2083'} · ${d.samvatsara || ''}`);
            set('ti-sub', `lunar day ${tPakshaNum} of 15 · After it ends, ${nextName}`);
            const tiEnd = $('ti-end');
            if (tiEnd) {
                if (d.tithi && d.tithi.ends_at) {
                    tiEnd.textContent = `Ends at ${fmt12(d.tithi.ends_at)}`;
                    tiEnd.classList.remove('hidden');
                } else {
                    tiEnd.classList.add('hidden');
                }
            }
            if ($('ti-bar')) $('ti-bar').style.width = pct + '%';
            set('ti-bar-label', `${tPakshaNum} of 15 in this paksha`);
            set('ti-bar-end', pakshaShort === 'Krishna' ? 'Amavasya' : 'Purnima');
            set('pk-title', pakshaShort);
            set('pk-pill', `${pakshaShort === 'Krishna' ? 'Waning Moon' : 'Waxing Moon'} · ~${litPct}% lit`);
            set('pk-desc', pakshaShort === 'Krishna'
                ? 'The dark fortnight as the Moon wanes from Purnima toward Amavasya — suited for reflection, completion, and letting go.'
                : 'The bright fortnight as the Moon waxes from Amavasya toward Purnima — traditionally favoured for growth and auspicious starts.');
            if ($('pk-bar')) $('pk-bar').style.width = pct + '%';
            set('pk-bar-start', pakshaShort === 'Krishna' ? 'Purnima' : 'Amavasya');
            set('pk-bar-label', `Tithi ${tPakshaNum} of 15`);
            set('pk-bar-end', pakshaShort === 'Krishna' ? 'Amavasya' : 'Purnima');
            if ($('tithi-svg-sm')) $('tithi-svg-sm').innerHTML = moonSvgJs(frac, 56, 't1');
            if ($('tithi-svg-lg')) $('tithi-svg-lg').innerHTML = moonSvgJs(frac, 72, 't2');
            const mBody = $('ti-month-body');
            if (mBody) {
                mBody.innerHTML = TITHI_SHUKLA.map((sName, i) => {
                    const kNameRow = TITHI_KRISHNA[i];
                    const sc = pakshaShort === 'Shukla' && tPakshaNum === (i + 1);
                    const kc = pakshaShort === 'Krishna' && tPakshaNum === (i + 1);
                    return `<tr>
                        <td class="px-3 py-2.5 text-center font-mono text-xs text-slate-400">${i + 1}</td>
                        <td class="px-3.5 py-2.5 ${sc ? 'bg-amber-50/90 dark:bg-surya-gold/15 font-bold text-surya-red dark:text-surya-gold' : 'text-slate-700 dark:text-amber-100/85'}"><span>${esc(sName)}</span>${sc ? '<span class="ml-2 px-1.5 py-0.5 rounded bg-surya-red text-white text-[9px] font-bold uppercase align-middle">CURRENT</span>' : ''}</td>
                        <td class="px-3.5 py-2.5 ${kc ? 'bg-amber-50/90 dark:bg-surya-gold/15 font-bold text-surya-red dark:text-surya-gold' : 'text-slate-700 dark:text-amber-100/85'}"><span>${esc(kNameRow)}</span>${kc ? '<span class="ml-2 px-1.5 py-0.5 rounded bg-surya-red text-white text-[9px] font-bold uppercase align-middle">CURRENT</span>' : ''}</td>
                    </tr>`;
                }).join('');
            }
        }

        // 4. Vaar subpage
        if ($('vr-hero-title')) {
            set('vr-hero-badge', isTodayDate ? 'TODAY' : 'SELECTED DAY');
            set('vr-hero-date', fmtLongDate(STATE.date));
            set('vr-hero-title', `${WEEKDAYS[wIdx]} (${WEEKDAY_HI[wIdx]})`);
            set('vr-hero-sub', `${pakshaShort} · Vikram Samvat ${d.vikram_samvat || '2083'}`);
            set('vr-hero-tithi', `${esc(tDisplay)}${d.tithi && d.tithi.ends_at ? ` <span class="text-xs font-normal text-slate-500">till ${esc(fmt12(d.tithi.ends_at))}</span>` : ''}`, false);
            set('vr-hero-nak', `${esc(nName)}${d.nakshatra && d.nakshatra.ends_at ? ` <span class="text-xs font-normal text-slate-500">till ${esc(fmt12(d.nakshatra.ends_at))}</span>` : ''}`, false);
            window.dispatchEvent(new CustomEvent('pc-vaar-updated', { detail: { weekdayIdx: wIdx } }));
        }

        renderDoGhati();
        updateVedicClock();
    }

    async function fetchPanchang(cleanUrl = true) {
        const container = $('pc-dynamic-content');
        if (container) container.classList.add('pc-loading');
        try {
            const params = new URLSearchParams({
                lat: String(STATE.location.lat),
                lng: String(STATE.location.lng),
                timezone: STATE.location.timezone || 'Asia/Kolkata',
                city: STATE.location.city || '',
                state: STATE.location.state || '',
                date: STATE.date
            });
            const resp = await fetch('/api/v1/panchang?' + params.toString(), { headers: { 'Accept': 'application/json' } });
            if (!resp.ok) return;
            const json = await resp.json();
            if (json && json.success && json.data) {
                STATE.data = json.data;
                renderAll();
                if (cleanUrl) stripUrlParams();
            }
        } catch (e) {
            console.warn('Panchang fetch error:', e);
        } finally {
            if (container) container.classList.remove('pc-loading');
        }
    }

    function hideSuggestions() {
        const box = $('pc-city-suggestions');
        if (box) { box.classList.add('hidden'); box.innerHTML = ''; }
    }

    function selectLocation(loc) {
        STATE.location = {
            city: loc.city,
            state: loc.state || '',
            country: loc.country || 'India',
            label: loc.label || (loc.state ? `${loc.city}, ${loc.state}` : loc.city),
            lat: Number(loc.lat),
            lng: Number(loc.lng),
            timezone: loc.timezone || 'Asia/Kolkata'
        };
        saveLocation(STATE.location);
        if ($('pc-city-input')) $('pc-city-input').value = STATE.location.label;
        hideSuggestions();
        fetchPanchang(true);
    }

    // Debounced 400ms Google Maps autocomplete search with AbortController
    const cityInput = $('pc-city-input');
    const sugBox = $('pc-city-suggestions');
    if (cityInput && sugBox) {
        cityInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const q = cityInput.value.trim();
            if (q.length < 2) { hideSuggestions(); return; }
            searchTimer = setTimeout(async () => {
                if (searchAbort) searchAbort.abort();
                searchAbort = new AbortController();
                try {
                    const resp = await fetch('/api/v1/locations/search?q=' + encodeURIComponent(q), {
                        signal: searchAbort.signal,
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!resp.ok) return;
                    const json = await resp.json();
                    const list = (json && Array.isArray(json.data)) ? json.data : [];
                    if (!list.length) {
                        sugBox.innerHTML = '<li class="px-4 py-3 text-xs text-slate-400">No matching city found.</li>';
                        sugBox.classList.remove('hidden');
                        return;
                    }
                    sugBox.innerHTML = list.map((item, i) =>
                        `<li><button type="button" data-idx="${i}" class="w-full px-4 py-2.5 text-left text-sm flex items-center gap-2.5 text-slate-800 dark:text-amber-100 hover:bg-amber-50 dark:hover:bg-white/10 transition cursor-pointer">
                            <i class="fa-solid fa-location-dot text-surya-red dark:text-surya-gold text-xs"></i>
                            <span class="font-medium truncate">${esc(item.label)}</span>
                        </button></li>`
                    ).join('');
                    sugBox.querySelectorAll('button[data-idx]').forEach(btn => {
                        btn.addEventListener('click', () => selectLocation(list[Number(btn.dataset.idx)]));
                    });
                    sugBox.classList.remove('hidden');
                } catch (e) {
                    if (e.name !== 'AbortError') hideSuggestions();
                }
            }, 400);
        });

        document.addEventListener('click', (e) => {
            if (!cityInput.contains(e.target) && !sugBox.contains(e.target)) hideSuggestions();
        });
    }

    // GPS reverse geocode helper
    function detectUserLocation() {
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition(async (pos) => {
            try {
                const resp = await fetch(`/api/v1/locations/reverse?lat=${pos.coords.latitude}&lng=${pos.coords.longitude}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!resp.ok) return;
                const json = await resp.json();
                if (json && json.success && json.data && json.data.city) {
                    selectLocation(json.data);
                }
            } catch (e) {}
        }, () => {}, { timeout: 6000, maximumAge: 600000 });
    }

    if ($('pc-gps-btn')) $('pc-gps-btn').addEventListener('click', detectUserLocation);
    if ($('pc-prev-day')) $('pc-prev-day').addEventListener('click', () => { STATE.date = addDays(STATE.date, -1); fetchPanchang(true); });
    if ($('pc-next-day')) $('pc-next-day').addEventListener('click', () => { STATE.date = addDays(STATE.date, 1); fetchPanchang(true); });
    if ($('pc-date-input')) $('pc-date-input').addEventListener('change', (e) => { if (e.target.value) { STATE.date = e.target.value; fetchPanchang(true); } });
    if ($('pc-submit-btn')) $('pc-submit-btn').addEventListener('click', () => fetchPanchang(true));

    // Vedic clock mode toggle
    document.querySelectorAll('[data-vc-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            vcMode = Number(btn.dataset.vcMode) === 30 ? 30 : 60;
            document.querySelectorAll('[data-vc-mode]').forEach(b => {
                const act = Number(b.dataset.vcMode) === vcMode;
                b.classList.toggle('is-active', act);
                b.setAttribute('aria-selected', act ? 'true' : 'false');
            });
            updateVedicClock();
        });
    });

    // Do Ghati Day/Night toggle
    document.querySelectorAll('[data-dg-tab]').forEach(btn => {
        btn.addEventListener('click', () => {
            dgTab = btn.dataset.dgTab === 'night' ? 'night' : 'day';
            document.querySelectorAll('[data-dg-tab]').forEach(b => {
                const act = b.dataset.dgTab === dgTab;
                b.classList.toggle('is-active', act);
                b.setAttribute('aria-selected', act ? 'true' : 'false');
            });
            renderDoGhati();
        });
    });

    // Boot: always strip any URL query params so address bar stays strictly clean slug
    renderAll();
    vcInterval = setInterval(updateVedicClock, 1000);

    const hasUrlOverride = window.location.search.includes('city=') || window.location.search.includes('date=');
    if (hasUrlOverride) {
        stripUrlParams();
    } else {
        const saved = loadSavedLocation();
        if (saved && saved.city !== STATE.location.city) {
            STATE.location = saved;
            if ($('pc-city-input')) $('pc-city-input').value = saved.label || saved.city;
            fetchPanchang(true);
        } else if (!saved) {
            detectUserLocation();
        }
    }
})();
</script>
@endsection
