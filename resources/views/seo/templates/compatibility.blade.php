@extends('seo.layouts.app')

@section('inline_seo_body', '1')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $signMeta = [
        'aries'       => ['Mesh',      'Mar 21 – Apr 19', 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300',       'Fire'],
        'taurus'      => ['Vrishabh',  'Apr 20 – May 20', 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300', 'Earth'],
        'gemini'      => ['Mithun',    'May 21 – Jun 20', 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300',   'Air'],
        'cancer'      => ['Kark',      'Jun 21 – Jul 22', 'bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300',           'Water'],
        'leo'         => ['Singh',     'Jul 23 – Aug 22', 'bg-orange-50 dark:bg-orange-950/40 text-orange-700 dark:text-orange-300','Fire'],
        'virgo'       => ['Kanya',     'Aug 23 – Sep 22', 'bg-lime-50 dark:bg-lime-950/40 text-lime-700 dark:text-lime-300',       'Earth'],
        'libra'       => ['Tula',      'Sep 23 – Oct 22', 'bg-pink-50 dark:bg-pink-950/40 text-pink-700 dark:text-pink-300',       'Air'],
        'scorpio'     => ['Vrishchik', 'Oct 23 – Nov 21', 'bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-300',           'Water'],
        'sagittarius' => ['Dhanu',     'Nov 22 – Dec 21', 'bg-amber-100/70 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300','Fire'],
        'capricorn'   => ['Makar',     'Dec 22 – Jan 19', 'bg-slate-100 dark:bg-slate-800/60 text-slate-700 dark:text-slate-200',  'Earth'],
        'aquarius'    => ['Kumbh',     'Jan 20 – Feb 18', 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300',       'Air'],
        'pisces'      => ['Meen',      'Feb 19 – Mar 20', 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300',       'Water'],
    ];

    // Load dynamic Zodiac metadata from Admin DB (SeoZodiacSign)
    try {
        $dbSigns = \App\Models\SeoZodiacSign::orderBy('sort_order')->get();
        foreach ($dbSigns as $ds) {
            $signMeta[$ds->sign] = [
                $ds->hindi_name,
                $ds->date_range,
                $ds->badge_classes ?: ($signMeta[$ds->sign][2] ?? 'bg-amber-50 text-surya-red'),
                $ds->element ?: ($signMeta[$ds->sign][3] ?? 'Fire'),
            ];
        }
    } catch (\Throwable $e) {
    }

    $s1 = strtolower((string) ($compatSign1 ?? ''));
    $s2 = strtolower((string) ($compatSign2 ?? ''));
    $isPair = $s1 !== '' && $s2 !== '' && isset($signMeta[$s1], $signMeta[$s2]);
    $isSingle = $s1 !== '' && !$isPair && isset($signMeta[$s1]);

    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: ($isPair ? ucfirst($s1) . ' & ' . ucfirst($s2) . ' Compatibility' : ($isSingle ? ucfirst($s1) . ' Compatibility' : 'Compatibility With Zodiac Sign'))));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));

    // Deterministic element-aware compatibility scores
    $elPairScore = function (string $a, string $b, int $offset) use ($signMeta): int {
        $ea = $signMeta[$a][3] ?? 'Fire';
        $eb = $signMeta[$b][3] ?? 'Fire';
        $base = match (true) {
            $ea === $eb => 86,
            ($ea === 'Fire' && $eb === 'Air') || ($ea === 'Air' && $eb === 'Fire') => 84,
            ($ea === 'Earth' && $eb === 'Water') || ($ea === 'Water' && $eb === 'Earth') => 82,
            ($ea === 'Fire' && $eb === 'Earth') || ($ea === 'Earth' && $eb === 'Fire') => 62,
            ($ea === 'Air' && $eb === 'Water') || ($ea === 'Water' && $eb === 'Air') => 64,
            default => 58,
        };
        $pairKey = strcmp($a, $b) <= 0 ? "{$a}:{$b}" : "{$b}:{$a}";
        $delta = (crc32($pairKey . ':' . $offset) % 15) - 7;
        return max(42, min(97, $base + $delta));
    };
@endphp

<!-- Compact Hero Banner -->
<section class="relative mb-6 rounded-2xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/50 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-5 py-4 sm:px-6 sm:py-5 shadow-sm overflow-hidden">
    <div class="relative z-10 max-w-3xl">
        @php
            $cWords = explode(' ', $heading);
            $cFirst = array_shift($cWords) ?: $heading;
            $cRest = implode(' ', $cWords);
        @endphp
        <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
            {{ $cFirst }} @if($cRest)<span class="surya-headline-gradient">{{ $cRest }}</span>@endif
        </h1>
        <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-2 leading-snug">
            {{ $heroSubtitle !== '' && !str_contains($heroSubtitle, 'traditional Vedic astrology guidance')
                ? $heroSubtitle
                : 'Discover love, marriage, friendship, and communication compatibility between any two zodiac signs using Vedic and element harmony.' }}
        </p>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    <!-- Main Column -->
    <div class="lg:col-span-8 space-y-8">

        <!-- Interactive Sign-Pair Compatibility Selector -->
        <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 shadow-sm"
                 x-data="{ s1: '{{ $s1 ?: 'aries' }}', s2: '{{ $s2 ?: 'taurus' }}' }">
            <h2 class="type-h2-20-600 text-slate-900 dark:text-white mb-1">Are You Compatible?</h2>
            <p class="type-body-13 text-slate-500 dark:text-amber-100/65 mb-4">Select both zodiac signs to view your detailed compatibility report.</p>
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-4">
                    <label class="block type-caption-12-600 mb-1.5">Your Sign</label>
                    <select x-model="s1" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-3.5 text-sm text-slate-900 dark:text-white">
                        @foreach($signMeta as $sk => $sv)
                            <option value="{{ $sk }}">{{ ucfirst($sk) }} ({{ $sv[0] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-4">
                    <label class="block type-caption-12-600 mb-1.5">Partner's Sign</label>
                    <select x-model="s2" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-3.5 text-sm text-slate-900 dark:text-white">
                        @foreach($signMeta as $sk => $sv)
                            <option value="{{ $sk }}">{{ ucfirst($sk) }} ({{ $sv[0] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-4">
                    <button type="button" @click="window.location.href = `/compatibility/${s1}/${s2}`"
                            class="w-full h-11 rounded-xl bg-surya-red hover:bg-surya-red-dark text-white type-button-13 font-semibold shadow-sm transition cursor-pointer">
                        Check Match &rarr;
                    </button>
                </div>
            </div>
        </section>

        @if($isPair)
            @php
                $lovePct = $elPairScore($s1, $s2, 1);
                $marriagePct = $elPairScore($s1, $s2, 2);
                $friendPct = $elPairScore($s1, $s2, 3);
                $commPct = $elPairScore($s1, $s2, 4);
                $overallPct = (int) round(($lovePct + $marriagePct + $friendPct + $commPct) / 4);
            @endphp
            <!-- Pair Result Card -->
            <section class="bg-white dark:bg-[#25101A]/95 border border-surya-gold/50 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-14 rounded-full {{ $signMeta[$s1][2] }} border border-surya-gold/40 flex items-center justify-center">
                            <x-seo-zodiac-icon :sign="$s1" class="w-7 h-7" />
                        </div>
                        <span class="text-rose-500 text-lg"><i class="fa-solid fa-heart"></i></span>
                        <div class="w-14 h-14 rounded-full {{ $signMeta[$s2][2] }} border border-surya-gold/40 flex items-center justify-center">
                            <x-seo-zodiac-icon :sign="$s2" class="w-7 h-7" />
                        </div>
                        <div class="ml-1">
                            <h2 class="type-h2-20-600 text-slate-900 dark:text-white">{{ ucfirst($s1) }} &amp; {{ ucfirst($s2) }}</h2>
                            <p class="type-caption-12-400 text-slate-500 dark:text-amber-100/65">{{ $signMeta[$s1][3] }} + {{ $signMeta[$s2][3] }} Element Match</p>
                        </div>
                    </div>
                    <div class="px-5 py-2.5 rounded-2xl bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/50 text-center">
                        <div class="type-h2-26-600 type-numeric text-surya-red dark:text-surya-gold">{{ $overallPct }}%</div>
                        <div class="type-small-10 uppercase text-slate-500 dark:text-amber-200/70">Overall Match</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach([
                        ['Love & Romance', $lovePct, 'bg-rose-500'],
                        ['Trust & Marriage', $marriagePct, 'bg-amber-500'],
                        ['Friendship', $friendPct, 'bg-emerald-500'],
                        ['Communication', $commPct, 'bg-sky-500'],
                    ] as [$label, $val, $bar])
                        <div class="rounded-2xl bg-stone-50/80 dark:bg-white/5 border border-stone-200/70 dark:border-white/10 p-4">
                            <div class="flex items-center justify-between text-sm font-semibold mb-2">
                                <span class="text-slate-800 dark:text-white">{{ $label }}</span>
                                <span class="type-numeric text-surya-red dark:text-surya-gold">{{ $val }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-black/5 dark:bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full {{ $bar }}" style="width: {{ $val }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="type-body-15 text-slate-700 dark:text-amber-100/85 leading-relaxed">
                    <strong>{{ ucfirst($s1) }} ({{ $signMeta[$s1][3] }})</strong> and <strong>{{ ucfirst($s2) }} ({{ $signMeta[$s2][3] }})</strong> share a <strong>{{ $overallPct }}%</strong> overall compatibility score. For complete marriage matching including Nakshatras, 36 Gunas, and Mangal Dosha, try our <a href="/kundli-matching" class="text-surya-red dark:text-surya-gold underline">Kundli Matching</a> tool or consult a verified astrologer.
                </p>
            </section>
        @endif

        <!-- Choose Your Sign (6x2 Grid) -->
        <section>
            <h2 class="type-h2-26 text-slate-900 dark:text-white mb-4">
                {{ $isSingle ? ucfirst($s1) . ' Compatibility With All 12 Signs' : 'Choose Your Sign' }}
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                @foreach($signMeta as $sign => $sm)
                    <a href="{{ $isSingle ? "/compatibility/{$s1}/{$sign}" : "/compatibility/{$sign}" }}"
                       class="group bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold rounded-2xl p-4 text-center shadow-sm hover:-translate-y-0.5 transition-all">
                        <div class="w-12 h-12 mx-auto rounded-full {{ $sm[2] }} border border-surya-gold/25 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                            <x-seo-zodiac-icon :sign="$sign" class="w-6 h-6" />
                        </div>
                        <div class="type-subheading-14 text-slate-900 dark:text-white">
                            {{ $isSingle ? ucfirst($s1) . ' & ' . ucfirst($sign) : ucfirst($sign) }}
                        </div>
                        <div class="type-small-11-400 text-slate-500 dark:text-amber-100/60 mt-0.5">{{ $sm[1] }}</div>
                    </a>
                @endforeach
            </div>
        </section>

        @if(!empty($translation->body_html))
            <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                {!! $translation->body_html !!}
            </article>
        @endif

        <x-seo-page-faqs page-key="compatibility" title="Compatibility FAQs" />
    </div>

    <!-- Right Sidebar -->
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 shadow-sm">
            <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Love &amp; Compatibility experts</h3>
            <div class="space-y-3">
                @foreach($sidebarAstrologers as $exp)
                @php
                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                    $expPhoto = $exp->profile_photo_url ?? null;
                    $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 5), 1);
                    $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                    $expSkills = is_array($exp->areas_of_expertise) ? implode(', ', array_slice($exp->areas_of_expertise, 0, 3)) : 'Love, Vedic';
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
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">Compatibility Tools</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/kundli-matching', 'Kundli Matching (36 Gunas)'],
                    ['/love-calculator', 'Love Calculator'],
                    ['/kundli', 'Free Janam Kundli'],
                    ['/horoscope/daily-love-horoscope', 'Daily Love Horoscope'],
                ] as [$cUrl, $cLbl])
                    <li>
                        <a href="{{ $cUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <span>{{ $cLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
</div>
@endsection
