@extends('seo.layouts.app')

@section('content')
@php
    $dateLabel = \Carbon\Carbon::parse($date)->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $dateLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $dateLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
    $currentBase = '/' . ltrim(request()->path(), '/');
@endphp

<section class="relative pb-8 mb-6 overflow-hidden">
    <svg class="hidden md:block absolute -right-10 -top-12 w-72 h-72 text-surya-gold/25 pointer-events-none select-none animate-spin-slow" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.9">
        <circle cx="100" cy="100" r="95" /><circle cx="100" cy="100" r="72" /><circle cx="100" cy="100" r="34" />
        <polygon points="100,28 118,82 172,100 118,118 100,172 82,118 28,100 82,82" />
    </svg>
    <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="max-w-2xl">
            <p class="type-caption-12-500 text-slate-600 dark:text-amber-200/80 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-surya-gold"></i> {{ $city?->name ?? 'Mumbai' }}, {{ $city?->state ?? 'India' }} · {{ $city?->timezone ?? 'Asia/Kolkata' }}
            </p>
            <h1 class="type-h1 text-slate-900 dark:text-white">{{ $heading }}</h1>
            @if($heroSubtitle !== '')
                <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-3">{{ $heroSubtitle }}</p>
            @endif
        </div>
    @php
        $loc = strtolower($localeCode ?? 'en');
        $pl = [
            'get_btn' => ['en' => 'Get Panchang', 'hi' => 'पंचांग देखें', 'mr' => 'पंचांग पहा', 'kn' => 'ಪಂಚಾಂಗ ನೋಡಿ'][$loc] ?? 'Get Panchang',
            'prev' => ['en' => '← Prev Day', 'hi' => '← पिछला दिन', 'mr' => '← मागील दिवस', 'kn' => '← ಹಿಂದಿನ ದಿನ'][$loc] ?? '← Prev Day',
            'today' => ['en' => 'Today', 'hi' => 'आज', 'mr' => 'आज', 'kn' => 'ಇಂದು'][$loc] ?? 'Today',
            'next' => ['en' => 'Next Day →', 'hi' => 'अगला दिन →', 'mr' => 'पुढील दिवस →', 'kn' => 'ಮುಂದಿನ ದಿನ →'][$loc] ?? 'Next Day →',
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
            'note' => ['en' => 'Indicative Panchang preview shown for reference. Confirm important Muhurat timings with a verified astrologer.', 'hi' => 'संदर्भ के लिए सांकेतिक पंचांग दिखाया गया है। महत्वपूर्ण मुहूर्त के लिए अनुभवी ज्योतिषी से परामर्श लें।', 'mr' => 'संदर्भासाठी सांकेतिक पंचांग दर्शविले आहे. महत्त्वाच्या मुहूर्तासाठी ज्योतिषींचा सल्ला घ्या.', 'kn' => 'ಉಲ್ಲೇಖಕ್ಕಾಗಿ ಸೂಚಕ ಪಂಚಾಂಗವನ್ನು ತೋರಿಸಲಾಗಿದೆ. ಪ್ರಮುಖ ಮುಹೂರ್ತಗಳಿಗಾಗಿ ಜ್ಯೋತಿಷಿಗಳನ್ನು ಸಂಪರ್ಕಿಸಿ.'][$loc] ?? 'Indicative Panchang preview shown for reference.',
        ];
    @endphp
        <form method="GET" class="flex flex-wrap gap-2 shrink-0">
            <select name="city" class="rounded-full px-4 py-2.5 type-caption-13-600 bg-white dark:bg-[#1C1217] text-slate-900 dark:text-white border border-stone-200 dark:border-surya-gold/30 shadow-sm">
                @foreach($cities as $c)
                    <option value="{{ $c->slug }}" @selected($city && $city->id === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" class="rounded-full px-4 py-2.5 type-caption-13-600 bg-white dark:bg-[#1C1217] text-slate-900 dark:text-white border border-stone-200 dark:border-surya-gold/30 shadow-sm">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13 shadow-md transition">{{ $pl['get_btn'] }}</button>
        </form>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8 space-y-6">
        @if(!empty($panchang['is_mock']))
            <div class="px-4 py-3 rounded-2xl bg-amber-50/90 dark:bg-surya-maroon/40 border border-surya-gold/40 type-caption-12-500 text-amber-900 dark:text-amber-100">
                {{ $pl['note'] }}
            </div>
        @endif

        @if(!empty($panchang['success']))
            @php
                $pd = is_array($panchang['data'] ?? null) ? $panchang['data'] : $panchang;
                $valText = function ($v): string {
                    if (is_array($v)) {
                        if (isset($v['name'])) return (string) $v['name'];
                        if (isset($v['start'], $v['end'])) return $v['start'] . ' – ' . $v['end'];
                        return json_encode($v);
                    }
                    return (string) ($v ?: '—');
                };
                $prevDate = \Carbon\Carbon::parse($date)->subDay()->toDateString();
                $nextDate = \Carbon\Carbon::parse($date)->addDay()->toDateString();
                $todayStr = now('Asia/Kolkata')->toDateString();
                $tithiEnd = is_array($pd['tithi'] ?? null) ? ($pd['tithi']['ends_at'] ?? null) : null;
                $nakEnd = is_array($pd['nakshatra'] ?? null) ? ($pd['nakshatra']['ends_at'] ?? null) : null;
            @endphp
            <div class="flex flex-wrap items-center justify-between gap-2 bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl px-4 py-2.5 shadow-sm">
                <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $prevDate }}" class="type-button-12 text-slate-700 dark:text-amber-100 hover:text-surya-red dark:hover:text-surya-gold transition">{{ $pl['prev'] }}</a>
                <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $todayStr }}" class="px-3.5 py-1 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/40 type-button-12 text-surya-red dark:text-surya-gold">{{ $pl['today'] }}</a>
                <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $nextDate }}" class="type-button-12 text-slate-700 dark:text-amber-100 hover:text-surya-red dark:hover:text-surya-gold transition">{{ $pl['next'] }}</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    ['fa-book-open', $pl['tithi'], $valText($pd['tithi'] ?? null), $tithiEnd ? 'Till ' . $tithiEnd : null],
                    ['fa-star', $pl['nakshatra'], $valText($pd['nakshatra'] ?? null), $nakEnd ? 'Till ' . $nakEnd : null],
                    ['fa-om', $pl['yoga'], $valText($pd['yoga'] ?? null), null],
                    ['fa-circle-half-stroke', $pl['karana'], $valText($pd['karana'] ?? null), null],
                    ['fa-calendar-day', $pl['vaar'], $valText($pd['vaar'] ?? ($pd['weekday'] ?? null)), $valText($pd['paksha'] ?? null) !== '—' ? $valText($pd['paksha'] ?? null) : null],
                    ['fa-sun', $pl['sun'], $valText($pd['sunrise'] ?? null) . ' / ' . $valText($pd['sunset'] ?? null), null],
                    ['fa-moon', $pl['moon'], $valText($pd['moonrise'] ?? null) . ' / ' . $valText($pd['moonset'] ?? null), null],
                    ['fa-hands-praying', $pl['abhijit'], $valText($pd['abhijit_muhurat'] ?? null), 'Auspicious'],
                    ['fa-clock', $pl['rahu'], $valText($pd['rahu_kaal'] ?? null), 'Avoid New Work'],
                    ['fa-hourglass-half', $pl['gulika'], $valText($pd['gulika_kaal'] ?? null), null],
                    ['fa-triangle-exclamation', $pl['yama'], $valText($pd['yamaganda_kaal'] ?? null), null],
                    ['fa-globe', $pl['tz'], $city?->timezone ?? 'Asia/Kolkata', $date],
                ] as [$icon, $label, $val, $sub])
                <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-4 shadow-sm flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-surya-red text-surya-gold flex items-center justify-center shrink-0"><i class="fa-solid {{ $icon }} text-sm"></i></div>
                    <div class="min-w-0">
                        <div class="type-small-10 uppercase text-surya-gold">{{ $label }}</div>
                        <div class="type-subheading-14 text-slate-900 dark:text-white mt-0.5 break-words">{{ $val }}</div>
                        @if($sub)<div class="type-small-10 text-slate-500 dark:text-amber-100/60 mt-0.5">{{ $sub }}</div>@endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h2 class="type-h2-20-600 text-slate-900 dark:text-white mb-4">{{ $pl['cities_h'] }}</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($cities as $c)
                    <a href="{{ $currentBase }}?city={{ $c->slug }}&amp;date={{ $date }}"
                       class="px-3.5 py-1.5 rounded-full type-caption-12-600 border transition {{ $city && $city->id === $c->id ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-white/5 border-stone-200 dark:border-white/10 text-slate-800 dark:text-amber-100 hover:border-surya-gold' }}">
                        {{ $c->name }}
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">{{ $pl['elements'] }}</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/panchang/today', 'Today Panchang'],
                    ['/panchang/tomorrow', 'Tomorrow Panchang'],
                    ['/panchang/rahu-kaal', 'Rahu Kaal'],
                    ['/panchang/choghadiya', 'Choghadiya'],
                    ['/panchang/tithi', 'Tithi'],
                    ['/panchang/vaar', 'Vaar'],
                    ['/panchang/hora', 'Hora'],
                    ['/panchang/karana', 'Karana'],
                    ['/panchang/yoga', 'Yoga'],
                    ['/shubh-muhurat', 'Shubh Muhurat 2027'],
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
        <div class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
            <h3 class="type-subheading-15-600 mb-1.5">Find Your Auspicious Time</h3>
            <p class="type-caption-12-400 text-amber-100/85 mb-4">Consult a Vedic astrologer for personalized Muhurat.</p>
            <a href="/chat-with-astrologer" class="block text-center py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13">Consult Now &rarr;</a>
        </div>
    </aside>
</div>
@endsection
