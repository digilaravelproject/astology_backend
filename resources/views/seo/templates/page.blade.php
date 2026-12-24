@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
@endphp

<section class="relative pb-8 mb-6 overflow-hidden">
    <div class="max-w-3xl">
        <h1 class="type-h1 text-slate-900 dark:text-white">{{ $heading }}</h1>
        @if($heroSubtitle !== '')
            <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-3">{{ $heroSubtitle }}</p>
        @endif
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8">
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
