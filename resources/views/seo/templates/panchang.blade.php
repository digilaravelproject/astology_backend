@extends('seo.layouts.app')

@section('content')
@php
    $dateLabel = \Carbon\Carbon::parse($date)->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $dateLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $dateLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
    $currentBase = '/' . ltrim(request()->path(), '/');
    $activeMode = $panchangMode ?? 'today';
    $activeElement = $panchangElement ?? null;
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
    $prevDate = \Carbon\Carbon::parse($date)->subDay()->toDateString();
    $nextDate = \Carbon\Carbon::parse($date)->addDay()->toDateString();
    $todayStr = now('Asia/Kolkata')->toDateString();
    $tithiEnd = is_array($pd['tithi'] ?? null) ? ($pd['tithi']['ends_at'] ?? null) : null;
    $nakEnd = is_array($pd['nakshatra'] ?? null) ? ($pd['nakshatra']['ends_at'] ?? null) : null;
    $yogaEnd = is_array($pd['yoga'] ?? null) ? ($pd['yoga']['ends_at'] ?? null) : null;
    $karanaEnd = is_array($pd['karana'] ?? null) ? ($pd['karana']['ends_at'] ?? null) : null;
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
@endphp

<section class="relative pb-6 mb-6 overflow-hidden">
    <svg class="hidden md:block absolute -right-10 -top-12 w-72 h-72 text-surya-gold/25 pointer-events-none select-none animate-spin-slow" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.9">
        <circle cx="100" cy="100" r="95" /><circle cx="100" cy="100" r="72" /><circle cx="100" cy="100" r="34" />
        <polygon points="100,28 118,82 172,100 118,118 100,172 82,118 28,100 82,82" />
    </svg>
    <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="max-w-2xl">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <p class="type-caption-12-500 text-slate-600 dark:text-amber-200/80 flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-surya-gold"></i>
                    {{ $city?->name ?? 'Mumbai' }}{{ $city?->state ? ', ' . $city->state : '' }} · {{ $city?->timezone ?? 'Asia/Kolkata' }}
                </p>
                @if($isLiveApi)
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">● Live Panchang</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-900 dark:bg-amber-900/40 dark:text-amber-200">● Astronomical</span>
                @endif
            </div>
            <h1 class="type-h1 text-slate-900 dark:text-white">{{ $heading }}</h1>
            @if($heroSubtitle !== '')
                <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-2">{{ $heroSubtitle }}</p>
            @endif
        </div>

        <form method="GET" class="flex flex-wrap gap-2 shrink-0">
            <select name="city" aria-label="Select city" class="rounded-full px-4 py-2.5 type-caption-13-600 bg-white dark:bg-[#1C1217] text-slate-900 dark:text-white border border-stone-200 dark:border-surya-gold/30 shadow-sm">
                @foreach($cities as $c)
                    <option value="{{ $c->slug }}" @selected($city && $city->id === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" aria-label="Select date" class="rounded-full px-4 py-2.5 type-caption-13-600 bg-white dark:bg-[#1C1217] text-slate-900 dark:text-white border border-stone-200 dark:border-surya-gold/30 shadow-sm">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13 shadow-md transition">{{ $pl['get_btn'] }}</button>
        </form>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8 space-y-6">
        {{-- Day Navigation Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-2 bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl px-4 py-2.5 shadow-sm">
            <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $prevDate }}" class="type-button-12 text-slate-700 dark:text-amber-100 hover:text-surya-red dark:hover:text-surya-gold transition">{{ $pl['prev'] }}</a>
            <div class="flex items-center gap-2">
                <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $todayStr }}" class="px-3.5 py-1 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/40 type-button-12 text-surya-red dark:text-surya-gold">{{ $pl['today'] }}</a>
                <span class="type-caption-12-500 text-slate-500 dark:text-amber-100/70 hidden sm:inline">{{ $dateLabel }}</span>
            </div>
            <a href="{{ $currentBase }}?city={{ $city?->slug ?? 'mumbai' }}&amp;date={{ $nextDate }}" class="type-button-12 text-slate-700 dark:text-amber-100 hover:text-surya-red dark:hover:text-surya-gold transition">{{ $pl['next'] }}</a>
        </div>

        @if(!empty($panchang['success']))

            {{-- ELEMENT SPOTLIGHT: Rahu Kaal --}}
            @if($activeElement === 'rahu-kaal')
                <section class="bg-white dark:bg-[#25101A]/90 border border-rose-200 dark:border-rose-700/40 rounded-3xl p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="w-9 h-9 rounded-xl bg-rose-600 text-white flex items-center justify-center"><i class="fa-solid fa-clock"></i></span>
                            {{ $pl['rahu'] }} — {{ $city?->name ?? 'Mumbai' }}
                        </h2>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200">Avoid New Work</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-2xl p-5 bg-rose-50/80 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/40">
                            <div class="type-small-11 uppercase text-rose-700 dark:text-rose-300">{{ $pl['rahu'] }}</div>
                            <div class="text-2xl font-bold text-rose-900 dark:text-rose-100 mt-1">{{ $valText($pd['rahu_kaal'] ?? null) }}</div>
                            <p class="type-caption-12-400 text-rose-800/80 dark:text-rose-200/70 mt-1">Avoid starting new ventures, travel, or signing agreements.</p>
                        </div>
                        <div class="rounded-2xl p-5 bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/40">
                            <div class="type-small-11 uppercase text-emerald-700 dark:text-emerald-300">{{ $pl['abhijit'] }}</div>
                            <div class="text-2xl font-bold text-emerald-900 dark:text-emerald-100 mt-1">{{ $valText($pd['abhijit_muhurat'] ?? null) }}</div>
                            <p class="type-caption-12-400 text-emerald-800/80 dark:text-emerald-200/70 mt-1">Best auspicious window of the day for important tasks.</p>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="type-small-10 uppercase text-slate-500 dark:text-amber-200/70">{{ $pl['gulika'] }}</div>
                            <div class="text-lg font-semibold text-slate-900 dark:text-white mt-0.5">{{ $valText($pd['gulika_kaal'] ?? null) }}</div>
                        </div>
                        <div class="rounded-2xl p-4 bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10">
                            <div class="type-small-10 uppercase text-slate-500 dark:text-amber-200/70">{{ $pl['yama'] }}</div>
                            <div class="text-lg font-semibold text-slate-900 dark:text-white mt-0.5">{{ $valText($pd['yamaganda_kaal'] ?? null) }}</div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- ELEMENT SPOTLIGHT: Tithi / Yoga / Karana / Vaar --}}
            @if($activeElement === 'tithi')
                <section class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
                    <div class="type-small-11 uppercase text-surya-gold">{{ $pl['tithi'] }} · {{ $valText($pd['paksha'] ?? null) }}</div>
                    <div class="text-3xl font-bold mt-1">{{ $valText($pd['tithi'] ?? null) }}</div>
                    @if($tithiEnd)<p class="type-body-14 text-amber-100/90 mt-2">Active until <strong>{{ $tithiEnd }}</strong> ({{ $city?->timezone ?? 'Asia/Kolkata' }})</p>@endif
                </section>
            @elseif($activeElement === 'yoga')
                <section class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
                    <div class="type-small-11 uppercase text-surya-gold">{{ $pl['yoga'] }}</div>
                    <div class="text-3xl font-bold mt-1">{{ $valText($pd['yoga'] ?? null) }}</div>
                    @if($yogaEnd)<p class="type-body-14 text-amber-100/90 mt-2">Active until <strong>{{ $yogaEnd }}</strong></p>@endif
                </section>
            @elseif($activeElement === 'karana')
                <section class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
                    <div class="type-small-11 uppercase text-surya-gold">{{ $pl['karana'] }}</div>
                    <div class="text-3xl font-bold mt-1">{{ $valText($pd['karana'] ?? null) }}</div>
                    <div class="flex flex-wrap gap-4 mt-2 type-body-14 text-amber-100/90">
                        @if($karanaEnd)<span>Ends: <strong>{{ $karanaEnd }}</strong></span>@endif
                        @if(!empty($pd['karana']['next']))<span>Next Karana: <strong>{{ $pd['karana']['next'] }}</strong></span>@endif
                    </div>
                </section>
            @elseif($activeElement === 'vaar')
                <section class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
                    <div class="type-small-11 uppercase text-surya-gold">{{ $pl['vaar'] }}</div>
                    <div class="text-3xl font-bold mt-1">{{ $valText($pd['vaar'] ?? ($pd['weekday'] ?? null)) }}</div>
                    <div class="flex flex-wrap gap-4 mt-2 type-body-14 text-amber-100/90">
                        @if(!empty($pd['vaar_lord']))<span>Ruling Planet: <strong>{{ $pd['vaar_lord'] }}</strong></span>@endif
                        @if(!empty($pd['vaar_deity']))<span>Presiding Deity: <strong>{{ $pd['vaar_deity'] }}</strong></span>@endif
                    </div>
                </section>
            @endif

            {{-- ELEMENT SPOTLIGHT: Gowri Panchangam --}}
            @if($activeElement === 'gowri-panchangam' && (!empty($gowriDay) || !empty($gowriNight)))
                <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm space-y-5">
                    <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Gowri Panchangam — {{ $city?->name ?? 'Mumbai' }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([['Day', $gowriDay], ['Night', $gowriNight]] as [$gLabel, $gRows])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white font-semibold text-sm">{{ $gLabel }} Gowri</div>
                                <table class="w-full text-sm">
                                    <tbody>
                                        @foreach($gRows as $slot)
                                            <tr class="border-t border-stone-100 dark:border-white/5">
                                                <td class="px-4 py-2 font-semibold text-slate-900 dark:text-white">{{ $slot['name'] }}</td>
                                                <td class="px-2 py-2 text-slate-600 dark:text-amber-100/80 whitespace-nowrap">{{ $slot['start'] }} – {{ $slot['end'] }}</td>
                                                <td class="px-3 py-2 text-right">
                                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $qualityBadge($slot['quality'] ?? 'neutral') }}">{{ ucfirst($slot['quality'] ?? 'neutral') }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- FULL CHOGHADIYA TABLES (Spotlight on choghadiya page, always shown on today/tomorrow) --}}
            @if(($activeElement === 'choghadiya' || $activeElement === null) && (!empty($choghadiyaDay) || !empty($choghadiyaNight)))
                <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="type-h2-20-600 text-slate-900 dark:text-white">{{ $activeElement === 'choghadiya' ? 'Today Choghadiya Muhurat' : 'Choghadiya Muhurat' }}</h2>
                        <div class="flex items-center gap-2 text-[11px] font-semibold">
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Auspicious</span>
                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Neutral</span>
                            <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800">Avoid</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([[$pl['day_chog'], $choghadiyaDay, 'fa-sun'], [$pl['night_chog'], $choghadiyaNight, 'fa-moon']] as [$cTitle, $cRows, $cIcon])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white font-semibold text-sm flex items-center gap-2">
                                    <i class="fa-solid {{ $cIcon }} text-surya-gold"></i> {{ $cTitle }}
                                </div>
                                <table class="w-full text-sm">
                                    <tbody>
                                        @foreach($cRows as $slot)
                                            <tr class="border-t border-stone-100 dark:border-white/5 hover:bg-stone-50/70 dark:hover:bg-white/5 transition">
                                                <td class="px-4 py-2.5 font-semibold text-slate-900 dark:text-white">
                                                    {{ $slot['name'] }}
                                                    <span class="block text-[11px] font-normal text-slate-400">{{ $slot['ruler'] ?? '' }}</span>
                                                </td>
                                                <td class="px-2 py-2.5 text-slate-600 dark:text-amber-100/80 whitespace-nowrap font-medium">{{ $slot['start'] }} – {{ $slot['end'] }}</td>
                                                <td class="px-3 py-2.5 text-right">
                                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $qualityBadge($slot['quality'] ?? 'neutral') }}">{{ $slot['nature'] ?? ucfirst($slot['quality'] ?? '') }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- FULL HORA TABLES (Spotlight on hora page) --}}
            @if($activeElement === 'hora' && (!empty($horaDay) || !empty($horaNight)))
                <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm space-y-5">
                    <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Today Planetary Hora Timings</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([[$pl['day_hora'], $horaDay, 'fa-sun'], [$pl['night_hora'], $horaNight, 'fa-moon']] as [$hTitle, $hRows, $hIcon])
                            <div class="rounded-2xl border border-stone-200 dark:border-white/10 overflow-hidden">
                                <div class="px-4 py-2.5 bg-surya-red text-white font-semibold text-sm flex items-center gap-2">
                                    <i class="fa-solid {{ $hIcon }} text-surya-gold"></i> {{ $hTitle }}
                                </div>
                                <table class="w-full text-sm">
                                    <tbody>
                                        @foreach($hRows as $slot)
                                            <tr class="border-t border-stone-100 dark:border-white/5 hover:bg-stone-50/70 dark:hover:bg-white/5 transition">
                                                <td class="px-4 py-2.5 font-semibold text-slate-900 dark:text-white">{{ $slot['planet'] }}</td>
                                                <td class="px-2 py-2.5 text-slate-600 dark:text-amber-100/80 whitespace-nowrap">{{ $slot['start'] }} – {{ $slot['end'] }}</td>
                                                <td class="px-3 py-2.5 text-[11px] text-slate-500 dark:text-amber-100/65">{{ $slot['guidance'] ?? '' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Core 12-Card Panchang Grid --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach([
                    ['fa-book-open', $pl['tithi'], $valText($pd['tithi'] ?? null), $tithiEnd ? 'Till ' . $tithiEnd : ($pd['paksha'] ?? null), 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-star', $pl['nakshatra'], $valText($pd['nakshatra'] ?? null), $nakEnd ? 'Till ' . $nakEnd : null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-om', $pl['yoga'], $valText($pd['yoga'] ?? null), $yogaEnd ? 'Till ' . $yogaEnd : null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-circle-half-stroke', $pl['karana'], $valText($pd['karana'] ?? null), $karanaEnd ? 'Till ' . $karanaEnd : null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-calendar-day', $pl['vaar'], $valText($pd['vaar'] ?? ($pd['weekday'] ?? null)), $valText($pd['paksha'] ?? null) !== '—' ? $valText($pd['paksha'] ?? null) : null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-sun', $pl['sun'], $valText($pd['sunrise'] ?? null) . ' / ' . $valText($pd['sunset'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-moon', $pl['moon'], $valText($pd['moonrise'] ?? null) . ' / ' . $valText($pd['moonset'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-hands-praying', $pl['abhijit'], $valText($pd['abhijit_muhurat'] ?? null), 'Auspicious', 'border-emerald-300/80 dark:border-emerald-700/50'],
                    ['fa-clock', $pl['rahu'], $valText($pd['rahu_kaal'] ?? null), 'Avoid New Work', 'border-rose-300/80 dark:border-rose-700/50'],
                    ['fa-hourglass-half', $pl['gulika'], $valText($pd['gulika_kaal'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-triangle-exclamation', $pl['yama'], $valText($pd['yamaganda_kaal'] ?? null), null, 'border-stone-200/80 dark:border-surya-red/30'],
                    ['fa-globe', $pl['tz'], $city?->timezone ?? 'Asia/Kolkata', $date, 'border-stone-200/80 dark:border-surya-red/30'],
                ] as [$icon, $label, $val, $sub, $borderCls])
                    <div class="bg-white dark:bg-[#25101A]/90 border {{ $borderCls }} rounded-2xl p-4 shadow-sm flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-surya-red text-surya-gold flex items-center justify-center shrink-0"><i class="fa-solid {{ $icon }} text-sm"></i></div>
                        <div class="min-w-0">
                            <div class="type-small-10 uppercase text-surya-gold">{{ $label }}</div>
                            <div class="type-subheading-14 text-slate-900 dark:text-white mt-0.5 break-words">{{ $val }}</div>
                            @if($sub)<div class="type-small-10 text-slate-500 dark:text-amber-100/60 mt-0.5">{{ $sub }}</div>@endif
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Compact Disclaimer Footer --}}
            <div class="px-4 py-2.5 rounded-2xl bg-amber-50/70 dark:bg-surya-maroon/30 border border-surya-gold/30 type-caption-12-500 text-amber-900/90 dark:text-amber-100/80 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-surya-gold"></i>
                <span>{{ $isLiveApi ? $pl['note_live'] : $pl['note_fallback'] }}</span>
            </div>
        @else
            <section class="bg-white dark:bg-[#25101A]/90 border border-amber-200 dark:border-surya-red/30 rounded-3xl p-8 text-center shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-2xl text-surya-gold mb-2"></i>
                <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Panchang temporarily unavailable</h2>
                <p class="type-body-14 text-slate-600 dark:text-amber-100/75 mt-1">Please try another city/date or refresh in a moment.</p>
            </section>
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
                    ['/panchang/today', 'Today Panchang', null, 'today'],
                    ['/panchang/tomorrow', 'Tomorrow Panchang', null, 'tomorrow'],
                    ['/panchang/rahu-kaal', 'Rahu Kaal', 'rahu-kaal', 'element'],
                    ['/panchang/choghadiya', 'Choghadiya', 'choghadiya', 'element'],
                    ['/panchang/tithi', 'Tithi', 'tithi', 'element'],
                    ['/panchang/vaar', 'Vaar', 'vaar', 'element'],
                    ['/panchang/hora', 'Hora', 'hora', 'element'],
                    ['/panchang/karana', 'Karana', 'karana', 'element'],
                    ['/panchang/yoga', 'Yoga', 'yoga', 'element'],
                    ['/kn/panchang/gowri-panchangam', 'Gowri Panchangam', 'gowri-panchangam', 'element'],
                    ['/shubh-muhurat', 'Shubh Muhurat 2027', 'shubh-muhurat', 'other'],
                ] as [$pUrl, $pLbl, $pEl, $pMode])
                    @php
                        $isActiveLink = ($pMode === 'element' && $activeElement === $pEl)
                            || ($pMode === 'today' && $activeMode === 'today' && $activeElement === null && str_contains($currentBase, '/today'))
                            || ($pMode === 'tomorrow' && $activeMode === 'tomorrow');
                    @endphp
                    <li>
                        <a href="{{ $pUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl transition {{ $isActiveLink ? 'bg-surya-red text-white font-semibold' : 'text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                            <span>{{ $pLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] {{ $isActiveLink ? 'text-surya-gold' : 'text-slate-400' }}"></i>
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
