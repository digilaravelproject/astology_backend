@extends('seo.layouts.app')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
    if ($heroSubtitle === '') {
        $heroSubtitle = 'Practical Vedic astrology articles, planetary insights, Kundli guides, and simple everyday remedies.';
    }

    $blogTypes = \App\Models\Blog::types();
    $currentType = $activeType ?? (string) request('type', '');
    $currentLang = $activeLang ?? (string) request('lang', '');
    $currentQuery = $searchQuery ?? (string) request('q', '');
    $isFiltered = $currentType !== '' || $currentLang !== '' || $currentQuery !== '';
    $isFirstPage = !method_exists($blogs, 'currentPage') || $blogs->currentPage() === 1;

    $categories = $blogCategories ?? [];
    $languages = $blogLanguages ?? collect();

    $catIcons = [
        'article' => 'fa-feather-pointed',
        'news' => 'fa-newspaper',
        'update' => 'fa-bolt',
        'education' => 'fa-book-open',
        'announcement' => 'fa-bullhorn',
    ];

    $buildUrl = function (?string $type = null, ?string $lang = null, ?string $q = null) use ($currentType, $currentLang, $currentQuery) {
        $params = array_filter([
            'type' => $type === null ? $currentType : $type,
            'lang' => $lang === null ? $currentLang : $lang,
            'q' => $q === null ? $currentQuery : $q,
        ], fn ($v) => $v !== '');
        return url('/blog') . (!empty($params) ? '?' . http_build_query($params) : '');
    };

    $featuredBlog = (!$isFiltered && $isFirstPage && $blogs->count() > 0) ? $blogs->first() : null;
    $gridBlogs = $featuredBlog ? $blogs->slice(1) : $blogs;
    $totalAllCount = collect($categories)->sum('count');
@endphp

<!-- Open Airy Header (No Heavy White Box) -->
<section class="mb-7 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div class="max-w-2xl">
        <p class="text-xs font-semibold uppercase tracking-wider text-surya-gold mb-1.5">Vedic Knowledge Hub</p>
        <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">{{ $heading ?: 'Astrology Blog' }}</h1>
        <p class="type-body-14 text-slate-600 dark:text-amber-100/80 mt-2">{{ $heroSubtitle }}</p>
    </div>

    <form method="GET" action="{{ url('/blog') }}" class="flex items-center gap-2 w-full md:w-80 shrink-0">
        @if($currentType !== '')<input type="hidden" name="type" value="{{ $currentType }}">@endif
        @if($currentLang !== '')<input type="hidden" name="lang" value="{{ $currentLang }}">@endif
        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass text-surya-gold text-xs pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input type="text" name="q" value="{{ $currentQuery }}" placeholder="Search articles..."
                   class="w-full h-10 rounded-full border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-9 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-surya-gold/40 shadow-sm">
        </div>
        <button type="submit" class="h-10 px-4 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold transition cursor-pointer shrink-0">
            Search
        </button>
    </form>
</section>

<!-- Mobile Quick Filter Strips (Categories + Languages) -->
<div class="lg:hidden space-y-2.5 mb-6">
    <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
        <a href="{{ $buildUrl('', null, null) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap border transition {{ $currentType === '' ? 'bg-surya-gold text-slate-950 border-surya-gold shadow-sm' : 'bg-white dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15' }}">
            All
        </a>
        @foreach($categories as $cat)
            <a href="{{ $buildUrl($cat['key'], null, null) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap border transition {{ $currentType === $cat['key'] ? 'bg-surya-gold text-slate-950 border-surya-gold shadow-sm' : 'bg-white dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15' }}">
                <i class="fa-solid {{ $catIcons[$cat['key']] ?? 'fa-tag' }} text-[10px]"></i>
                {{ $cat['label'] }}
            </a>
        @endforeach
    </div>
    @if($languages->count() > 0)
        <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
            <a href="{{ $buildUrl(null, '', null) }}"
               class="px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap border transition {{ $currentLang === '' ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-white/5 text-slate-600 dark:text-amber-100 border-stone-200 dark:border-white/15' }}">
                All Languages
            </a>
            @foreach($languages as $lang)
                <a href="{{ $buildUrl(null, $lang->code, null) }}"
                   class="px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap border transition {{ $currentLang === $lang->code ? 'bg-surya-red text-white border-surya-red' : 'bg-white dark:bg-white/5 text-slate-600 dark:text-amber-100 border-stone-200 dark:border-white/15' }}">
                    {{ $lang->name }}
                </a>
            @endforeach
        </div>
    @endif
</div>

<!-- Main Layout: Left Sticky Sidebar (Categories + Languages) + Right Articles Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

    <!-- Left Sticky Sidebar (Astrotalk-Inspired Clean Topics & Languages) -->
    <aside class="hidden lg:block lg:col-span-3 space-y-5 sticky top-24">
        <!-- Categories Card -->
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 rounded-3xl p-4 shadow-sm">
            <div class="flex items-center gap-3 pb-3 mb-3 border-b border-stone-100 dark:border-white/10">
                <div class="w-10 h-10 rounded-2xl bg-surya-gold/20 text-surya-red dark:text-surya-gold flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-table-cells-large text-sm"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Categories</h2>
                    <p class="text-[11px] text-slate-500 dark:text-amber-100/60">Browse by topic</p>
                </div>
            </div>

            <nav class="space-y-1">
                <a href="{{ $buildUrl('', null, null) }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition {{ $currentType === '' ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs {{ $currentType === '' ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-500 dark:text-amber-200/70' }}">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>
                        All
                    </span>
                    <span class="text-[11px] text-slate-500 dark:text-amber-100/60">{{ $totalAllCount }}</span>
                </a>
                @foreach($categories as $cat)
                    @php $isActive = $currentType === $cat['key']; @endphp
                    <a href="{{ $buildUrl($cat['key'], null, null) }}"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition {{ $isActive ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs {{ $isActive ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-500 dark:text-amber-200/70' }}">
                                <i class="fa-solid {{ $catIcons[$cat['key']] ?? 'fa-tag' }}"></i>
                            </span>
                            {{ $cat['label'] }}
                        </span>
                        <span class="text-[11px] text-slate-500 dark:text-amber-100/60">{{ $cat['count'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Languages Card (Only languages with published blogs) -->
        @if($languages->count() > 0)
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 rounded-3xl p-4 shadow-sm">
                <div class="flex items-center gap-3 pb-3 mb-3 border-b border-stone-100 dark:border-white/10">
                    <div class="w-10 h-10 rounded-2xl bg-surya-gold/20 text-surya-red dark:text-surya-gold flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-globe text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Languages</h2>
                        <p class="text-[11px] text-slate-500 dark:text-amber-100/60">Select language</p>
                    </div>
                </div>

                <nav class="space-y-1">
                    <a href="{{ $buildUrl(null, '', null) }}"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition {{ $currentLang === '' ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs {{ $currentLang === '' ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-500 dark:text-amber-200/70' }}">
                                <i class="fa-solid fa-globe"></i>
                            </span>
                            All
                        </span>
                    </a>
                    @foreach($languages as $lang)
                        @php $isLangAct = $currentLang === $lang->code; @endphp
                        <a href="{{ $buildUrl(null, $lang->code, null) }}"
                           class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition {{ $isLangAct ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                            <span class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold uppercase {{ $isLangAct ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-600 dark:text-amber-200/70' }}">
                                    {{ strtoupper(substr($lang->code, 0, 2)) }}
                                </span>
                                {{ $lang->name }}
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-amber-100/60">{{ $lang->active_blogs_count }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        @endif
    </aside>

    <!-- Right Articles Content -->
    <div class="lg:col-span-9 space-y-6">

        @if($isFiltered)
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 dark:text-amber-100/80">
                <div>
                    Showing <strong>{{ $blogs->total() }}</strong> result(s)
                    @if($currentType !== '') in <strong>{{ $blogTypes[$currentType] ?? ucfirst($currentType) }}</strong> @endif
                    @if($currentLang !== '') · language <strong>{{ strtoupper($currentLang) }}</strong> @endif
                    @if($currentQuery !== '') for "<strong>{{ $currentQuery }}</strong>" @endif
                </div>
                <a href="{{ url('/blog') }}" class="font-semibold text-surya-red dark:text-surya-gold hover:underline">Clear filters</a>
            </div>
        @endif

        <!-- Featured Lead Article -->
        @if($featuredBlog)
            @php
                $fUrl = url('/blog/' . ($featuredBlog->slug ?: $featuredBlog->id));
                $fType = $blogTypes[$featuredBlog->type] ?? ucfirst((string) $featuredBlog->type);
                $fDate = optional($featuredBlog->published_at ?? $featuredBlog->created_at)->format('d M Y');
                $fRead = max(1, (int) ($featuredBlog->reading_time_minutes ?? 1));
                $fExcerpt = $featuredBlog->tldr ?: ($featuredBlog->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) $featuredBlog->content), 160));
            @endphp
            <article class="group bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 hover:border-surya-gold rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 md:grid-cols-12">
                <a href="{{ $fUrl }}" class="md:col-span-6 block bg-gradient-to-br from-amber-50 to-rose-50 dark:from-[#32121f] dark:to-[#1e0c15] overflow-hidden min-h-[220px]">
                    @if($featuredBlog->blog_image)
                        <img src="{{ $featuredBlog->blog_image_url }}" alt="{{ $featuredBlog->image_alt ?: $featuredBlog->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center p-6 text-surya-gold">
                            <i class="fa-solid fa-sun text-4xl mb-2 opacity-80"></i>
                            <span class="text-xs font-semibold uppercase tracking-wider text-surya-red dark:text-surya-gold">Featured</span>
                        </div>
                    @endif
                </a>
                <div class="md:col-span-6 p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded-full bg-surya-gold/20 text-amber-900 dark:text-amber-200 font-semibold">{{ $fType }}</span>
                            @if($featuredBlog->language)
                                <span class="text-slate-400">·</span>
                                <span class="text-slate-500 dark:text-amber-100/60">{{ $featuredBlog->language->name }}</span>
                            @endif
                            <span class="text-slate-400">·</span>
                            <span class="text-slate-500 dark:text-amber-100/60">{{ $fRead }} min read</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug group-hover:text-surya-red dark:group-hover:text-surya-gold transition">
                            <a href="{{ $fUrl }}">{{ $featuredBlog->title }}</a>
                        </h2>
                        <p class="type-body-13 text-slate-600 dark:text-amber-100/80 line-clamp-3 leading-relaxed">{{ $fExcerpt }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-white/10 text-xs">
                        <span class="text-slate-500 dark:text-amber-100/60">
                            <strong class="text-slate-800 dark:text-white">{{ $featuredBlog->author ?: 'Surya Path' }}</strong>@if($fDate) · {{ $fDate }}@endif
                        </span>
                        <a href="{{ $fUrl }}" class="font-bold text-surya-red dark:text-surya-gold hover:underline shrink-0">Read &rarr;</a>
                    </div>
                </div>
            </article>
        @endif

        <!-- Responsive 3-Column Blog Grid -->
        @if($gridBlogs->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($gridBlogs as $blog)
                    @php
                        $bUrl = url('/blog/' . ($blog->slug ?: $blog->id));
                        $bType = $blogTypes[$blog->type] ?? ucfirst((string) $blog->type);
                        $bDate = optional($blog->published_at ?? $blog->created_at)->format('d M Y');
                        $bRead = max(1, (int) ($blog->reading_time_minutes ?? 1));
                        $bExcerpt = $blog->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) ($blog->tldr ?: $blog->content)), 110);
                    @endphp
                    <article class="group bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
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
                        <div class="p-4 flex flex-col flex-1 justify-between space-y-3">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="font-semibold text-surya-red dark:text-surya-gold">{{ $bType }}</span>
                                    <span class="text-slate-400">{{ $bRead }} min</span>
                                </div>
                                <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-snug line-clamp-2 group-hover:text-surya-red dark:group-hover:text-surya-gold transition">
                                    <a href="{{ $bUrl }}">{{ $blog->title }}</a>
                                </h2>
                                <p class="text-xs text-slate-600 dark:text-amber-100/75 line-clamp-2 leading-relaxed">{{ $bExcerpt }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-2.5 border-t border-stone-100 dark:border-white/10 text-[11px] text-slate-500 dark:text-amber-100/60">
                                <span class="truncate">{{ $blog->author ?: 'Surya Path' }}</span>
                                <span class="shrink-0 ml-2">{{ $bDate }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @elseif(!$featuredBlog)
            <div class="bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-10 text-center space-y-2.5">
                <i class="fa-regular fa-newspaper text-3xl text-surya-gold/70"></i>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                    {{ $isFiltered ? 'No articles found for this filter' : 'Articles coming soon' }}
                </h2>
                <p class="text-xs text-slate-600 dark:text-amber-100/70">
                    {{ $isFiltered ? 'Try selecting All categories or another language.' : 'Fresh Vedic astrology guides will appear here once published.' }}
                </p>
                @if($isFiltered)
                    <a href="{{ url('/blog') }}" class="inline-block mt-2 px-5 py-2 rounded-full bg-surya-red text-white text-xs font-semibold">Show All Blogs</a>
                @endif
            </div>
        @endif

        @if(isset($blogs) && method_exists($blogs, 'links'))
            <div class="pt-2">{{ $blogs->links() }}</div>
        @endif
    </div>
</div>
@endsection
