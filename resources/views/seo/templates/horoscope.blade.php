@extends('seo.layouts.app')

@section('inline_seo_body', '1')

@section('content')
@php
    $pagePeriod = strtolower((string) (($page->config_json['period'] ?? 'daily')));
    $targetCarbon = match ($pagePeriod) {
        'tomorrow' => now('Asia/Kolkata')->addDay(),
        'yesterday' => now('Asia/Kolkata')->subDay(),
        default => now('Asia/Kolkata'),
    };
    $todayLabel = $targetCarbon->format('d F, Y');
    $fullDateLabel = $targetCarbon->format('l, d F Y');
    $currentPath = '/' . ltrim(request()->path(), '/');

    $signMeta = [
        'aries'       => ['Mesh',      'Mar 21 – Apr 19', 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300',      '♈', 'Mars',    'Ram 🐏',       'The Emperor',      'Red Coral (Moonga)', ['#E11D48', '#7C3AED'], 8, '11:29 AM – 12:21 PM', 'Confident 😎'],
        'taurus'      => ['Vrishabh',  'Apr 20 – May 20', 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300', '♉', 'Venus',   'Bull 🐂',      'The Hierophant',   'Diamond / Opal',     ['#10B981', '#F59E0B'], 6, '10:15 AM – 11:10 AM', 'Grounded 😌'],
        'gemini'      => ['Mithun',    'May 21 – Jun 20', 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300',  '♊', 'Mercury', 'Twins 👯',     'The Lovers',       'Emerald (Panna)',    ['#F59E0B', '#0EA5E9'], 5, '09:45 AM – 10:40 AM', 'Curious ✨'],
        'cancer'      => ['Kark',      'Jun 21 – Jul 22', 'bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300',          '♋', 'Moon',    'Crab 🦀',      'The Chariot',      'Pearl (Moti)',       ['#0EA5E9', '#E2E8F0'], 2, '01:20 PM – 02:15 PM', 'Intuitive 🌙'],
        'leo'         => ['Singh',     'Jul 23 – Aug 22', 'bg-orange-50 dark:bg-orange-950/40 text-orange-700 dark:text-orange-300','♌', 'Sun',     'Lion 🦁',      'Strength',         'Ruby (Manik)',       ['#F97316', '#EAB308'], 1, '12:00 PM – 12:55 PM', 'Radiant 🔥'],
        'virgo'       => ['Kanya',     'Aug 23 – Sep 22', 'bg-lime-50 dark:bg-lime-950/40 text-lime-700 dark:text-lime-300',      '♍', 'Mercury', 'Maiden 🌾',    'The Hermit',       'Emerald (Panna)',    ['#65A30D', '#0D9488'], 3, '10:50 AM – 11:45 AM', 'Focused 🎯'],
        'libra'       => ['Tula',      'Sep 23 – Oct 22', 'bg-pink-50 dark:bg-pink-950/40 text-pink-700 dark:text-pink-300',      '♎', 'Venus',   'Scales ⚖️',    'Justice',          'Opal / Diamond',     ['#EC4899', '#6366F1'], 7, '02:10 PM – 03:05 PM', 'Balanced ⚖️'],
        'scorpio'     => ['Vrishchik', 'Oct 23 – Nov 21', 'bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-300',          '♏', 'Mars',    'Scorpion 🦂',  'Death',            'Red Coral (Moonga)', ['#991B1B', '#1E293B'], 9, '03:30 PM – 04:20 PM', 'Intense 🔮'],
        'sagittarius' => ['Dhanu',     'Nov 22 – Dec 21', 'bg-amber-100/70 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300','♐', 'Jupiter', 'Archer 🏹',   'Temperance',       'Yellow Sapphire',    ['#D97706', '#7C3AED'], 4, '11:05 AM – 12:00 PM', 'Optimistic 🌟'],
        'capricorn'   => ['Makar',     'Dec 22 – Jan 19', 'bg-slate-100 dark:bg-slate-800/60 text-slate-700 dark:text-slate-200', '♑', 'Saturn',  'Goat 🐐',      'The Devil',        'Blue Sapphire',      ['#334155', '#0F766E'], 8, '04:00 PM – 04:55 PM', 'Determined 🏔️'],
        'aquarius'    => ['Kumbh',     'Jan 20 – Feb 18', 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300',      '♒', 'Saturn',  'Water Bearer','The Star',         'Blue Sapphire',      ['#06B6D4', '#3B82F6'], 4, '02:40 PM – 03:35 PM', 'Inspired 💡'],
        'pisces'      => ['Meen',      'Feb 19 – Mar 20', 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300',      '♓', 'Jupiter', 'Fish 🐟',      'The Moon',         'Yellow Sapphire',    ['#14B8A6', '#8B5CF6'], 3, '01:00 PM – 01:55 PM', 'Dreamy 🌊'],
    ];

    // Override $signMeta dynamically from Admin DB (SeoZodiacSign)
    try {
        $dbSigns = \App\Models\SeoZodiacSign::orderBy('sort_order')->get();
        foreach ($dbSigns as $ds) {
            $signMeta[$ds->sign] = [
                $ds->hindi_name,
                $ds->date_range,
                $ds->badge_classes ?: ($signMeta[$ds->sign][2] ?? 'bg-amber-50 text-surya-red'),
                $ds->glyph ?: ($signMeta[$ds->sign][3] ?? '✦'),
                $ds->ruling_planet,
                $ds->symbol,
                $ds->tarot_card,
                $ds->lucky_stone,
                [$ds->swatch_color_1, $ds->swatch_color_2],
                (int) $ds->default_lucky_number,
                $ds->auspicious_time,
                $ds->default_mood,
            ];
        }
    } catch (\Throwable $e) {
    }

    $rawHeading = trim((string) preg_replace('/\s+/', ' ', str_replace('{date}', '', $translation->h1 ?: $translation->title)));
    if ($pagePeriod === 'daily' && empty($singleSign) && strtolower($rawHeading) === 'daily horoscope') {
        $rawHeading = "Today's Horoscope";
    }
    $words = explode(' ', $rawHeading);
    $firstWord = array_shift($words) ?: "Today's";
    $restHeading = implode(' ', $words);

    $signBasePath = rtrim($currentPath, '/');
    if (!empty($singleSign) && str_ends_with($signBasePath, '/' . $singleSign)) {
        $signBasePath = dirname($signBasePath);
    }

    $signName = !empty($singleSign) ? ucfirst($singleSign) : '';
    $smCurrent = !empty($singleSign) ? ($signMeta[$singleSign] ?? [$signName, '', 'bg-amber-50 text-surya-red', '✦', '—', '—', '—', '—', ['#C99A5B', '#880E27'], 7, '11:00 AM – 12:00 PM', 'Calm']) : null;

    // Seeded deterministic daily scores (60–100) so bars look realistic & vary cleanly per sign/day
    $scoreSeed = crc32(($singleSign ?? 'all') . ':' . $targetCarbon->toDateString());
    $pickScore = fn (int $offset) => [60, 70, 80, 90, 100][abs(($scoreSeed + $offset * 17)) % 5];
    $loveScore = $pickScore(1);
    $financeScore = $pickScore(2);
    $careerScore = $pickScore(3);
    $healthScore = $pickScore(4);

    // Build sign-preserving period tab URLs for ALL periods (zero 404s!)
    $periodTabs = !empty($singleSign) ? [
        ['/horoscope/yesterday-horoscope/' . $singleSign, 'Yesterday'],
        ['/horoscope/daily-horoscope/' . $singleSign, 'Daily'],
        ['/horoscope/tomorrow-horoscope/' . $singleSign, 'Tomorrow'],
        ['/horoscope/weekly-horoscope/' . $singleSign, 'Weekly'],
        ['/horoscope/monthly-horoscope/' . $singleSign, 'Monthly'],
        ['/horoscope/yearly-horoscope/' . $singleSign, 'Yearly'],
        ['/horoscope/yearly-horoscope-2027/' . $singleSign . '-horoscope-2027', 'Horoscope 2027'],
    ] : [
        ['/horoscope/yesterday-horoscope', 'Yesterday'],
        ['/horoscope/daily-horoscope', 'Daily'],
        ['/horoscope/tomorrow-horoscope', 'Tomorrow'],
        ['/horoscope/weekly-horoscope', 'Weekly'],
        ['/horoscope/monthly-horoscope', 'Monthly'],
        ['/horoscope/yearly-horoscope', 'Yearly'],
        ['/horoscope/yearly-horoscope-2027', 'Horoscope 2027'],
    ];

    $hd = is_array($horoscope['data'] ?? null) ? $horoscope['data'] : [];
    $hc = is_array($horoscope['content'] ?? null) ? $horoscope['content'] : [];
    $overviewText = $horoscope['prediction'] ?? ($hc['overview'] ?? ($hd['overview'] ?? ''));
    $loveText = $hc['love'] ?? ($hd['love'] ?? "How the planets colour romance, connection and matters of the heart today for {$signName}.");
    $careerText = $hc['career'] ?? ($hd['career'] ?? "Where the day's energy supports ambition, focus and smart professional moves for {$signName}.");
    $financeText = $hc['finance'] ?? ($hd['finance'] ?? "Guidance on finances, spending habits and steady money decisions for {$signName}.");
    $healthText = $hc['health'] ?? ($hd['health'] ?? "What the stars suggest for your energy levels, balance and wellbeing today.");

    $luckyNum = $hc['lucky_number'] ?? ($hd['lucky_number'] ?? ($smCurrent[9] ?? 7));
    $luckyColor = $hc['lucky_color'] ?? ($hd['lucky_color'] ?? null);
    $mood = $hc['mood'] ?? ($hd['mood'] ?? ($smCurrent[11] ?? 'Focused'));
    $auspiciousTime = $hc['auspicious_time'] ?? ($hd['auspicious_time'] ?? ($smCurrent[10] ?? '11:29 AM – 12:21 PM'));
    $swatches = $smCurrent[8] ?? ['#C99A5B', '#880E27'];
@endphp

@if(!empty($singleSign) && $smCurrent)
<!-- Contained Astrotalk-Parity Hero Banner with Circular Sign Avatar + Change Sign Dropdown -->
<section class="relative mb-6 rounded-3xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/60 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 p-5 sm:p-7 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="flex items-center gap-4 sm:gap-5 min-w-0">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full {{ $smCurrent[2] }} border-2 border-surya-gold/50 shadow-sm flex items-center justify-center shrink-0">
                <x-seo-zodiac-icon :sign="$singleSign" class="w-9 h-9 sm:w-11 sm:h-11" />
            </div>
            <div class="min-w-0">
                <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
                    {{ $firstWord }} @if($restHeading)<span class="surya-headline-gradient">{{ $restHeading }}</span>@endif
                </h1>
                <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span class="font-semibold text-surya-red dark:text-surya-gold">{{ $smCurrent[0] }}</span>
                    <span class="text-slate-300 dark:text-white/20">·</span>
                    <span>{{ $smCurrent[3] }}</span>
                    <span class="text-slate-300 dark:text-white/20">·</span>
                    <span>{{ $smCurrent[1] }}</span>
                    <span class="text-slate-300 dark:text-white/20 hidden sm:inline">·</span>
                    <span class="inline-flex items-center gap-1.5 type-caption-12-500 text-slate-500 dark:text-amber-200/75">
                        <i class="fa-regular fa-calendar text-surya-gold"></i>
                        <strong class="type-numeric">{{ $todayLabel }}</strong>
                    </span>
                </p>
            </div>
        </div>

        <!-- Custom Styled Change Sign Dropdown -->
        <div class="relative shrink-0" id="change-sign-wrapper">
            <button type="button"
                    id="change-sign-btn"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    class="inline-flex items-center gap-2.5 pl-2.5 pr-4 py-2 rounded-full bg-white dark:bg-[#1a0b12] border border-amber-300/80 dark:border-surya-gold/40 text-slate-800 dark:text-amber-100 type-button-12 shadow-sm hover:border-surya-gold hover:shadow-md focus:outline-none focus:ring-2 focus:ring-surya-gold/40 transition cursor-pointer">
                <span class="w-7 h-7 rounded-full {{ $smCurrent[2] }} flex items-center justify-center shrink-0">
                    <x-seo-zodiac-icon :sign="$singleSign" class="w-4 h-4" />
                </span>
                <span class="font-semibold">{{ $signName }} <span class="font-normal text-slate-500 dark:text-amber-200/70">({{ $smCurrent[0] }})</span></span>
                <i id="change-sign-chevron" class="fa-solid fa-chevron-down text-[10px] text-slate-500 dark:text-amber-200 transition-transform duration-200 ml-1"></i>
            </button>

            <div id="change-sign-menu"
                 role="listbox"
                 class="hidden absolute right-0 mt-2 w-[21rem] sm:w-[25rem] grid grid-cols-2 gap-1 rounded-2xl bg-white dark:bg-[#1e0c15] border border-stone-200 dark:border-surya-gold/30 shadow-xl shadow-black/10 p-2 z-50">
                @foreach($signMeta as $optSign => $optInfo)
                    @php $isOptActive = $optSign === $singleSign; @endphp
                    <a href="{{ $signBasePath }}/{{ $optSign }}"
                       role="option"
                       aria-selected="{{ $isOptActive ? 'true' : 'false' }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ $isOptActive ? 'bg-amber-50 dark:bg-surya-gold/15 text-surya-red dark:text-surya-gold' : 'text-slate-700 dark:text-amber-100 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                        <span class="w-8 h-8 rounded-full {{ $optInfo[2] }} flex items-center justify-center shrink-0">
                            <x-seo-zodiac-icon :sign="$optSign" class="w-4 h-4" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-semibold leading-tight">{{ ucfirst($optSign) }} <span class="font-normal opacity-70">({{ $optInfo[0] }})</span></span>
                            <span class="block text-[10px] text-slate-400 dark:text-amber-100/50 mt-0.5">{{ $optInfo[1] }}</span>
                        </span>
                        @if($isOptActive)
                            <i class="fa-solid fa-check text-xs text-surya-red dark:text-surya-gold shrink-0"></i>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
        <script>
            (function () {
                const wrap = document.getElementById('change-sign-wrapper');
                const btn = document.getElementById('change-sign-btn');
                const menu = document.getElementById('change-sign-menu');
                const chev = document.getElementById('change-sign-chevron');
                if (!wrap || !btn || !menu) return;
                const closeMenu = () => {
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                    if (chev) chev.style.transform = '';
                };
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = menu.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', String(!isHidden));
                    if (chev) chev.style.transform = isHidden ? '' : 'rotate(180deg)';
                });
                document.addEventListener('click', (e) => {
                    if (!wrap.contains(e.target)) closeMenu();
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') closeMenu();
                });
            })();
        </script>
    </div>
</section>
@else
<!-- Airy Open Hero for Hub Page -->
<section class="relative pb-10 mb-8 overflow-hidden">
    <svg class="hidden md:block absolute -right-10 -top-12 w-80 h-80 text-surya-gold/30 pointer-events-none select-none animate-spin-slow" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.9">
        <circle cx="100" cy="100" r="95" /><circle cx="100" cy="100" r="72" /><circle cx="100" cy="100" r="34" />
        @for($a = 0; $a < 12; $a++)
            @php $rad = deg2rad($a * 30); @endphp
            <line x1="{{ round(100 + 34 * cos($rad), 1) }}" y1="{{ round(100 + 34 * sin($rad), 1) }}" x2="{{ round(100 + 95 * cos($rad), 1) }}" y2="{{ round(100 + 95 * sin($rad), 1) }}" />
        @endfor
        <polygon points="100,28 118,82 172,100 118,118 100,172 82,118 28,100 82,82" />
    </svg>
    <div class="relative z-10 max-w-2xl">
        <h1 class="type-h1 text-slate-900 dark:text-white">
            {{ $firstWord }} @if($restHeading)<span class="surya-headline-gradient">{{ $restHeading }}</span>@endif
        </h1>
        <p class="type-caption-12-500 text-slate-600 dark:text-amber-200/80 mt-3 flex items-center gap-2">
            <i class="fa-regular fa-calendar text-surya-gold"></i>
            <span>Updated on: <strong class="type-numeric">{{ $todayLabel }}</strong></span>
        </p>
        @php
            $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
        @endphp
        <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-3">
            {{ $heroSubtitle !== '' ? $heroSubtitle : 'Curious about your day? Read detailed Vedic insights into your love life, career, finances, and wellness. Select your zodiac sign below.' }}
        </p>
        <div class="mt-6">
            <a href="/chat-with-astrologer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-14 shadow-md shadow-surya-gold/25 transition">
                <i class="fa-regular fa-comment-dots"></i> Get Free Consultation
            </a>
        </div>
    </div>
</section>

<!-- 6x2 Clean Zodiac Grid on Hub Page -->
@php
    $is2027 = str_contains($currentPath, '2027');
    $isLove2027 = str_contains($currentPath, 'love-horoscope-2027');
    [$gridHeading, $gridSub] = match (true) {
        $is2027 => ['Read Your Yearly Horoscope 2027 by choosing your Zodiac Sign', 'Read the 2027 prediction for all 12 zodiac signs.'],
        $pagePeriod === 'tomorrow' => ["Read Your Tomorrow's Horoscope by choosing your Zodiac Sign", "Read tomorrow's prediction for all 12 zodiac signs."],
        $pagePeriod === 'yesterday' => ["Read Your Yesterday's Horoscope by choosing your Zodiac Sign", "Read yesterday's prediction for all 12 zodiac signs."],
        $pagePeriod === 'weekly' => ['Read Your Weekly Horoscope by choosing your Zodiac Sign', "Read this week's prediction for all 12 zodiac signs."],
        $pagePeriod === 'monthly' => ['Read Your Monthly Horoscope by choosing your Zodiac Sign', "Read this month's prediction for all 12 zodiac signs."],
        $pagePeriod === 'yearly' => ['Read Your Yearly Horoscope by choosing your Zodiac Sign', "Read this year's prediction for all 12 zodiac signs."],
        default => ['Read Your Daily Horoscope by choosing your Zodiac Sign', "Read today's prediction for all 12 zodiac signs."],
    };
@endphp
@if(!$isLove2027)
<section class="mb-12">
    <div class="mb-5">
        <h2 class="type-h2-26 text-slate-900 dark:text-white">{{ $gridHeading }}</h2>
        <p class="type-body-13 text-slate-500 dark:text-amber-100/60 mt-1">{{ $gridSub }}</p>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @php
            $hubGridBase = $is2027 ? '/horoscope/yearly-horoscope-2027' : $signBasePath;
        @endphp
        @foreach($signMeta as $sign => $sm)
        <a href="{{ $hubGridBase }}/{{ $is2027 ? $sign . '-horoscope-2027' : $sign }}"
           class="group bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold rounded-2xl p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="w-16 h-16 mx-auto rounded-full {{ $sm[2] }} border border-surya-gold/25 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                <x-seo-zodiac-icon :sign="$sign" class="w-8 h-8" />
            </div>
            <div class="type-subheading-14 text-slate-900 dark:text-white">{{ ucfirst($sign) }}</div>
            <div class="type-small-11-400 text-slate-500 dark:text-amber-100/60 mt-0.5">{{ $sm[1] }}</div>
        </a>
        @endforeach
    </div>
</section>
@endif
@endif

<!-- Horizontal Period Tabs (All 7 Preserve Current Sign!) -->
<div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-2 mb-6">
    @foreach($periodTabs as [$tUrl, $tLabel])
        @php $tActive = $currentPath === $tUrl; @endphp
        <a href="{{ $tUrl }}"
           class="px-4 py-2 rounded-full whitespace-nowrap shrink-0 border type-button-12 transition {{ $tActive ? 'bg-surya-red text-white border-surya-red shadow-sm' : 'bg-white dark:bg-[#25101A]/85 border-stone-200 dark:border-white/10 text-slate-700 dark:text-amber-100 hover:border-surya-gold' }}">
            {{ $tLabel }}
        </a>
    @endforeach
</div>

<!-- 2-Column Main + Right Sticky Sidebar -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

    <!-- Main Column -->
    <div class="lg:col-span-8 space-y-8">

        @if(!empty($singleSign) && $smCurrent)
            <!-- 1. Main Horoscope Reading Card (Clean, Dedicated Reading + Talk to Expert CTA) -->
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-[22px] p-6 sm:p-7 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/30 type-caption-12-500 text-amber-900 dark:text-amber-200">
                        <i class="fa-regular fa-calendar text-surya-gold"></i> {{ $fullDateLabel }}
                    </span>
                    <span class="type-small-11 uppercase tracking-wider font-semibold text-surya-red dark:text-surya-gold">
                        {{ strtoupper($signName) }} {{ strtoupper($pagePeriod) }} HOROSCOPE
                    </span>
                </div>

                <h2 class="type-large-body-18-600 text-slate-900 dark:text-white mb-3">
                    {{ $horoscope['headline'] ?? "{$signName} Daily Horoscope" }}
                </h2>

                <div class="space-y-3 type-body-15 text-slate-700 dark:text-amber-100/90 leading-relaxed">
                    <p>{{ $overviewText !== '' ? $overviewText : "Today brings focused momentum for {$signName} ({$smCurrent[0]}). Channel the energy of your ruling planet {$smCurrent[4]} toward meaningful priorities while staying patient in key conversations." }}</p>
                    <p>With {{ $smCurrent[4] }} guiding your temperament, trust clear instincts over rushed decisions. Keep your routine balanced around the auspicious window (<span class="font-medium type-numeric">{{ $auspiciousTime }}</span>) and make time for calm reflection before important commitments in love, career, or finance.</p>
                </div>

                <div class="mt-6 pt-5 border-t border-stone-100 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
                    <p class="type-caption-12-400 text-slate-500 dark:text-amber-100/65">
                        Want guidance tailored to your personal Janam Kundli?
                    </p>
                    <a href="/chat-with-astrologer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-12 font-semibold shadow-sm shadow-surya-gold/25 transition">
                        <i class="fa-regular fa-comment-dots"></i> Talk to {{ $signName }} expert
                    </a>
                </div>
            </div>
        @endif

        <!-- 2. Area of Life 2x2 Cards (Scores + Progress Bars + Snippets + Sign-Specific Links!) -->
        <section>
            <div class="mb-4">
                <h2 class="type-h2-26 text-slate-900 dark:text-white">
                    @if(!empty($singleSign)) Today's {{ $signName }} Horoscope by Area of Life @else Today's Horoscope for Different Areas of Life @endif
                </h2>
                <p class="type-body-13 text-slate-500 dark:text-amber-100/60 mt-1">See how today shapes up across the areas that matter most.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @php
                    $areaCards = [
                        [
                            !empty($singleSign) ? "/horoscope/daily-love-horoscope/{$singleSign}" : '/horoscope/daily-love-horoscope',
                            !empty($singleSign) ? "{$signName} Love Horoscope" : 'Love horoscope',
                            $loveScore, $loveText, 'fa-heart',
                            'bg-[#FFF5F7] dark:bg-rose-950/25 border-rose-200/70 dark:border-rose-900/40',
                            'bg-white dark:bg-rose-900/40 text-rose-500',
                            'bg-rose-500',
                        ],
                        [
                            !empty($singleSign) ? "/horoscope/daily-finance-horoscope/{$singleSign}" : '/horoscope/daily-finance-horoscope',
                            !empty($singleSign) ? "{$signName} Finance Horoscope" : 'Money horoscope',
                            $financeScore, $financeText, 'fa-wallet',
                            'bg-[#F0FDF4] dark:bg-emerald-950/25 border-emerald-200/70 dark:border-emerald-900/40',
                            'bg-white dark:bg-emerald-900/40 text-emerald-600',
                            'bg-emerald-500',
                        ],
                        [
                            !empty($singleSign) ? "/horoscope/daily-career-horoscope/{$singleSign}" : '/horoscope/daily-career-horoscope',
                            !empty($singleSign) ? "{$signName} Career Horoscope" : 'Career horoscope',
                            $careerScore, $careerText, 'fa-briefcase',
                            'bg-[#FFFBF2] dark:bg-amber-950/25 border-amber-200/70 dark:border-amber-900/40',
                            'bg-white dark:bg-amber-900/40 text-amber-600',
                            'bg-amber-500',
                        ],
                        [
                            !empty($singleSign) ? "/horoscope/daily-health-horoscope/{$singleSign}" : '/horoscope/daily-health-horoscope',
                            !empty($singleSign) ? "{$signName} Health Horoscope" : 'Health horoscope',
                            $healthScore, $healthText, 'fa-shield-heart',
                            'bg-[#F4F8FF] dark:bg-slate-800/40 border-sky-200/70 dark:border-slate-700/50',
                            'bg-white dark:bg-slate-700/60 text-sky-600 dark:text-sky-300',
                            'bg-sky-500',
                        ],
                    ];
                @endphp
                @foreach($areaCards as [$lUrl, $lTitle, $lScore, $lDesc, $lIcon, $cardCls, $iconCls, $barCls])
                <a href="{{ $lUrl }}" class="group flex flex-col p-5 rounded-2xl border {{ $cardCls }} hover:shadow-md hover:-translate-y-0.5 transition-all">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-full {{ $iconCls }} flex items-center justify-center text-base shadow-xs shrink-0">
                            <i class="fa-solid {{ $lIcon }}"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="type-subheading-14 text-slate-900 dark:text-white truncate">{{ $lTitle }}</h3>
                            <span class="type-caption-12-500 type-numeric text-slate-600 dark:text-amber-100/75">{{ $lScore }}%</span>
                        </div>
                        <span class="w-7 h-7 rounded-full bg-white/80 dark:bg-white/10 flex items-center justify-center text-[10px] text-slate-500 group-hover:text-surya-red transition shrink-0">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-black/5 dark:bg-white/10 overflow-hidden mb-3">
                        <div class="h-full rounded-full {{ $barCls }}" style="width: {{ $lScore }}%;"></div>
                    </div>
                    <p class="type-body-13 text-slate-600 dark:text-amber-100/75 line-clamp-3 flex-1">{{ $lDesc }}</p>
                    <span class="mt-3 inline-flex items-center gap-1 type-caption-12-500 text-surya-red dark:text-surya-gold group-hover:underline">
                        Read More <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </span>
                </a>
                @endforeach
            </div>
        </section>

        @if(!empty($singleSign))
            <!-- 3. Other Zodiac Signs (6x2 Grid with Icons + Date Ranges!) -->
            <section>
                <div class="mb-4">
                    <h2 class="type-h2-26 text-slate-900 dark:text-white">Other Zodiac Signs</h2>
                    <p class="type-body-13 text-slate-500 dark:text-amber-100/60 mt-1">Explore today's reading for all 12 zodiac signs.</p>
                </div>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                    @foreach($signMeta as $sKey => $sInfo)
                        @php $isCur = $sKey === $singleSign; @endphp
                        <a href="{{ $signBasePath }}/{{ $sKey }}"
                           class="p-3 rounded-2xl text-center border transition hover:-translate-y-0.5 {{ $isCur ? 'bg-surya-red text-white border-surya-red shadow-sm' : 'bg-white dark:bg-[#25101A]/85 border-stone-200/80 dark:border-surya-red/30 text-slate-800 dark:text-amber-100 hover:border-surya-gold' }}">
                            <div class="w-10 h-10 mx-auto rounded-full {{ $isCur ? 'bg-white/20' : $sInfo[2] }} flex items-center justify-center mb-1.5">
                                <x-seo-zodiac-icon :sign="$sKey" class="w-5 h-5" />
                            </div>
                            <div class="type-caption-12-600">{{ ucfirst($sKey) }}</div>
                            <div class="text-[10px] mt-0.5 {{ $isCur ? 'text-white/80' : 'text-slate-400 dark:text-amber-100/50' }}">{{ $sInfo[1] }}</div>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- 4. Compatibility 4x3 Grid (12 Pairs) -->
            <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-[22px] p-6 shadow-sm">
                <div class="mb-4">
                    <h2 class="type-h2-26 text-slate-900 dark:text-white">{{ $signName }} compatibility</h2>
                    <p class="type-body-13 text-slate-500 dark:text-amber-100/60 mt-1">Tap any pair to see how {{ $signName }} matches up.</p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($signMeta as $pairKey => $pairInfo)
                        <a href="/compatibility/{{ $singleSign }}/{{ $pairKey }}"
                           class="group flex items-center justify-between gap-2 px-3.5 py-3 rounded-xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10 hover:border-surya-gold hover:bg-amber-50/50 transition">
                            <span class="type-caption-12-500 text-slate-800 dark:text-amber-100 truncate">{{ $signName }} &amp; {{ ucfirst($pairKey) }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-surya-red shrink-0"></i>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- 5. Know More About {Sign} (4 Trait Cards) -->
            <section>
                <div class="mb-4">
                    <h2 class="type-h2-26 text-slate-900 dark:text-white">Know more about {{ $signName }}</h2>
                    <p class="type-body-13 text-slate-500 dark:text-amber-100/60 mt-1">Explore every side of the {{ $signName }} personality.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach([
                        ["{$signName} Characteristics & Personality", 'fa-wand-magic-sparkles', "/rashi-calculator"],
                        ["{$signName} Man", 'fa-mars', "/horoscope/daily-horoscope/{$singleSign}"],
                        ["{$signName} Woman", 'fa-venus', "/horoscope/daily-horoscope/{$singleSign}"],
                        ["{$signName} In Love", 'fa-heart', "/horoscope/daily-love-horoscope/{$singleSign}"],
                    ] as [$kTitle, $kIcon, $kUrl])
                        <a href="{{ $kUrl }}" class="group flex items-center justify-between gap-2 p-4 rounded-2xl bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold shadow-xs transition">
                            <div class="min-w-0 flex items-center gap-2.5">
                                <i class="fa-solid {{ $kIcon }} text-surya-gold text-sm shrink-0"></i>
                                <span class="type-caption-12-600 text-slate-800 dark:text-amber-100 leading-snug">{{ $kTitle }}</span>
                            </div>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-surya-red shrink-0"></i>
                        </a>
                    @endforeach
                </div>
            </section>
        @else
            <!-- You May Also Like on Hub Page -->
            <section>
                <h2 class="type-h2-26 text-slate-900 dark:text-white mb-5">You may also like</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach([
                        ['/kundli', 'Free Kundli', 'Your detailed birth chart in 60 seconds', 'fa-compass', 'bg-amber-50 dark:bg-amber-900/30 text-amber-600'],
                        ['/kundli-matching', 'Kundli Matching', 'Check marriage compatibility by horoscope', 'fa-ring', 'bg-rose-50 dark:bg-rose-900/30 text-rose-500'],
                        ['/love-calculator', 'Love Calculator', 'Check your compatibility score instantly', 'fa-heart', 'bg-orange-50 dark:bg-orange-900/30 text-orange-500'],
                    ] as [$yUrl, $yTitle, $yDesc, $yIcon, $yCls])
                    <a href="{{ $yUrl }}" class="group flex items-center gap-3.5 p-5 rounded-2xl bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold shadow-sm hover:shadow-md transition-all">
                        <div class="w-12 h-12 rounded-2xl {{ $yCls }} flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid {{ $yIcon }}"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="type-subheading-14 text-slate-900 dark:text-white">{{ $yTitle }}</div>
                            <div class="type-small-11-400 text-slate-500 dark:text-amber-100/65 mt-0.5">{{ $yDesc }}</div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:text-surya-red shrink-0"></i>
                    </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 6. Inline Long-Form SEO Editorial Content -->
        @if(!empty($translation->body_html))
        <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-[22px] p-6 sm:p-8 shadow-sm">
            {!! $translation->body_html !!}
        </article>
        @elseif(!empty($singleSign) && $smCurrent)
        <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-[22px] p-6 sm:p-8 shadow-sm space-y-5">
            <div>
                <h2 class="type-h2-26 text-slate-900 dark:text-white">{{ $signName }} Daily Horoscope</h2>
                <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-2">Read your daily Vedic horoscope for {{ $signName }} ({{ $smCurrent[0] }}), ruled by {{ $smCurrent[4] }}. Updated every morning in IST, this reading helps you align your decisions with today's planetary transits.</p>
            </div>
            <div>
                <h3 class="type-large-body-18-600 text-slate-900 dark:text-white">{{ $signName }} Love &amp; Career Outlook</h3>
                <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-1.5">{{ $loveText }} {{ $careerText }}</p>
            </div>
            <div>
                <h3 class="type-large-body-18-600 text-slate-900 dark:text-white">{{ $signName }} Finance &amp; Health Outlook</h3>
                <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-1.5">{{ $financeText }} {{ $healthText }}</p>
            </div>
        </article>
        @endif

        @if(!empty($singleSign) && $smCurrent)
            <!-- 7. FAQs Accordion (5 Questions, First Expanded by Default!) -->
            <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-[22px] p-6 sm:p-7 shadow-sm">
                <h2 class="type-h2-26 text-slate-900 dark:text-white mb-4">{{ $signName }} Horoscope Today FAQs</h2>
                <div class="divide-y divide-stone-100 dark:divide-white/10">
                    @php
                        try {
                            $dbHoroscopeFaqs = \App\Models\SeoPageFaq::where('page_key', 'horoscope')
                                ->where('is_active', true)
                                ->orderBy('sort_order')
                                ->orderBy('id')
                                ->get();
                        } catch (\Throwable $e) {
                            $dbHoroscopeFaqs = collect();
                        }
                        if ($dbHoroscopeFaqs->isNotEmpty()) {
                            $faqs = $dbHoroscopeFaqs->map(fn ($f) => [$f->question, $f->answer])->all();
                        } else {
                            $faqs = [
                                ["How accurate is today's {$signName} horoscope?", "Today's {$signName} ({$smCurrent[0]}) horoscope is prepared using Vedic planetary transits relative to your sign. For chart-specific accuracy, combine it with your Janam Kundli and Moon sign."],
                                ["What is the lucky color and number for {$signName} today?", "For {$todayLabel}, the auspicious number for {$signName} is {$luckyNum}, and the recommended lucky window is {$auspiciousTime} IST. Your ruling planet is {$smCurrent[4]}."],
                                ["Is {$signName} daily horoscope based on Sun sign or Moon sign?", "Traditional Vedic astrology prioritizes your Moon sign (Janam Rashi) for daily predictions, while Western readings use your Sun sign. Reading both can give a balanced perspective."],
                                ["How is {$signName} daily horoscope different from monthly horoscope?", "The daily horoscope tracks fast-moving lunar and daily transits affecting mood and short-term choices, whereas monthly horoscopes focus on major planetary shifts and longer-term trends."],
                                ["What gemstone is traditionally associated with {$signName}?", "{$signName} ({$smCurrent[0]}) is classically associated with {$smCurrent[7]}. Always consult a qualified astrologer before wearing any gemstone."],
                            ];
                        }
                    @endphp
                    @foreach($faqs as $idx => [$fq, $fa])
                        <details class="group py-4" {{ $idx === 0 ? 'open' : '' }}>
                            <summary class="flex items-center justify-between gap-4 cursor-pointer list-none type-subheading-14 text-slate-900 dark:text-white">
                                <span>{{ $fq }}</span>
                                <span class="w-6 h-6 rounded-full bg-stone-100 dark:bg-white/10 flex items-center justify-center text-xs text-slate-600 dark:text-amber-200 group-open:rotate-45 transition-transform shrink-0">+</span>
                            </summary>
                            <p class="mt-2.5 type-body-13 text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $fa }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Horoscope Guides (3x2 Chevron Pill Grid) -->
        <section>
            <h2 class="type-h2-26 text-slate-900 dark:text-white mb-4">Horoscope Guides</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach([
                    ['/horoscope/daily-horoscope', 'How to Read Your Daily Horoscope'],
                    ['/rashi-calculator', 'Sun Sign vs Moon Sign Horoscope'],
                    ['/panchang/today-panchang', 'Using Panchang with Daily Horoscope'],
                    ['/horoscope/tomorrow-horoscope', 'Plan Tomorrow with Horoscope'],
                    ['/horoscope/weekly-horoscope', 'Weekly Planetary Outlook'],
                    ['/horoscope/yearly-horoscope-2027', 'Benefits of Reading Yearly 2027'],
                ] as [$gUrl, $gTitle])
                    <a href="{{ $gUrl }}" class="flex items-center justify-between gap-2 px-4 py-3.5 rounded-xl bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold type-link-13 text-slate-800 dark:text-amber-100 shadow-xs transition">
                        <span class="truncate">{{ $gTitle }}</span>
                        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 shrink-0"></i>
                    </a>
                @endforeach
            </div>
        </section>

    </div>

    <!-- Right Sticky Sidebar -->
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">

        @if(!empty($singleSign) && $smCurrent)
            <!-- 1. Lucky for {Sign} Today (2x4 Grid — 8 Attributes!) -->
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-[22px] p-6 shadow-sm">
                <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Lucky for {{ $signName }} today</h3>
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Lucky Colour</div>
                        <div class="flex items-center gap-2 mt-1.5" @if($luckyColor) title="{{ $luckyColor }}" @endif>
                            <span class="w-6 h-6 rounded-full border border-black/10 shadow-xs" style="background: {{ $swatches[0] }};" aria-label="{{ $luckyColor ?: 'Lucky colour 1' }}"></span>
                            <span class="w-6 h-6 rounded-full border border-black/10 shadow-xs" style="background: {{ $swatches[1] }};" aria-label="Lucky colour 2"></span>
                        </div>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Lucky Number</div>
                        <div class="type-subheading-14 type-numeric text-slate-900 dark:text-white mt-1">{{ $luckyNum }}</div>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Auspicious Time</div>
                        <div class="text-[11px] font-semibold type-numeric text-slate-900 dark:text-white mt-1 leading-tight">{{ $auspiciousTime }}</div>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Mood</div>
                        <div class="type-caption-12-600 text-slate-900 dark:text-white mt-1 truncate">{{ $mood }}</div>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Ruling Planet</div>
                        <div class="type-caption-12-600 text-slate-900 dark:text-white mt-1">{{ $smCurrent[4] }}</div>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Symbol</div>
                        <div class="type-caption-12-600 text-slate-900 dark:text-white mt-1 truncate">{{ $smCurrent[5] }}</div>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Tarot Card</div>
                        <div class="type-caption-12-600 text-slate-900 dark:text-white mt-1 truncate">{{ $smCurrent[6] }}</div>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 p-3">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-amber-200/60">Lucky Stone</div>
                        <div class="text-[11px] font-semibold text-slate-900 dark:text-white mt-1 leading-tight">{{ $smCurrent[7] }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- 2. Other {Sign} Horoscope / More Horoscopes (Sign-Specific Links!) -->
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-[22px] p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">
                {{ !empty($singleSign) ? "Other {$signName} Horoscope" : 'More Horoscopes' }}
            </h3>
            <ul class="space-y-1 type-link-14">
                @foreach($periodTabs as [$hUrl, $hLbl])
                    @php $isActive = $currentPath === $hUrl; @endphp
                    <li>
                        <a href="{{ $hUrl }}"
                           class="flex items-center justify-between px-4 py-2.5 rounded-xl transition {{ $isActive ? 'bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/50 text-surya-red dark:text-surya-gold type-subheading-14' : 'text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                            <span>{{ !empty($singleSign) ? "{$signName} {$hLbl} Horoscope" : $hLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] {{ $isActive ? 'text-surya-gold' : 'text-slate-400' }}"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- 3. MORE TODAY (Panchang Links) -->
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-[22px] p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">More Today</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/panchang/today-panchang', 'Today Panchang'],
                    ['/panchang/tithi', 'Today Tithi'],
                    ['/panchang/vaar', 'Today Vaar'],
                    ['/panchang/choghadiya', 'Today Choghadiya'],
                    ['/panchang/rahu-kaal', 'Today Rahu Kaal'],
                    ['/panchang/yoga', 'Today Yoga'],
                    ['/panchang/karana', 'Today Karana'],
                    ['/panchang/hora', 'Today Hora'],
                ] as [$pUrl, $pLbl])
                    <li>
                        <a href="{{ $pUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <span>{{ $pLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- 4. Talk to Horoscope Experts (Enriched with Ratings & Rates + View All CTA) -->
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-[22px] p-6 shadow-sm">
            <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Horoscope experts</h3>
            <div class="space-y-3">
                @foreach($sidebarAstrologers as $exp)
                @php
                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                    $expPhoto = $exp->profile_photo_url ?? null;
                    $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 4.9), 2);
                    $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                @endphp
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-100 dark:border-white/10">
                    @if($expPhoto)
                        <img src="{{ $expPhoto }}" alt="{{ $expName }}" class="w-11 h-11 rounded-full object-cover border border-surya-gold/50 shrink-0" loading="lazy">
                    @else
                        <div class="w-11 h-11 rounded-full bg-surya-red text-surya-gold flex items-center justify-center type-button-14 shrink-0">
                            {{ strtoupper(substr($expName, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="type-caption-12-600 text-slate-900 dark:text-white truncate">{{ $expName }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-amber-100/65 flex items-center gap-2 mt-0.5">
                            <span class="text-amber-500"><i class="fa-solid fa-star text-[9px]"></i> {{ $expRating }}</span>
                            @if($expRate)<span class="type-numeric">₹{{ (int) $expRate }}/min</span>@endif
                        </div>
                    </div>
                    <a href="/chat-with-astrologer" class="px-3 py-1.5 rounded-lg bg-white dark:bg-white/10 border border-emerald-500/60 text-emerald-700 dark:text-emerald-300 type-button-12 hover:bg-emerald-50 transition shrink-0">Chat</a>
                </div>
                @endforeach
            </div>
            <a href="/astrologers" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full border border-surya-gold/60 text-surya-red dark:text-surya-gold type-button-12 hover:bg-amber-50 dark:hover:bg-white/5 transition">
                View all astrologers <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        @endif
    </aside>

</div>
@endsection
