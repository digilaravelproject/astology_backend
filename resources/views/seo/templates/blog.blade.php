@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
    if ($heroSubtitle === '') {
        $heroSubtitle = 'Practical Vedic astrology articles, planetary guides, Kundli insights, and everyday remedies written clearly by Surya Path experts.';
    }

    $blogTypes = \App\Models\Blog::types();
    $currentType = $activeType ?? (string) request('type', '');
    $currentQuery = $searchQuery ?? (string) request('q', '');
    $isFiltered = $currentType !== '' || $currentQuery !== '';
    $isFirstPage = !method_exists($blogs, 'currentPage') || $blogs->currentPage() === 1;

    $featuredBlog = (!$isFiltered && $isFirstPage && $blogs->count() > 0) ? $blogs->first() : null;
    $gridBlogs = $featuredBlog ? $blogs->slice(1) : $blogs;
@endphp

<!-- Editorial Hero + Search & Category Filter -->
<section class="relative mb-8 rounded-3xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/50 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-6 py-7 sm:px-8 sm:py-8 shadow-sm overflow-hidden">
    <svg class="hidden md:block absolute -right-12 -top-12 w-60 h-60 text-surya-gold/15 pointer-events-none select-none" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.9">
        <circle cx="100" cy="100" r="95" /><circle cx="100" cy="100" r="68" /><circle cx="100" cy="100" r="34" />
    </svg>

    <div class="relative z-10 max-w-3xl space-y-3">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100/90 dark:bg-surya-gold/15 border border-amber-300/70 dark:border-surya-gold/30 text-amber-900 dark:text-amber-200 text-xs font-semibold">
            <i class="fa-solid fa-book-open text-[10px]"></i> Vedic Knowledge Hub
        </span>
        <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">{{ $heading ?: 'Astrology Blog' }}</h1>
        <p class="type-body-14 text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $heroSubtitle }}</p>

        <!-- Search Form -->
        <form method="GET" action="{{ url('/blog') }}" class="pt-2 flex flex-col sm:flex-row gap-2.5 max-w-xl">
            @if($currentType !== '')
                <input type="hidden" name="type" value="{{ $currentType }}">
            @endif
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass text-surya-gold text-xs pointer-events-none absolute left-4 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $currentQuery }}" placeholder="Search articles, planets, remedies..."
                       class="w-full h-11 rounded-full border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
            </div>
            <button type="submit" class="h-11 px-6 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold transition shadow-sm cursor-pointer">
                Search
            </button>
            @if($isFiltered)
                <a href="{{ url('/blog') }}" class="h-11 px-4 inline-flex items-center justify-center rounded-full border border-stone-300 dark:border-white/20 text-xs font-semibold text-slate-700 dark:text-amber-100 hover:border-surya-gold transition">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Category Pills -->
    <div class="relative z-10 flex flex-wrap gap-2 mt-5 pt-4 border-t border-amber-200/50 dark:border-white/10">
        <a href="{{ url('/blog' . ($currentQuery !== '' ? '?q=' . urlencode($currentQuery) : '')) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold border transition {{ $currentType === '' ? 'bg-surya-red text-white border-surya-red shadow-sm' : 'bg-white dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15 hover:border-surya-gold' }}">
            All Articles
        </a>
        @foreach($blogTypes as $tKey => $tLabel)
            <a href="{{ url('/blog?type=' . $tKey . ($currentQuery !== '' ? '&q=' . urlencode($currentQuery) : '')) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold border transition {{ $currentType === $tKey ? 'bg-surya-red text-white border-surya-red shadow-sm' : 'bg-white dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15 hover:border-surya-gold' }}">
                {{ $tLabel }}
            </a>
        @endforeach
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Main Articles Column -->
    <div class="lg:col-span-8 space-y-6">

        <!-- Featured Lead Article -->
        @if($featuredBlog)
            @php
                $fUrl = url('/blog/' . ($featuredBlog->slug ?: $featuredBlog->id));
                $fType = $blogTypes[$featuredBlog->type] ?? ucfirst((string) $featuredBlog->type);
                $fDate = optional($featuredBlog->published_at ?? $featuredBlog->created_at)->format('d M Y');
                $fRead = max(1, (int) ($featuredBlog->reading_time_minutes ?? 1));
                $fExcerpt = $featuredBlog->tldr ?: ($featuredBlog->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) $featuredBlog->content), 170));
            @endphp
            <article class="group bg-white dark:bg-[#25101A]/90 border border-amber-200/80 dark:border-surya-gold/30 hover:border-surya-gold rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 md:grid-cols-12">
                <a href="{{ $fUrl }}" class="md:col-span-6 block bg-gradient-to-br from-amber-100/70 to-rose-100/60 dark:from-[#32121f] dark:to-[#1e0c15] overflow-hidden min-h-[220px]">
                    @if($featuredBlog->blog_image)
                        <img src="{{ $featuredBlog->blog_image_url }}" alt="{{ $featuredBlog->image_alt ?: $featuredBlog->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center p-6 text-surya-gold">
                            <i class="fa-solid fa-sun text-4xl mb-2 opacity-80"></i>
                            <span class="text-xs font-semibold uppercase tracking-wider text-surya-red dark:text-surya-gold">Featured Read</span>
                        </div>
                    @endif
                </a>
                <div class="md:col-span-6 p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded-full bg-surya-gold/20 text-amber-900 dark:text-amber-200 font-semibold">{{ $fType }}</span>
                            <span class="text-slate-400">·</span>
                            <span class="text-slate-500 dark:text-amber-100/60"><i class="fa-regular fa-clock mr-1"></i>{{ $fRead }} min read</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug group-hover:text-surya-red dark:group-hover:text-surya-gold transition">
                            <a href="{{ $fUrl }}">{{ $featuredBlog->title }}</a>
                        </h2>
                        <p class="type-body-13 text-slate-600 dark:text-amber-100/80 line-clamp-3 leading-relaxed">{{ $fExcerpt }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-white/10">
                        <div class="text-xs text-slate-500 dark:text-amber-100/60">
                            <span class="font-semibold text-slate-800 dark:text-white">{{ $featuredBlog->author ?: 'Surya Path Editorial' }}</span>
                            @if($fDate) · {{ $fDate }} @endif
                        </div>
                        <a href="{{ $fUrl }}" class="text-xs font-bold text-surya-red dark:text-surya-gold hover:underline shrink-0">
                            Read Article &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @endif

        <!-- Articles Grid -->
        @if($gridBlogs->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($gridBlogs as $blog)
                    @php
                        $bUrl = url('/blog/' . ($blog->slug ?: $blog->id));
                        $bType = $blogTypes[$blog->type] ?? ucfirst((string) $blog->type);
                        $bDate = optional($blog->published_at ?? $blog->created_at)->format('d M Y');
                        $bRead = max(1, (int) ($blog->reading_time_minutes ?? 1));
                        $bExcerpt = $blog->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) ($blog->tldr ?: $blog->content)), 120);
                    @endphp
                    <article class="group bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <a href="{{ $bUrl }}" class="block aspect-[16/10] bg-gradient-to-br from-amber-50 to-rose-50 dark:from-[#32121f] dark:to-[#1e0c15] overflow-hidden shrink-0">
                            @if($blog->blog_image)
                                <img src="{{ $blog->blog_image_url }}" alt="{{ $blog->image_alt ?: $blog->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-surya-gold/70">
                                    <i class="fa-solid fa-star-and-crescent text-3xl"></i>
                                </div>
                            @endif
                        </a>
                        <div class="p-5 flex flex-col flex-1 justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-surya-gold/15 border border-amber-200/70 dark:border-surya-gold/30 text-amber-900 dark:text-amber-200 font-semibold">{{ $bType }}</span>
                                    <span class="text-slate-400"><i class="fa-regular fa-clock mr-1"></i>{{ $bRead }} min</span>
                                </div>
                                <h2 class="text-base font-bold text-slate-900 dark:text-white leading-snug line-clamp-2 group-hover:text-surya-red dark:group-hover:text-surya-gold transition">
                                    <a href="{{ $bUrl }}">{{ $blog->title }}</a>
                                </h2>
                                <p class="type-body-13 text-slate-600 dark:text-amber-100/75 line-clamp-2 leading-relaxed">{{ $bExcerpt }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-white/10 text-xs">
                                <span class="text-slate-500 dark:text-amber-100/60 truncate">
                                    <strong class="text-slate-700 dark:text-amber-100">{{ $blog->author ?: 'Surya Path' }}</strong>@if($bDate) · {{ $bDate }}@endif
                                </span>
                                <a href="{{ $bUrl }}" class="font-semibold text-surya-red dark:text-surya-gold hover:underline shrink-0 ml-2">Read &rarr;</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @elseif(!$featuredBlog)
            <div class="bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-10 text-center space-y-3">
                <i class="fa-regular fa-newspaper text-4xl text-surya-gold/70"></i>
                <h2 class="type-subheading-15-600 text-slate-900 dark:text-white">
                    {{ $isFiltered ? 'No matching articles found' : 'Fresh articles are coming soon' }}
                </h2>
                <p class="type-body-13 text-slate-600 dark:text-amber-100/70">
                    {{ $isFiltered ? 'Try a different search keyword or switch category filter.' : 'Meanwhile, explore today’s Panchang, Free Kundli, or Daily Horoscope.' }}
                </p>
                @if($isFiltered)
                    <a href="{{ url('/blog') }}" class="inline-block mt-2 px-5 py-2 rounded-full bg-surya-red text-white text-xs font-semibold">Show All Articles</a>
                @endif
            </div>
        @endif

        @if(isset($blogs) && method_exists($blogs, 'links'))
            <div class="pt-4">{{ $blogs->links() }}</div>
        @endif
    </div>

    <!-- Right Sticky Sidebar -->
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 shadow-sm">
                <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Vedic Astrologers</h3>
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
                                <img src="{{ $expPhoto }}" alt="{{ $expName }}" class="w-11 h-11 rounded-full object-cover border-2 border-emerald-500/80 shrink-0" loading="lazy">
                            @else
                                <div class="w-11 h-11 rounded-full bg-surya-red text-surya-gold border-2 border-emerald-500/80 flex items-center justify-center text-sm font-bold shrink-0">
                                    {{ strtoupper(substr($expName, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $expName }}</div>
                                <div class="text-[11px] text-slate-500 dark:text-amber-100/60 truncate">{{ $expSkills }}</div>
                                <div class="text-[11px] text-amber-600 dark:text-amber-300 font-semibold mt-0.5">
                                    <i class="fa-solid fa-star text-[9px]"></i> {{ $expRating }}
                                    @if($expRate)<span class="text-slate-400 mx-1">·</span>₹{{ (int) $expRate }}/min @endif
                                </div>
                            </div>
                            <a href="/chat-with-astrologer" class="px-3.5 py-1.5 rounded-xl border border-emerald-500/70 text-emerald-700 dark:text-emerald-300 text-xs font-semibold hover:bg-emerald-50 transition shrink-0">Chat</a>
                        </div>
                    @endforeach
                </div>
                <a href="/astrologers" class="mt-4 w-full inline-flex items-center justify-center px-4 py-2.5 rounded-2xl border border-amber-300/80 dark:border-surya-gold/40 text-slate-800 dark:text-amber-100 text-xs font-semibold hover:bg-amber-50 dark:hover:bg-white/5 transition">
                    View all astrologers
                </a>
            </div>
        @endif

        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-3">Popular Free Tools</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/kundli', 'Free Janam Kundli'],
                    ['/kundli-matching', 'Kundli Matching'],
                    ['/horoscope/daily-horoscope', 'Daily Horoscope'],
                    ['/panchang/today', 'Today Panchang'],
                    ['/mangal-dosha-calculator', 'Mangal Dosha Calculator'],
                    ['/dasha-calculator', 'Vimshottari Dasha'],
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
