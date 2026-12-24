@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
@endphp

<section class="relative pb-8 mb-6 overflow-hidden">
    <div class="max-w-2xl">
        <p class="type-caption-12 uppercase text-surya-gold mb-2">Vedic Knowledge Hub</p>
        <h1 class="type-h1 text-slate-900 dark:text-white">{{ $heading }}</h1>
        @if($heroSubtitle !== '')
            <p class="type-body-15 text-slate-600 dark:text-amber-100/80 mt-3">{{ $heroSubtitle }}</p>
        @endif
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @forelse($blogs ?? [] as $blog)
            <article class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold rounded-3xl p-6 shadow-sm transition">
                <h2 class="type-heading text-slate-900 dark:text-white">{{ $blog->title }}</h2>
                <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-2 line-clamp-3">{{ $blog->subtitle ?? strip_tags((string) $blog->content) }}</p>
                <div class="type-small-11-600 text-surya-gold mt-4">{{ $blog->author ?: 'Surya Path Editorial' }}</div>
            </article>
            @empty
            <p class="col-span-full text-slate-600 dark:text-amber-100/70 type-body-14 bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-8 text-center">No blog articles published yet.</p>
            @endforelse
        </div>
        @if(isset($blogs) && method_exists($blogs, 'links'))
            <div class="mt-8">{{ $blogs->links() }}</div>
        @endif
    </div>
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">Explore Tools</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/panchang/today', 'Today Panchang'],
                    ['/kundli', 'Free Kundli'],
                    ['/kundli-matching', 'Kundli Matching'],
                    ['/horoscope/daily-horoscope', 'Daily Horoscope'],
                    ['/numerology', 'Numerology'],
                ] as [$bUrl, $bLbl])
                    <li>
                        <a href="{{ $bUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <span>{{ $bLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
</div>
@endsection
