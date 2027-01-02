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
    $tithiDisplay = preg_match('/^(krishna|shukla)\b/i', trim($tithiName))
        ? trim($tithiName)
        : ($tithiName !== '—' ? "{$pakshaShort} {$tithiName}" : $tithiName);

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
    @media (min-width: 1024px) {
        .pc-sticky-aside {
            position: sticky;
            top: 96px;
            align-self: start;
            max-height: calc(100vh - 112px);
            overflow-y: auto;
            scrollbar-width: none;
        }
        .pc-sticky-aside::-webkit-scrollbar {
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
        </div>
        <div id="pc-status-pill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 dark:bg-surya-gold/10 border border-amber-200 dark:border-surya-gold/30 text-[11px] font-semibold text-amber-900 dark:text-amber-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            Lahiri Ayanamsha · Live
        </div>
    </div>
</header>

<div id="pc-root" class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    {{-- LEFT MAIN COLUMN (8 cols) --}}
    <div class="lg:col-span-8 min-w-0 space-y-6">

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

            @if($activeElement === null || $activeElement === 'tithi' || $activeElement === 'yoga')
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

            {{-- SPECIALIZED ELEMENT SECTIONS (Rahu Kaal / Choghadiya / Hora / Karana / Vaar / Gowri) --}}
            @if($activeElement === 'rahu-kaal')
                <section class="pc-card p-5 sm:p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Rahu Kaal, Gulika &amp; Yamaganda</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Avoid New Work</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-5 rounded-2xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/40">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Rahu Kaal</div>
                            <div id="el-rahu" class="text-2xl font-extrabold text-rose-900 dark:text-rose-100 tabular-nums mt-1">{{ $fmtRange($pd['rahu_kaal'] ?? null) }}</div>
                        </div>
                        <div class="p-5 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/40">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Abhijit Muhurat</div>
                            <div id="el-abhijit" class="text-2xl font-extrabold text-emerald-900 dark:text-emerald-100 tabular-nums mt-1">{{ $fmtRange($pd['abhijit_muhurat'] ?? null) }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Yamaganda Kaal</div>
                            <div id="el-yama" class="text-lg font-bold text-slate-900 dark:text-white tabular-nums mt-1">{{ $fmtRange($pd['yamaganda_kaal'] ?? null) }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Gulika Kaal</div>
                            <div id="el-gulika" class="text-lg font-bold text-slate-900 dark:text-white tabular-nums mt-1">{{ $fmtRange($pd['gulika_kaal'] ?? null) }}</div>
                        </div>
                    </div>
                </section>
            @elseif($activeElement === 'choghadiya')
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Day &amp; Night Choghadiya</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([['Day Choghadiya', $choghadiyaDay, 'el-chog-day'], ['Night Choghadiya', $choghadiyaNight, 'el-chog-night']] as [$ct, $cRows, $cid])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white text-xs font-bold">{{ $ct }}</div>
                                <div id="{{ $cid }}" class="divide-y divide-stone-100 dark:divide-white/5">
                                    @foreach($cRows as $slot)
                                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
                                            <span class="font-semibold text-slate-900 dark:text-white">{{ $slot['name'] }}</span>
                                            <span class="font-mono text-slate-600 dark:text-amber-100/80">{{ $fmtTime($slot['start']) }} – {{ $fmtTime($slot['end']) }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $qualityBadge($slot['quality'] ?? 'neutral') }}">{{ $slot['nature'] ?? ucfirst($slot['quality'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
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
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Karana Timings</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-5 rounded-2xl bg-amber-50/70 dark:bg-surya-gold/10 border border-amber-200/80 dark:border-surya-gold/30">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Current Karana</div>
                            <div id="el-karana-name" class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $karanaName }}</div>
                            @if($karanaEnd)<div id="el-karana-end" class="text-xs text-slate-500 mt-1">Till {{ $fmtTime($karanaEnd) }}</div>@endif
                        </div>
                        <div class="p-5 rounded-2xl bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Next Karana</div>
                            <div id="el-karana-next" class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $karanaNext ?: '—' }}</div>
                        </div>
                    </div>
                </section>
            @elseif($activeElement === 'vaar')
                <section class="pc-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Vaar (Vedic Weekday)</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Weekday</div>
                            <div id="el-vaar" class="text-lg font-bold text-slate-900 mt-1">{{ $pd['weekday'] ?? $weekdayName }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Ruling Planet</div>
                            <div id="el-vaar-lord" class="text-lg font-bold text-slate-900 mt-1">{{ $pd['vaar_lord'] ?? '—' }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Presiding Deity</div>
                            <div id="el-vaar-deity" class="text-sm font-bold text-slate-900 mt-1">{{ $pd['vaar_deity'] ?? '—' }}</div>
                        </div>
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
        <article class="pc-card p-6 sm:p-7 space-y-3 sp-seo-guide">
            @if(!empty($translation->body_html))
                {!! $translation->body_html !!}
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

    {{-- RIGHT SIDEBAR (4 cols — SCREENSHOT 7) --}}
    <aside class="lg:col-span-4 space-y-5 pc-sticky-aside">
        {{-- Panchang Elements Nav --}}
        <div class="pc-card p-5">
            <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-amber-200/60 mb-3">Panchang Elements</h3>
            <ul class="space-y-1 text-sm">
                @foreach([
                    ['/panchang/today-panchang', 'Today Panchang', null, 'today'],
                    ['/panchang/tomorrow-panchang', 'Tomorrow Panchang', null, 'tomorrow'],
                    ['/panchang/rahu-kaal', 'Rahu Kaal', 'rahu-kaal', 'element'],
                    ['/panchang/choghadiya', 'Choghadiya', 'choghadiya', 'element'],
                    ['/panchang/hora', 'Hora', 'hora', 'element'],
                    ['/panchang/karana', 'Karana', 'karana', 'element'],
                    ['/panchang/vaar', 'Vaar', 'vaar', 'element'],
                    ['/panchang/gowri-panchangam', 'Gowri Panchangam', 'gowri-panchangam', 'element'],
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
        const tDisplay = /^(krishna|shukla)\b/i.test(String(tName).trim())
            ? String(tName).trim()
            : (tName !== '—' ? `${pakshaShort} ${tName}` : tName);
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
        set('el-karana-next', (d.karana && d.karana.next) || '—');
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
        renderSlots('el-chog-day', d.choghadiya && d.choghadiya.day, 'name');
        renderSlots('el-chog-night', d.choghadiya && d.choghadiya.night, 'name');
        renderSlots('el-hora-day', d.hora && d.hora.day, 'planet');
        renderSlots('el-hora-night', d.hora && d.hora.night, 'planet');
        renderSlots('el-gowri-day', d.gowri_panchangam && d.gowri_panchangam.day, 'name');
        renderSlots('el-gowri-night', d.gowri_panchangam && d.gowri_panchangam.night, 'name');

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
