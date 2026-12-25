@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
@endphp

<section class="relative pb-8 mb-6 overflow-hidden">
    <div class="max-w-2xl">
        <p class="type-caption-12 uppercase text-surya-gold mb-2">Instant Free Vedic Tool</p>
        <h1 class="type-h1 text-slate-900 dark:text-white">{{ $heading }}</h1>
        @if($heroSubtitle !== '')
            <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-3">{{ $heroSubtitle }}</p>
        @endif
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8 space-y-6">
        @if(!empty($calcSupported))
            @if(!empty($calcErrors) && $calcErrors->any())
                <div class="rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 p-4 type-caption-12-400 text-rose-800 dark:text-rose-200">
                    <div class="type-caption-12 mb-1">Please check your input:</div>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($calcErrors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                @csrf
                @if(in_array($calculatorKey, ['name-numerology','chaldean-numerology','lucky-name','business-name','baby-name']))
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', request('name')) }}" required placeholder="e.g. Aarav Sharma" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 py-2.5 type-body-14">
                        </div>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">System</label>
                            <select name="system" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 py-2.5 type-body-14">
                                <option value="chaldean" @selected(request('system') === 'chaldean')>Chaldean / Cheiro</option>
                                <option value="pythagorean" @selected(request('system') === 'pythagorean')>Pythagorean</option>
                                <option value="sepharial" @selected(request('system') === 'sepharial')>Sepharial</option>
                                <option value="modern" @selected(request('system') === 'modern')>Modern</option>
                            </select>
                        </div>
                    </div>
                @elseif(in_array($calculatorKey, ['mobile-number','vehicle-number']))
                    <div>
                        <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">{{ $calculatorKey === 'mobile-number' ? 'Mobile Number (10 digits)' : 'Vehicle Number (e.g. MH12AB1234)' }}</label>
                        <input type="text" name="number" value="{{ old('number', request('number')) }}" required placeholder="{{ $calculatorKey === 'mobile-number' ? '9876543210' : 'MH12AB1234' }}" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 py-2.5 type-body-14">
                    </div>
                @elseif(in_array($calculatorKey, ['love','flames','friendship','name-compatibility']))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">First Name</label>
                            <input type="text" name="name1" value="{{ old('name1', request('name1')) }}" required placeholder="e.g. Aarav" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 py-2.5 type-body-14">
                        </div>
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Second Name</label>
                            <input type="text" name="name2" value="{{ old('name2', request('name2')) }}" required placeholder="e.g. Diya" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 py-2.5 type-body-14">
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 {{ in_array($calculatorKey, ['rashi','ascendant','rising-sign','nakshatra','dasha','birth-chart','mangal-dosh','sade-sati','kaal-sarp','atmakaraka','ishta-devata','transit-chart']) ? 'sm:grid-cols-2' : '' }} gap-4">
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Date of Birth</label>
                            <input type="date" name="dob" value="{{ old('dob', request('dob')) }}" required class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 py-2.5 type-body-14">
                        </div>
                        @if(in_array($calculatorKey, ['rashi','ascendant','rising-sign','nakshatra','dasha','birth-chart','mangal-dosh','sade-sati','kaal-sarp','atmakaraka','ishta-devata','transit-chart']))
                        <div>
                            <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">Birth Time <span class="font-normal text-slate-400">(Optional)</span></label>
                            <input type="time" name="time" value="{{ old('time', request('time')) }}" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white px-4 py-2.5 type-body-14">
                        </div>
                        @endif
                    </div>
                @endif
                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="px-6 py-3 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-13 shadow-md border border-surya-gold/40 transition">Calculate Now &rarr;</button>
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
                @endphp
                <div class="bg-white dark:bg-[#25101A]/95 border border-surya-gold/50 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <h2 class="type-h2-20-600 text-surya-red dark:text-surya-gold">Your Result</h2>

                    @if($meterScore !== null)
                    <div class="space-y-2">
                        <div class="flex items-center justify-between type-caption-12-600">
                            <span class="text-slate-600 dark:text-amber-100/80">Compatibility Score</span>
                            <span class="type-numeric text-surya-red dark:text-surya-gold">{{ $meterScore }}%</span>
                        </div>
                        <div class="w-full h-3 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-surya-red to-surya-gold" style="width: {{ $meterScore }}%;"></div>
                        </div>
                    </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @php
                            $resultLabelMap = [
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
                        @foreach($calcResult as $rKey => $rVal)
                            @if(!in_array($rKey, ['success', 'calculator', 'system', 'letter_breakdown', 'breakdown', 'disclaimer', 'grid', 'lo_shu_grid', 'missing_numbers', 'present_numbers', 'planes']) && !is_array($rVal))
                                <div class="p-4 rounded-2xl bg-stone-50 dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                                    <div class="type-small-10 uppercase text-surya-gold">{{ $resultLabelMap[$rKey] ?? ucwords(str_replace('_', ' ', $rKey)) }}</div>
                                    <div class="type-large-body-18-700 text-slate-900 dark:text-white mt-1">{{ is_bool($rVal) ? ($rVal ? 'Yes' : 'No') : (is_string($rVal) ? ucwords(str_replace(['-', '_'], ' ', $rVal)) : $rVal) }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if(!empty($calcResult['grid']) && is_array($calcResult['grid']))
                        <div>
                            <h3 class="type-subheading-14 text-slate-900 dark:text-white mb-3">Lo Shu 3×3 Grid</h3>
                            <div class="grid grid-cols-3 gap-2 max-w-xs">
                                @foreach([[4,9,2],[3,5,7],[8,1,6]] as $row)
                                    @foreach($row as $num)
                                        @php $cellVal = $calcResult['grid'][$num] ?? 0; @endphp
                                        <div class="aspect-square rounded-2xl border {{ $cellVal ? 'bg-amber-50 dark:bg-surya-gold/15 border-surya-gold/60 text-surya-red dark:text-surya-gold' : 'bg-stone-50 dark:bg-white/5 border-stone-200 dark:border-white/10 text-slate-300 dark:text-white/20' }} flex flex-col items-center justify-center">
                                            <span class="type-large-body-18-700">{{ $cellVal ? str_repeat((string) $num, is_int($cellVal) ? min($cellVal, 4) : 1) : '—' }}</span>
                                            <span class="type-small-10-700 opacity-60">{{ $num }}</span>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($calcResult['letter_breakdown']) && is_array($calcResult['letter_breakdown']))
                        <div>
                            <h3 class="type-subheading-14 text-slate-900 dark:text-white mb-3">Letter Value Breakdown</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($calcResult['letter_breakdown'] as $item)
                                    @if(is_array($item))
                                        <div class="w-10 h-12 rounded-xl bg-stone-50 dark:bg-white/5 border border-stone-200 dark:border-white/10 flex flex-col items-center justify-center">
                                            <span class="type-caption-12 text-slate-900 dark:text-white">{{ $item['letter'] ?? '' }}</span>
                                            <span class="type-small-10-700 text-surya-gold">{{ $item['value'] ?? '' }}</span>
                                        </div>
                                    @endif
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
                <p class="type-body-14 text-slate-600 dark:text-amber-100/80">This calculator uses exact birth date, time, and city coordinates from your Vedic Janam Kundli. Generate your free chart or consult a specialist for a personalized reading.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="/kundli" class="px-5 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-13 transition">Open Free Kundli &rarr;</a>
                    <a href="/chat-with-astrologer" class="px-5 py-2.5 rounded-full border border-emerald-500/70 text-emerald-700 dark:text-emerald-300 type-button-13 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 transition">Chat with Astrologer</a>
                </div>
            </div>
        @endif

        <x-seo-page-faqs page-key="calculators" title="Calculator FAQs" />
    </div>

    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">All 25 Calculators</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/love-calculator', 'Love Calculator'],
                    ['/atmakaraka-darakaraka-calculator', 'Atmakaraka & Darakaraka'],
                    ['/numerology/name-numerology-calculator', 'Numerology Calculator'],
                    ['/sun-sign-calculator', 'Sun Sign Calculator'],
                    ['/ascendant-calculator', 'Rising Sign Calculator'],
                    ['/rashi-calculator', 'Rashi Calculator'],
                    ['/dasha-calculator', 'Dasha Calculator'],
                    ['/nakshatra-calculator', 'Nakshatra Calculator'],
                    ['/mangal-dosh-calculator', 'Mangal Dosha Calculator'],
                    ['/sade-sati-calculator', 'Shani Sade Sati Calculator'],
                    ['/moon-phase-calculator', 'Moon Phase Calculator'],
                    ['/birth-natal-chart-calculator', 'Birth/Natal Chart'],
                    ['/flames-calculator', 'Flames Calculator'],
                    ['/numerology/vehicle-number-calculator', 'Lucky Vehicle Number'],
                    ['/friendship-calculator', 'Friendship Calculator'],
                    ['/kaal-sarp-dosh-calculator', 'Kaal Sarp Dosh'],
                    ['/ishta-devata-calculator', 'Ishta Devata Calculator'],
                    ['/numerology/lo-shu-grid-calculator', 'Lo Shu Grid Calculator'],
                    ['/transit-chart-calculator', 'Transit Chart Calculator'],
                    ['/name-compatibility-calculator', 'Name Compatibility'],
                    ['/numerology/mulank-calculator', 'Mulank Calculator'],
                    ['/numerology/destiny-number-calculator', 'Destiny Number'],
                    ['/age-calculator', 'Age Calculator'],
                    ['/numerology/mobile-number-calculator', 'Mobile Number Numerology'],
                    ['/numerology/lucky-name-calculator', 'Lucky Name Numerology'],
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
        <div class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
            <h3 class="type-subheading-15-600 mb-1.5">Want Expert Reading?</h3>
            <p class="type-caption-12-400 text-amber-100/85 mb-4">Talk to a certified numerologist or Vedic astrologer.</p>
            <a href="/chat-with-astrologer" class="block text-center py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13">Consult Now &rarr;</a>
        </div>
    </aside>
</div>
@endsection
