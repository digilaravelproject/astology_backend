@extends('seo.layouts.app')

@section('content')
@php
    $blogTypes = \App\Models\Blog::types();
    $currentCategory = $activeCategory ?? (string) request('category', '');
    $currentLang = $activeLang ?? (string) request('lang', '');
    $currentQuery = $searchQuery ?? (string) request('q', '');
    $isFiltered = $currentCategory !== '' || $currentLang !== '' || $currentQuery !== '';
    $isFirstPage = !method_exists($blogs, 'currentPage') || $blogs->currentPage() === 1;

    $categories = $blogCategories ?? [];
    $languages = $blogLanguages ?? collect();
    $totalAllCount = $blogTotalCount ?? $blogs->total();

    $activeCatMeta = collect($categories)->firstWhere('slug', $currentCategory);

    $buildUrl = function (?string $category = null, ?string $lang = null, ?string $q = null) use ($currentCategory, $currentLang, $currentQuery) {
        $params = array_filter([
            'category' => $category === null ? $currentCategory : $category,
            'lang' => $lang === null ? $currentLang : $lang,
            'q' => $q === null ? $currentQuery : $q,
        ], fn ($v) => $v !== '');
        return url('/blog') . (!empty($params) ? '?' . http_build_query($params) : '');
    };

    $featuredBlog = (!$isFiltered && $isFirstPage && $blogs->count() > 0) ? $blogs->first() : null;
    $gridBlogs = $featuredBlog ? $blogs->slice(1) : $blogs;
@endphp

<!-- Clean Editorial Header + Integrated Search Bar -->
<section class="mb-6 pb-5 border-b border-stone-200/80 dark:border-white/10 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div class="max-w-2xl">
        <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-surya-gold mb-1">Vedic Knowledge Hub</p>
        <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white leading-tight tracking-tight">
            {{ $activeCatMeta ? $activeCatMeta['label'] . ' Blogs' : 'Astrology Blog' }}
        </h1>
        <p class="text-sm text-slate-600 dark:text-amber-100/75 mt-1.5 leading-relaxed">
            Explore Vedic astrology guides, planetary transits, Kundli insights, Tarot, Vastu, and practical remedies.
        </p>
    </div>

    <!-- Single Integrated Pill Search Bar -->
    <form method="GET" action="{{ url('/blog') }}" class="w-full md:w-80 shrink-0">
        @if($currentCategory !== '')<input type="hidden" name="category" value="{{ $currentCategory }}">@endif
        @if($currentLang !== '')<input type="hidden" name="lang" value="{{ $currentLang }}">@endif
        <div class="flex items-center h-11 rounded-full border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-4 pr-1.5 shadow-sm focus-within:ring-2 focus-within:ring-surya-gold/40 focus-within:border-surya-gold transition">
            <i class="fa-solid fa-magnifying-glass text-surya-gold text-xs shrink-0"></i>
            <input type="text" name="q" value="{{ $currentQuery }}" placeholder="Search articles, planets..."
                   class="flex-1 min-w-0 bg-transparent px-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 outline-none">
            <button type="submit" aria-label="Search blogs"
                    class="h-8 px-4 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold transition cursor-pointer shrink-0">
                Search
            </button>
        </div>
    </form>
</section>

<!-- Mobile Quick Filter Strips (Categories + Languages) -->
<div class="lg:hidden space-y-2.5 mb-5">
    <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
        <a href="{{ $buildUrl('', null, null) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap border transition {{ $currentCategory === '' ? 'bg-surya-gold text-slate-950 border-surya-gold' : 'bg-white dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15' }}">
            All
        </a>
        @foreach($categories as $cat)
            <a href="{{ $buildUrl($cat['slug'], null, null) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap border transition {{ $currentCategory === $cat['slug'] ? 'bg-surya-gold text-slate-950 border-surya-gold' : 'bg-white dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/15' }}">
                <i class="fa-solid {{ $cat['icon'] }} text-[10px]"></i>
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

<!-- Main Split Layout: Left Sticky Sidebar (Categories + Languages) + Right Feed -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

    <!-- Left Sticky Sidebar -->
    <aside class="hidden lg:block lg:col-span-3 space-y-5 sticky top-24">
        <!-- Categories Card (Exact 14 Astrotalk Categories) -->
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center gap-3 pb-3 mb-2 border-b border-stone-100 dark:border-white/10">
                <div class="w-9 h-9 rounded-xl bg-surya-gold/20 text-surya-red dark:text-surya-gold flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-table-cells-large text-xs"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Categories</h2>
                    <p class="text-[11px] text-slate-500 dark:text-amber-100/60">Browse by topic</p>
                </div>
            </div>

            <nav class="space-y-0.5 max-h-[420px] overflow-y-auto pr-1">
                <a href="{{ $buildUrl('', null, null) }}"
                   class="flex items-center justify-between px-2.5 py-2 rounded-xl text-[13px] transition {{ $currentCategory === '' ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <span class="w-7 h-7 rounded-lg flex items-center justify-center text-[11px] shrink-0 {{ $currentCategory === '' ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-500 dark:text-amber-200/70' }}">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>
                        <span class="truncate">All</span>
                    </span>
                    <span class="text-[11px] text-slate-500 dark:text-amber-100/60 shrink-0 ml-2">{{ $totalAllCount }}</span>
                </a>
                @foreach($categories as $cat)
                    @php $isAct = $currentCategory === $cat['slug']; @endphp
                    <a href="{{ $buildUrl($cat['slug'], null, null) }}"
                       class="flex items-center justify-between px-2.5 py-2 rounded-xl text-[13px] transition {{ $isAct ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-[11px] shrink-0 {{ $isAct ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-500 dark:text-amber-200/70' }}">
                                <i class="fa-solid {{ $cat['icon'] }}"></i>
                            </span>
                            <span class="truncate">{{ $cat['label'] }}</span>
                        </span>
                        @if($cat['count'] > 0)
                            <span class="text-[11px] font-semibold text-surya-red dark:text-surya-gold shrink-0 ml-2">{{ $cat['count'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Languages Card (Dynamic — only languages with published blogs) -->
        @if($languages->count() > 0)
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center gap-3 pb-3 mb-2 border-b border-stone-100 dark:border-white/10">
                    <div class="w-9 h-9 rounded-xl bg-surya-gold/20 text-surya-red dark:text-surya-gold flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-globe text-xs"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Languages</h2>
                        <p class="text-[11px] text-slate-500 dark:text-amber-100/60">Select language</p>
                    </div>
                </div>

                <nav class="space-y-0.5">
                    <a href="{{ $buildUrl(null, '', null) }}"
                       class="flex items-center justify-between px-2.5 py-2 rounded-xl text-[13px] transition {{ $currentLang === '' ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-[11px] shrink-0 {{ $currentLang === '' ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-500 dark:text-amber-200/70' }}">
                                <i class="fa-solid fa-globe"></i>
                            </span>
                            All
                        </span>
                    </a>
                    @foreach($languages as $lang)
                        @php $isLangAct = $currentLang === $lang->code; @endphp
                        <a href="{{ $buildUrl(null, $lang->code, null) }}"
                           class="flex items-center justify-between px-2.5 py-2 rounded-xl text-[13px] transition {{ $isLangAct ? 'bg-surya-gold/25 text-slate-950 dark:text-white font-semibold' : 'text-slate-700 dark:text-amber-100/85 hover:bg-stone-100/80 dark:hover:bg-white/5' }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-[10px] font-bold uppercase shrink-0 {{ $isLangAct ? 'bg-white text-surya-red shadow-xs' : 'bg-stone-100 dark:bg-white/10 text-slate-600 dark:text-amber-200/70' }}">
                                    {{ strtoupper(substr($lang->code, 0, 2)) }}
                                </span>
                                <span class="truncate">{{ $lang->name }}</span>
                            </span>
                            <span class="text-[11px] font-semibold text-surya-red dark:text-surya-gold shrink-0 ml-2">{{ $lang->active_blogs_count }}</span>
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
                    @if($activeCatMeta) in <strong>{{ $activeCatMeta['label'] }}</strong> @endif
                    @if($currentLang !== '') · <strong>{{ strtoupper($currentLang) }}</strong> @endif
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
            <article class="group bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 hover:border-surya-gold rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 md:grid-cols-12">
                <a href="{{ $fUrl }}" class="md:col-span-5 block aspect-[16/10] md:aspect-auto md:min-h-[240px] bg-stone-100 dark:bg-[#32121f] overflow-hidden">
                    @if($featuredBlog->blog_image)
                        <img src="{{ $featuredBlog->blog_image_url }}" alt="{{ $featuredBlog->image_alt ?: $featuredBlog->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-surya-gold/70">
                            <i class="fa-solid fa-sun text-4xl"></i>
                        </div>
                    @endif
                </a>
                <div class="md:col-span-7 p-6 flex flex-col justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-amber-100/60">
                            <span class="font-semibold text-surya-red dark:text-surya-gold">{{ $fType }}</span>
                            @if($featuredBlog->language)<span>·</span><span>{{ $featuredBlog->language->name }}</span>@endif
                            <span>·</span><span>{{ $fRead }} min read</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white leading-snug group-hover:text-surya-red dark:group-hover:text-surya-gold transition">
                            <a href="{{ $fUrl }}">{{ $featuredBlog->title }}</a>
                        </h2>
                        <p class="text-sm text-slate-600 dark:text-amber-100/80 line-clamp-3 leading-relaxed">{{ $fExcerpt }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-white/10 text-xs">
                        <span class="text-slate-500 dark:text-amber-100/60">
                            <strong class="text-slate-800 dark:text-white">{{ $featuredBlog->author ?: 'Surya Path' }}</strong>@if($fDate) · {{ $fDate }}@endif
                        </span>
                        <a href="{{ $fUrl }}" class="font-semibold text-surya-red dark:text-surya-gold hover:underline shrink-0">Read article &rarr;</a>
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
                        <a href="{{ $bUrl }}" class="block aspect-[16/10] bg-stone-100 dark:bg-[#32121f] overflow-hidden shrink-0">
                            @if($blog->blog_image)
                                <img src="{{ $blog->blog_image_url }}" alt="{{ $blog->image_alt ?: $blog->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-surya-gold/70">
                                    <i class="fa-solid fa-star-and-crescent text-3xl"></i>
                                </div>
                            @endif
                        </a>
                        <div class="p-4 flex flex-col flex-1 justify-between gap-3">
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
            <div class="bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-10 text-center space-y-2.5">
                <i class="fa-regular fa-newspaper text-3xl text-surya-gold/70"></i>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                    {{ $isFiltered ? 'No articles found for this topic' : 'Articles coming soon' }}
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
