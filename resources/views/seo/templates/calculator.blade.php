@extends('seo.layouts.app')

@section('inline_seo_body', '1')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $currentPath = '/' . ltrim(request()->path(), '/');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));

    $hWords = explode(' ', $heading ?: 'Free Astrology Calculator');
    $hSplit = count($hWords) >= 3 ? 2 : 1;
    $hFirst = implode(' ', array_slice($hWords, 0, $hSplit));
    $hRest = implode(' ', array_slice($hWords, $hSplit));

    $needsTime = in_array($calculatorKey ?? '', [
        'rashi', 'ascendant', 'rising-sign', 'nakshatra', 'dasha',
        'birth-chart', 'mangal-dosh', 'sade-sati', 'kaal-sarp',
        'atmakaraka', 'ishta-devata', 'transit-chart',
    ], true);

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

            <!-- Calculator Input Card -->
            <form method="POST" class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-7 shadow-sm space-y-5">
                @csrf
                @if($isNameCalc)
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
                            <div class="relative" x-data="{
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
                                <div x-show="open" x-cloak x-transition style="background-color: #ffffff;" class="dark:!bg-[#1e0c15] absolute left-0 right-0 sm:right-auto sm:w-72 mt-2 rounded-2xl border border-amber-200 dark:border-surya-gold/40 shadow-2xl p-4 z-50">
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
                            <div>
                                <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Place of Birth <span class="font-normal text-slate-400">(City, Country)</span></label>
                                <input type="text" name="place" value="{{ old('place', request('place')) }}" placeholder="e.g. Mumbai, Maharashtra, India" class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                            </div>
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
                                    : 'Your exact birth time fixes the Lagna — it decides which sign was rising on the eastern horizon.') }}
                        </p>
                        @endif
                    </div>
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
                    <style>
                        .flatpickr-calendar { border-radius: 16px; border: 1px solid rgba(201,154,91,0.35); box-shadow: 0 18px 40px -12px rgba(28,19,4,0.22); }
                        .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #8B0D31; border-color: #8B0D31; }
                        .dark .flatpickr-calendar { background: #1e0c15; color: #fef3c7; }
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

                <div class="flex flex-wrap gap-3 pt-1">
                    <button type="submit" class="px-7 py-3 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-13 font-semibold shadow-md border border-surya-gold/40 transition cursor-pointer">Calculate Now &rarr;</button>
                    <a href="{{ url()->current() }}" class="px-5 py-3 rounded-full bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/15 text-slate-700 dark:text-amber-100 type-button-13 hover:border-surya-gold transition">Reset</a>
                </div>
            </form>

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

                    @if(!empty($calcResult['mangal_report']) && is_array($calcResult['mangal_report']))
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
                                <a href="{{ url()->current() }}" class="px-5 py-2.5 rounded-full border border-stone-300 dark:border-white/20 text-slate-700 dark:text-amber-100 text-xs font-semibold hover:border-surya-gold transition">Calculate Again</a>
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
                </div>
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
                    @php $isAct = $currentPath === $cUrl; @endphp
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
@endsection
