@extends('seo.layouts.app')

@section('content')
@php
    $currentCategory = $activeCategory ?? (string) request('category', '');
    $currentLang = $activeLang ?? (string) request('lang', '');
    $currentQuery = $searchQuery ?? (string) request('q', '');
    $isFiltered = $currentCategory !== '' || $currentLang !== '' || $currentQuery !== '';

    $categories = $blogCategories ?? [];
    $languages = $blogLanguages ?? collect();
    $activeCatMeta = collect($categories)->firstWhere('slug', $currentCategory);

    $buildUrl = function (?string $category = null, ?string $lang = null, ?string $q = null) use ($currentCategory, $currentLang, $currentQuery) {
        $params = array_filter([
            'category' => $category === null ? $currentCategory : $category,
            'lang' => $lang === null ? $currentLang : $lang,
            'q' => $q === null ? $currentQuery : $q,
        ], fn ($v) => $v !== '');
        return url('/blog') . (!empty($params) ? '?' . http_build_query($params) : '');
    };
@endphp

<!-- Astrotalk-Parity 50/50 Hero Header + Full-Width Pill Search -->
<style>
    @keyframes spShimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
    .sp-skeleton {
        background: linear-gradient(90deg, rgba(229,221,206,0.55) 25%, rgba(247,242,232,0.9) 50%, rgba(229,221,206,0.55) 75%);
        background-size: 200% 100%;
        animation: spShimmer 1.3s ease-in-out infinite;
    }
    .dark .sp-skeleton {
        background: linear-gradient(90deg, rgba(255,255,255,0.06) 25%, rgba(255,255,255,0.13) 50%, rgba(255,255,255,0.06) 75%);
        background-size: 200% 100%;
    }
    .blog-pill-strip {
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
        padding-right: 12px;
    }
    @media (max-width: 1023px) {
        .blog-pill-strip-fade {
            -webkit-mask-image: linear-gradient(to right, #000 88%, transparent 100%);
            mask-image: linear-gradient(to right, #000 88%, transparent 100%);
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .blog-card-motion, .blog-card-motion img { transition: none !important; transform: none !important; }
        .sp-skeleton { animation: none !important; }
    }
</style>
<div class="w-full max-w-full overflow-x-clip"
     x-data="blogHubSearch({
         endpoint: @js(route('seo.blog.search-json')),
         initialQuery: @js($currentQuery),
         category: @js($currentCategory),
         lang: @js($currentLang)
     })"
     @pageshow.window="isLoadingBlogs = false"
     @click="const a = $event.target.closest('a[href*=\'/blog?\'], a[href$=\'/blog\']'); if (a && !$event.metaKey && !$event.ctrlKey) isLoadingBlogs = true;">
<section class="mb-5 lg:mb-8 lg:grid lg:grid-cols-2 lg:items-end lg:gap-8">
    <div class="min-w-0">
        <h1 class="m-0 text-[26px] sm:text-[38px] lg:text-[48px] font-medium leading-[1.12] tracking-[-0.025em] text-slate-900 dark:text-white break-words">
            @if($activeCatMeta)
                {{ $activeCatMeta['label'] }} <span class="text-[#C46A0A] dark:text-surya-gold font-medium">Blog</span>
            @else
                Astrology <span class="text-[#C46A0A] dark:text-surya-gold font-medium">Blog</span>
            @endif
        </h1>
        <p class="mb-0 mt-2 text-[13px] sm:text-[15px] lg:text-[14px] leading-[1.5] text-[#5a4a2e] dark:text-amber-100/75">
            Vedic astrology guides, planetary transits, Kundli insights, Tarot, Vastu, and practical remedies.
        </p>
    </div>

    <form method="GET" action="{{ url('/blog') }}" @submit.prevent="runSearch(true)" class="mt-4 lg:mb-1 lg:mt-0 w-full min-w-0">
        @if($currentCategory !== '')<input type="hidden" name="category" value="{{ $currentCategory }}">@endif
        @if($currentLang !== '')<input type="hidden" name="lang" value="{{ $currentLang }}">@endif
        <div class="flex items-center gap-2 sm:gap-3 rounded-full border border-[#1a12081a] dark:border-surya-gold/30 bg-white dark:bg-[#1C1217] pl-3.5 pr-1.5 py-1.5 sm:px-5 sm:py-3 shadow-[0_1px_2px_rgba(10,8,32,0.05),0_2px_6px_rgba(10,8,32,0.04)] focus-within:shadow-[0_0_0_3px_rgba(196,106,10,0.18)] transition">
            <i class="fa-solid text-[#9a8a6e] dark:text-surya-gold text-xs sm:text-sm shrink-0" :class="isLoadingBlogs ? 'fa-spinner fa-spin' : 'fa-magnifying-glass'"></i>
            <input type="text" name="q" x-model="query" @input="onType()" autocomplete="off"
                   placeholder="Search articles, remedies…"
                   class="flex-1 min-w-0 bg-transparent text-[14px] sm:text-[15px] leading-[1.5] text-[#1a1208] dark:text-white placeholder:text-[#9a8a6e] outline-none">
            <button type="button" x-show="query.length > 0" x-cloak @click="clearSearch()" aria-label="Clear search"
                    class="w-6 h-6 rounded-full text-[#6b5a42] hover:bg-stone-100 dark:hover:bg-white/10 inline-flex items-center justify-center cursor-pointer shrink-0">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
            <button type="submit"
                    class="rounded-full bg-surya-gold hover:bg-surya-gold-hover text-[#1c1304] px-4 sm:px-5 py-1.5 text-[12px] sm:text-[13px] font-semibold shadow-sm transition cursor-pointer shrink-0">
                Search
            </button>
        </div>
    </form>
</section>

<!-- Main 2-Column Layout: 250px Fixed Left Sidebar + 1fr Uniform 3-Col Grid -->
<div class="grid grid-cols-1 gap-5 lg:grid-cols-[250px_1fr] lg:items-start lg:gap-8 w-full min-w-0">

    <!-- Left Sticky Sidebar (Categories + Languages) -->
    <aside class="w-full min-w-0 max-w-full lg:sticky lg:top-[92px] lg:max-h-[calc(100dvh-108px)] lg:overflow-y-auto lg:overscroll-contain no-scrollbar space-y-2.5 lg:space-y-4">

        <!-- Categories Card -->
        <div class="w-full min-w-0 lg:rounded-2xl lg:border lg:border-[#1a120814] lg:dark:border-surya-gold/25 lg:bg-white lg:dark:bg-[#25101A]/90 lg:p-4">
            <div class="hidden lg:flex items-center gap-3 mb-4">
                <div class="h-9 w-9 rounded-xl bg-surya-gold text-[#1c1304] flex items-center justify-center shadow-sm shrink-0">
                    <i class="fa-solid fa-table-cells-large text-[15px]"></i>
                </div>
                <div>
                    <h2 class="text-[17px] font-semibold leading-tight text-[#1a1208] dark:text-white m-0">Categories</h2>
                    <p class="text-[12px] text-[#9a8a6e] dark:text-amber-100/60 m-0">Browse by topic</p>
                </div>
            </div>

            <div class="lg:hidden text-[11px] font-semibold uppercase tracking-[0.08em] text-[#6b5a42] dark:text-amber-200/70 mb-1.5">Topics</div>
            <nav aria-label="Blog categories" class="blog-pill-strip blog-pill-strip-fade flex gap-2 overflow-x-auto no-scrollbar pb-0.5 lg:pb-0 lg:pr-0 lg:flex-col lg:gap-0.5 lg:overflow-visible">
                <a href="{{ $buildUrl('', null, null) }}"
                   class="snap-start inline-flex lg:flex items-center gap-1.5 lg:gap-2.5 whitespace-nowrap rounded-full lg:rounded-xl px-3.5 py-2 lg:px-2 lg:py-1 text-[13px] lg:text-[13.5px] font-semibold border lg:border-0 transition shrink-0 {{ $currentCategory === '' ? 'bg-surya-gold text-[#1c1304] border-transparent shadow-sm' : 'bg-white lg:bg-transparent dark:bg-white/5 lg:dark:bg-transparent text-[#1a1208] dark:text-amber-100/90 border-[#1a120814] dark:border-white/15 hover:bg-[#1a12080d] dark:hover:bg-white/10' }}">
                    <span class="inline-flex lg:h-6 lg:w-6 lg:rounded-md items-center justify-center text-[11px] lg:text-[12px] shrink-0 {{ $currentCategory === '' ? 'lg:bg-white/60 text-[#1c1304]' : 'lg:bg-[#c46a0a1a] lg:dark:bg-white/10 text-[#C46A0A] dark:text-surya-gold' }}">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>
                    <span>All</span>
                </a>
                @foreach($categories as $cat)
                    @php $isAct = $currentCategory === $cat['slug']; @endphp
                    <a href="{{ $buildUrl($cat['slug'], null, null) }}"
                       class="snap-start inline-flex lg:flex items-center gap-1.5 lg:gap-2.5 whitespace-nowrap rounded-full lg:rounded-xl px-3.5 py-2 lg:px-2 lg:py-1 text-[13px] lg:text-[13.5px] font-semibold border lg:border-0 transition shrink-0 {{ $isAct ? 'bg-surya-gold text-[#1c1304] border-transparent shadow-sm' : 'bg-white lg:bg-transparent dark:bg-white/5 lg:dark:bg-transparent text-[#1a1208] dark:text-amber-100/90 border-[#1a120814] dark:border-white/15 hover:bg-[#1a12080d] dark:hover:bg-white/10' }}">
                        <span class="inline-flex lg:h-6 lg:w-6 lg:rounded-md items-center justify-center text-[11px] lg:text-[12px] shrink-0 {{ $isAct ? 'lg:bg-white/60 text-[#1c1304]' : 'lg:bg-[#c46a0a1a] lg:dark:bg-white/10 text-[#C46A0A] dark:text-surya-gold' }}">
                            <i class="fa-solid {{ $cat['icon'] }}"></i>
                        </span>
                        <span>{{ $cat['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Languages Card (Dynamic — only languages with published blogs) -->
        @if($languages->count() > 0)
            <div class="w-full min-w-0 lg:rounded-2xl lg:border lg:border-[#1a120814] lg:dark:border-surya-gold/25 lg:bg-white lg:dark:bg-[#25101A]/90 lg:p-4">
                <div class="hidden lg:flex items-center gap-3 mb-4">
                    <div class="h-9 w-9 rounded-xl bg-surya-gold text-[#1c1304] flex items-center justify-center shadow-sm shrink-0">
                        <i class="fa-solid fa-globe text-[15px]"></i>
                    </div>
                    <div>
                        <h2 class="text-[17px] font-semibold leading-tight text-[#1a1208] dark:text-white m-0">Languages</h2>
                        <p class="text-[12px] text-[#9a8a6e] dark:text-amber-100/60 m-0">Select language</p>
                    </div>
                </div>

                <div class="lg:hidden text-[11px] font-semibold uppercase tracking-[0.08em] text-[#6b5a42] dark:text-amber-200/70 mb-1.5">Language</div>
                <nav aria-label="Blog languages" class="blog-pill-strip flex gap-2 overflow-x-auto no-scrollbar pb-0.5 lg:pb-0 lg:pr-0 lg:flex-col lg:gap-0.5 lg:overflow-visible">
                    <a href="{{ $buildUrl(null, '', null) }}"
                       class="snap-start inline-flex lg:flex items-center gap-1.5 lg:gap-2.5 whitespace-nowrap rounded-full lg:rounded-xl px-3.5 py-2 lg:px-2 lg:py-1 text-[13px] lg:text-[13.5px] font-semibold border lg:border-0 transition shrink-0 {{ $currentLang === '' ? 'bg-surya-gold text-[#1c1304] border-transparent shadow-sm' : 'bg-white lg:bg-transparent dark:bg-white/5 lg:dark:bg-transparent text-[#1a1208] dark:text-amber-100/90 border-[#1a120814] dark:border-white/15 hover:bg-[#1a12080d] dark:hover:bg-white/10' }}">
                        <span class="inline-flex lg:h-6 lg:w-6 lg:rounded-md items-center justify-center text-[11px] lg:text-[12px] shrink-0 {{ $currentLang === '' ? 'lg:bg-white/60 text-[#1c1304]' : 'lg:bg-[#c46a0a1a] lg:dark:bg-white/10 text-[#C46A0A] dark:text-surya-gold' }}">
                            <i class="fa-solid fa-globe"></i>
                        </span>
                        <span>All</span>
                    </a>
                    @foreach($languages as $lang)
                        @php $isLangAct = $currentLang === $lang->code; @endphp
                        <a href="{{ $buildUrl(null, $lang->code, null) }}"
                           class="snap-start inline-flex lg:flex items-center gap-1.5 lg:gap-2.5 whitespace-nowrap rounded-full lg:rounded-xl px-3.5 py-2 lg:px-2 lg:py-1 text-[13px] lg:text-[13.5px] font-semibold border lg:border-0 transition shrink-0 {{ $isLangAct ? 'bg-surya-gold text-[#1c1304] border-transparent shadow-sm' : 'bg-white lg:bg-transparent dark:bg-white/5 lg:dark:bg-transparent text-[#1a1208] dark:text-amber-100/90 border-[#1a120814] dark:border-white/15 hover:bg-[#1a12080d] dark:hover:bg-white/10' }}">
                            <span class="inline-flex lg:h-6 lg:w-6 lg:rounded-md items-center justify-center text-[11px] font-bold uppercase shrink-0 {{ $isLangAct ? 'lg:bg-white/60 text-[#1c1304]' : 'lg:bg-[#c46a0a1a] lg:dark:bg-white/10 text-[#1a1208] dark:text-surya-gold' }}">
                                {{ $lang->code === 'hi' ? 'अ' : ($lang->code === 'mr' ? 'म' : strtoupper(substr($lang->code, 0, 1))) }}
                            </span>
                            <span>{{ $lang->name }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        @endif
    </aside>

    <!-- Main Uniform 3-Column Blog Grid -->
    <div class="min-w-0">
        @if($isFiltered)
            <div x-show="!hasLiveResult && !isLoadingBlogs" class="mb-4 flex flex-wrap items-center justify-between gap-2 text-[13px] text-[#5a4a2e] dark:text-amber-100/80">
                <div>
                    Showing <strong>{{ $blogs->total() }}</strong> article(s)
                    @if($activeCatMeta) in <strong>{{ $activeCatMeta['label'] }}</strong> @endif
                    @if($currentLang !== '') · <strong>{{ strtoupper($currentLang) }}</strong> @endif
                    @if($currentQuery !== '') for "<strong>{{ $currentQuery }}</strong>" @endif
                </div>
                <a href="{{ url('/blog') }}" class="font-semibold text-[#C46A0A] dark:text-surya-gold hover:underline">Clear filters</a>
            </div>
        @endif

        <!-- Layout-Matching Skeleton Loader (shown immediately on filter/search navigation) -->
        <div x-show="isLoadingBlogs" x-cloak aria-busy="true" aria-label="Loading articles" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
            @for($sk = 0; $sk < 6; $sk++)
                <div class="rounded-2xl border border-[#1a120814] dark:border-surya-gold/20 bg-white dark:bg-[#25101A]/80 overflow-hidden">
                    <div class="aspect-[16/9] sp-skeleton"></div>
                    <div class="p-4 space-y-2.5">
                        <div class="h-3 w-24 rounded sp-skeleton"></div>
                        <div class="h-4 w-full rounded sp-skeleton"></div>
                        <div class="h-4 w-3/4 rounded sp-skeleton"></div>
                        <div class="h-3 w-20 rounded sp-skeleton mt-3"></div>
                    </div>
                </div>
            @endfor
        </div>

        <!-- Live Debounced Search Results (replaces initial grid once user types) -->
        <div x-show="hasLiveResult && !isLoadingBlogs" x-cloak>
            <div x-show="liveItems.length > 0" class="mb-4 flex flex-wrap items-center justify-between gap-2 text-[13px] text-[#5a4a2e] dark:text-amber-100/80">
                <div class="min-w-0 break-words">
                    Showing <strong x-text="liveTotal">0</strong> article(s)
                    <span x-show="query.trim() !== ''"> for "<strong x-text="query.trim()"></strong>"</span>
                </div>
                <button type="button" @click="clearSearch()" class="font-semibold text-[#C46A0A] dark:text-surya-gold hover:underline cursor-pointer shrink-0">Clear search</button>
            </div>

            <template x-if="liveItems.length > 0">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                    <template x-for="item in liveItems" :key="item.id">
                        <a :href="item.url"
                           class="blog-card-motion group flex flex-col h-full rounded-2xl border border-[#1a120814] dark:border-surya-gold/25 bg-white dark:bg-[#25101A]/90 overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_24px_rgba(0,0,0,0.08)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-surya-gold">
                            <div class="relative aspect-[16/9] overflow-hidden bg-[#1a12081a] dark:bg-[#32121f]">
                                <template x-if="item.image">
                                    <img :src="item.image" :alt="item.image_alt" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                                </template>
                                <template x-if="!item.image">
                                    <div class="w-full h-full flex items-center justify-center text-surya-gold/70">
                                        <i class="fa-solid fa-star-and-crescent text-3xl"></i>
                                    </div>
                                </template>
                                <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 dark:bg-[#120A0E]/85 backdrop-blur border border-[#1a120814] dark:border-white/15 px-2.5 py-1 text-[12px] font-semibold text-[#1a1208] dark:text-amber-100 leading-none">
                                    <i class="fa-regular fa-eye text-[11px] opacity-75"></i> <span x-text="item.views"></span>
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col px-4 pb-3.5 pt-3.5">
                                <span class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#C46A0A] dark:text-surya-gold" x-text="item.author"></span>
                                <h2 class="m-0 mb-2.5 line-clamp-2 text-[16px] font-semibold leading-[1.4] min-h-[45px] text-[#1a1208] dark:text-white group-hover:text-[#C46A0A] dark:group-hover:text-surya-gold transition-colors" x-text="item.title"></h2>
                                <time class="mt-auto text-[12px] text-[#6b5a42] dark:text-amber-100/75" x-text="item.date"></time>
                            </div>
                        </a>
                    </template>
                </div>
            </template>

            <template x-if="liveItems.length === 0">
                <div class="rounded-3xl border border-amber-200/70 dark:border-surya-gold/25 bg-white/75 dark:bg-[#25101A]/75 backdrop-blur-sm px-6 py-12 sm:py-16 text-center">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-50 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/30 flex items-center justify-center shadow-xs">
                        <i class="fa-solid fa-magnifying-glass text-lg text-[#C46A0A] dark:text-surya-gold"></i>
                    </div>
                    <h2 class="m-0 text-[18px] sm:text-[20px] font-semibold text-[#1a1208] dark:text-white">
                        No articles found for "<span class="text-[#C46A0A] dark:text-surya-gold" x-text="query.trim()"></span>"
                    </h2>
                    <p class="mt-2 max-w-md mx-auto text-[13.5px] leading-relaxed text-[#6b5a42] dark:text-amber-100/75">
                        Try a different keyword or browse our latest Vedic astrology, Panchang, and Kundli guides.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                        <button type="button" @click="clearSearch()"
                                class="inline-flex items-center gap-2 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-[#1c1304] px-6 py-2.5 text-[13px] font-semibold shadow-sm transition cursor-pointer">
                            <i class="fa-solid fa-arrow-left text-xs"></i> Show All Blogs
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="!isLoadingBlogs && !hasLiveResult">
        @if($blogs->count() > 0)
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                @foreach($blogs as $blog)
                    @php
                        $bUrl = url('/blog/' . ($blog->slug ?: $blog->id));
                        $bDate = optional($blog->published_at ?? $blog->created_at)->format('F j, Y');
                        $bRead = max(1, (int) ($blog->reading_time_minutes ?? 1));
                    @endphp
                    <a href="{{ $bUrl }}"
                       class="blog-card-motion group flex flex-col h-full rounded-2xl border border-[#1a120814] dark:border-surya-gold/25 bg-white dark:bg-[#25101A]/90 overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_24px_rgba(0,0,0,0.08)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-surya-gold">
                        <!-- 16:9 Image with subtle top-right pill -->
                        <div class="relative aspect-[16/9] overflow-hidden bg-[#1a12081a] dark:bg-[#32121f]">
                            @if($blog->blog_image)
                                <img src="{{ $blog->blog_image_url }}" alt="{{ $blog->image_alt ?: $blog->title }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-surya-gold/70">
                                    <i class="fa-solid fa-star-and-crescent text-3xl"></i>
                                </div>
                            @endif
                            <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 dark:bg-[#120A0E]/85 backdrop-blur border border-[#1a120814] dark:border-white/15 px-2.5 py-1 text-[12px] font-semibold text-[#1a1208] dark:text-amber-100 leading-none">
                                <i class="fa-regular fa-eye text-[11px] opacity-75"></i> {{ $blog->formatted_views }}
                            </span>
                        </div>

                        <!-- Clean Card Body (Author + 2-line Title + Date — exact Astrotalk spec) -->
                        <div class="flex flex-1 flex-col px-4 pb-3.5 pt-3.5">
                            <span class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#C46A0A] dark:text-surya-gold">
                                {{ $blog->author ?: 'Surya Path Team' }}
                            </span>
                            <h2 class="m-0 mb-2.5 line-clamp-2 text-[16px] font-semibold leading-[1.4] min-h-[45px] text-[#1a1208] dark:text-white group-hover:text-[#C46A0A] dark:group-hover:text-surya-gold transition-colors">
                                {{ $blog->title }}
                            </h2>
                            <time class="mt-auto text-[12px] text-[#6b5a42] dark:text-amber-100/75">{{ $bDate }}</time>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-amber-200/70 dark:border-surya-gold/25 bg-white/75 dark:bg-[#25101A]/75 backdrop-blur-sm px-6 py-12 sm:py-16 text-center">
                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-50 dark:bg-surya-gold/15 border border-amber-200/80 dark:border-surya-gold/30 flex items-center justify-center shadow-xs">
                    <i class="fa-solid {{ $activeCatMeta['icon'] ?? 'fa-book-open' }} text-xl text-[#C46A0A] dark:text-surya-gold"></i>
                </div>
                <h2 class="m-0 text-[18px] sm:text-[20px] font-semibold text-[#1a1208] dark:text-white">
                    @if($activeCatMeta)
                        No {{ $activeCatMeta['label'] }} articles published yet
                    @elseif($isFiltered)
                        No articles match this filter
                    @else
                        Fresh astrology guides coming soon
                    @endif
                </h2>
                <p class="mt-2 max-w-md mx-auto text-[13.5px] leading-relaxed text-[#6b5a42] dark:text-amber-100/75">
                    @if($isFiltered)
                        We're adding new {{ $activeCatMeta['label'] ?? 'astrology' }} guides soon. Meanwhile, explore our other published articles below.
                    @else
                        New Vedic astrology, Kundli, and festival guides will appear here once published.
                    @endif
                </p>
                @if($isFiltered)
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                        <a href="{{ url('/blog') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-[#1c1304] px-6 py-2.5 text-[13px] font-semibold shadow-sm transition">
                            <i class="fa-solid fa-arrow-left text-xs"></i> View All Blogs
                        </a>
                        <a href="{{ url('/chat-with-astrologer') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-white/5 border border-amber-300/80 dark:border-surya-gold/35 text-[#1a1208] dark:text-amber-100 px-5 py-2.5 text-[13px] font-semibold hover:border-surya-gold transition">
                            <i class="fa-regular fa-comment-dots text-xs text-[#C46A0A] dark:text-surya-gold"></i> Ask an Astrologer
                        </a>
                    </div>
                @endif
            </div>
        @endif

        @if(isset($blogs) && method_exists($blogs, 'links') && $blogs->hasPages())
            <div class="mt-10 flex justify-center">{{ $blogs->links() }}</div>
        @endif
        </div>
    </div>
</div>
</div>

<script>
function blogHubSearch(cfg) {
    const cache = new Map();
    let timer = null;
    let controller = null;

    return {
        query: cfg.initialQuery || '',
        category: cfg.category || '',
        lang: cfg.lang || '',
        isLoadingBlogs: false,
        hasLiveResult: false,
        liveItems: [],
        liveTotal: 0,

        onType() {
            clearTimeout(timer);
            timer = setTimeout(() => this.runSearch(false), 650);
        },

        clearSearch() {
            this.query = '';
            this.runSearch(true);
        },

        syncUrl(q) {
            const url = new URL(window.location.href);
            if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
            if (this.category) url.searchParams.set('category', this.category); else url.searchParams.delete('category');
            if (this.lang) url.searchParams.set('lang', this.lang); else url.searchParams.delete('lang');
            window.history.replaceState({}, '', url.toString());
        },

        async runSearch(immediate) {
            clearTimeout(timer);
            const q = this.query.trim();
            const key = `${q.toLowerCase()}|${this.category}|${this.lang}`;
            this.syncUrl(q);

            if (cache.has(key)) {
                const hit = cache.get(key);
                this.liveItems = hit.items;
                this.liveTotal = hit.total;
                this.hasLiveResult = true;
                this.isLoadingBlogs = false;
                return;
            }

            if (controller) controller.abort();
            controller = new AbortController();

            this.isLoadingBlogs = true;
            try {
                const params = new URLSearchParams();
                if (q) params.set('q', q);
                if (this.category) params.set('category', this.category);
                if (this.lang) params.set('lang', this.lang);
                const res = await fetch(`${cfg.endpoint}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal,
                });
                const json = await res.json();
                if (res.ok && json.status === 'success' && json.data) {
                    cache.set(key, json.data);
                    this.liveItems = json.data.items || [];
                    this.liveTotal = json.data.total || 0;
                    this.hasLiveResult = true;
                }
            } catch (err) {
                if (err.name !== 'AbortError' && immediate) {
                    window.location.href = `/blog${q ? '?q=' + encodeURIComponent(q) : ''}`;
                }
            } finally {
                if (!controller || !controller.signal.aborted) {
                    this.isLoadingBlogs = false;
                }
            }
        }
    };
}
</script>
@endsection
