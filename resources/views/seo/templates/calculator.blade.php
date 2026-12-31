@extends('seo.layouts.app')

@section('inline_seo_body', '1')

@section('content')
<style>
    #calc-tool select {
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238B0D31' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.8rem center !important;
        background-size: 13px 13px !important;
        padding-right: 2.25rem !important;
    }
    .dark #calc-tool select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23C99A5B' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    }
</style>
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $currentPath = '/' . ltrim(request()->path(), '/');
    $baseCalcPath = '/' . ltrim($translation->slug ?: preg_replace('#/report$#', '', ltrim(request()->path(), '/')), '/');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));

    $hWords = explode(' ', $heading ?: 'Free Astrology Calculator');
    $hSplit = count($hWords) >= 3 ? 2 : 1;
    $hFirst = implode(' ', array_slice($hWords, 0, $hSplit));
    $hRest = implode(' ', array_slice($hWords, $hSplit));

    $needsTime = in_array($calculatorKey ?? '', [
        'rashi', 'ascendant', 'rising-sign', 'nakshatra', 'dasha',
        'birth-chart', 'mangal-dosh', 'sade-sati', 'kaal-sarp',
        'atmakaraka', 'ishta-devata', 'transit-chart', 'moon-phase',
    ], true);
    $isMoonPhase = ($calculatorKey ?? '') === 'moon-phase';
    $isIshta = ($calculatorKey ?? '') === 'ishta-devata';
    $isTransit = ($calculatorKey ?? '') === 'transit-chart';
    $isAtmakaraka = ($calculatorKey ?? '') === 'atmakaraka';
    $isMulank = ($calculatorKey ?? '') === 'mulank';
    $isAge = ($calculatorKey ?? '') === 'age';
    $isLuckyName = ($calculatorKey ?? '') === 'lucky-name';
    $usesCityAutocomplete = $isMoonPhase || $isIshta || $isTransit || $isAtmakaraka;
    $isFlames = ($calculatorKey ?? '') === 'flames';
    $isFriendship = ($calculatorKey ?? '') === 'friendship';
    $isLove = ($calculatorKey ?? '') === 'love';
    $isFlamesReport = $isFlames && !empty($isReportPage) && !empty($calcResult['flames_report']);
    $isFriendshipReport = $isFriendship && !empty($isReportPage) && !empty($calcResult['friendship_report']);
    $isIshtaReport = $isIshta && !empty($isReportPage) && !empty($calcResult['ishta_devata_report']);
    $isTransitReport = $isTransit && !empty($isReportPage) && !empty($calcResult['transit_report']);
    $isMulankReport = $isMulank && !empty($isReportPage) && !empty($calcResult['mulank_report']);
    $isAgeReport = $isAge && !empty($isReportPage) && !empty($calcResult['age_report']);
    $isLuckyNameReport = $isLuckyName && !empty($isReportPage) && !empty($calcResult['lucky_name_report']);
    $isLoveReport = $isLove && !empty($isReportPage) && !empty($calcResult['love_report']);

    $isNameCalc = in_array($calculatorKey ?? '', ['name-numerology', 'chaldean-numerology', 'lucky-name', 'business-name', 'baby-name'], true);
    $isNumberCalc = in_array($calculatorKey ?? '', ['mobile-number', 'vehicle-number'], true);
    $isPairCalc = in_array($calculatorKey ?? '', ['love', 'flames', 'friendship', 'name-compatibility'], true);

    $faqSlug = $translation->slug ?: 'calculators';
    $hasSpecificFaqs = false;
    try {
        $hasSpecificFaqs = \App\Models\SeoPageFaq::where('page_key', $faqSlug)->where('is_active', true)->exists();
    } catch (\Throwable) {
    }
    $resolvedFaqKey = $hasSpecificFaqs ? $faqSlug : 'calculators';

    $allCalculators = [
        ['/love-calculator', 'Love Calculator'],
        ['/atmakaraka-and-darakaraka-calculator', 'Atmakaraka & Darakaraka'],
        ['/name-numerology-calculator', 'Numerology Calculator'],
        ['/sun-sign-calculator', 'Sun Sign Calculator'],
        ['/rising-ascendant-sign-calculator', 'Rising Sign Calculator'],
        ['/rashi-moon-sign-calculator', 'Rashi Calculator'],
        ['/dasha-calculator', 'Dasha Calculator'],
        ['/nakshatra-birth-star-calculator', 'Nakshatra Calculator'],
        ['/mangal-dosha-calculator', 'Mangal Dosha Calculator'],
        ['/shani-sade-sati-calculator', 'Shani Sade Sati Calculator'],
        ['/moon-phase-calculator', 'Moon Phase Calculator'],
        ['/birth-natal-chart-calculator', 'Birth/Natal Chart'],
        ['/flames-calculator', 'Flames Calculator'],
        ['/lucky-vehicle-number-calculator', 'Lucky Vehicle Number'],
        ['/friendship-calculator', 'Friendship Calculator'],
        ['/kaal-sarp-dosh-calculator', 'Kaal Sarp Dosh'],
        ['/ishta-devata-calculator', 'Ishta Devata Calculator'],
        ['/lo-shu-grid-calculator', 'Lo Shu Grid Calculator'],
        ['/transit-chart-calculator', 'Transit Chart Calculator'],
        ['/name-compatibility-calculator', 'Name Compatibility'],
        ['/mulank-calculator', 'Mulank Calculator'],
        ['/destiny-number-calculator', 'Destiny Number'],
        ['/age-calculator', 'Age Calculator'],
        ['/mobile-number-numerology-calculator', 'Mobile Number Numerology'],
        ['/lucky-name-numerology-calculator', 'Lucky Name Numerology'],
    ];
@endphp

<!-- Compact Astrotalk-Parity Hero Banner -->
@if(!$isFlamesReport && !$isFriendshipReport && !$isIshtaReport && !$isTransitReport && !$isMulankReport && !$isAgeReport && !$isLuckyNameReport && !$isLoveReport)
<section class="relative mb-6 rounded-2xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/50 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-5 py-4 sm:px-6 sm:py-5 shadow-sm overflow-hidden">
    <svg class="hidden md:block absolute -right-12 -top-12 w-56 h-56 text-surya-gold/20 animate-spin-slow pointer-events-none select-none" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.9">
        <circle cx="100" cy="100" r="95" /><circle cx="100" cy="100" r="70" /><circle cx="100" cy="100" r="32" />
    </svg>
    <div class="relative z-10 max-w-3xl" x-data="{ expandDesc: false }">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100/80 dark:bg-surya-gold/15 border border-amber-300/70 dark:border-surya-gold/30 text-amber-900 dark:text-amber-200 text-[11px] font-semibold mb-2">
            <i class="fa-solid fa-calculator text-[10px]"></i> Free Instant Vedic Tool
        </span>
        <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
            {{ $hFirst }} @if($hRest)<span class="surya-headline-gradient">{{ $hRest }}</span>@endif
        </h1>
        @if($heroSubtitle !== '')
            <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-2 leading-snug" :class="expandDesc ? '' : 'line-clamp-2'">
                {{ $heroSubtitle }}
            </p>
            @if(strlen($heroSubtitle) > 180)
                <button type="button" @click="expandDesc = !expandDesc" class="mt-1 text-xs font-semibold text-surya-red dark:text-surya-gold hover:underline cursor-pointer">
                    <span x-text="expandDesc ? 'Show less' : '...Read more'"></span>
                </button>
            @endif
        @endif
    </div>
</section>
@endif

@if($isLoveReport)
    @php
        $lr = $calcResult['love_report'];
        $lrScore = (int) $lr['score'];
        $lrDashOffset = round(251.2 * (1 - ($lrScore / 100)), 1);
        $lrNeedleDeg = round(-90 + ($lrScore * 1.8), 1);
        $lrTierClass = match($lr['tone'] ?? 'growing') {
            'soulmate' => 'bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-900/40 dark:text-rose-200 dark:border-rose-700/60',
            'promising' => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-900/40 dark:text-amber-200 dark:border-amber-700/60',
            'growing' => 'bg-sky-100 text-sky-700 border-sky-200 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700/60',
            default => 'bg-stone-100 text-slate-700 border-stone-200 dark:bg-white/10 dark:text-amber-100 dark:border-white/20',
        };
    @endphp
    <div class="max-w-5xl mx-auto space-y-6">
        <div>
            <a href="{{ $baseCalcPath }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-amber-100/80 hover:text-surya-red dark:hover:text-surya-gold transition">
                <i class="fa-solid fa-arrow-left text-[11px]"></i> Back to Calculator
            </a>
        </div>

        <!-- Score Gauge Card -->
        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/35 rounded-3xl p-6 sm:p-10 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-11 gap-6 items-center">
                <!-- Person 1 -->
                <div class="md:col-span-3 flex flex-col items-center gap-2.5">
                    <div class="w-20 h-20 rounded-full bg-rose-50 dark:bg-rose-950/40 border-2 border-rose-200 dark:border-rose-700/60 flex items-center justify-center text-3xl text-surya-red dark:text-rose-300 shadow-xs">
                        <i class="fa-solid {{ ($lr['g1'] ?? 'male') === 'female' ? 'fa-person-dress' : 'fa-person' }}"></i>
                    </div>
                    <span class="px-4 py-1 rounded-full bg-rose-50 dark:bg-white/10 border border-rose-200/80 dark:border-white/15 text-sm font-bold text-slate-900 dark:text-white">{{ $lr['first_name'] }}</span>
                </div>

                <!-- Center Semi-Circular Gauge -->
                <div class="md:col-span-5 flex flex-col items-center">
                    <div class="relative w-64 h-36">
                        <svg viewBox="0 0 200 112" class="w-full h-full overflow-visible">
                            <defs>
                                <linearGradient id="loveReportGauge" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#E11D48"/>
                                    <stop offset="55%" stop-color="#EC4899"/>
                                    <stop offset="100%" stop-color="#C99A5B"/>
                                </linearGradient>
                            </defs>
                            <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="rgba(225,29,72,0.12)" stroke-width="18" stroke-linecap="round"/>
                            <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="url(#loveReportGauge)" stroke-width="18" stroke-linecap="round"
                                  stroke-dasharray="251.2" stroke-dashoffset="{{ $lrDashOffset }}"/>
                            <g transform="translate(100,100) rotate({{ $lrNeedleDeg }})">
                                <line x1="0" y1="0" x2="0" y2="-62" stroke="#8B0D31" stroke-width="3.5" stroke-linecap="round"/>
                                <circle cx="0" cy="0" r="6" fill="#8B0D31" stroke="#fff" stroke-width="2"/>
                            </g>
                        </svg>
                        <div class="flex items-center justify-between text-[10px] font-semibold text-slate-400 px-2 -mt-2">
                            <span>0%</span><span>100%</span>
                        </div>
                    </div>
                    <div class="text-4xl font-extrabold type-numeric text-surya-red dark:text-surya-gold mt-1">{{ $lrScore }}%</div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500 dark:text-amber-200/70 mt-0.5">Love Score</div>
                </div>

                <!-- Person 2 -->
                <div class="md:col-span-3 flex flex-col items-center gap-2.5">
                    <div class="w-20 h-20 rounded-full bg-amber-50 dark:bg-surya-gold/15 border-2 border-amber-200 dark:border-surya-gold/50 flex items-center justify-center text-3xl text-surya-gold shadow-xs">
                        <i class="fa-solid {{ ($lr['g2'] ?? 'female') === 'male' ? 'fa-person' : 'fa-person-dress' }}"></i>
                    </div>
                    <span class="px-4 py-1 rounded-full bg-amber-50 dark:bg-white/10 border border-amber-200/80 dark:border-white/15 text-sm font-bold text-slate-900 dark:text-white">{{ $lr['second_name'] }}</span>
                </div>
            </div>
        </div>

        <!-- Tier & Interpretation Card -->
        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-7 shadow-sm text-center space-y-3">
            <span class="inline-block px-4 py-1.5 rounded-full border text-xs font-extrabold {{ $lrTierClass }}">{{ $lrScore }}% — {{ $lr['tier'] }}</span>
            <p class="text-sm sm:text-[15px] text-slate-700 dark:text-amber-100/85 max-w-2xl mx-auto leading-relaxed">{{ $lr['message'] }}</p>
            <p class="text-[11px] text-slate-400 dark:text-amber-100/50">{{ $calcResult['disclaimer'] ?? 'For entertainment purposes only.' }}</p>
        </div>

        <!-- Consultation CTA Card -->
        <div class="rounded-3xl p-6 sm:p-8 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-6" style="background: linear-gradient(135deg, #5d0a22 0%, #8B0D31 55%, #b52b4f 100%);">
            <div class="space-y-2 text-center md:text-left max-w-xl">
                <span class="inline-block px-3 py-0.5 rounded-full bg-surya-gold text-slate-950 text-[10px] font-extrabold uppercase tracking-wider">Limited-Time Offer</span>
                <h2 class="text-xl sm:text-2xl font-extrabold">Have Questions About Your Score?</h2>
                <p class="text-xs sm:text-sm text-rose-50/90 leading-relaxed">Ask our verified Vedic love astrologers what your numbers mean, where harmony flows, and how to nurture lasting closeness. Your first chat is free.</p>
                <div class="pt-2">
                    <a href="/chat-with-astrologer" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-extrabold shadow-sm transition">
                        Start a Free Chat &rarr;
                    </a>
                </div>
            </div>
            @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
            <div class="flex items-center -space-x-3 shrink-0">
                @foreach($sidebarAstrologers->take(4) as $ctaExp)
                    @if(!empty($ctaExp->profile_photo_url))
                        <img src="{{ $ctaExp->profile_photo_url }}" alt="{{ $ctaExp->display_name ?? $ctaExp->user?->name ?? 'Astrologer' }}" class="w-12 h-12 rounded-full object-cover border-2 border-surya-gold shadow-sm">
                    @else
                        <div class="w-12 h-12 rounded-full bg-white/15 border-2 border-surya-gold flex items-center justify-center text-sm font-bold text-surya-gold">
                            {{ strtoupper(substr($ctaExp->display_name ?? $ctaExp->user?->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                @endforeach
            </div>
            @endif
        </div>

        <!-- Talk to Love Experts Grid -->
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white">Talk to Love Experts</h3>
                <a href="/astrologers" class="text-xs font-semibold text-surya-red dark:text-surya-gold hover:underline">View all astrologers &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($sidebarAstrologers->take(8) as $exp)
                    @php
                        $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                        $expPhoto = $exp->profile_photo_url ?? null;
                        $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 5), 1);
                        $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                        $expSkills = is_array($exp->areas_of_expertise) ? implode(', ', array_slice($exp->areas_of_expertise, 0, 2)) : 'Vedic, Love';
                    @endphp
                    <div class="rounded-2xl bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 p-4 shadow-sm flex flex-col gap-3">
                        <div class="flex items-center gap-3">
                            @if($expPhoto)
                                <img src="{{ $expPhoto }}" alt="{{ $expName }}" class="w-12 h-12 rounded-full object-cover border-2 border-emerald-500/80 shrink-0" loading="lazy">
                            @else
                                <div class="w-12 h-12 rounded-full bg-surya-red text-surya-gold border-2 border-emerald-500/80 flex items-center justify-center font-bold shrink-0">{{ strtoupper(substr($expName, 0, 1)) }}</div>
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $expName }}</div>
                                <div class="text-[11px] text-slate-500 dark:text-amber-100/60 truncate">{{ $expSkills }}</div>
                                <div class="text-[11px] text-amber-600 dark:text-amber-300 font-semibold mt-0.5"><i class="fa-solid fa-star text-[9px]"></i> {{ $expRating }} @if($expRate)<span class="text-slate-400">·</span> ₹{{ (int) $expRate }}/min @endif</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="/chat-with-astrologer" class="text-center py-1.5 rounded-xl border border-emerald-500/70 text-emerald-700 dark:text-emerald-300 text-xs font-semibold hover:bg-emerald-50 dark:hover:bg-emerald-950/30 transition">Chat</a>
                            <a href="/talk-to-astrologer" class="text-center py-1.5 rounded-xl border border-surya-gold/70 text-surya-red dark:text-surya-gold text-xs font-semibold hover:bg-amber-50 dark:hover:bg-white/5 transition">Call</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
@else
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    <!-- Main Column -->
    <div class="lg:col-span-8 space-y-6">
        @if(!empty($calcSupported))
            @if(!empty($calcErrors) && $calcErrors->any())
                <div class="rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 p-4 type-caption-12-400 text-rose-800 dark:text-rose-200">
                    <div class="font-semibold mb-1">Please check your input:</div>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($calcErrors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!empty($errors) && $errors->any())
                <div class="rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 p-4 type-caption-12-400 text-rose-800 dark:text-rose-200">
                    <div class="font-semibold mb-1">Please check your input:</div>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Calculator Input Card -->
            @if(!(!empty($isReportPage) && !empty($calcResult)))
            <form id="calc-tool" method="POST" action="{{ $baseCalcPath }}/report" @if($isLove) x-data="{ loveSubmitting: false, lovePct: 0, loveStep: 0, firstInit: 'R', secondInit: 'P', pairLabel: '', startLoveAnim(e) { const f = e.target; const n1 = (f.first_name?.value || '').trim(); const n2 = (f.second_name?.value || '').trim(); if (!n1 || !n2) return; e.preventDefault(); this.firstInit = n1.charAt(0).toUpperCase(); this.secondInit = n2.charAt(0).toUpperCase(); this.pairLabel = n1 + ' & ' + n2; this.loveSubmitting = true; this.lovePct = 12; this.loveStep = 0; const t = setInterval(() => { this.lovePct = Math.min(98, this.lovePct + 7); this.loveStep = Math.min(3, Math.floor(this.lovePct / 25)); }, 110); setTimeout(() => { clearInterval(t); this.lovePct = 100; f.submit(); }, 1500); } }" @submit="startLoveAnim($event)" @endif class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-7 shadow-sm space-y-5">
                @if($isLove)
                <template x-teleport="body">
                    <div x-show="loveSubmitting" x-cloak class="fixed inset-0 z-[9999] flex flex-col items-center justify-center p-6 text-white text-center" style="background: radial-gradient(circle at 50% 40%, #6b0f2a 0%, #2b0713 65%, #140308 100%);">
                        <div class="w-32 h-32 rounded-full border-4 border-surya-gold/30 relative flex items-center justify-center mb-5 shadow-2xl">
                            <div class="absolute inset-0 rounded-full border-4 border-surya-gold border-t-transparent animate-spin"></div>
                            <span class="text-2xl font-extrabold tracking-wide"><span x-text="firstInit"></span> <span class="text-rose-400">♥</span> <span x-text="secondInit"></span></span>
                        </div>
                        <div class="text-4xl font-extrabold type-numeric text-surya-gold mb-1" x-text="lovePct + '%'"></div>
                        <div class="text-lg font-bold mb-5" x-text="pairLabel"></div>
                        <div class="space-y-1.5 text-xs text-rose-100/85">
                            <div :class="loveStep >= 0 ? 'text-white font-semibold' : 'opacity-40'">Aligning your stars...</div>
                            <div :class="loveStep >= 1 ? 'text-white font-semibold' : 'opacity-40'">Reading Venus &amp; the 7th house...</div>
                            <div :class="loveStep >= 2 ? 'text-white font-semibold' : 'opacity-40'">Weighing naam-milan letters...</div>
                            <div :class="loveStep >= 3 ? 'text-surya-gold font-bold' : 'opacity-40'">Sealing your compatibility score...</div>
                        </div>
                    </div>
                </template>
                @endif
                @csrf
                @if($isMoonPhase || $isIshta || $isTransit || $isAtmakaraka)
                    <div class="flex items-center gap-2.5 pb-1">
                        <span class="w-8 h-8 rounded-full bg-surya-red/10 dark:bg-surya-gold/15 border border-surya-gold/40 text-surya-red dark:text-surya-gold flex items-center justify-center text-sm shrink-0">
                            <i class="fa-solid {{ $isIshta ? 'fa-hands-praying' : ($isTransit ? 'fa-satellite' : ($isAtmakaraka ? 'fa-sun' : 'fa-moon')) }}"></i>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white leading-tight">{{ $isIshta ? 'Calculate your Ishta Devata here' : ($isTransit ? 'Calculate Your Transit Chart here' : ($isAtmakaraka ? 'Calculate your Atmakaraka & Darakaraka here' : 'Calculate the Moon Phase here')) }}</h2>
                            <p class="text-[11px] text-slate-500 dark:text-amber-100/60">Your Birth Details</p>
                        </div>
                    </div>
                @endif
                @if($isLuckyName)
                    @php
                        $todayIst = now('Asia/Kolkata');
                        $lnMonths = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
                        $lnDayOptions = collect(range(1, 31))->map(fn ($d) => ['value' => (string) $d, 'label' => (string) $d])->all();
                        $lnMonthOptions = collect($lnMonths)->map(fn ($mName, $mNum) => ['value' => (string) $mNum, 'label' => $mName])->values()->all();
                        $lnYearOptions = collect(range((int) $todayIst->year, 1927))->map(fn ($y) => ['value' => (string) $y, 'label' => (string) $y])->all();
                        $lnSystemOptions = [
                            ['value' => 'cheiro', 'label' => 'Cheiro'],
                            ['value' => 'chaldean', 'label' => 'Chaldean'],
                            ['value' => 'pythagorean', 'label' => 'Pythagorean'],
                        ];
                    @endphp
                    <div class="space-y-4">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Calculate your Lucky Name Numerology here</h2>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', request('name')) }}" required placeholder="Enter your full name" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                        </div>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Date of Birth <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <x-seo-select name="day" label="Birth Day" placeholder="Select Day" :options="$lnDayOptions" :value="old('day', request('day', ''))" :required="true" />
                                <x-seo-select name="month" label="Birth Month" placeholder="Select Month" :options="$lnMonthOptions" :value="old('month', request('month', ''))" :required="true" />
                                <x-seo-select name="year" label="Birth Year" placeholder="Select Year" :options="$lnYearOptions" :value="old('year', request('year', ''))" :required="true" />
                            </div>
                        </div>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Numerology Type <span class="text-rose-500">*</span></label>
                            <x-seo-select name="system" label="Numerology Type" placeholder="Select Type" :options="$lnSystemOptions" :value="old('system', request('system', 'cheiro'))" :required="true" />
                        </div>
                        <p id="sp-lucky-name-error" class="hidden text-xs font-medium text-rose-600 dark:text-rose-400" role="alert"></p>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const errEl = document.getElementById('sp-lucky-name-error');
                            const form = errEl ? errEl.closest('form') : null;
                            if (!form) return;
                            form.addEventListener('submit', function (e) {
                                const missing = Array.from(form.querySelectorAll('input[data-sp-required="1"]'))
                                    .filter(el => !String(el.value || '').trim());
                                if (missing.length > 0) {
                                    e.preventDefault();
                                    errEl.textContent = 'Please select: ' + missing.map(el => el.dataset.spLabel).join(', ') + '.';
                                    errEl.classList.remove('hidden');
                                } else {
                                    errEl.classList.add('hidden');
                                }
                            });
                        });
                    </script>
                @elseif($isNameCalc)
                    <div class="space-y-4" x-data="{ sys: '{{ old('system', request('system', 'chaldean')) }}' }">
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="fa-regular fa-user text-surya-gold pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm"></i>
                                <input type="text" name="name" value="{{ old('name', request('name')) }}" required placeholder="Enter Name in English Only, e.g. Aarav Sharma" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-10 pr-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
                        </div>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-2">Numerology System</label>
                            <input type="hidden" name="system" :value="sys">
                            <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Numerology system">
                                @foreach([
                                    ['chaldean',    'Cheiro / Chaldean'],
                                    ['pythagorean', 'Pythagorean'],
                                    ['sepharial',   'Sepharial'],
                                    ['modern',      'Modern'],
                                ] as [$sysKey, $sysLabel])
                                    <button type="button" @click="sys='{{ $sysKey }}'"
                                            :class="sys==='{{ $sysKey }}' ? 'bg-surya-gold text-slate-950 border-surya-gold font-bold shadow-xs' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15 hover:border-surya-gold'"
                                            class="px-4 py-2 rounded-full border text-xs font-medium transition cursor-pointer">
                                        {{ $sysLabel }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @elseif($isNumberCalc)
                    <div>
                        <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
                            {{ $calculatorKey === 'mobile-number' ? 'Mobile Number (10 digits)' : 'Vehicle Registration Number (e.g. MH12AB1234)' }}
                        </label>
                        <input type="text" name="value" value="{{ old('value', request('value')) }}" required placeholder="{{ $calculatorKey === 'mobile-number' ? '9876543210' : 'MH12AB1234' }}" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                    </div>
                @elseif($isAge)
                    @php
                        $todayIst = now('Asia/Kolkata');
                        $ageMonths = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
                    @endphp
                    <div class="space-y-5">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Calculate your Age here</h2>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Date of Birth <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <select name="day" aria-label="Birth Day" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Select Day</option>
                                    @for($d = 1; $d <= 31; $d++)
                                        <option value="{{ $d }}" @selected((int) old('day', request('day')) === $d)>{{ $d }}</option>
                                    @endfor
                                </select>
                                <select name="month" aria-label="Birth Month" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Select Month</option>
                                    @foreach($ageMonths as $mNum => $mName)
                                        <option value="{{ $mNum }}" @selected((int) old('month', request('month')) === $mNum)>{{ $mName }}</option>
                                    @endforeach
                                </select>
                                <select name="year" aria-label="Birth Year" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Select Year</option>
                                    @for($y = (int) $todayIst->year; $y >= 1900; $y--)
                                        <option value="{{ $y }}" @selected((int) old('year', request('year')) === $y)>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Current Age or Age as of <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <select name="as_of_day" aria-label="Reference Day" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Select Day</option>
                                    @for($d = 1; $d <= 31; $d++)
                                        <option value="{{ $d }}" @selected((int) old('as_of_day', request('as_of_day', $todayIst->day)) === $d)>{{ $d }}</option>
                                    @endfor
                                </select>
                                <select name="as_of_month" aria-label="Reference Month" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Select Month</option>
                                    @foreach($ageMonths as $mNum => $mName)
                                        <option value="{{ $mNum }}" @selected((int) old('as_of_month', request('as_of_month', $todayIst->month)) === $mNum)>{{ $mName }}</option>
                                    @endforeach
                                </select>
                                <select name="as_of_year" aria-label="Reference Year" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Select Year</option>
                                    @for($y = 2101; $y >= 1900; $y--)
                                        <option value="{{ $y }}" @selected((int) old('as_of_year', request('as_of_year', $todayIst->year)) === $y)>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                @elseif($isMulank)
                    <div class="space-y-4">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Enter Your Details</h2>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', request('name')) }}" required placeholder="Enter Name in English Only" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                        </div>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Date (DD/MM/YYYY) <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <select name="day" aria-label="Day" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Enter your birth date</option>
                                    @for($d = 1; $d <= 31; $d++)
                                        <option value="{{ $d }}" @selected((int) old('day', request('day')) === $d)>{{ $d }}</option>
                                    @endfor
                                </select>
                                <select name="month" aria-label="Month" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Enter your birth month</option>
                                    @foreach([1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'] as $mNum => $mName)
                                        <option value="{{ $mNum }}" @selected((int) old('month', request('month')) === $mNum)>{{ $mName }}</option>
                                    @endforeach
                                </select>
                                <select name="year" aria-label="Year" required class="h-11 appearance-none rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-3 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <option value="">Enter your birth year</option>
                                    @for($y = (int) date('Y'); $y >= 1900; $y--)
                                        <option value="{{ $y }}" @selected((int) old('year', request('year')) === $y)>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                @elseif($isFriendship)
                    <div class="space-y-4">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Calculate your Friendship Compatibility here</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Your Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="first_name" value="{{ old('first_name', request('first_name')) }}" required placeholder="Enter your name" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Your Partner's Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="second_name" value="{{ old('second_name', request('second_name')) }}" required placeholder="Enter your partner's name" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
                        </div>
                    </div>
                @elseif($isFlames)
                    <div class="space-y-4">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Calculate your FLAMES here</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Your Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="first_name" value="{{ old('first_name', request('first_name')) }}" required placeholder="Enter your name" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Your Partner's Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="second_name" value="{{ old('second_name', request('second_name')) }}" required placeholder="Enter your partner's name" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
                        </div>
                    </div>
                @elseif($isPairCalc)
                    <div x-data="{ g1: 'male', g2: 'female' }" class="space-y-4">
                        <div class="flex items-center gap-2 text-surya-red dark:text-surya-gold font-semibold text-sm">
                            <i class="fa-solid fa-heart"></i>
                            <span>{{ $calculatorKey === 'friendship' ? 'Check Your Friendship Bond' : ($calculatorKey === 'flames' ? 'Play the Classic FLAMES Game' : 'Check Your Love Compatibility') }}</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-11 gap-3 items-center">
                            <!-- Person 1 -->
                            <div class="md:col-span-5 rounded-2xl bg-rose-50/50 dark:bg-white/5 border border-rose-200/60 dark:border-white/10 p-4 space-y-3">
                                <div>
                                    <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Your Name</label>
                                    <input type="text" name="first_name" value="{{ old('first_name', request('first_name')) }}" required placeholder="Enter your name, e.g. Aarav" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-rose-300/60">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="hidden" name="g1" :value="g1">
                                    <button type="button" @click="g1='male'" :class="g1==='male' ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-[#120A0E] text-slate-600 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="h-9 rounded-full border text-xs font-semibold transition cursor-pointer"><i class="fa-solid fa-mars mr-1"></i> Male</button>
                                    <button type="button" @click="g1='female'" :class="g1==='female' ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-[#120A0E] text-slate-600 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="h-9 rounded-full border text-xs font-semibold transition cursor-pointer"><i class="fa-solid fa-venus mr-1"></i> Female</button>
                                </div>
                            </div>

                            <!-- Heart Divider -->
                            <div class="md:col-span-1 flex justify-center">
                                <div class="w-11 h-11 rounded-full bg-rose-100 dark:bg-rose-950/60 border-2 border-rose-300 dark:border-rose-700 text-rose-500 flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-heart text-base animate-pulse"></i>
                                </div>
                            </div>

                            <!-- Person 2 -->
                            <div class="md:col-span-5 rounded-2xl bg-rose-50/50 dark:bg-white/5 border border-rose-200/60 dark:border-white/10 p-4 space-y-3">
                                <div>
                                    <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Partner's Name</label>
                                    <input type="text" name="second_name" value="{{ old('second_name', request('second_name')) }}" required placeholder="Enter partner's name, e.g. Diya" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-rose-300/60">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="hidden" name="g2" :value="g2">
                                    <button type="button" @click="g2='male'" :class="g2==='male' ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-[#120A0E] text-slate-600 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="h-9 rounded-full border text-xs font-semibold transition cursor-pointer"><i class="fa-solid fa-mars mr-1"></i> Male</button>
                                    <button type="button" @click="g2='female'" :class="g2==='female' ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-[#120A0E] text-slate-600 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="h-9 rounded-full border text-xs font-semibold transition cursor-pointer"><i class="fa-solid fa-venus mr-1"></i> Female</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="space-y-4" x-data="{ vGender: '{{ old('gender', 'male') }}', unknownTime: {{ old('unknown_time') ? 'true' : 'false' }} }">
                        @if($needsTime)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', request('name')) }}" placeholder="Enter your full name" maxlength="60" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Gender</label>
                                <input type="hidden" name="gender" :value="vGender">
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" @click="vGender='male'" :aria-pressed="vGender==='male'" :class="vGender==='male' ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-[#120A0E] text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="h-11 rounded-xl border text-xs font-semibold transition cursor-pointer"><i class="fa-solid fa-mars mr-1"></i> Male</button>
                                    <button type="button" @click="vGender='female'" :aria-pressed="vGender==='female'" :class="vGender==='female' ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-[#120A0E] text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="h-11 rounded-xl border text-xs font-semibold transition cursor-pointer"><i class="fa-solid fa-venus mr-1"></i> Female</button>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="grid grid-cols-1 {{ $needsTime ? 'sm:grid-cols-2' : '' }} gap-4">
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Date of Birth <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <input type="text" id="calc-dob" name="dob" value="{{ old('dob', request('dob')) }}" required readonly placeholder="Select date of birth" class="w-full h-11 cursor-pointer rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-4 pr-10 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <i class="fa-regular fa-calendar text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2"></i>
                                </div>
                            </div>
                            @if($needsTime)
                            <div class="relative" :class="open ? 'z-50' : 'z-10'" x-data="{
                                open: false, hour: '12', minute: '00', ampm: 'PM',
                                hasValue: {{ old('time', request('time')) ? 'true' : 'false' }},
                                displayText() { return this.hasValue ? `${this.hour}:${this.minute} ${this.ampm}` : ''; },
                                hiddenValue() {
                                    if (!this.hasValue || unknownTime) return '';
                                    let h = parseInt(this.hour, 10);
                                    if (this.ampm === 'PM' && h < 12) h += 12;
                                    if (this.ampm === 'AM' && h === 12) h = 0;
                                    return String(h).padStart(2, '0') + ':' + this.minute;
                                },
                                init() {
                                    const initVal = '{{ old('time', request('time')) }}';
                                    if (initVal && initVal.includes(':')) {
                                        const p = initVal.split(':');
                                        let h = parseInt(p[0], 10);
                                        this.minute = p[1].padStart(2, '0');
                                        this.ampm = h >= 12 ? 'PM' : 'AM';
                                        h = h % 12 || 12;
                                        this.hour = String(h).padStart(2, '0');
                                        this.hasValue = true;
                                    }
                                }
                            }" @click.outside="open = false" @keydown.escape.window="open = false">
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Birth Time <span class="font-normal text-slate-400">(Optional)</span></label>
                                <input type="hidden" name="time" :value="hiddenValue()">
                                <div class="relative">
                                    <button type="button" :disabled="unknownTime" @click="open = !open"
                                            class="w-full h-11 text-left cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-4 pr-10 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40"
                                            :class="hasValue && !unknownTime ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-amber-100/40'">
                                        <span x-text="unknownTime ? 'Unknown birth time' : (hasValue ? displayText() : 'Select birth time')"></span>
                                    </button>
                                    <i class="fa-regular fa-clock text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2"></i>
                                </div>
                                <div x-show="open" x-cloak style="background-color: #ffffff; opacity: 1; z-index: 90;" class="dark:!bg-[#1e0c15] absolute left-0 right-0 sm:right-auto sm:w-72 mt-2 rounded-2xl border border-amber-200 dark:border-surya-gold/40 shadow-2xl p-4">
                                    <div class="flex items-center justify-between pb-2.5 mb-2.5 border-b border-stone-100 dark:border-white/10">
                                        <span class="text-xs font-semibold uppercase text-slate-500">Select Time</span>
                                        <span class="text-sm font-bold type-numeric text-surya-red dark:text-surya-gold" x-text="`${hour}:${minute} ${ampm}`"></span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div>
                                            <div class="text-[10px] font-semibold uppercase text-center text-slate-500 mb-1">Hour</div>
                                            <div class="h-40 overflow-y-auto no-scrollbar space-y-1">
                                                @for($h = 1; $h <= 12; $h++)
                                                    @php $hs = str_pad((string) $h, 2, '0', STR_PAD_LEFT); @endphp
                                                    <button type="button" @click="hour='{{ $hs }}'; hasValue=true" :class="hour==='{{ $hs }}' ? 'bg-surya-red text-white' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-1.5 rounded-lg text-xs font-semibold type-numeric cursor-pointer">{{ $hs }}</button>
                                                @endfor
                                            </div>
                                        </div>
                                        <div>
                                            <div class="text-[10px] font-semibold uppercase text-center text-slate-500 mb-1">Min</div>
                                            <div class="h-40 overflow-y-auto no-scrollbar space-y-1">
                                                @for($m = 0; $m < 60; $m++)
                                                    @php $ms = str_pad((string) $m, 2, '0', STR_PAD_LEFT); @endphp
                                                    <button type="button" @click="minute='{{ $ms }}'; hasValue=true" :class="minute==='{{ $ms }}' ? 'bg-surya-red text-white' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-1.5 rounded-lg text-xs font-semibold type-numeric cursor-pointer">{{ $ms }}</button>
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="flex flex-col">
                                            <div class="text-[10px] font-semibold uppercase text-center text-slate-500 mb-1">Period</div>
                                            <div class="space-y-1.5">
                                                <button type="button" @click="ampm='AM'; hasValue=true" :class="ampm==='AM' ? 'bg-surya-gold text-slate-950 font-bold' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-2 rounded-xl text-xs cursor-pointer">AM</button>
                                                <button type="button" @click="ampm='PM'; hasValue=true" :class="ampm==='PM' ? 'bg-surya-gold text-slate-950 font-bold' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-2 rounded-xl text-xs cursor-pointer">PM</button>
                                            </div>
                                            <button type="button" @click="hasValue=false; open=false" class="mt-auto w-full py-1.5 text-[11px] text-slate-500 hover:text-rose-600 cursor-pointer">Clear</button>
                                        </div>
                                    </div>
                                    <button type="button" @click="hasValue=true; open=false" class="mt-3 w-full py-2 rounded-xl bg-surya-red text-white text-xs font-semibold cursor-pointer">Done</button>
                                </div>
                            </div>
                            @endif
                        </div>

                        @if($needsTime)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                            @if($usesCityAutocomplete)
                            <div class="relative" :class="open ? 'z-50' : 'z-10'" x-data="{
                                query: @js(old('place', request('place', ''))),
                                items: [],
                                open: false,
                                loading: false,
                                timer: null,
                                search() {
                                    clearTimeout(this.timer);
                                    const q = this.query.trim();
                                    if (q.length < 2) { this.items = []; this.open = false; return; }
                                    this.timer = setTimeout(async () => {
                                        this.loading = true;
                                        try {
                                            const res = await fetch('/api/v1/location/search?query=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
                                            const json = await res.json();
                                            this.items = Array.isArray(json.data) ? json.data.slice(0, 6) : [];
                                            this.open = this.items.length > 0;
                                        } catch (_) {
                                            this.items = [];
                                            this.open = false;
                                        } finally {
                                            this.loading = false;
                                        }
                                    }, 280);
                                },
                                pick(item) {
                                    this.query = item.formatted_address || item.display_name || item.name || [item.city, item.state, item.country].filter(Boolean).join(', ');
                                    this.open = false;
                                    this.items = [];
                                }
                            }" @click.outside="open = false">
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Place of Birth <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <i class="fa-solid fa-location-dot text-surya-gold pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                                    <input type="text" name="place" x-model="query" @input="search()" @focus="if(items.length) open = true" autocomplete="off" placeholder="Start typing a city" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-9 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                                    <button type="button" x-show="query.length > 0" @click="query=''; items=[]; open=false" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500 text-sm cursor-pointer" aria-label="Clear place">&times;</button>
                                </div>
                                <div x-show="open" x-cloak class="absolute left-0 right-0 mt-1.5 rounded-2xl bg-white dark:bg-[#1e0c15] border border-amber-200 dark:border-surya-gold/40 shadow-xl overflow-hidden z-40">
                                    <template x-for="(item, idx) in items" :key="idx">
                                        <button type="button" @click="pick(item)" class="w-full text-left px-3.5 py-2.5 text-xs text-slate-700 dark:text-amber-100 hover:bg-amber-50 dark:hover:bg-white/10 border-b border-stone-100 dark:border-white/5 last:border-b-0 flex items-center gap-2 cursor-pointer">
                                            <i class="fa-solid fa-location-dot text-surya-gold/80 text-[10px] shrink-0"></i>
                                            <span class="truncate" x-text="item.formatted_address || item.display_name || item.name || [item.city, item.state, item.country].filter(Boolean).join(', ')"></span>
                                        </button>
                                    </template>
                                </div>
                                <p x-show="loading" x-cloak class="text-[10px] text-slate-400 mt-1">Searching cities...</p>
                            </div>
                            @else
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Place of Birth <span class="font-normal text-slate-400">(City, Country)</span></label>
                                <input type="text" name="place" value="{{ old('place', request('place')) }}" placeholder="e.g. Mumbai, Maharashtra, India" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
                            @endif
                            <label class="inline-flex items-center gap-2 text-xs text-slate-600 dark:text-amber-100/80 cursor-pointer sm:pt-5">
                                <input type="checkbox" name="unknown_time" value="1" x-model="unknownTime" class="rounded border-stone-300 text-surya-red focus:ring-surya-gold">
                                <span>I don't know my exact birth time</span>
                            </label>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-amber-100/60">
                            {{ ($calculatorKey ?? '') === 'dasha'
                                ? 'The Moon’s Nakshatra at your exact birth moment anchors the full 120-year Vimshottari Dasha sequence.'
                                : (($calculatorKey ?? '') === 'mangal-dosh'
                                    ? 'Checks Mars placement in houses 1, 2, 4, 7, 8, and 12 from both Lagna and Moon charts, plus classic cancellation rules.'
                                    : ($isMoonPhase
                                        ? 'Calculates the exact lunar phase, degree sector, illumination percentage, and Vedic Paksha for your birth moment.'
                                        : ($isIshta
                                            ? 'Identifies your birth Nakshatra to reveal both North and South Indian Ishta Devata traditions.'
                                            : ($isTransit
                                                ? 'Generates your North Indian diamond Kundli chart and 9-planet house interpretations.'
                                                : ($isAtmakaraka
                                                    ? 'Exact birth time helps pinpoint precise sidereal planetary degrees to identify your highest-degree Atmakaraka and lowest-degree Darakaraka.'
                                                    : 'Your exact birth time fixes the Lagna — it decides which sign was rising on the eastern horizon.'))))) }}
                        </p>
                        @endif
                    </div>
                    <style>
                        .flatpickr-calendar { background: #ffffff !important; background-color: #ffffff !important; opacity: 1 !important; z-index: 9999 !important; border-radius: 16px; border: 1px solid rgba(201,154,91,0.35); box-shadow: 0 18px 40px -12px rgba(28,19,4,0.22); overflow: hidden; }
                        .flatpickr-calendar.open { opacity: 1 !important; visibility: visible !important; }
                        .flatpickr-calendar .flatpickr-innerContainer,
                        .flatpickr-calendar .flatpickr-rContainer,
                        .flatpickr-calendar .flatpickr-days,
                        .flatpickr-calendar .dayContainer,
                        .flatpickr-calendar .flatpickr-weekdays { background: #ffffff !important; opacity: 1 !important; }
                        .flatpickr-calendar .flatpickr-months { background: #8B0D31 !important; }
                        .flatpickr-calendar .flatpickr-months .flatpickr-month,
                        .flatpickr-calendar .flatpickr-months .flatpickr-prev-month,
                        .flatpickr-calendar .flatpickr-months .flatpickr-next-month { color: #ffffff !important; fill: #ffffff !important; }
                        .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #8B0D31 !important; border-color: #8B0D31 !important; color: #ffffff !important; }
                        .dark .flatpickr-calendar,
                        .dark .flatpickr-calendar .flatpickr-innerContainer,
                        .dark .flatpickr-calendar .flatpickr-rContainer,
                        .dark .flatpickr-calendar .flatpickr-days,
                        .dark .flatpickr-calendar .dayContainer,
                        .dark .flatpickr-calendar .flatpickr-weekdays { background: #1e0c15 !important; color: #fef3c7; border-color: rgba(201,154,91,0.45); }
                        .dark .flatpickr-calendar .flatpickr-weekday { color: #fde68a !important; }
                        .dark .flatpickr-day { color: #fef3c7; }
                        .dark .flatpickr-day:hover { background: rgba(201,154,91,0.2); }
                    </style>
                    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            if (typeof flatpickr !== 'undefined' && document.getElementById('calc-dob')) {
                                flatpickr('#calc-dob', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd F, Y', maxDate: 'today', disableMobile: true, allowInput: false });
                            }
                        });
                    </script>
                @endif

                @if($isFlames || $isFriendship || $isMulank || $isAge || $isLuckyName)
                    <div class="pt-1">
                        <button type="submit" class="w-full py-3.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-sm font-bold shadow-md border border-surya-gold/40 transition cursor-pointer">{{ $isLuckyName ? 'Calculate your Lucky Name Numerology' : ($isAge ? 'Calculate my Age' : ($isMulank ? 'SUBMIT' : ($isFriendship ? 'Calculate our friendship' : 'Calculate FLAMES'))) }}</button>
                    </div>
                @else
                    <div class="flex flex-wrap gap-3 pt-1">
                        <button type="submit" class="px-7 py-3 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-13 font-semibold shadow-md border border-surya-gold/40 transition cursor-pointer">{{ $isMoonPhase ? 'Calculate my Moon Phase' : ($isIshta ? 'Calculate my Ishta Devata' : ($isTransit ? 'Calculate my transit chart' : ($isAtmakaraka ? 'Calculate my Atmakaraka and Darakaraka' : ($isLove ? 'Calculate Love %' : 'Calculate Now')))) }} &rarr;</button>
                        <a href="{{ $baseCalcPath }}" class="px-5 py-3 rounded-full bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/15 text-slate-700 dark:text-amber-100 type-button-13 hover:border-surya-gold transition">Reset</a>
                    </div>
                @endif
            </form>
            @endif

            @if(!empty($calcResult))
                @php
                    $meterScore = null;
                    foreach (['percentage', 'score', 'compatibility_score', 'love_percentage'] as $sk) {
                        if (isset($calcResult[$sk]) && is_numeric($calcResult[$sk])) {
                            $meterScore = min(100, max(0, (int) round((float) $calcResult[$sk])));
                            break;
                        }
                    }
                    $labelMap = [
                        'compound_sum' => 'Compound Number',
                        'single_digit' => 'Core Number',
                        'is_master_number' => 'Master Number',
                        'life_path_number' => 'Life Path Number',
                        'mulank' => 'Mulank (Birth No.)',
                        'bhagyank' => 'Bhagyank (Destiny)',
                        'lucky_number' => 'Lucky Number',
                        'ruling_planet' => 'Ruling Planet',
                        'percentage' => 'Compatibility %',
                        'score' => 'Score',
                        'relationship' => 'Relationship',
                    ];
                @endphp
                @if(!empty($calcResult['lucky_name_report']) && is_array($calcResult['lucky_name_report']))
                    @php
                        $lnr = $calcResult['lucky_name_report'];
                        $lnrTitle = $lnr['name'] . "'s Lucky Name Numerology Report";
                        $lnrIcon = ($lnr['tone'] ?? 'weak') === 'strong' ? 'fa-circle-check text-emerald-600' : (($lnr['tone'] ?? 'weak') === 'moderate' ? 'fa-circle-info text-amber-600' : 'fa-triangle-exclamation text-amber-600');
                    @endphp
                    <div class="space-y-5">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white text-center">{{ $lnrTitle }}</h1>

                        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/40 rounded-3xl p-6 sm:p-8 shadow-sm text-center space-y-6">
                            <div class="space-y-2">
                                <div class="text-5xl font-extrabold type-numeric text-surya-red dark:text-surya-gold leading-none">{{ $lnr['score'] }}%</div>
                                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white inline-flex items-center justify-center gap-2">
                                    <i class="fa-solid {{ $lnrIcon }} text-lg"></i>
                                    <span>{{ $lnr['status_label'] }}</span>
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-amber-100/80 max-w-xl mx-auto leading-relaxed">{{ $lnr['summary'] }}</p>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                                @foreach($lnr['numbers'] as $nb)
                                    <div class="rounded-2xl bg-amber-50/90 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/40 px-3 py-4 flex flex-col justify-between gap-2">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-amber-200/80 leading-tight">{{ $nb['label'] }}</div>
                                        <div class="text-2xl font-extrabold type-numeric text-surya-red dark:text-surya-gold">{{ $nb['value'] }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-4 border-t border-stone-200/80 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
                                <span class="px-3.5 py-1 rounded-full bg-surya-red/10 dark:bg-surya-gold/20 border border-surya-gold/40 text-surya-red dark:text-amber-100 text-xs font-bold">{{ $lnr['system_label'] }}</span>
                                <span class="text-xs font-semibold text-slate-600 dark:text-amber-100/80 inline-flex items-center gap-1.5">
                                    <i class="fa-solid {{ $lnrIcon }}"></i> Compatibility Assessment
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-3" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js($lnrTitle . ' — ' . $lnr['score'] . '% ' . $lnr['status_label'] . ' (' . $lnr['system_label'] . ') ') + shareUrl; if (navigator.share) { navigator.share({ title: @js($lnrTitle), text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="min-w-[200px] px-7 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="min-w-[160px] text-center px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    </div>
                @elseif(!empty($calcResult['age_report']) && is_array($calcResult['age_report']))
                    @php $agr = $calcResult['age_report']; @endphp
                    <div class="space-y-5">
                        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/40 rounded-3xl p-6 sm:p-9 shadow-sm">
                            <div class="grid grid-cols-3 gap-3 sm:gap-5">
                                <div class="rounded-2xl bg-amber-50/90 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/40 px-3 py-6 sm:py-8 text-center">
                                    <div class="text-3xl sm:text-4xl font-extrabold type-numeric text-surya-red dark:text-surya-gold leading-none">{{ $agr['years'] }}</div>
                                    <div class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-amber-100/80 mt-2">Years</div>
                                </div>
                                <div class="rounded-2xl bg-amber-50/90 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/40 px-3 py-6 sm:py-8 text-center">
                                    <div class="text-3xl sm:text-4xl font-extrabold type-numeric text-surya-red dark:text-surya-gold leading-none">{{ $agr['months'] }}</div>
                                    <div class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-amber-100/80 mt-2">Months</div>
                                </div>
                                <div class="rounded-2xl bg-amber-50/90 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/40 px-3 py-6 sm:py-8 text-center">
                                    <div class="text-3xl sm:text-4xl font-extrabold type-numeric text-surya-red dark:text-surya-gold leading-none">{{ $agr['days'] }}</div>
                                    <div class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-amber-100/80 mt-2">Days</div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-3" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js('Exact Age: ' . $agr['years'] . ' Years, ' . $agr['months'] . ' Months, ' . $agr['days'] . ' Days — ') + shareUrl; if (navigator.share) { navigator.share({ title: 'Exact Age Report', text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="min-w-[200px] px-7 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="min-w-[160px] text-center px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    </div>
                @elseif(!empty($calcResult['mulank_report']) && is_array($calcResult['mulank_report']))
                    @php
                        $mlr = $calcResult['mulank_report'];
                        $mlrTitle = !empty($mlr['has_name']) ? ($mlr['name'] . "'s Mulank Report") : 'Your Mulank Report';
                    @endphp
                    <div class="space-y-5">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white text-center">{{ $mlrTitle }}</h1>

                        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/40 rounded-3xl p-7 sm:p-10 shadow-sm text-center max-w-xl mx-auto space-y-4">
                            <div class="w-24 h-24 rounded-full mx-auto flex items-center justify-center text-4xl font-extrabold type-numeric text-white shadow-lg border-4 border-surya-gold/60"
                                 style="background: linear-gradient(135deg, #8B0D31 0%, #b52b4f 60%, #C99A5B 100%);">
                                {{ $mlr['number'] }}
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-surya-gold">Mulank Number</h3>
                                <h5 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white">{{ $mlr['archetype'] }}</h5>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-amber-100/85 leading-relaxed max-w-md mx-auto">{{ $mlr['description'] }}</p>
                        </div>

                        <div class="flex flex-col items-center gap-3" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js($mlrTitle . ' — Mulank ' . $mlr['number'] . ' (' . $mlr['archetype'] . ') ') + shareUrl; if (navigator.share) { navigator.share({ title: @js($mlrTitle), text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="min-w-[200px] px-7 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="min-w-[160px] text-center px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    </div>
                @elseif(!empty($calcResult['transit_report']) && is_array($calcResult['transit_report']))
                    @php
                        $tr = $calcResult['transit_report'];
                        $trTitle = !empty($tr['has_name']) ? ($tr['name'] . "'s Transit Chart Analysis") : 'Your Transit Chart Analysis';
                        $trH = $tr['houses'];
                        $chartCoords = [
                            1  => ['sx' => 200, 'sy' => 168, 'px' => 200, 'py' => 104],
                            2  => ['sx' => 100, 'sy' => 76,  'px' => 100, 'py' => 38],
                            3  => ['sx' => 76,  'sy' => 100, 'px' => 36,  'py' => 104],
                            4  => ['sx' => 152, 'sy' => 200, 'px' => 96,  'py' => 200],
                            5  => ['sx' => 76,  'sy' => 300, 'px' => 36,  'py' => 296],
                            6  => ['sx' => 100, 'sy' => 324, 'px' => 100, 'py' => 362],
                            7  => ['sx' => 200, 'sy' => 232, 'px' => 200, 'py' => 296],
                            8  => ['sx' => 300, 'sy' => 324, 'px' => 300, 'py' => 362],
                            9  => ['sx' => 324, 'sy' => 300, 'px' => 364, 'py' => 296],
                            10 => ['sx' => 248, 'sy' => 200, 'px' => 304, 'py' => 200],
                            11 => ['sx' => 324, 'sy' => 100, 'px' => 364, 'py' => 104],
                            12 => ['sx' => 300, 'sy' => 76,  'px' => 300, 'py' => 38],
                        ];
                    @endphp
                    <div class="space-y-6">
                        <div class="text-center space-y-1">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $trTitle }}</h1>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-amber-100/70">Planetary Positions &amp; Cosmic Influences</p>
                            <p class="text-[11px] text-slate-400 dark:text-amber-100/55">{{ $tr['dob_label'] }} · {{ $tr['time_label'] }}@if(!empty($tr['place'])) · {{ $tr['place'] }}@endif · Ascendant: <strong class="text-surya-red dark:text-surya-gold">{{ $tr['ascendant'] }}</strong></p>
                        </div>

                        <!-- North Indian Diamond SVG Kundli Chart -->
                        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/35 rounded-3xl p-4 sm:p-7 shadow-sm flex flex-col items-center">
                            <svg viewBox="0 0 400 400" class="w-full max-w-[430px] h-auto" role="img" aria-label="North Indian Transit Chart">
                                <rect x="4" y="4" width="392" height="392" rx="12" fill="rgba(255,251,235,0.65)" stroke="#8B0D31" stroke-width="2.5"/>
                                <!-- Diagonals -->
                                <line x1="4" y1="4" x2="396" y2="396" stroke="#C99A5B" stroke-width="1.8"/>
                                <line x1="396" y1="4" x2="4" y2="396" stroke="#C99A5B" stroke-width="1.8"/>
                                <!-- Inner Diamond -->
                                <polygon points="200,4 396,200 200,396 4,200" fill="none" stroke="#8B0D31" stroke-width="2"/>
                                <!-- Watermark -->
                                <text x="200" y="391" text-anchor="middle" fill="#8B0D31" fill-opacity="0.28" font-size="8" font-weight="700" letter-spacing="0.8">suryapathkundli.com</text>

                                @foreach($chartCoords as $hNum => $c)
                                    @php
                                        $hData = $trH[$hNum] ?? ['sign_num' => $hNum, 'planets' => []];
                                        $hPlanets = $hData['planets'] ?? [];
                                    @endphp
                                    <text x="{{ $c['sx'] }}" y="{{ $c['sy'] }}" text-anchor="middle" dominant-baseline="middle" fill="#C99A5B" font-size="12" font-weight="700">{{ $hData['sign_num'] }}</text>
                                    @if(!empty($hPlanets))
                                        @php
                                            $totalP = count($hPlanets);
                                            $startY = $c['py'] - (($totalP - 1) * 7);
                                        @endphp
                                        @foreach($hPlanets as $pIdx => $pTxt)
                                            <text x="{{ $c['px'] }}" y="{{ $startY + ($pIdx * 14) }}" text-anchor="middle" dominant-baseline="middle" fill="#5d0a22" font-size="10.5" font-weight="700">{{ $pTxt }}</text>
                                        @endforeach
                                    @endif
                                @endforeach
                            </svg>
                            <p class="text-[11px] text-slate-500 dark:text-amber-100/60 mt-3 text-center">{{ $calcResult['disclaimer'] ?? '' }}</p>
                        </div>

                        <!-- 9 Planet Interpretation Cards -->
                        <div class="space-y-4">
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white text-center">Planetary Interpretations</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($tr['planets'] as $pl)
                                    <div class="rounded-2xl bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 p-5 shadow-sm flex flex-col gap-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-11 h-11 rounded-full bg-amber-100/90 dark:bg-surya-gold/15 border border-amber-300/70 dark:border-surya-gold/40 text-surya-red dark:text-surya-gold flex items-center justify-center text-xl font-bold shrink-0">
                                                {{ $pl['symbol'] }}
                                            </div>
                                            <div class="min-w-0">
                                                <h3 class="text-base font-extrabold text-slate-900 dark:text-white leading-tight">{{ $pl['name'] }}@if(!empty($pl['retro'])) <span class="text-xs text-amber-600">Ⓡ</span>@endif</h3>
                                                <div class="text-xs text-slate-500 dark:text-amber-100/65">in {{ $pl['sign'] }} · {{ $pl['degree'] }}</div>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap gap-1.5">
                                            <span class="px-2.5 py-0.5 rounded-full bg-rose-50 dark:bg-rose-950/40 border border-rose-200/70 dark:border-rose-800/50 text-surya-red dark:text-rose-200 text-[10px] font-bold">House {{ $pl['house'] }}</span>
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-amber-200/70 dark:border-surya-gold/40 text-amber-900 dark:text-amber-200 text-[10px] font-bold">{{ $pl['sign'] }} Sign</span>
                                        </div>
                                        <p class="text-xs text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $pl['interpretation'] }}</p>
                                        <p class="text-[11px] text-slate-500 dark:text-amber-100/60 leading-relaxed">{{ $pl['advice'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-3" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js($trTitle . ' — Ascendant: ' . $tr['ascendant'] . '. ') + shareUrl; if (navigator.share) { navigator.share({ title: @js($trTitle), text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="min-w-[200px] px-7 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="min-w-[160px] text-center px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    </div>
                @elseif(!empty($calcResult['ishta_devata_report']) && is_array($calcResult['ishta_devata_report']))
                    @php
                        $idr = $calcResult['ishta_devata_report'];
                        $idrTitle = !empty($idr['has_name']) ? ($idr['name'] . "'s Ishta Devata Results") : 'Your Ishta Devata Results';
                    @endphp
                    <div class="space-y-6">
                        <div class="text-center space-y-1">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $idrTitle }}</h1>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-amber-100/70">
                                Birth Nakshatra: <strong class="text-surya-red dark:text-surya-gold">{{ $idr['nakshatra'] }}</strong> · Ruling Planet: <strong>{{ $idr['lord'] }}</strong>
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-stretch">
                            @foreach([$idr['north'], $idr['south']] as $iIdx => $card)
                                <div class="rounded-3xl bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/35 overflow-hidden shadow-sm flex flex-col">
                                    <div class="h-44 flex flex-col items-center justify-center relative"
                                         style="background: {{ $iIdx === 0 ? 'linear-gradient(135deg, #5d0a22 0%, #8B0D31 55%, #b52b4f 100%)' : 'linear-gradient(135deg, #1e293b 0%, #3b1326 55%, #8B0D31 100%)' }};">
                                        <div class="w-20 h-20 rounded-full bg-surya-gold/15 border-2 border-surya-gold/60 flex items-center justify-center text-surya-gold text-3xl shadow-lg">
                                            <i class="fa-solid {{ $iIdx === 0 ? 'fa-om' : 'fa-hands-praying' }}"></i>
                                        </div>
                                        <span class="mt-3 px-3 py-0.5 rounded-full bg-surya-gold/20 border border-surya-gold/50 text-[10px] font-extrabold uppercase tracking-[0.18em] text-amber-100">{{ $card['region'] }}</span>
                                    </div>
                                    <div class="p-6 text-center space-y-2.5 flex-1 flex flex-col">
                                        <div class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-surya-gold">{{ $card['region'] }}</div>
                                        <h2 class="text-xl font-extrabold text-surya-red dark:text-surya-gold leading-snug">{{ $card['title'] }}</h2>
                                        <p class="text-xs sm:text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $card['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-col items-center gap-3" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js($idrTitle . ' — North: ' . $idr['north']['title'] . ' | South: ' . $idr['south']['title'] . ' ') + shareUrl; if (navigator.share) { navigator.share({ title: @js($idrTitle), text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="min-w-[200px] px-7 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="min-w-[160px] text-center px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    </div>
                @elseif(!empty($calcResult['friendship_report']) && is_array($calcResult['friendship_report']))
                    @php
                        $frep = $calcResult['friendship_report'];
                        $fScore = (int) $frep['score'];
                        $fCircumference = 339.29;
                        $fOffset = round($fCircumference * (1 - ($fScore / 100)), 2);
                    @endphp
                    <div class="space-y-5">
                        <div class="text-center space-y-1">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Friendship Compatibility</h1>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-amber-100/70">Your connection results</p>
                        </div>

                        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/40 rounded-3xl p-6 sm:p-9 shadow-sm text-center space-y-6">
                            <!-- Names Divider -->
                            <div class="flex items-center justify-center gap-4 flex-wrap">
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">{{ $frep['first_name'] }}</h3>
                                <span class="w-10 h-0.5 bg-surya-gold rounded-full" aria-hidden="true"></span>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">{{ $frep['second_name'] }}</h3>
                            </div>

                            <!-- Circular Progress Ring -->
                            <div class="flex flex-col items-center">
                                <div class="relative w-36 h-36 sm:w-40 sm:h-40 flex items-center justify-center">
                                    <svg viewBox="0 0 128 128" class="w-full h-full -rotate-90">
                                        <defs>
                                            <linearGradient id="friendshipRingGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                                <stop offset="0%" stop-color="#8B0D31"/>
                                                <stop offset="100%" stop-color="#C99A5B"/>
                                            </linearGradient>
                                        </defs>
                                        <circle cx="64" cy="64" r="54" fill="none" stroke="rgba(148,163,184,0.22)" stroke-width="11"/>
                                        <circle cx="64" cy="64" r="54" fill="none" stroke="url(#friendshipRingGrad)" stroke-width="11" stroke-linecap="round"
                                                stroke-dasharray="{{ $fCircumference }}" stroke-dashoffset="{{ $fOffset }}"/>
                                    </svg>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <span class="text-3xl font-extrabold type-numeric text-surya-red dark:text-surya-gold leading-none">{{ $fScore }}%</span>
                                        <span class="text-[11px] font-semibold text-slate-500 dark:text-amber-100/70 mt-1">Match</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tier Pill -->
                            <div>
                                <span class="inline-block px-5 py-1.5 rounded-full bg-amber-100 dark:bg-surya-gold/20 border border-amber-300/70 dark:border-surya-gold/40 text-amber-950 dark:text-amber-100 text-xs font-extrabold">{{ $frep['tier'] }}</span>
                            </div>

                            <!-- Inner Analysis Box -->
                            <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 border border-amber-200/70 dark:border-surya-gold/25 p-5 max-w-lg mx-auto space-y-1.5">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Your Friendship Analysis</h4>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $frep['analysis'] }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-3" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js($frep['first_name'] . ' & ' . $frep['second_name'] . ' — Friendship Score: ' . $fScore . '% (' . $frep['tier'] . ')! ') + shareUrl; if (navigator.share) { navigator.share({ title: 'Friendship Compatibility', text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="min-w-[200px] px-7 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="min-w-[160px] text-center px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    </div>
                @elseif(!empty($calcResult['flames_report']) && is_array($calcResult['flames_report']))
                    @php $fr = $calcResult['flames_report']; @endphp
                    <div class="space-y-5">
                        <div class="bg-white dark:bg-[#25101A]/95 border border-stone-200/80 dark:border-surya-gold/40 rounded-3xl p-6 sm:p-8 shadow-sm text-center space-y-5">
                            <div class="space-y-2">
                                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">FLAMES Result</h1>
                                <div class="text-base sm:text-lg font-semibold text-slate-800 dark:text-amber-100 flex items-center justify-center gap-2.5 flex-wrap">
                                    <span>{{ $fr['first_name'] }}</span>
                                    <span aria-hidden="true" class="text-xl">🔥</span>
                                    <span>{{ $fr['second_name'] }}</span>
                                </div>
                            </div>

                            <div class="rounded-2xl px-6 py-8 sm:py-10 text-white shadow-md space-y-3" style="background: {{ $fr['gradient'] }};">
                                <div class="text-4xl sm:text-5xl leading-none" aria-hidden="true">{{ $fr['icon'] }}</div>
                                <div class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $fr['label'] }}</div>
                                <p class="text-sm sm:text-[15px] text-white/95 max-w-lg mx-auto leading-relaxed">{{ $fr['description'] }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-3" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js($fr['first_name'] . ' 🔥 ' . $fr['second_name'] . ' — FLAMES Result: ' . $fr['label'] . '! ') + shareUrl; if (navigator.share) { navigator.share({ title: 'FLAMES Result', text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="min-w-[200px] px-7 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="min-w-[160px] text-center px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    </div>
                @else
                <div class="bg-white dark:bg-[#25101A]/95 border border-surya-gold/50 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="type-h2-20-600 text-surya-red dark:text-surya-gold">Your Result</h2>
                        <a href="/chat-with-astrologer" class="px-4 py-1.5 rounded-full bg-surya-gold text-slate-950 type-button-12 font-semibold hover:bg-surya-gold-hover transition">Discuss with Expert &rarr;</a>
                    </div>

                    @if($meterScore !== null)
                    @php
                        $tierLabel = $meterScore >= 90 ? 'Soulmate Bond' : ($meterScore >= 70 ? 'A Promising Bond' : ($meterScore >= 50 ? 'A Growing Bond' : 'A Tender Bond'));
                        $tierClass = $meterScore >= 90 ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-200' : ($meterScore >= 70 ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200' : ($meterScore >= 50 ? 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-200' : 'bg-stone-100 text-slate-700 dark:bg-white/10 dark:text-amber-100'));
                        $dashOffset = round(251.2 * (1 - ($meterScore / 100)), 1);
                    @endphp
                    <div class="rounded-2xl bg-gradient-to-br from-rose-50/70 via-white to-amber-50/60 dark:from-[#2e101c] dark:to-[#1e0c15] border border-rose-200/70 dark:border-surya-gold/30 p-5 flex flex-col sm:flex-row items-center gap-6">
                        <div class="relative w-44 h-24 shrink-0">
                            <svg viewBox="0 0 200 110" class="w-full h-full">
                                <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="rgba(225,29,72,0.15)" stroke-width="16" stroke-linecap="round"/>
                                <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="url(#loveGaugeGrad)" stroke-width="16" stroke-linecap="round"
                                      stroke-dasharray="251.2" stroke-dashoffset="{{ $dashOffset }}"/>
                                <defs>
                                    <linearGradient id="loveGaugeGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#E11D48"/>
                                        <stop offset="100%" stop-color="#C99A5B"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div class="absolute inset-x-0 bottom-0 text-center">
                                <div class="text-2xl font-extrabold type-numeric text-surya-red dark:text-surya-gold">{{ $meterScore }}%</div>
                            </div>
                        </div>
                        <div class="space-y-2 text-center sm:text-left">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $tierClass }}">{{ $meterScore }}% — {{ $tierLabel }}</span>
                            <p class="type-body-13 text-slate-600 dark:text-amber-100/80">Your name-vibration score reflects a unique energetic balance. For deeper marriage compatibility, compare birth charts with <strong>36 Guna Kundli Matching</strong>.</p>
                        </div>
                    </div>
                    @endif

                    @if(!empty($calcResult['grid']) && is_array($calcResult['grid']))
                    <div>
                        <div class="type-caption-12-600 text-slate-700 dark:text-amber-100 mb-2">Your 3×3 Lo Shu Grid</div>
                        <div class="grid grid-cols-3 gap-2 max-w-xs">
                            @foreach([[4,9,2],[3,5,7],[8,1,6]] as $row)
                                @foreach($row as $cell)
                                    @php $cnt = (int) ($calcResult['grid'][$cell] ?? 0); @endphp
                                    <div class="h-16 rounded-xl border flex flex-col items-center justify-center {{ $cnt > 0 ? 'bg-amber-50 dark:bg-surya-gold/15 border-surya-gold/60 text-surya-red dark:text-surya-gold' : 'bg-stone-50 dark:bg-white/5 border-stone-200 dark:border-white/10 text-slate-400' }}">
                                        <span class="text-lg font-bold type-numeric">{{ $cnt > 0 ? str_repeat((string) $cell, $cnt) : '—' }}</span>
                                        <span class="text-[9px] uppercase opacity-70">{{ $cell }}</span>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($calcResult['moon_phase_report']) && is_array($calcResult['moon_phase_report']))
                        @php
                            $mpr = $calcResult['moon_phase_report'];
                            $mprTitle = !empty($mpr['has_name']) ? ($mpr['name'] . "'s Moon Phase Report") : 'Your Moon Phase Report';
                            $pk = $mpr['phase_key'] ?? 'full-moon';
                        @endphp
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="type-h2-20-600 text-slate-900 dark:text-white">{{ $mprTitle }}</h3>
                                    <p class="text-xs text-slate-500 dark:text-amber-100/70">
                                        {{ $mpr['dob_label'] }} · {{ $mpr['time_label'] }}@if(!empty($mpr['place'])) · {{ $mpr['place'] }}@endif
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-amber-100 dark:bg-surya-gold/20 border border-amber-300/70 dark:border-surya-gold/40 text-amber-900 dark:text-amber-200 text-xs font-bold">{{ $mpr['vedic_name'] }}</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-stretch">
                                <!-- Left Report Card -->
                                <div class="rounded-2xl bg-gradient-to-br from-amber-50/60 via-white to-rose-50/40 dark:from-[#2e101c] dark:to-[#1e0c15] border border-amber-200/80 dark:border-surya-gold/30 p-5 sm:p-6 flex flex-col justify-between gap-5">
                                    <div class="space-y-3">
                                        <div>
                                            <div class="text-2xl sm:text-3xl font-extrabold text-surya-red dark:text-surya-gold leading-tight">{{ $mpr['phase_name'] }}</div>
                                            <div class="text-sm font-medium text-slate-600 dark:text-amber-100/80 mt-0.5">{{ $mpr['archetype'] }}</div>
                                        </div>

                                        <div>
                                            <div class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-amber-100/90 mb-2">Key Characteristics</div>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($mpr['characteristics'] as $trait)
                                                    <span class="px-3 py-1 rounded-full bg-amber-100/90 dark:bg-surya-gold/20 border border-amber-300/70 dark:border-surya-gold/40 text-amber-950 dark:text-amber-100 text-xs font-semibold">{{ $trait }}</span>
                                                @endforeach
                                            </div>
                                        </div>

                                        <p class="text-xs text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $mpr['meaning'] }}</p>
                                    </div>

                                    <div class="space-y-3">
                                        <div class="grid grid-cols-3 gap-2.5">
                                            <div class="p-3 rounded-xl bg-white dark:bg-[#16080f] border border-stone-200/80 dark:border-white/10 flex flex-col justify-between">
                                                <div class="text-[9px] uppercase tracking-wider font-semibold text-slate-500 dark:text-amber-200/70">Phase Number</div>
                                                <div class="text-base font-extrabold type-numeric text-slate-900 dark:text-white mt-1">{{ $mpr['phase_number'] }}</div>
                                            </div>
                                            <div class="p-3 rounded-xl bg-white dark:bg-[#16080f] border border-stone-200/80 dark:border-white/10 flex flex-col justify-between">
                                                <div class="text-[9px] uppercase tracking-wider font-semibold text-slate-500 dark:text-amber-200/70">Phase Start</div>
                                                <div class="text-base font-extrabold type-numeric text-slate-900 dark:text-white mt-1">{{ $mpr['phase_start_deg'] }}</div>
                                            </div>
                                            <div class="p-3 rounded-xl bg-white dark:bg-[#16080f] border border-stone-200/80 dark:border-white/10 flex flex-col justify-between">
                                                <div class="text-[9px] uppercase tracking-wider font-semibold text-slate-500 dark:text-amber-200/70">Phase End</div>
                                                <div class="text-base font-extrabold type-numeric text-slate-900 dark:text-white mt-1">{{ $mpr['phase_end_deg'] }}</div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2.5 text-center">
                                            <div class="px-2 py-2 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/60 dark:border-white/10">
                                                <div class="text-[9px] uppercase text-surya-gold font-semibold">Illumination</div>
                                                <div class="text-xs font-bold type-numeric text-slate-800 dark:text-white">{{ $mpr['illumination_pct'] }}%</div>
                                            </div>
                                            <div class="px-2 py-2 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/60 dark:border-white/10">
                                                <div class="text-[9px] uppercase text-surya-gold font-semibold">Lunar Age</div>
                                                <div class="text-xs font-bold type-numeric text-slate-800 dark:text-white">{{ $mpr['lunar_age_days'] }} days</div>
                                            </div>
                                            <div class="px-2 py-2 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200/60 dark:border-white/10">
                                                <div class="text-[9px] uppercase text-surya-gold font-semibold">Paksha</div>
                                                <div class="text-[11px] font-bold text-slate-800 dark:text-white truncate">{{ str_starts_with($mpr['paksha'], 'Shukla') ? 'Shukla' : 'Krishna' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Night-Sky Dynamic Moon Phase Visual Card -->
                                <div class="rounded-2xl relative overflow-hidden min-h-[250px] flex flex-col items-center justify-center p-6 border border-surya-gold/30 shadow-inner"
                                     style="background: radial-gradient(circle at 50% 42%, #1d2d52 0%, #0d162d 55%, #060914 100%);"
                                     role="img" aria-label="{{ $mpr['phase_name'] }} moon visual">
                                    <!-- Stars -->
                                    <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-80" viewBox="0 0 320 260" fill="none">
                                        <circle cx="34" cy="36" r="1.4" fill="#fff"/><circle cx="72" cy="84" r="1" fill="#fde68a"/><circle cx="52" cy="182" r="1.2" fill="#fff"/>
                                        <circle cx="268" cy="48" r="1.5" fill="#fef3c7"/><circle cx="288" cy="112" r="1" fill="#fff"/><circle cx="244" cy="196" r="1.3" fill="#fde68a"/>
                                        <circle cx="118" cy="28" r="1.1" fill="#fff"/><circle cx="212" cy="32" r="0.9" fill="#fff"/><circle cx="94" cy="222" r="1.1" fill="#fff"/>
                                        <circle cx="164" cy="238" r="1.2" fill="#fef3c7"/><circle cx="28" cy="128" r="0.9" fill="#fff"/><circle cx="294" cy="168" r="1.1" fill="#fff"/>
                                        <!-- Subtle horizon clouds -->
                                        <ellipse cx="70" cy="248" rx="95" ry="26" fill="rgba(18,32,62,0.7)"/>
                                        <ellipse cx="245" cy="250" rx="110" ry="28" fill="rgba(15,26,52,0.75)"/>
                                    </svg>
                                    <!-- Glowing Moon SVG -->
                                    <div class="relative z-10 flex flex-col items-center">
                                        <svg viewBox="0 0 180 180" class="w-40 h-40 drop-shadow-[0_0_28px_rgba(253,230,138,0.45)]">
                                            <defs>
                                                <radialGradient id="moonGlowDisk" cx="42%" cy="38%" r="62%">
                                                    <stop offset="0%" stop-color="#fffdf4"/>
                                                    <stop offset="60%" stop-color="#e5e7eb"/>
                                                    <stop offset="100%" stop-color="#9ca3af"/>
                                                </radialGradient>
                                                <clipPath id="moonClipCircle">
                                                    <circle cx="90" cy="90" r="64"/>
                                                </clipPath>
                                            </defs>
                                            <!-- Ambient halo -->
                                            <circle cx="90" cy="90" r="76" fill="rgba(253,230,138,0.08)"/>
                                            <!-- Dark lunar sphere -->
                                            <circle cx="90" cy="90" r="64" fill="#182238" stroke="rgba(255,255,255,0.16)" stroke-width="1"/>
                                            <!-- Lit portion per phase -->
                                            <g clip-path="url(#moonClipCircle)">
                                                @if($pk === 'full-moon')
                                                    <circle cx="90" cy="90" r="64" fill="url(#moonGlowDisk)"/>
                                                @elseif($pk === 'waxing-crescent')
                                                    <path d="M 90 26 A 64 64 0 0 1 90 154 A 34 64 0 0 0 90 26 Z" fill="url(#moonGlowDisk)"/>
                                                @elseif($pk === 'first-quarter')
                                                    <rect x="90" y="26" width="64" height="128" fill="url(#moonGlowDisk)"/>
                                                @elseif($pk === 'waxing-gibbous')
                                                    <path d="M 90 26 A 64 64 0 0 1 90 154 L 90 26 Z" fill="url(#moonGlowDisk)"/>
                                                    <ellipse cx="90" cy="90" rx="34" ry="64" fill="url(#moonGlowDisk)"/>
                                                @elseif($pk === 'waning-gibbous')
                                                    <path d="M 90 26 A 64 64 0 0 0 90 154 L 90 26 Z" fill="url(#moonGlowDisk)"/>
                                                    <ellipse cx="90" cy="90" rx="34" ry="64" fill="url(#moonGlowDisk)"/>
                                                @elseif($pk === 'last-quarter')
                                                    <rect x="26" y="26" width="64" height="128" fill="url(#moonGlowDisk)"/>
                                                @elseif($pk === 'waning-crescent')
                                                    <path d="M 90 26 A 64 64 0 0 0 90 154 A 34 64 0 0 1 90 26 Z" fill="url(#moonGlowDisk)"/>
                                                @endif
                                                <!-- Subtle lunar craters -->
                                                <circle cx="70" cy="68" r="9" fill="rgba(100,116,139,0.16)"/>
                                                <circle cx="112" cy="82" r="12" fill="rgba(100,116,139,0.14)"/>
                                                <circle cx="96" cy="118" r="8" fill="rgba(100,116,139,0.16)"/>
                                            </g>
                                        </svg>
                                        <div class="mt-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 text-[11px] font-semibold text-amber-100">
                                            {{ $mpr['phase_name'] }} · {{ $mpr['illumination_pct'] }}% Lit
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-wrap items-center justify-center gap-3 pt-1" x-data="{ copied: false }">
                                <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = @js($mprTitle . ' — ' . $mpr['phase_name'] . ' (' . $mpr['archetype'] . ') · ' . $mpr['illumination_pct'] . '% Lit. ') + shareUrl; if (navigator.share) { navigator.share({ title: @js($mprTitle), text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="px-6 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                    <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share It with others'"></span>
                                </button>
                                <a href="{{ $baseCalcPath }}" class="px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                    Calculate Again
                                </a>
                            </div>
                        </div>
                    @elseif(!empty($calcResult['mangal_report']) && is_array($calcResult['mangal_report']))
                        @php
                            $mr = $calcResult['mangal_report'];
                            $mrTitle = !empty($mr['has_name']) ? ($mr['name'] . "'s Mangal Dosha Analysis") : 'Your Mangal Dosha Analysis';
                            $mrBadgeClass = match($mr['tone'] ?? 'safe') {
                                'high' => 'bg-rose-100 text-rose-800 border-rose-300 dark:bg-rose-900/40 dark:text-rose-200 dark:border-rose-700',
                                'mild' => 'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-900/40 dark:text-amber-200 dark:border-amber-700',
                                default => 'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-900/40 dark:text-emerald-200 dark:border-emerald-700',
                            };
                            $mrIcon = ($mr['tone'] ?? 'safe') === 'safe' ? 'fa-circle-check' : 'fa-triangle-exclamation';
                        @endphp
                        <div class="space-y-5">
                            <div class="rounded-2xl bg-gradient-to-br from-amber-50/70 via-white to-rose-50/40 dark:from-[#2e101c] dark:to-[#1e0c15] border border-amber-200/80 dark:border-surya-gold/30 p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <h3 class="type-h2-20-600 text-slate-900 dark:text-white">{{ $mrTitle }}</h3>
                                        <p class="text-xs text-slate-500 dark:text-amber-100/70">Complete astrological assessment (Lagna &amp; Moon charts)</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full border text-xs font-bold {{ $mrBadgeClass }}">
                                        <i class="fa-solid {{ $mrIcon }}"></i> {{ $mr['status_label'] }}
                                    </span>
                                </div>
                                <p class="type-body-13 text-slate-700 dark:text-amber-100/85 leading-relaxed">{{ $mr['summary_text'] }}</p>
                            </div>

                            <div class="rounded-2xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/5 p-5 space-y-3">
                                <h4 class="type-subheading-14 text-slate-900 dark:text-white">Dosha Status Overview</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="p-3.5 rounded-xl bg-white dark:bg-[#1e0c15] border border-stone-200/70 dark:border-white/10">
                                        <div class="text-[10px] uppercase tracking-wider text-surya-gold font-semibold">Current Status</div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $mr['current_status'] }}</div>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-white dark:bg-[#1e0c15] border border-stone-200/70 dark:border-white/10">
                                        <div class="text-[10px] uppercase tracking-wider text-surya-gold font-semibold">Natural Dosha</div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $mr['natural_dosha'] }}</div>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-white dark:bg-[#1e0c15] border border-stone-200/70 dark:border-white/10">
                                        <div class="text-[10px] uppercase tracking-wider text-surya-gold font-semibold">Moon Chart</div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $mr['moon_chart_status'] }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/5 p-5 space-y-3">
                                <h4 class="type-subheading-14 text-slate-900 dark:text-white">Planetary Information</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="p-3.5 rounded-xl bg-white dark:bg-[#1e0c15] border border-stone-200/70 dark:border-white/10">
                                        <div class="text-[10px] uppercase tracking-wider text-surya-gold font-semibold">Mars Position</div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $mr['mars_house_label'] }}</div>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-white dark:bg-[#1e0c15] border border-stone-200/70 dark:border-white/10">
                                        <div class="text-[10px] uppercase tracking-wider text-surya-gold font-semibold">Moon Rashi</div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $mr['moon_rashi'] }}</div>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-white dark:bg-[#1e0c15] border border-stone-200/70 dark:border-white/10">
                                        <div class="text-[10px] uppercase tracking-wider text-surya-gold font-semibold">Mars Rashi</div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $mr['mars_rashi'] }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 pt-1" x-data="{ copied: false }">
                                <button type="button" @click="const txt = '{{ addslashes($mrTitle . ' — ' . $mr['status_label'] . '. ' . $mr['summary_text']) }} ' + window.location.href; if (navigator.share) { navigator.share({ title: '{{ addslashes($mrTitle) }}', text: txt }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }" class="px-5 py-2.5 rounded-full bg-surya-gold text-slate-950 text-xs font-bold hover:bg-surya-gold-hover transition cursor-pointer">
                                    <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Copied!' : 'Share Result'"></span>
                                </button>
                                <a href="{{ $baseCalcPath }}" class="px-5 py-2.5 rounded-full border border-stone-300 dark:border-white/20 text-slate-700 dark:text-amber-100 text-xs font-semibold hover:border-surya-gold transition">Calculate Again</a>
                                <a href="/kundli-matching" class="px-5 py-2.5 rounded-full bg-surya-red text-white text-xs font-semibold hover:bg-surya-red-dark transition">Check Kundli Matching &rarr;</a>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($calcResult as $rk => $rv)
                                @if(!is_array($rv) && !in_array($rk, ['calculator', 'disclaimer', 'success', 'is_mock'], true))
                                    <div class="p-4 rounded-2xl bg-amber-50/40 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                                        <div class="type-small-10 uppercase text-surya-gold">{{ $labelMap[$rk] ?? ucwords(str_replace('_', ' ', $rk)) }}</div>
                                        <div class="type-subheading-14 text-slate-900 dark:text-white mt-1">{{ is_bool($rv) ? ($rv ? 'Yes' : 'No') : $rv }}</div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if(!empty($calcResult['dasha_timeline']) && is_array($calcResult['dasha_timeline']))
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="type-subheading-14 text-slate-900 dark:text-white">Full 9-Planet Vimshottari Mahadasha Timeline (120 Years)</h3>
                            <span class="text-[11px] font-semibold text-surya-red dark:text-surya-gold">9 Total Periods · 1 Birth Dasha</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($calcResult['dasha_timeline'] as $dp)
                                <div class="rounded-2xl p-4 border transition {{ !empty($dp['is_current']) ? 'bg-amber-50 dark:bg-surya-gold/15 border-surya-gold shadow-sm ring-1 ring-surya-gold/40' : 'bg-stone-50/80 dark:bg-white/5 border-stone-200/70 dark:border-white/10' }}">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="font-bold text-slate-900 dark:text-white text-sm">{{ $dp['planet'] }} Mahadasha</span>
                                        <div class="flex items-center gap-1.5">
                                            @if(!empty($dp['is_birth']))
                                                <span class="px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-200 text-[10px] font-bold">Birth Dasha</span>
                                            @endif
                                            @if(!empty($dp['is_current']))
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-200 text-[10px] font-bold">Active Now</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-xs font-semibold type-numeric text-surya-red dark:text-surya-gold mb-1">{{ $dp['start'] }} – {{ $dp['end'] }} <span class="font-normal text-slate-500">({{ $dp['years'] }} yrs)</span></div>
                                    <p class="text-xs text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $dp['theme'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($calcResult['missing_numbers']) && is_array($calcResult['missing_numbers']))
                        <div class="type-caption-12-500 text-slate-700 dark:text-amber-100/85">
                            <strong>Missing Numbers:</strong> {{ implode(', ', $calcResult['missing_numbers']) ?: 'None' }}
                        </div>
                    @endif

                    <p class="type-small-11-400 text-slate-500 dark:text-amber-100/60">{{ $calcResult['disclaimer'] ?? 'Traditional belief-based / informational calculation.' }}</p>

                    @if(!empty($isReportPage) && empty($calcResult['moon_phase_report']) && empty($calcResult['mangal_report']))
                        <div class="flex flex-wrap items-center gap-3 pt-1" x-data="{ copied: false }">
                            <button type="button" @click="const shareUrl = @js($reportShareUrl ?? url()->current()); const txt = document.title + ' — ' + shareUrl; if (navigator.share) { navigator.share({ title: document.title, text: txt, url: shareUrl }); } else if (navigator.clipboard) { navigator.clipboard.writeText(shareUrl); copied = true; setTimeout(() => copied = false, 2000); }" class="px-6 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? 'Link Copied!' : 'Share Result'"></span>
                            </button>
                            <a href="{{ $baseCalcPath }}" class="px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
                                Calculate Again
                            </a>
                        </div>
                    @endif
                </div>
                @endif
            @endif
        @else
            <div class="bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-8 space-y-4 shadow-sm">
                <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Full Birth-Chart Calculation Required</h2>
                <p class="type-body-14 text-slate-600 dark:text-amber-100/80">Generate your free birth chart or consult a specialist for exact personalized readings.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="/kundli" class="px-5 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-13 transition">Open Free Kundli &rarr;</a>
                    <a href="/chat-with-astrologer" class="px-5 py-2.5 rounded-full border border-emerald-500/70 text-emerald-700 dark:text-emerald-300 type-button-13 transition">Chat with Astrologer</a>
                </div>
            </div>
        @endif

        @if(!empty($translation->body_html))
            <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                {!! $translation->body_html !!}
            </article>
        @endif

        <x-seo-page-faqs :page-key="$resolvedFaqKey" :title="$heading . ' FAQs'" />
    </div>

    <!-- Right Sticky Sidebar -->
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
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-3">All 25 Calculators</h3>
            <ul class="space-y-1 type-link-14 max-h-80 overflow-y-auto pr-1">
                @foreach($allCalculators as [$cUrl, $cLbl])
                    @php $isAct = $baseCalcPath === $cUrl; @endphp
                    <li>
                        <a href="{{ $cUrl }}" class="flex items-center justify-between px-4 py-2 rounded-xl transition {{ $isAct ? 'bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/50 text-surya-red dark:text-surya-gold font-semibold' : 'text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                            <span>{{ $cLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] {{ $isAct ? 'text-surya-gold' : 'text-slate-400' }}"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
</div>
@endif

@if(!$isLoveReport)
@if($isLove)
<section class="mt-10 space-y-5">
    <div class="text-center max-w-2xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
            Other <span class="surya-headline-gradient">Compatibility Tools</span>
        </h2>
        <p class="type-body-13 text-slate-600 dark:text-amber-100/75 mt-1.5">
            Explore more Surya Path Kundli calculators that reveal your connection.
        </p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-4xl mx-auto">
        @foreach([
            ['/kundli-matching', 'Kundli Matching', 'fa-ring', 'Check marriage compatibility by horoscope'],
            ['/friendship-calculator', 'Friendship Calculator', 'fa-user-group', 'Test your friendship bond'],
            ['/flames-calculator', 'FLAMES Calculator', 'fa-fire-flame-curved', 'The classic FLAMES game'],
        ] as [$oUrl, $oTitle, $oIcon, $oDesc])
            <a href="{{ $oUrl }}" class="group rounded-2xl bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 hover:border-surya-gold/70 p-5 shadow-sm hover:shadow-md transition flex flex-col gap-2.5 text-center items-center">
                <div class="w-11 h-11 rounded-xl bg-rose-50 dark:bg-surya-gold/15 border border-rose-200/70 dark:border-surya-gold/30 text-surya-red dark:text-surya-gold flex items-center justify-center text-base group-hover:scale-105 transition">
                    <i class="fa-solid {{ $oIcon }}"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-surya-red dark:group-hover:text-surya-gold transition">{{ $oTitle }}</h3>
                <p class="text-xs text-slate-600 dark:text-amber-100/70 leading-relaxed">{{ $oDesc }}</p>
            </a>
        @endforeach
    </div>
</section>
@else
@php
    $discoverCalculators = [
        ['/kundli', 'Free Kundli', 'fa-scroll', 'Generate your free online Janam Kundli with birth chart, planetary houses, Dashas, and Vedic insights.'],
        ['/kundli-matching', 'Kundli Matching', 'fa-rings-wedding', 'Check love compatibility and 36 Guna marriage predictions online with detailed Ashtakoot analysis.'],
        ['/love-calculator', 'Love Calculator', 'fa-heart', 'Measure romantic compatibility between two names and discover how your vibes align.'],
        ['/name-numerology-calculator', 'Name Numerology Calculator', 'fa-hashtag', 'Discover your Life Path, Destiny, and Chaldean name vibration to understand your strengths.'],
        ['/sun-sign-calculator', 'Sun Sign Calculator', 'fa-sun', 'Get your complete zodiac profile based on your birth date and learn how your Sun sign shapes you.'],
        ['/rashi-moon-sign-calculator', 'Rashi / Moon Sign Calculator', 'fa-moon', 'Uncover your emotional nature and inner self by discovering your Vedic Moon Sign (Janam Rashi).'],
        ['/rising-ascendant-sign-calculator', 'Rising / Ascendant Calculator', 'fa-arrow-up', 'Find your Lagna (Ascendant) sign to understand your personality, health, and first impressions.'],
        ['/birth-natal-chart-calculator', 'Birth Chart / Natal Chart', 'fa-dharmachakra', 'Get a snapshot of your astrological blueprint with Sun, Moon, Lagna, and Nakshatra insights.'],
        ['/mangal-dosha-calculator', 'Mangal Dosha Calculator', 'fa-fire', 'Check if Mangal Dosha is present in your chart and understand cancellations and marriage impact.'],
        ['/shani-sade-sati-calculator', 'Shani Sade Sati Calculator', 'fa-ring', 'Explore how Saturn’s 7.5-year transit affects your Moon sign and how to navigate each phase.'],
        ['/ishta-devata-calculator', 'Ishta Devata Calculator', 'fa-hands-praying', 'Discover your guiding Vedic deity connected to inner peace, devotion, and spiritual growth.'],
        ['/nakshatra-birth-star-calculator', 'Nakshatra Calculator', 'fa-star', 'Identify your birth star (Nakshatra) and learn about your traits, ruling planet, and life path.'],
        ['/moon-phase-calculator', 'Moon Phase Calculator', 'fa-circle-half-stroke', 'Reveal the phase of the Moon at your birth and how it shapes your emotional cycles.'],
        ['/atmakaraka-and-darakaraka-calculator', 'Atmakaraka & Darakaraka', 'fa-compass', 'Learn about your soul significator (Atmakaraka) and life partner indicator (Darakaraka).'],
        ['/flames-calculator', 'FLAMES Calculator', 'fa-fire-flame-curved', 'Play the classic FLAMES game to check Friends, Love, Affection, Marriage, Enemy, or Sibling.'],
        ['/lucky-vehicle-number-calculator', 'Lucky Vehicle Number', 'fa-car', 'Check the numerology vibration of your car or bike registration number for smooth journeys.'],
        ['/lo-shu-grid-calculator', 'Lo Shu Grid Calculator', 'fa-table-cells', 'Use ancient Chinese numerology to explore your strengths, planes, and missing birth numbers.'],
        ['/friendship-calculator', 'Friendship Calculator', 'fa-user-group', 'Check friendship harmony and discover how your bond grows over time using both names.'],
        ['/kaal-sarp-dosh-calculator', 'Kaal Sarp Dosh Calculator', 'fa-yin-yang', 'Check for Kaal Sarp Yoga patterns and get balanced, non-fear-based Vedic guidance.'],
        ['/dasha-calculator', 'Dasha Calculator', 'fa-om', 'Uncover your 120-year Vimshottari Mahadasha timeline to understand current and upcoming phases.'],
        ['/transit-chart-calculator', 'Transit Chart Calculator', 'fa-satellite', 'Track current planetary positions (Gochar) and how today’s transits interact with your Rashi.'],
    ];
@endphp
<section class="mt-10 space-y-5">
    <div class="text-center max-w-2xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
            Discover More <span class="surya-headline-gradient">About Yourself</span>
        </h2>
        <p class="type-body-13 text-slate-600 dark:text-amber-100/75 mt-1.5">
            Ready to unlock deeper insights? Explore our free personalized calculators crafted for clarity across love, career, and destiny.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($discoverCalculators as [$dUrl, $dTitle, $dIcon, $dDesc])
            <a href="{{ $dUrl }}" class="group rounded-2xl bg-white dark:bg-[#25101A]/90 border {{ $baseCalcPath === $dUrl ? 'border-surya-gold ring-1 ring-surya-gold/40' : 'border-stone-200/80 dark:border-surya-gold/25 hover:border-surya-gold/70' }} p-5 shadow-sm hover:shadow-md transition flex flex-col gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-amber-100/80 dark:bg-surya-gold/15 border border-amber-300/60 dark:border-surya-gold/30 text-surya-red dark:text-surya-gold flex items-center justify-center text-base group-hover:scale-105 transition">
                    <i class="fa-solid {{ $dIcon === 'fa-rings-wedding' ? 'fa-ring' : $dIcon }}"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-surya-red dark:group-hover:text-surya-gold transition">{{ $dTitle }}</h3>
                <p class="text-xs text-slate-600 dark:text-amber-100/70 leading-relaxed line-clamp-3">{{ $dDesc }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif
@endif
@endsection
