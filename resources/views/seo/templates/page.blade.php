@extends('seo.layouts.app')

@section('inline_seo_body', '1')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
    $currentPath = '/' . ltrim(request()->path(), '/');
    $isNumerology2027 = str_contains($currentPath, 'numerology-2027');
@endphp

<section class="relative mb-5 rounded-2xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/60 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-5 py-4 sm:px-6 sm:py-5 shadow-sm overflow-hidden">
    @php
        $hWords = explode(' ', $heading);
        $hFirst = array_shift($hWords) ?: $heading;
        $hRest = implode(' ', $hWords);
    @endphp
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="min-w-0 max-w-2xl">
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                @if($isNumerology2027)
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100/80 dark:bg-surya-gold/15 border border-amber-300/70 dark:border-surya-gold/30 text-amber-900 dark:text-amber-200 text-[11px] font-semibold">
                        Universal Year: 11 / 2 (Moon)
                    </span>
                @endif
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white/80 dark:bg-white/10 border border-stone-200/70 dark:border-white/10 text-slate-600 dark:text-amber-100/80 text-[11px]">
                    <i class="fa-regular fa-calendar text-surya-gold"></i> {{ $todayLabel }}
                </span>
            </div>
            <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
                {{ $hFirst }} @if($hRest)<span class="surya-headline-gradient">{{ $hRest }}</span>@endif
            </h1>
            @if($heroSubtitle !== '')
                <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-1.5 leading-snug">
                    {{ $isNumerology2027 && str_contains($heroSubtitle, 'traditional Vedic astrology guidance')
                        ? 'Discover your 2027 Universal Year (11 / 2) vibration, Moon-ruled themes, personal year calculator, and predictions for Numbers 1–9.'
                        : $heroSubtitle }}
                </p>
            @endif
        </div>
        @if($isNumerology2027)
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="#ny-day" onclick="document.getElementById('ny-day')?.focus()"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-12 font-semibold shadow-sm transition whitespace-nowrap">
                    <i class="fa-solid fa-calculator text-[11px]"></i> Calculate 2027
                </a>
                <a href="/chat-with-astrologer"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white dark:bg-white/10 border border-stone-200 dark:border-surya-gold/30 text-slate-800 dark:text-amber-100 type-button-12 hover:border-surya-gold transition whitespace-nowrap">
                    Talk to Expert
                </a>
            </div>
        @endif
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8 space-y-8">
        @if($page->children && $page->children->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($page->children as $child)
                @php $ct = $child->getBestTranslation($locale?->id ?? $page->default_language_id)['translation']; @endphp
                @if($ct)
                <a href="/{{ $ct->full_path }}"
                    class="group flex items-center justify-between gap-2 p-5 rounded-2xl bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold shadow-sm hover:-translate-y-0.5 transition-all">
                    <span class="type-subheading-14 text-slate-900 dark:text-white group-hover:text-surya-red dark:group-hover:text-surya-gold transition-colors">{{ str_replace('{date}', $todayLabel, $ct->title) }}</span>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:text-surya-red shrink-0"></i>
                </a>
                @endif
            @endforeach
        </div>
        @endif

        @if($isNumerology2027)
            <!-- Universal Year 2027 Overview Card -->
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="px-3.5 py-1 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-amber-200/80 text-surya-red dark:text-surya-gold type-caption-12-500">
                        Universal Year: 2 + 0 + 2 + 7 = <strong>11 / 2</strong>
                    </span>
                    <span class="px-3.5 py-1 rounded-full bg-rose-50 dark:bg-rose-950/30 border border-rose-200/70 text-rose-700 dark:text-rose-300 type-caption-12-500">
                        Ruling Planet: Moon (Chandra)
                    </span>
                </div>
                <h2 class="type-h2-26 text-slate-900 dark:text-white mb-3">What Does 2027 Mean in Numerology?</h2>
                <p class="type-body-15 text-slate-700 dark:text-amber-100/90 leading-relaxed">
                    In numerology, <strong>2027</strong> reduces to <strong>Master Number 11</strong> and root number <strong>2</strong> (<span class="type-numeric">2 + 0 + 2 + 7 = 11 → 1 + 1 = 2</span>). Ruled by the <strong>Moon</strong>, 2027 brings heightened intuition, emotional maturity, meaningful partnerships, diplomacy, and creative breakthroughs. After the bold new beginnings of a 1-year (2026), 2027 encourages collaboration, patience, and trusting your inner voice.
                </p>
            </div>

            <!-- Interactive Personal Year 2027 Calculator -->
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                <h2 class="type-h2-26 text-slate-900 dark:text-white mb-2">Calculate Your Personal Year 2027</h2>
                <p class="type-body-13 text-slate-500 dark:text-amber-100/65 mb-5">Enter your birth day and month to find your personal vibration for 2027.</p>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-4">
                        <label for="ny-day" class="block type-caption-12-500 text-slate-700 dark:text-amber-100 mb-1.5">Birth Day (1–31)</label>
                        <input id="ny-day" type="number" min="1" max="31" placeholder="e.g. 15"
                               class="w-full h-11 px-4 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/15 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-surya-gold/50">
                    </div>
                    <div class="sm:col-span-4">
                        <label for="ny-month" class="block type-caption-12-500 text-slate-700 dark:text-amber-100 mb-1.5">Birth Month (1–12)</label>
                        <input id="ny-month" type="number" min="1" max="12" placeholder="e.g. 8"
                               class="w-full h-11 px-4 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/15 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-surya-gold/50">
                    </div>
                    <div class="sm:col-span-4">
                        <button type="button" id="ny-calc-btn"
                                class="w-full h-11 px-5 rounded-xl bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13 font-semibold shadow-sm transition cursor-pointer whitespace-nowrap flex items-center justify-center gap-2">
                            <i class="fa-solid fa-calculator text-xs"></i> Calculate 2027
                        </button>
                    </div>
                </div>
                <div id="ny-result" class="hidden mt-5 p-4 rounded-2xl bg-amber-50/80 dark:bg-surya-gold/10 border border-surya-gold/40">
                    <div class="type-caption-12-500 text-surya-red dark:text-surya-gold uppercase">Your 2027 Personal Year</div>
                    <div id="ny-result-title" class="type-large-body-18-600 text-slate-900 dark:text-white mt-1"></div>
                    <p id="ny-result-desc" class="type-body-13 text-slate-700 dark:text-amber-100/85 mt-1"></p>
                </div>
                <script>
                    (function () {
                        const themes = {
                            1: ['New Beginnings & Leadership', 'A fresh 9-year cycle starts. Ideal for launching projects, bold career moves, and independence.'],
                            2: ['Harmony & Partnerships', 'Double Moon energy in 2027. Focus on relationships, diplomacy, teamwork, and patience.'],
                            3: ['Creativity & Expansion', 'A joyful year for communication, artistic expression, networking, and social visibility.'],
                            4: ['Structure & Stability', 'Time to build solid foundations in work, health, and finances through steady discipline.'],
                            5: ['Change & Freedom', 'Expect dynamic shifts, travel, new opportunities, and exciting personal flexibility.'],
                            6: ['Love, Family & Responsibility', 'Focus centers on home, marriage, caregiving, and creating beauty and harmony around you.'],
                            7: ['Wisdom & Introspection', 'A reflective year favoring research, spirituality, skill mastery, and inner clarity.'],
                            8: ['Power, Wealth & Achievement', 'Strong momentum for career recognition, business growth, and financial rewards.'],
                            9: ['Completion & Renewal', 'Release old chapters gracefully, forgive, and prepare your space for a brand-new cycle in 2028.']
                        };
                        const btn = document.getElementById('ny-calc-btn');
                        if (!btn) return;
                        btn.addEventListener('click', () => {
                            const d = parseInt(document.getElementById('ny-day').value, 10);
                            const m = parseInt(document.getElementById('ny-month').value, 10);
                            if (!d || d < 1 || d > 31 || !m || m < 1 || m > 12) return;
                            let n = d + m + 2 + 0 + 2 + 7;
                            while (n > 9) { n = String(n).split('').reduce((a, b) => a + parseInt(b, 10), 0); }
                            const [t, desc] = themes[n] || themes[2];
                            document.getElementById('ny-result-title').textContent = `Personal Year ${n} — ${t}`;
                            document.getElementById('ny-result-desc').textContent = desc;
                            document.getElementById('ny-result').classList.remove('hidden');
                        });
                    })();
                </script>
            </div>

            <!-- Number 1–9 Predictions Quick Cards Grid for 2027 -->
            <section>
                <h2 class="type-h2-26 text-slate-900 dark:text-white mb-4">Numerology 2027 Predictions (Numbers 1–9)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach([
                        [1, 'Sun', 'bg-amber-50 dark:bg-amber-950/30 border-amber-200/70', 'Strong year for leadership collaborations. Balance ambition with patience in relationships and finances.'],
                        [2, 'Moon', 'bg-sky-50 dark:bg-sky-950/30 border-sky-200/70', 'Your signature year! Intuition peaks, emotional bonds deepen, and creative partnerships flourish.'],
                        [3, 'Jupiter', 'bg-yellow-50 dark:bg-yellow-950/30 border-yellow-200/70', 'Great for communication, learning, and expanding your social and professional circle.'],
                        [4, 'Rahu', 'bg-slate-50 dark:bg-slate-800/40 border-slate-200/80', 'Steady planning pays off. Stay adaptable to unexpected shifts and prioritize long-term security.'],
                        [5, 'Mercury', 'bg-emerald-50 dark:bg-emerald-950/30 border-emerald-200/70', 'Travel, networking, and fresh ideas bring growth. Channel restless energy into focused goals.'],
                        [6, 'Venus', 'bg-rose-50 dark:bg-rose-950/30 border-rose-200/70', 'A harmonious year for love, marriage, home upgrades, and luxury or creative ventures.'],
                        [7, 'Ketu', 'bg-indigo-50 dark:bg-indigo-950/30 border-indigo-200/70', 'Deep spiritual and intellectual breakthroughs. Trust your instincts before major commitments.'],
                        [8, 'Saturn', 'bg-stone-100 dark:bg-stone-800/40 border-stone-300/70', 'Career authority and financial discipline bring tangible rewards through patient effort.'],
                        [9, 'Mars', 'bg-orange-50 dark:bg-orange-950/30 border-orange-200/70', 'High energy and completion of key goals. Lead with compassion to avoid unnecessary conflicts.'],
                    ] as [$num, $planet, $cls, $pred])
                        <div class="rounded-2xl border {{ $cls }} dark:border-white/10 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="w-10 h-10 rounded-full bg-surya-red text-surya-gold flex items-center justify-center font-bold text-lg shrink-0">{{ $num }}</span>
                                <div>
                                    <div class="type-subheading-14 text-slate-900 dark:text-white">Number {{ $num }}</div>
                                    <div class="type-small-10 text-slate-500 dark:text-amber-200/70">Ruler: {{ $planet }}</div>
                                </div>
                            </div>
                            <p class="type-body-13 text-slate-700 dark:text-amber-100/85">{{ $pred }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if(!empty($translation->body_html))
            <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                {!! $translation->body_html !!}
            </article>
        @elseif(!$isNumerology2027 && (!$page->children || !$page->children->count()))
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                <p class="type-body-15 text-slate-600 dark:text-amber-100/80">Explore our free Vedic astrology tools, daily panchang, and personalized consultations using the quick links.</p>
            </div>
        @endif
    </div>
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">Quick Links</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/panchang/today', 'Today Panchang'],
                    ['/kundli', 'Free Kundli'],
                    ['/kundli-matching', 'Kundli Matching'],
                    ['/horoscope/daily-horoscope', 'Daily Horoscope'],
                    ['/numerology', 'Numerology'],
                    ['/nakshatras', '27 Nakshatras'],
                ] as [$qUrl, $qLbl])
                    <li>
                        <a href="{{ $qUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <span>{{ $qLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
            <h3 class="type-subheading-15-600 mb-1.5">Talk to an Expert</h3>
            <p class="type-caption-12-400 text-amber-100/85 mb-4">Get personalized guidance from verified astrologers.</p>
            <a href="/chat-with-astrologer" class="block text-center py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13">Consult Now &rarr;</a>
        </div>
    </aside>
</div>
@endsection
