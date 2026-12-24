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
    $currentPath = '/' . ltrim(request()->path(), '/');
    $signMeta = [
        'aries' => ['Mesh', 'Mar 21 – Apr 19', 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300'],
        'taurus' => ['Vrishabh', 'Apr 20 – May 20', 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300'],
        'gemini' => ['Mithun', 'May 21 – Jun 20', 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300'],
        'cancer' => ['Kark', 'Jun 21 – Jul 22', 'bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300'],
        'leo' => ['Singh', 'Jul 23 – Aug 22', 'bg-orange-50 dark:bg-orange-950/40 text-orange-700 dark:text-orange-300'],
        'virgo' => ['Kanya', 'Aug 23 – Sep 22', 'bg-lime-50 dark:bg-lime-950/40 text-lime-700 dark:text-lime-300'],
        'libra' => ['Tula', 'Sep 23 – Oct 22', 'bg-pink-50 dark:bg-pink-950/40 text-pink-700 dark:text-pink-300'],
        'scorpio' => ['Vrishchik', 'Oct 23 – Nov 21', 'bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-300'],
        'sagittarius' => ['Dhanu', 'Nov 22 – Dec 21', 'bg-amber-100/70 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300'],
        'capricorn' => ['Makar', 'Dec 22 – Jan 19', 'bg-slate-100 dark:bg-slate-800/60 text-slate-700 dark:text-slate-200'],
        'aquarius' => ['Kumbh', 'Jan 20 – Feb 18', 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300'],
        'pisces' => ['Meen', 'Feb 19 – Mar 20', 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300'],
    ];
    $rawHeading = trim((string) preg_replace('/\s+/', ' ', str_replace('{date}', '', $translation->h1 ?: $translation->title)));
    if ($pagePeriod === 'daily' && empty($singleSign) && strtolower($rawHeading) === 'daily horoscope') {
        $rawHeading = "Today's Horoscope";
    }
    $words = explode(' ', $rawHeading);
    $firstWord = array_shift($words) ?: "Today's";
    $restHeading = implode(' ', $words);
@endphp

<!-- Airy Open Hero with Subtle Gold Zodiac Wheel Watermark -->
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

<!-- 6x2 Clean Zodiac Grid with Custom Vector SVG Icons (NO Emoji Squares!) -->
@if(empty($singleSign))
<section class="mb-12">
    <div class="mb-5">
        <h2 class="type-h2-26 text-slate-900 dark:text-white">Read Your Daily Horoscope by choosing your Zodiac Sign</h2>
        <p class="type-body-13 text-slate-500 dark:text-amber-100/60 mt-1">Read today's prediction for all 12 zodiac signs.</p>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @php
            $signBasePath = rtrim($currentPath, '/');
            if (!empty($singleSign) && str_ends_with($signBasePath, '/' . $singleSign)) {
                $signBasePath = dirname($signBasePath);
            }
        @endphp
        @foreach($signMeta as $sign => $sm)
        <a href="{{ $signBasePath }}/{{ $sign }}"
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

<!-- 2-Column Main + Crisp White Chevron Sidebar Cards -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- Main Column -->
    <div class="lg:col-span-8 space-y-10">

        @if(!empty($singleSign) && !empty($horoscope))
            @php $sm = $signMeta[$singleSign] ?? [ucfirst($singleSign), '', 'bg-amber-50 text-surya-red']; @endphp
            <!-- Horizontal Timeframe Tabs Matching AstroTalk -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                @foreach([
                    ['/horoscope/yesterday-horoscope/' . $singleSign, 'Yesterday'],
                    ['/horoscope/daily-horoscope/' . $singleSign, 'Daily'],
                    ['/horoscope/tomorrow-horoscope/' . $singleSign, 'Tomorrow'],
                    ['/horoscope/weekly-horoscope', 'Weekly'],
                    ['/horoscope/monthly-horoscope', 'Monthly'],
                    ['/horoscope/yearly-horoscope', 'Yearly'],
                    ['/horoscope/yearly-horoscope-2027', 'Horoscope 2027'],
                ] as [$tUrl, $tLabel])
                    @php $tActive = $currentPath === $tUrl; @endphp
                    <a href="{{ $tUrl }}" class="px-4 py-2 rounded-full whitespace-nowrap shrink-0 border type-button-12 transition {{ $tActive ? 'bg-surya-red text-white border-surya-red shadow-sm' : 'bg-white dark:bg-[#25101A]/85 border-stone-200 dark:border-white/10 text-slate-700 dark:text-amber-100 hover:border-surya-gold' }}">{{ $tLabel }}</a>
                @endforeach
            </div>
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-5 mb-5 border-b border-stone-100 dark:border-white/10">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full {{ $sm[2] }} border border-surya-gold/30 flex items-center justify-center">
                            <x-seo-zodiac-icon :sign="$singleSign" class="w-9 h-9" />
                        </div>
                        <div>
                            <h2 class="type-h2-26 text-slate-900 dark:text-white">{{ ucfirst($singleSign) }} <span class="type-caption-13-500 text-surya-gold">({{ $sm[0] }})</span></h2>
                            <p class="type-caption-12-400 text-slate-500 dark:text-amber-100/60">{{ $sm[1] }} · {{ ucfirst($horoscope['period'] ?? 'daily') }}</p>
                        </div>
                    </div>
                    <span class="px-3.5 py-1 rounded-full bg-amber-50 dark:bg-white/10 border border-amber-200/70 dark:border-white/10 type-caption-12-500 type-numeric text-slate-700 dark:text-amber-100">{{ $todayLabel }}</span>
                </div>
                @php
                    $hd = is_array($horoscope['data'] ?? null) ? $horoscope['data'] : [];
                    $hc = is_array($horoscope['content'] ?? null) ? $horoscope['content'] : [];
                    $overviewText = $horoscope['prediction'] ?? ($hc['overview'] ?? ($hd['overview'] ?? 'Reading will appear once published.'));
                    $signBasePath = rtrim($currentPath, '/');
                    if (str_ends_with($signBasePath, '/' . $singleSign)) {
                        $signBasePath = dirname($signBasePath);
                    }
                    $pillars = array_filter([
                        'Love' => $hc['love'] ?? ($hd['love'] ?? null),
                        'Career' => $hc['career'] ?? ($hd['career'] ?? null),
                        'Finance' => $hc['finance'] ?? ($hd['finance'] ?? null),
                        'Health' => $hc['health'] ?? ($hd['health'] ?? null),
                    ]);
                    $luckyNum = $hc['lucky_number'] ?? ($hd['lucky_number'] ?? null);
                    $luckyColor = $hc['lucky_color'] ?? ($hd['lucky_color'] ?? null);
                    $mood = $hc['mood'] ?? ($hd['mood'] ?? null);
                @endphp
                <h3 class="type-large-body-18-600 text-slate-900 dark:text-white mb-2">{{ $horoscope['headline'] ?? ucfirst($singleSign) . ' Reading' }}</h3>
                <p class="type-body-15 text-slate-700 dark:text-amber-100/90">{{ $overviewText }}</p>

                @if($luckyNum || $luckyColor || $mood)
                <div class="grid grid-cols-3 gap-3 mt-5 pt-5 border-t border-stone-100 dark:border-white/10">
                    @if($mood)
                    <div class="rounded-2xl bg-stone-50 dark:bg-white/5 p-3 text-center">
                        <div class="type-small-10 uppercase text-surya-gold">Mood</div>
                        <div class="type-subheading-14 text-slate-900 dark:text-white mt-0.5">{{ $mood }}</div>
                    </div>
                    @endif
                    @if($luckyNum)
                    <div class="rounded-2xl bg-stone-50 dark:bg-white/5 p-3 text-center">
                        <div class="type-small-10 uppercase text-surya-gold">Lucky No.</div>
                        <div class="type-subheading-14 type-numeric text-slate-900 dark:text-white mt-0.5">{{ $luckyNum }}</div>
                    </div>
                    @endif
                    @if($luckyColor)
                    <div class="rounded-2xl bg-stone-50 dark:bg-white/5 p-3 text-center">
                        <div class="type-small-10 uppercase text-surya-gold">Lucky Color</div>
                        <div class="type-subheading-14 text-slate-900 dark:text-white mt-0.5">{{ $luckyColor }}</div>
                    </div>
                    @endif
                </div>
                @endif

                @if(!empty($pillars))
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5">
                    @foreach($pillars as $pTitle => $pText)
                    <div class="rounded-2xl bg-amber-50/50 dark:bg-white/5 border border-amber-200/50 dark:border-white/10 p-4">
                        <div class="type-caption-12 uppercase text-surya-red dark:text-surya-gold mb-1">{{ $pTitle }}</div>
                        <p class="type-body-13 text-slate-700 dark:text-amber-100/85">{{ $pText }}</p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div>
                <h3 class="type-large-body-18-600 text-slate-900 dark:text-white mb-4">Check Another Zodiac Sign</h3>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                    @foreach($signMeta as $sKey => $sInfo)
                        <a href="{{ $signBasePath }}/{{ $sKey }}"
                           class="p-3 rounded-2xl text-center border transition {{ $sKey === $singleSign ? 'bg-surya-red text-white border-surya-red shadow' : 'bg-white dark:bg-[#25101A]/85 border-stone-200/80 dark:border-surya-red/30 text-slate-800 dark:text-amber-100 hover:border-surya-gold' }}">
                            <div class="flex justify-center mb-1"><x-seo-zodiac-icon :sign="$sKey" class="w-6 h-6" /></div>
                            <div class="type-caption-12-600">{{ ucfirst($sKey) }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Today's Horoscope for Different Areas of Life (2x2 Pastel Cards Matching AstroTalk!) -->
        <section>
            <div class="mb-5">
                <h2 class="type-h2-26 text-slate-900 dark:text-white">Today's Horoscope for Different Areas of Life</h2>
                <p class="type-body-13 text-slate-500 dark:text-amber-100/60 mt-1">See how today shapes up across the areas that matter most.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([
                    ['/horoscope/daily-love-horoscope', 'Love horoscope', 'How the planets colour romance, connection and matters of the heart today.', 'fa-heart', 'bg-rose-50/80 dark:bg-rose-950/25 border-rose-200/70 dark:border-rose-900/40', 'bg-white dark:bg-rose-900/40 text-rose-500'],
                    ['/horoscope/daily-career-horoscope', 'Career horoscope', 'Where the day\'s energy supports ambition, work and professional moves.', 'fa-briefcase', 'bg-amber-50/80 dark:bg-amber-950/25 border-amber-200/70 dark:border-amber-900/40', 'bg-white dark:bg-amber-900/40 text-amber-600'],
                    ['/horoscope/daily-finance-horoscope', 'Money horoscope', 'Guidance on finances, spending and the money decisions that matter.', 'fa-wallet', 'bg-emerald-50/80 dark:bg-emerald-950/25 border-emerald-200/70 dark:border-emerald-900/40', 'bg-white dark:bg-emerald-900/40 text-emerald-600'],
                    ['/horoscope/daily-health-horoscope', 'Health horoscope', 'What the stars suggest for your energy, rest and wellbeing today.', 'fa-shield-heart', 'bg-slate-50/90 dark:bg-slate-800/40 border-slate-200/80 dark:border-slate-700/50', 'bg-white dark:bg-slate-700/60 text-sky-600 dark:text-sky-300'],
                ] as [$lUrl, $lTitle, $lDesc, $lIcon, $cardCls, $iconCls])
                <a href="{{ $lUrl }}" class="group flex items-center gap-4 p-5 rounded-2xl border {{ $cardCls }} hover:shadow-md transition-all">
                    <div class="w-12 h-12 rounded-full {{ $iconCls }} flex items-center justify-center text-lg shadow-sm shrink-0">
                        <i class="fa-solid {{ $lIcon }}"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="type-subheading-14 text-slate-900 dark:text-white">{{ $lTitle }}</h3>
                        <p class="type-body-13 text-slate-600 dark:text-amber-100/70 mt-1">{{ $lDesc }}</p>
                    </div>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:text-surya-red group-hover:translate-x-0.5 transition shrink-0"></i>
                </a>
                @endforeach
            </div>
        </section>

        <!-- You May Also Like (3-Column Horizontal Feature Cards Matching AstroTalk!) -->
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

        <!-- Inline Long-Form SEO Guide Directly Under 'You may also like' (Zero Empty Gap!) -->
        @if(!empty($translation->body_html))
        <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
            {!! $translation->body_html !!}
        </article>
        @endif

        <!-- Horoscope Guides (3x2 Chevron Pill Grid Matching AstroTalk!) -->
        <section>
            <h2 class="type-h2-26 text-slate-900 dark:text-white mb-4">Horoscope Guides</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach([
                    ['/horoscope/daily-horoscope', 'How to Read Your Daily Horoscope'],
                    ['/rashi-calculator', 'Sun Sign vs Moon Sign Horoscope'],
                    ['/panchang/today', 'Using Panchang with Daily Horoscope'],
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

    <!-- Right Sticky Sidebar (Clean White Rounded Chevron Cards + Experts Card!) -->
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        <!-- MORE HOROSCOPES -->
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">More Horoscopes</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/horoscope/daily-horoscope', 'Daily Horoscope'],
                    ['/horoscope/tomorrow-horoscope', "Tomorrow's Horoscope"],
                    ['/horoscope/yesterday-horoscope', "Yesterday's Horoscope"],
                    ['/horoscope/weekly-horoscope', 'Weekly Horoscope'],
                    ['/horoscope/monthly-horoscope', 'Monthly Horoscope'],
                    ['/horoscope/yearly-horoscope', 'Yearly Horoscope'],
                    ['/horoscope/yearly-horoscope-2027', 'Yearly Horoscope 2027'],
                ] as [$hUrl, $hLbl])
                    @php $isActive = $currentPath === $hUrl; @endphp
                    <li>
                        <a href="{{ $hUrl }}"
                           class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ $isActive ? 'bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/50 text-surya-red dark:text-surya-gold type-subheading-14' : 'text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                            <span>{{ $hLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] {{ $isActive ? 'text-surya-gold' : 'text-slate-400' }}"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- MORE TODAY (Panchang Links) -->
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">More Today</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/panchang/today', 'Today Panchang'],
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

        <!-- Talk to Horoscope Experts Card (Real DB Astrologers!) -->
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Horoscope experts</h3>
            <div class="space-y-3">
                @foreach($sidebarAstrologers as $exp)
                @php
                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                    $expPhoto = $exp->profile_photo_url ?? null;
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
                        <div class="type-caption-12 text-slate-900 dark:text-white truncate">{{ $expName }}</div>
                        <div class="type-small-10 text-slate-500 dark:text-amber-100/60 truncate">Vedic Astrology Specialist</div>
                    </div>
                    <a href="/chat-with-astrologer" class="px-3 py-1.5 rounded-lg bg-white dark:bg-white/10 border border-emerald-500/60 text-emerald-700 dark:text-emerald-300 type-button-12 hover:bg-emerald-50 transition shrink-0">Chat</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </aside>

</div>
@endsection
