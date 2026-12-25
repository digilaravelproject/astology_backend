@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
@endphp

<section class="relative mb-6 rounded-2xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/40 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-5 py-4 sm:px-6 sm:py-5 shadow-sm overflow-hidden">
    <svg class="hidden md:block absolute -right-12 -top-12 w-64 h-64 text-surya-gold/20 animate-spin-slow pointer-events-none select-none" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.9">
        <circle cx="100" cy="100" r="95" /><circle cx="100" cy="100" r="70" /><circle cx="100" cy="100" r="32" />
    </svg>
    <div class="relative z-10 max-w-3xl" x-data="{ expandDesc: false }">
        @php
            $mWords = explode(' ', $heading ?: 'Kundali Matching for Marriage');
            $mFirst = implode(' ', array_slice($mWords, 0, 2));
            $mRest = implode(' ', array_slice($mWords, 2));
            $mDesc = $heroSubtitle !== '' ? $heroSubtitle : 'Use our free online Kundli Matching tool to check marriage compatibility instantly using the Ashtakoota 36 Guna Milan method, Mangal Dosha analysis, and Vedic horoscope insights.';
        @endphp
        <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
            {{ $mFirst }} @if($mRest)<span class="surya-headline-gradient">{{ $mRest }}</span>@endif
        </h1>
        <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-2 leading-snug" :class="expandDesc ? '' : 'line-clamp-2'">
            {{ $mDesc }}
        </p>
        @if(strlen($mDesc) > 120)
            <button type="button" @click="expandDesc = !expandDesc" class="mt-1 text-xs font-semibold text-surya-red dark:text-surya-gold hover:underline cursor-pointer">
                <span x-text="expandDesc ? 'Show less' : '...Read more'"></span>
            </button>
        @endif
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

        <form method="POST" x-data="{ p1Gender: 'male', p2Gender: 'female' }" class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Person 1 / Your Details -->
                <div class="p-5 rounded-2xl bg-stone-50/70 dark:bg-white/5 border border-stone-200/70 dark:border-white/10 space-y-4">
                    <h2 class="type-subheading-15-600 text-surya-red dark:text-surya-gold">Your Details (Person 1)</h2>
                    <div>
                        <label class="block type-caption-12-600 mb-1.5">Gender</label>
                        <input type="hidden" name="male_gender" :value="p1Gender">
                        <div class="grid grid-cols-3 gap-2">
                            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $gv => $gl)
                            <button type="button" @click="p1Gender = '{{ $gv }}'" :class="p1Gender === '{{ $gv }}' ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-[#120A0E] text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="py-2 rounded-full border type-button-12 transition">{{ $gl }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div><label class="block type-caption-12-600 mb-1.5">Full Name</label><input type="text" name="male_name" value="{{ old('male_name') }}" required placeholder="Enter name" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-4 py-2.5 type-body-14"></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="block type-caption-12-600 mb-1.5">Birth Date</label><input type="date" name="male_dob" value="{{ old('male_dob') }}" required class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-3 py-2.5 type-body-14"></div>
                        <div><label class="block type-caption-12-600 mb-1.5">Birth Time</label><input type="time" name="male_time" value="{{ old('male_time') }}" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-3 py-2.5 type-body-14"></div>
                    </div>
                    <div><label class="block type-caption-12-600 mb-1.5">Birth Place</label><input type="text" name="male_place" value="{{ old('male_place') }}" required placeholder="e.g. Mumbai, India" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-4 py-2.5 type-body-14"></div>
                </div>

                <!-- Person 2 / Partner's Details -->
                <div class="p-5 rounded-2xl bg-stone-50/70 dark:bg-white/5 border border-stone-200/70 dark:border-white/10 space-y-4">
                    <h2 class="type-subheading-15-600 text-surya-red dark:text-surya-gold">Partner's Details (Person 2)</h2>
                    <div>
                        <label class="block type-caption-12-600 mb-1.5">Gender</label>
                        <input type="hidden" name="female_gender" :value="p2Gender">
                        <div class="grid grid-cols-3 gap-2">
                            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $gv => $gl)
                            <button type="button" @click="p2Gender = '{{ $gv }}'" :class="p2Gender === '{{ $gv }}' ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-[#120A0E] text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15'" class="py-2 rounded-full border type-button-12 transition">{{ $gl }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div><label class="block type-caption-12-600 mb-1.5">Full Name</label><input type="text" name="female_name" value="{{ old('female_name') }}" required placeholder="Enter partner's name" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-4 py-2.5 type-body-14"></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="block type-caption-12-600 mb-1.5">Birth Date</label><input type="date" name="female_dob" value="{{ old('female_dob') }}" required class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-3 py-2.5 type-body-14"></div>
                        <div><label class="block type-caption-12-600 mb-1.5">Birth Time</label><input type="time" name="female_time" value="{{ old('female_time') }}" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-3 py-2.5 type-body-14"></div>
                    </div>
                    <div><label class="block type-caption-12-600 mb-1.5">Birth Place</label><input type="text" name="female_place" value="{{ old('female_place') }}" required placeholder="e.g. Delhi, India" class="w-full rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] px-4 py-2.5 type-body-14"></div>
                </div>
            </div>
            <div class="flex justify-center">
                <button type="submit" class="px-10 py-3.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-14 shadow-md border border-surya-gold/40 transition">Match Your Kundli &rarr;</button>
            </div>
        </form>

        @if(!empty($matchResult))
            @php
                $md = is_array($matchResult['data'] ?? null) ? $matchResult['data'] : $matchResult;
                $totalPts = (float) ($md['total_points'] ?? 0);
                $maxPts = (float) ($md['max_points'] ?? 36) ?: 36;
                $pct = min(100, max(0, (int) round(($totalPts / $maxPts) * 100)));
                $kootas = is_array($md['kootas'] ?? null) ? $md['kootas'] : [];
            @endphp
            <div class="bg-white dark:bg-[#25101A]/95 border border-surya-gold/50 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="type-h2-20-600 text-surya-red dark:text-surya-gold">Ashtakoota Gun Milan Result</h2>
                        @if(!empty($md['verdict']))
                            <p class="type-subheading-14 text-slate-800 dark:text-amber-100 mt-1">{{ $md['verdict'] }}</p>
                        @endif
                    </div>
                    <div class="px-5 py-3 rounded-2xl bg-amber-50 dark:bg-surya-gold/15 border border-surya-gold/50 text-center">
                        <div class="type-h2-26-600 type-numeric text-surya-red dark:text-surya-gold">{{ $totalPts }} / {{ $maxPts }}</div>
                        <div class="type-small-10 uppercase text-slate-500 dark:text-amber-200/70">Total Gunas ({{ $pct }}%)</div>
                    </div>
                </div>

                <div class="w-full h-3 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                    <div class="h-full rounded-full {{ $pct >= 69 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-surya-gold' : 'bg-rose-500') }}" style="width: {{ $pct }}%;"></div>
                </div>

                @if(!empty($matchResult['is_mock']))
                    <p class="type-caption-12-500 text-amber-800 dark:text-amber-200 bg-amber-50 dark:bg-surya-maroon/40 border border-surya-gold/40 rounded-xl px-4 py-2.5">Preview matching result shown. Connect a live astrology provider in Admin SEO Settings for live Ashtakoota scoring.</p>
                @endif

                @if(!empty($kootas))
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-stone-200 dark:border-white/10 type-small-11 uppercase text-slate-500 dark:text-amber-200/60">
                                <th class="py-2.5 pr-4">Koota</th>
                                <th class="py-2.5 pr-4">Obtained</th>
                                <th class="py-2.5 pr-4">Max</th>
                                <th class="py-2.5 w-1/3">Compatibility</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 type-body-13">
                            @foreach($kootas as $ko)
                                @php
                                    $koObt = (float) ($ko['obtained'] ?? 0);
                                    $koMax = (float) ($ko['max'] ?? 1) ?: 1;
                                    $koPct = min(100, max(0, (int) round(($koObt / $koMax) * 100)));
                                @endphp
                                <tr>
                                    <td class="py-2.5 pr-4 type-subheading-14 text-slate-900 dark:text-white">{{ $ko['name'] ?? '—' }}</td>
                                    <td class="py-2.5 pr-4 type-numeric text-slate-700 dark:text-amber-100/85">{{ $koObt }}</td>
                                    <td class="py-2.5 pr-4 type-numeric text-slate-500 dark:text-amber-100/60">{{ $koMax }}</td>
                                    <td class="py-2.5">
                                        <div class="w-full h-2 rounded-full bg-stone-100 dark:bg-white/10 overflow-hidden">
                                            <div class="h-full rounded-full {{ $koPct >= 60 ? 'bg-emerald-500' : ($koPct > 0 ? 'bg-surya-gold' : 'bg-rose-400') }}" style="width: {{ $koPct }}%;"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                @if(!empty($matchResult['message']))
                    <p class="type-body-13 text-slate-600 dark:text-amber-100/75">{{ $matchResult['message'] }}</p>
                @endif
            </div>
        @endif

        <section>
            <h2 class="type-h2-20-600 text-slate-900 dark:text-white mb-4">Understand All 8 Kootas</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach(['varna'=>'1 pt','vashya'=>'2 pts','tara'=>'3 pts','yoni'=>'4 pts','graha-maitri'=>'5 pts','gana'=>'6 pts','bhakoot'=>'7 pts','nadi'=>'8 pts'] as $k => $pts)
                    <a href="/kundli-matching/{{ $k }}-koota" class="p-4 rounded-2xl bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold shadow-sm transition">
                        <div class="type-subheading-14 text-slate-900 dark:text-white">{{ ucwords(str_replace('-',' ',$k)) }}</div>
                        <div class="type-small-11-600 type-numeric text-surya-gold mt-0.5">{{ $pts }}</div>
                    </a>
                @endforeach
            </div>
        </section>

        @if(!empty($translation->body_html))
            <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                {!! $translation->body_html !!}
            </article>
        @endif

        <x-seo-page-faqs page-key="kundli-matching" title="Kundli Matching FAQs" />
    </div>

    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 shadow-sm">
            <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Marriage &amp; Kundli experts</h3>
            <div class="space-y-3">
                @foreach($sidebarAstrologers as $exp)
                @php
                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                    $expPhoto = $exp->profile_photo_url ?? null;
                    $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 5), 1);
                    $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                    $expSkills = is_array($exp->areas_of_expertise) ? implode(', ', array_slice($exp->areas_of_expertise, 0, 3)) : 'Vedic, Marriage';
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
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">Marriage Tools</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/mangal-dosh-calculator', 'Mangal Dosh Check'],
                    ['/shubh-muhurat/marriage', 'Marriage Muhurat 2027'],
                    ['/astrologer/marriage-astrologer', 'Marriage Astrologers'],
                    ['/love-calculator', 'Love Calculator'],
                ] as [$mUrl, $mLbl])
                    <li>
                        <a href="{{ $mUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <span>{{ $mLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="crimson-gradient-bg rounded-3xl p-6 text-white border border-surya-gold/40 shadow-md">
            <h3 class="type-subheading-15-600 mb-1.5">Marriage Compatibility Help</h3>
            <p class="type-caption-12-400 text-amber-100/85 mb-4">Speak with a marriage astrology specialist privately.</p>
            <a href="/astrologer/marriage-astrologer" class="block text-center py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13">Consult Now &rarr;</a>
        </div>
    </aside>
</div>
@endsection
