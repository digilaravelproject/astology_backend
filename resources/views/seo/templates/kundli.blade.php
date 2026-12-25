@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
@endphp

<section class="relative mb-5 rounded-2xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/40 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-5 py-4 sm:px-6 sm:py-4 shadow-sm overflow-hidden">
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center relative z-10">
        <div class="sm:col-span-9" x-data="{ expandDesc: false }">
            @php
                $kWords = explode(' ', $heading ?: 'Free Kundli Online By Date of Birth');
                $kFirst = implode(' ', array_slice($kWords, 0, 3));
                $kRest = implode(' ', array_slice($kWords, 3));
                $kDesc = $heroSubtitle !== '' ? $heroSubtitle : 'Our free online kundli tool helps you generate a detailed Janam Kundli instantly. Based on Vedic Astrology, it provides accurate details of planetary positions, houses, doshas, dashas, and nakshatras in your birth chart.';
            @endphp
            <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
                {{ $kFirst }} @if($kRest)<span class="surya-headline-gradient">{{ $kRest }}</span>@endif
            </h1>
            <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-1.5 leading-snug" :class="expandDesc ? '' : 'line-clamp-2'">
                {{ $kDesc }}
            </p>
            @if(strlen($kDesc) > 120)
                <button type="button" @click="expandDesc = !expandDesc" class="mt-1 text-xs font-semibold text-surya-red dark:text-surya-gold hover:underline cursor-pointer">
                    <span x-text="expandDesc ? 'Show less' : '...Read more'"></span>
                </button>
            @endif
        </div>

        <!-- Compact Animated North-Indian Kundli Scroll SVG -->
        <div class="hidden sm:flex sm:col-span-3 justify-end">
            <div class="relative w-28 h-28 sm:w-32 sm:h-32 flex items-center justify-center">
                <svg class="absolute inset-0 w-full h-full text-surya-gold/25 animate-spin-slow pointer-events-none" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1">
                    <circle cx="100" cy="100" r="95" stroke-dasharray="4 4" />
                    <circle cx="100" cy="100" r="78" />
                </svg>
                <svg class="relative w-24 h-24 sm:w-28 sm:h-28 drop-shadow-md animate-[bounce_5s_ease-in-out_infinite]" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="20" y="24" width="160" height="152" rx="6" fill="#FFF9DC" stroke="#8B5A2B" stroke-width="3"/>
                    <rect x="10" y="18" width="10" height="164" rx="5" fill="#8B5A2B"/>
                    <rect x="180" y="18" width="10" height="164" rx="5" fill="#8B5A2B"/>
                    <polygon points="100,34 166,100 100,166 34,100" fill="#FFEFA8" fill-opacity="0.7" stroke="#8B0D31" stroke-width="1.6"/>
                    <line x1="34" y1="34" x2="166" y2="166" stroke="#8B0D31" stroke-width="1.4"/>
                    <line x1="166" y1="34" x2="34" y2="166" stroke="#8B0D31" stroke-width="1.4"/>
                    <rect x="34" y="34" width="132" height="132" stroke="#8B0D31" stroke-width="1.6"/>
                    <circle cx="100" cy="67" r="10" fill="#FDE047" opacity="0.75" class="animate-pulse"/>
                    <text x="100" y="71" text-anchor="middle" font-size="11" font-weight="700" fill="#8B0D31">1</text>
                    <text x="64" y="53" text-anchor="middle" font-size="9" fill="#6b4226">2</text>
                    <text x="136" y="53" text-anchor="middle" font-size="9" fill="#6b4226">12</text>
                    <text x="51" y="103" text-anchor="middle" font-size="9" fill="#6b4226">4</text>
                    <text x="149" y="103" text-anchor="middle" font-size="9" fill="#6b4226">10</text>
                    <text x="100" y="139" text-anchor="middle" font-size="9" fill="#6b4226">7</text>
                </svg>
            </div>
        </div>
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
            <div class="relative" id="kundli-time-wrapper" x-data="{
                open: false,
                hour: '12',
                minute: '00',
                ampm: 'PM',
                hasValue: {{ old('birth_time') ? 'true' : 'false' }},
                displayText() { return this.hasValue ? `${this.hour}:${this.minute} ${this.ampm}` : ''; },
                hiddenValue() {
                    if (!this.hasValue) return '';
                    let h = parseInt(this.hour, 10);
                    if (this.ampm === 'PM' && h < 12) h += 12;
                    if (this.ampm === 'AM' && h === 12) h = 0;
                    return String(h).padStart(2, '0') + ':' + this.minute;
                },
                init() {
                    const initVal = '{{ old('birth_time') }}';
                    if (initVal && initVal.includes(':')) {
                        const parts = initVal.split(':');
                        let h = parseInt(parts[0], 10);
                        this.minute = parts[1].padStart(2, '0');
                        this.ampm = h >= 12 ? 'PM' : 'AM';
                        h = h % 12 || 12;
                        this.hour = String(h).padStart(2, '0');
                        this.hasValue = true;
                    }
                }
            }" @click.outside="open = false" @keydown.escape.window="open = false">
                <label class="block type-caption-12-600 mb-1.5">Birth Time (Optional)</label>
                <input type="hidden" name="birth_time" :value="hiddenValue()">
                <div class="relative">
                    <button type="button" @click="open = !open"
                            class="w-full text-left cursor-pointer rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-4 pr-10 py-2.5 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40 transition"
                            :class="hasValue ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-amber-100/40'">
                        <span x-text="hasValue ? displayText() : 'Select birth time'"></span>
                    </button>
                    <i class="fa-regular fa-clock text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2"></i>
                </div>

                <!-- Custom Sleek Time Picker Popover -->
                <div x-show="open" x-cloak x-transition
                     class="absolute left-0 right-0 sm:right-auto sm:w-72 mt-2 rounded-2xl bg-white dark:bg-[#1e0c15] border border-amber-200/80 dark:border-surya-gold/35 shadow-xl shadow-black/15 p-4 z-50">
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-stone-100 dark:border-white/10">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-amber-200/60">Select Time</span>
                        <span class="text-sm font-bold type-numeric text-surya-red dark:text-surya-gold" x-text="`${hour}:${minute} ${ampm}`"></span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <!-- Hours -->
                        <div>
                            <div class="text-[10px] font-semibold uppercase text-center text-slate-400 mb-1">Hour</div>
                            <div class="h-44 overflow-y-auto no-scrollbar space-y-1 pr-0.5">
                                @for($h = 1; $h <= 12; $h++)
                                    @php $hs = str_pad((string) $h, 2, '0', STR_PAD_LEFT); @endphp
                                    <button type="button" @click="hour = '{{ $hs }}'; hasValue = true"
                                            :class="hour === '{{ $hs }}' ? 'bg-surya-red text-white shadow-xs' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 hover:bg-amber-50 dark:hover:bg-white/10'"
                                            class="w-full py-1.5 rounded-lg text-xs font-semibold type-numeric transition cursor-pointer">{{ $hs }}</button>
                                @endfor
                            </div>
                        </div>
                        <!-- Minutes -->
                        <div>
                            <div class="text-[10px] font-semibold uppercase text-center text-slate-400 mb-1">Min</div>
                            <div class="h-44 overflow-y-auto no-scrollbar space-y-1 pr-0.5">
                                @for($m = 0; $m < 60; $m++)
                                    @php $ms = str_pad((string) $m, 2, '0', STR_PAD_LEFT); @endphp
                                    <button type="button" @click="minute = '{{ $ms }}'; hasValue = true"
                                            :class="minute === '{{ $ms }}' ? 'bg-surya-red text-white shadow-xs' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 hover:bg-amber-50 dark:hover:bg-white/10'"
                                            class="w-full py-1.5 rounded-lg text-xs font-semibold type-numeric transition cursor-pointer">{{ $ms }}</button>
                                @endfor
                            </div>
                        </div>
                        <!-- AM / PM -->
                        <div class="flex flex-col">
                            <div class="text-[10px] font-semibold uppercase text-center text-slate-400 mb-1">Period</div>
                            <div class="space-y-1.5">
                                <button type="button" @click="ampm = 'AM'; hasValue = true"
                                        :class="ampm === 'AM' ? 'bg-surya-gold text-slate-950 font-bold shadow-xs' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 hover:bg-amber-50'"
                                        class="w-full py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer">AM</button>
                                <button type="button" @click="ampm = 'PM'; hasValue = true"
                                        :class="ampm === 'PM' ? 'bg-surya-gold text-slate-950 font-bold shadow-xs' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 hover:bg-amber-50'"
                                        class="w-full py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer">PM</button>
                            </div>
                            <button type="button" @click="hasValue = false; open = false"
                                    class="mt-auto w-full py-1.5 rounded-lg text-[11px] text-slate-500 hover:text-rose-600 transition cursor-pointer">Clear</button>
                        </div>
                    </div>
                    <button type="button" @click="hasValue = true; open = false"
                            class="mt-3 w-full py-2 rounded-xl bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Done
                    </button>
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

        @if(!empty($translation->body_html))
            <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                {!! $translation->body_html !!}
            </article>
        @endif

        <x-seo-page-faqs page-key="kundli" title="Free Kundli FAQs" />
    </div>

    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 shadow-sm">
            <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Kundli &amp; birth chart experts</h3>
            <div class="space-y-3">
                @foreach($sidebarAstrologers as $exp)
                @php
                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                    $expPhoto = $exp->profile_photo_url ?? null;
                    $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 5), 1);
                    $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                    $expSkills = is_array($exp->areas_of_expertise) ? implode(', ', array_slice($exp->areas_of_expertise, 0, 3)) : 'Vedic, Kundli';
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
