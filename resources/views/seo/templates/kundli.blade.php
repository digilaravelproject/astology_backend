@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
@endphp

<section class="relative pb-8 mb-6 overflow-hidden">
    <div class="max-w-2xl">
        <p class="type-caption-12 uppercase text-surya-gold mb-2">Vedic Birth Chart</p>
        <h1 class="type-h1 text-slate-900 dark:text-white">{{ $heading }}</h1>
        <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-3">
            {{ $heroSubtitle !== '' ? $heroSubtitle : 'Enter your birth details for an instant Janam Kundli overview, planetary details, and house insights.' }}
        </p>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8 space-y-6">
        @if($errors->any())
            <div class="rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 p-4 type-caption-12-400 text-rose-800 dark:text-rose-200">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" x-data="{ kGender: '{{ old('gender', 'male') }}' }" class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-8 shadow-sm grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div class="sm:col-span-2"><label class="block type-caption-12-600 mb-1.5">Full Name</label><input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Rahul Sharma" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-4 py-2.5 type-body-14"></div>
            <div>
                <label class="block type-caption-12-600 mb-1.5">Gender</label>
                <input type="hidden" name="gender" :value="kGender">
                <div class="grid grid-cols-3 gap-2">
                    @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $gv => $gl)
                    <button type="button" @click="kGender = '{{ $gv }}'" :class="kGender === '{{ $gv }}' ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-[#120A0E] text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="py-2 rounded-full border type-button-12 transition">{{ $gl }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block type-caption-12-600 mb-1.5">Birth Date</label>
                <div class="relative">
                    <input type="text" id="kundli-birth-date" name="birth_date" value="{{ old('birth_date') }}" required readonly placeholder="Select birth date" class="w-full cursor-pointer rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-4 pr-10 py-2.5 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                    <i class="fa-regular fa-calendar text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2"></i>
                </div>
            </div>
            <div>
                <label class="block type-caption-12-600 mb-1.5">Birth Time (Optional)</label>
                <div class="relative">
                    <input type="text" id="kundli-birth-time" name="birth_time" value="{{ old('birth_time') }}" readonly placeholder="Select birth time" class="w-full cursor-pointer rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-4 pr-10 py-2.5 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
                    <i class="fa-regular fa-clock text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2"></i>
                </div>
            </div>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
            <style>
                .flatpickr-calendar { border-radius: 16px; border: 1px solid rgba(201,154,91,0.35); box-shadow: 0 18px 40px -12px rgba(28,19,4,0.22); font-family: inherit; }
                .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #8B0D31; border-color: #8B0D31; }
                .flatpickr-day.today { border-color: #C99A5B; }
                .flatpickr-months .flatpickr-month, .flatpickr-weekdays { color: #8B0D31; }
                .dark .flatpickr-calendar { background: #1e0c15; border-color: rgba(201,154,91,0.35); color: #fef3c7; }
                .dark .flatpickr-day { color: #fef3c7; }
                .dark .flatpickr-day:hover { background: rgba(201,154,91,0.2); }
                .dark .flatpickr-time input, .dark .flatpickr-time .flatpickr-am-pm { color: #fef3c7; }
            </style>
            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof flatpickr === 'undefined') return;
                    flatpickr('#kundli-birth-date', {
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'd F, Y',
                        maxDate: 'today',
                        disableMobile: true,
                        allowInput: false,
                    });
                    flatpickr('#kundli-birth-time', {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: 'H:i',
                        altInput: true,
                        altFormat: 'h:i K',
                        time_24hr: false,
                        disableMobile: true,
                        allowInput: false,
                    });
                });
            </script>
            <div><label class="block type-caption-12-600 mb-1.5">Birth Place</label><input type="text" name="birth_place" value="{{ old('birth_place') }}" placeholder="Mumbai, India" required class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-4 py-2.5 type-body-14"></div>
            <div class="sm:col-span-2"><button type="submit" class="px-6 py-3 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-13 shadow-md border border-surya-gold/40">Generate Kundli &rarr;</button></div>
        </form>

        @if(!empty($kundliResult))
            @php
                $kd = is_array($kundliResult['data'] ?? null) ? $kundliResult['data'] : $kundliResult;
                $planets = is_array($kd['planets'] ?? null) ? $kd['planets'] : [];
            @endphp
            <div x-data="{ kTab: 'summary' }" class="bg-white dark:bg-[#25101A]/95 border border-surya-gold/50 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="type-h2-20-600 text-surya-red dark:text-surya-gold">Janam Kundli Report</h2>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="kTab = 'summary'" :class="kTab === 'summary' ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/10'" class="px-4 py-1.5 rounded-full border type-button-12 transition">Summary</button>
                        @if(!empty($planets))
                        <button type="button" @click="kTab = 'planets'" :class="kTab === 'planets' ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/10'" class="px-4 py-1.5 rounded-full border type-button-12 transition">Planets ({{ count($planets) }})</button>
                        @endif
                        <button type="button" @click="kTab = 'dosha'" :class="kTab === 'dosha' ? 'bg-surya-red text-white border-surya-red' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/10'" class="px-4 py-1.5 rounded-full border type-button-12 transition">Dosha Check</button>
                    </div>
                </div>

                @if(!empty($kundliResult['is_mock']))
                    <p class="type-caption-12-500 text-amber-800 dark:text-amber-200 bg-amber-50 dark:bg-surya-maroon/40 border border-surya-gold/40 rounded-xl px-4 py-2.5">Preview chart summary shown. Connect a live astrology provider in Admin SEO Settings for exact planetary degrees.</p>
                @endif

                <div x-show="kTab === 'summary'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($kd as $k => $v)
                        @if(!is_array($v) && !in_array($k, ['success', 'is_mock', 'message', 'disclaimer']))
                            <div class="p-4 rounded-2xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                                <div class="type-small-10 uppercase text-surya-gold">{{ str_replace('_', ' ', $k) }}</div>
                                <div class="type-subheading-14 text-slate-900 dark:text-white mt-1">{{ is_bool($v) ? ($v ? 'Yes' : 'No') : $v }}</div>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if(!empty($planets))
                <div x-show="kTab === 'planets'" x-cloak class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-stone-200 dark:border-white/10 type-small-11 uppercase text-slate-500 dark:text-amber-200/60">
                                <th class="py-2.5 pr-4">Planet</th>
                                <th class="py-2.5 pr-4">Sign (Rashi)</th>
                                <th class="py-2.5 pr-4">House</th>
                                <th class="py-2.5 pr-4">Degree</th>
                                <th class="py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 type-body-13">
                            @foreach($planets as $pl)
                            <tr>
                                <td class="py-2.5 pr-4 type-subheading-14 text-slate-900 dark:text-white">{{ $pl['planet'] ?? '—' }}</td>
                                <td class="py-2.5 pr-4 text-slate-700 dark:text-amber-100/85">{{ $pl['sign'] ?? '—' }}</td>
                                <td class="py-2.5 pr-4 type-numeric text-slate-700 dark:text-amber-100/85">{{ $pl['house'] ?? '—' }}</td>
                                <td class="py-2.5 pr-4 type-numeric text-slate-700 dark:text-amber-100/85">{{ isset($pl['degree']) ? $pl['degree'] . '°' : '—' }}</td>
                                <td class="py-2.5">
                                    @if(!empty($pl['retrograde']))
                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-200 type-small-10">Retrograde</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 type-small-10">Direct</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <div x-show="kTab === 'dosha'" x-cloak class="rounded-2xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10 p-5 space-y-2">
                    <div class="type-subheading-15-600 text-slate-900 dark:text-white">
                        Mangal Dosha Status:
                        <span class="{{ !empty($kd['mangal_dosha']) ? 'text-rose-600 dark:text-rose-300' : 'text-emerald-600 dark:text-emerald-300' }}">
                            {{ !empty($kd['mangal_dosha']) ? 'Present (Consult Specialist)' : 'Not Detected' }}
                        </span>
                    </div>
                    <p class="type-body-13 text-slate-600 dark:text-amber-100/80">For complete Nadi, Bhakoot, Kaal Sarp, and Sade Sati cancellation rules, explore the Dosha links below or consult a verified Vedic astrologer.</p>
                </div>

                @if(!empty($kundliResult['message']))
                    <p class="type-body-13 text-slate-600 dark:text-amber-100/75">{{ $kundliResult['message'] }}</p>
                @endif
            </div>
        @endif

        <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h2 class="type-h2-20-600 text-slate-900 dark:text-white mb-4">Explore 12 Houses &amp; Doshas</h2>
            <div class="flex flex-wrap gap-2 type-caption-12-600">
                @foreach(['first','second','third','fourth','fifth','sixth','seventh','eighth','ninth','tenth','eleventh','twelfth'] as $h)
                    <a href="/kundli/house/{{ $h }}" class="px-3.5 py-1.5 rounded-full bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10 hover:border-surya-gold">{{ ucfirst($h) }} House</a>
                @endforeach
                @foreach(['manglik','kaal-sarp','shani','nadi','bhakoot','pitra'] as $d)
                    <a href="/kundli/dosha/{{ $d }}" class="px-3.5 py-1.5 rounded-full bg-amber-50 dark:bg-surya-red/20 border border-surya-gold/40 text-surya-red dark:text-surya-gold">{{ ucwords(str_replace('-',' ',$d)) }} Dosha</a>
                @endforeach
            </div>
        </section>
    </div>

    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">Kundli Tools</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/kundli', 'Free Janam Kundli'],
                    ['/kundli-matching', 'Kundli Matching'],
                    ['/kundli/analysis', 'Kundli Analysis'],
                    ['/kundli/prashna-kundli', 'Prashna Kundli'],
                    ['/dasha-calculator', 'Vimshottari Dasha'],
                    ['/navamsa-chart-calculator', 'Navamsa D9 Chart'],
                    ['/mangal-dosh-calculator', 'Mangal Dosh'],
                ] as [$kUrl, $kLbl])
                    <li>
                        <a href="{{ $kUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <span>{{ $kLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
            <h3 class="type-subheading-15-600 mb-1.5">Detailed Kundli Reading</h3>
            <p class="type-caption-12-400 text-amber-100/85 mb-4">Get your birth chart reviewed by senior Acharyas.</p>
            <a href="/chat-with-astrologer" class="block text-center py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13">Consult Now &rarr;</a>
        </div>
    </aside>
</div>
@endsection
