@extends('seo.layouts.app')

@section('full_breadcrumbs', '1')

@section('content')
@php
    $pubDate = optional($blog->published_at ?? $blog->created_at)->format('F j, Y');
    $readMins = max(1, (int) ($blog->reading_time_minutes ?? 1));
    $shareUrl = url()->current();
    $encodedUrl = urlencode($shareUrl);
    $encodedTitle = urlencode($blog->title);
    $categories = $blogCategories ?? \App\Models\Blog::categories();

    // Parse article HTML to add anchor IDs to H2/H3 and build an automatic Table of Contents
    $rawHtml = (string) ($blog->content ?? '');
    $tocItems = [];
    $processedHtml = preg_replace_callback('/<(h[23])([^>]*)>(.*?)<\/\1>/is', function ($m) use (&$tocItems) {
        $tag = strtolower($m[1]);
        $attrs = $m[2];
        $inner = $m[3];
        $plain = trim(strip_tags(html_entity_decode($inner, ENT_QUOTES, 'UTF-8')));
        if ($plain === '') {
            return $m[0];
        }
        $slug = \Illuminate\Support\Str::slug($plain) ?: 'section-' . (count($tocItems) + 1);
        $base = $slug;
        $i = 2;
        while (collect($tocItems)->contains('id', $slug)) {
            $slug = $base . '-' . $i++;
        }
        $tocItems[] = ['level' => $tag, 'id' => $slug, 'label' => $plain];
        if (!str_contains($attrs, 'id=')) {
            $attrs .= ' id="' . $slug . '"';
        }
        return "<{$tag}{$attrs}>{$inner}</{$tag}>";
    }, $rawHtml) ?? $rawHtml;

    // Wrap raw <table> elements in a horizontal scroll container for mobile safety
    $processedHtml = preg_replace('/(?<!sp-table-scroll">)\s*(<table\b[^>]*>.*?<\/table>)/is', '<div class="sp-table-scroll">$1</div>', $processedHtml) ?? $processedHtml;

    // Auto-link plain http(s) URLs in text nodes (skipping existing <a> tags and HTML attributes)
    $parts = preg_split('/(<a\b[^>]*>.*?<\/a>|<[^>]+>)/is', $processedHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (is_array($parts)) {
        foreach ($parts as $idx => $part) {
            if ($idx % 2 === 0 && str_contains($part, 'http')) {
                $parts[$idx] = preg_replace(
                    '/(https?:\/\/[^\s<>"\'\)]+)/i',
                    '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>',
                    $part
                ) ?? $part;
            }
        }
        $processedHtml = implode('', $parts);
    }

    // Highlight standalone "Quick Answer" heading/label inside prose
    $processedHtml = preg_replace(
        '/<(p|div|h[34])([^>]*)>\s*(?:<(?:strong|b)>)?\s*Quick Answer\s*:?\s*(?:<\/(?:strong|b)>)?\s*<\/\1>/i',
        '<div class="sp-quick-answer-label">Quick Answer</div>',
        $processedHtml
    ) ?? $processedHtml;
@endphp

<style>
    .sp-article-prose {
        font-size: 15.5px;
        line-height: 1.6;
        color: #2b2113;
        overflow-wrap: anywhere;
    }
    .dark .sp-article-prose { color: rgba(254, 243, 199, 0.9); }
    @media (min-width: 640px) {
        .sp-article-prose { font-size: 16px; }
    }
    .sp-article-prose h1 {
        font-size: 26px;
        font-weight: 700;
        line-height: 1.22;
        letter-spacing: -0.015em;
        margin: 1.9rem 0 0.7rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h1 { color: #ffffff; }
    @media (min-width: 640px) {
        .sp-article-prose h1 { font-size: 30px; }
    }
    .sp-article-prose h2 {
        font-size: 22px;
        font-weight: 600;
        line-height: 1.25;
        letter-spacing: -0.01em;
        margin: 1.75rem 0 0.65rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h2 { color: #ffffff; }
    @media (min-width: 640px) {
        .sp-article-prose h2 { font-size: 26px; }
    }
    .sp-article-prose h3 {
        font-size: 18px;
        font-weight: 600;
        line-height: 1.3;
        margin: 1.35rem 0 0.5rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h3 { color: #fef3c7; }
    @media (min-width: 640px) {
        .sp-article-prose h3 { font-size: 20px; }
    }
    .sp-article-prose h4 {
        font-size: 16.5px;
        font-weight: 600;
        line-height: 1.35;
        margin: 1.2rem 0 0.45rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h4 { color: #fef3c7; }
    @media (min-width: 640px) {
        .sp-article-prose h4 { font-size: 18px; }
    }
    .sp-article-prose h5 {
        font-size: 15.5px;
        font-weight: 600;
        line-height: 1.4;
        margin: 1.05rem 0 0.4rem;
        color: #2b2113;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h5 { color: #fde68a; }
    .sp-article-prose h6 {
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.4;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin: 0.95rem 0 0.35rem;
        color: #6b5a42;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h6 { color: #d1a167; }
    .sp-article-prose p { margin: 0 0 0.75rem; }
    /* Preserve clean, compact spacing saved from Admin editor */
    .sp-article-prose div { margin: 0 0 0.35rem; }
    .sp-article-prose div:empty { min-height: 0.35rem; margin-bottom: 0; }
    .sp-article-prose ul, .sp-article-prose ol { margin: 0 0 1.25rem; padding-left: 1.5rem; }
    .sp-article-prose ul { list-style: disc; }
    .sp-article-prose ol { list-style: decimal; }
    .sp-article-prose li { margin-bottom: 0.5rem; }
    .sp-article-prose li::marker { color: #C46A0A; font-weight: 600; }
    .sp-article-prose a { color: #C46A0A; text-decoration: underline; text-underline-offset: 3px; }
    .dark .sp-article-prose a { color: #D1A167; }
    .sp-article-prose img {
        display: block;
        max-width: 100%;
        height: auto;
        margin: 1.5rem auto;
        border-radius: 14px;
        border: 1px solid rgba(26,18,8,0.08);
    }
    .sp-article-prose figure { margin: 1.5rem auto; text-align: center; }
    .sp-article-prose figure img { margin: 0 auto; width: 100%; }
    .sp-article-prose figcaption { font-size: 13px; color: #6b5a42; text-align: center; margin-top: 8px; }
    .sp-article-prose .sp-img-sm { width: 35%; max-width: 100%; }
    .sp-article-prose .sp-img-md { width: 55%; max-width: 100%; }
    .sp-article-prose .sp-img-lg { width: 80%; max-width: 100%; }
    .sp-article-prose .sp-img-full { width: 100%; }
    .sp-article-prose .sp-align-left { margin: 1.25rem auto 1.25rem 0; }
    .sp-article-prose .sp-align-center { margin: 1.5rem auto; }
    .sp-article-prose .sp-align-right { margin: 1.25rem 0 1.25rem auto; }
    @media (max-width: 639px) {
        .sp-article-prose .sp-img-sm,
        .sp-article-prose .sp-img-md,
        .sp-article-prose .sp-img-lg,
        .sp-article-prose .sp-img-full { width: 100% !important; margin-left: auto !important; margin-right: auto !important; }
    }
    /* Responsive Table Styling */
    .sp-table-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin: 1.5rem 0;
        border-radius: 14px;
        border: 1px solid rgba(26, 18, 8, 0.12);
        background: #ffffff;
    }
    .dark .sp-table-scroll {
        border-color: rgba(209, 161, 103, 0.25);
        background: #220f18;
    }
    .sp-article-prose table {
        width: 100%;
        border-collapse: collapse;
        min-width: 420px;
        font-size: 14.5px;
        line-height: 1.5;
        margin: 0;
    }
    .sp-article-prose thead th,
    .sp-article-prose th {
        background: #fdf6ec;
        color: #1a1208;
        font-weight: 600;
        text-align: left;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(26, 18, 8, 0.12);
        border-right: 1px solid rgba(26, 18, 8, 0.08);
    }
    .sp-article-prose td {
        padding: 11px 16px;
        border-bottom: 1px solid rgba(26, 18, 8, 0.08);
        border-right: 1px solid rgba(26, 18, 8, 0.06);
        vertical-align: top;
        color: #2b2113;
    }
    .sp-article-prose th:last-child,
    .sp-article-prose td:last-child { border-right: none; }
    .sp-article-prose tbody tr:last-child td { border-bottom: none; }
    .sp-article-prose tbody tr:nth-child(even) td { background: rgba(253, 246, 236, 0.45); }
    .dark .sp-article-prose th { background: rgba(209, 161, 103, 0.15); color: #fef3c7; border-color: rgba(209, 161, 103, 0.2); }
    .dark .sp-article-prose td { color: rgba(254, 243, 199, 0.9); border-color: rgba(255, 255, 255, 0.08); }
    .dark .sp-article-prose tbody tr:nth-child(even) td { background: rgba(255, 255, 255, 0.03); }
    /* Quick Answer Highlight */
    .sp-quick-answer-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0.75rem 0 0.4rem;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(196, 106, 10, 0.12);
        color: #9a4f04;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .dark .sp-quick-answer-label { background: rgba(209, 161, 103, 0.2); color: #fde68a; }
    html { scroll-behavior: smooth; }
    .sp-article-prose blockquote {
        margin: 1.5rem 0;
        padding: 1rem 1.25rem;
        border-left: 3px solid #D1A167;
        background: rgba(209, 161, 103, 0.08);
        border-radius: 0 12px 12px 0;
    }
    @keyframes spArticleShimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
    .sp-skeleton {
        background: linear-gradient(90deg, rgba(229,221,206,0.55) 25%, rgba(247,242,232,0.92) 50%, rgba(229,221,206,0.55) 75%);
        background-size: 200% 100%;
        animation: spArticleShimmer 1.3s ease-in-out infinite;
    }
    .dark .sp-skeleton {
        background: linear-gradient(90deg, rgba(255,255,255,0.06) 25%, rgba(255,255,255,0.14) 50%, rgba(255,255,255,0.06) 75%);
        background-size: 200% 100%;
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        .sp-skeleton { animation: none !important; }
    }
</style>

<div class="w-full min-w-0 overflow-x-clip" x-data="{ toast: false, toastMsg: '', navLoading: false, coverLoaded: false, copyLink() { if (navigator.clipboard) { navigator.clipboard.writeText(@js($shareUrl)); this.toastMsg = 'Link copied to clipboard!'; this.toast = true; setTimeout(() => this.toast = false, 2400); } } }" @pageshow.window="navLoading = false" @click="const a = $event.target.closest('a[href*=\'/blog\']'); if (a && !a.target && !$event.metaKey && !$event.ctrlKey && !a.getAttribute('href').startsWith('#')) navLoading = true;">

    <!-- Accessible Toast -->
    <div x-show="toast" x-cloak x-transition role="status" aria-live="polite"
         @keydown.escape.window="toast = false"
         class="fixed bottom-5 right-5 z-50 rounded-xl bg-slate-900 text-white px-4 py-3 text-xs font-semibold shadow-xl flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-400"></i>
        <span x-text="toastMsg"></span>
        <button type="button" @click="toast = false" aria-label="Dismiss notification"
                class="ml-1 text-white/60 hover:text-white cursor-pointer">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>

    <!-- Navigation Skeleton Loader (shown smoothly when jumping to another article/category) -->
    <div x-show="navLoading" x-cloak aria-busy="true" aria-label="Loading article" class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-12">
        <div class="space-y-4">
            <div class="h-10 w-5/6 rounded-xl sp-skeleton"></div>
            <div class="h-10 w-2/3 rounded-xl sp-skeleton"></div>
            <div class="h-4 w-1/2 rounded sp-skeleton"></div>
            <div class="aspect-[16/9] w-full rounded-2xl sp-skeleton mt-4"></div>
            <div class="space-y-2.5 pt-4">
                <div class="h-4 w-full rounded sp-skeleton"></div>
                <div class="h-4 w-11/12 rounded sp-skeleton"></div>
                <div class="h-4 w-4/5 rounded sp-skeleton"></div>
            </div>
        </div>
        <div class="hidden lg:block space-y-4">
            <div class="h-48 w-full rounded-2xl sp-skeleton"></div>
            <div class="h-64 w-full rounded-2xl sp-skeleton"></div>
        </div>
    </div>

    <!-- Main 2-Column Editorial Grid (Open Canvas + Fixed 340px Sidebar) -->
    <div x-show="!navLoading" class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-12 lg:items-start">

        <!-- Reading Column (Open Airy Canvas — NO heavy nested white boxes) -->
        <article class="min-w-0">
            <!-- Header (Direct on canvas) -->
            <header class="mb-6">
                <h1 class="m-0 text-[28px] sm:text-[36px] lg:text-[42px] font-medium leading-[1.15] tracking-[-0.02em] text-[#1a1208] dark:text-white break-words">
                    {{ $blog->title }}
                </h1>

                @if(!empty($blog->subtitle))
                    <p class="mt-3 text-[15px] sm:text-[16px] leading-[1.6] text-[#5a4a2e] dark:text-amber-100/80">{{ $blog->subtitle }}</p>
                @endif

                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-[13px] text-[#6b5a42] dark:text-amber-100/75">
                    <span class="font-semibold uppercase tracking-[0.08em] text-[#C46A0A] dark:text-surya-gold">
                        {{ $blog->author ?: 'Surya Path Team' }}
                    </span>
                    @if($pubDate)
                        <span>{{ $pubDate }}</span>
                    @endif
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-regular fa-eye text-[12px] opacity-80"></i>
                        {{ $blog->formatted_views }} views
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-regular fa-clock text-[12px] opacity-80"></i>
                        {{ $readMins }} min read
                    </span>
                </div>
            </header>

            <!-- Featured Cover Image (Fixed 16:9 + Shimmer Skeleton while loading) -->
            @if($blog->blog_image)
                <figure class="relative m-0 aspect-[16/9] w-full rounded-2xl overflow-hidden border border-[#1a120814] dark:border-surya-gold/25 bg-stone-100 dark:bg-[#25101A]">
                    <div x-show="!coverLoaded" class="absolute inset-0 sp-skeleton" aria-hidden="true"></div>
                    <img src="{{ $blog->blog_image_url }}" alt="{{ $blog->image_alt ?: $blog->title }}"
                         x-init="if ($el.complete) coverLoaded = true"
                         @load="coverLoaded = true"
                         onerror="this.onerror=null;this.closest('figure').style.display='none';"
                         class="relative z-10 block w-full h-full object-cover object-center transition-opacity duration-300"
                         :class="coverLoaded ? 'opacity-100' : 'opacity-0'">
                </figure>
            @endif

            <!-- Share Bar (Astrotalk-Style Circular Icons + Copy Link) -->
            <div class="mt-5 flex flex-wrap items-center gap-2.5">
                <span class="text-[12px] font-bold uppercase tracking-[0.14em] text-[#6b5a42] dark:text-amber-200/70 mr-1">Share</span>
                <a href="https://api.whatsapp.com/send?text={{ $encodedTitle }}%20{{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-emerald-500 hover:text-emerald-600 inline-flex items-center justify-center transition">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-[#1a1208] inline-flex items-center justify-center transition">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-blue-600 hover:text-blue-600 inline-flex items-center justify-center transition">
                    <i class="fa-brands fa-linkedin-in text-sm"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-blue-700 hover:text-blue-700 inline-flex items-center justify-center transition">
                    <i class="fa-brands fa-facebook-f text-sm"></i>
                </a>
                <button type="button" @click="copyLink()"
                        class="h-10 px-4 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[13px] font-semibold text-[#1a1208] dark:text-amber-100 hover:border-surya-gold inline-flex items-center gap-1.5 transition cursor-pointer">
                    <i class="fa-regular fa-copy text-xs text-[#C46A0A] dark:text-surya-gold"></i> Copy link
                </button>
            </div>

            <!-- Answer-First Quick Summary Callout -->
            @if(!empty($blog->tldr))
                <section class="mt-7 rounded-2xl border border-surya-gold/40 bg-amber-50/70 dark:bg-[#2e101c] p-5">
                    <div class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#C46A0A] dark:text-surya-gold mb-2">
                        Quick Answer
                    </div>
                    <p class="m-0 text-[15px] leading-[1.7] text-[#2b2113] dark:text-amber-100/90 whitespace-pre-line">{{ trim($blog->tldr) }}</p>
                </section>
            @endif

            <!-- Auto-Generated Table of Contents (numbered H2s, indented H3s, collapsible when > 8 items) -->
            @if(count($tocItems) >= 2)
                @php $tocH2Index = 0; $tocCollapse = count($tocItems) > 8; @endphp
                <nav aria-label="In this article" x-data="{ expanded: {{ $tocCollapse ? 'false' : 'true' }} }"
                     class="mt-7 rounded-2xl border border-[#1a120814] dark:border-surya-gold/25 bg-white/85 dark:bg-[#25101A]/75 p-5 shadow-xs">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#6b5a42] dark:text-surya-gold flex items-center gap-2">
                            <i class="fa-solid fa-list-ul text-[#C46A0A] dark:text-surya-gold"></i>
                            In this article
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 dark:bg-white/10 text-[10px] font-semibold text-[#6b5a42] dark:text-amber-200">{{ count($tocItems) }}</span>
                        </div>
                        @if($tocCollapse)
                            <button type="button" @click="expanded = !expanded"
                                    class="text-[12px] font-semibold text-[#C46A0A] dark:text-surya-gold hover:underline cursor-pointer"
                                    x-text="expanded ? 'Show less' : 'Show all'"></button>
                        @endif
                    </div>
                    <ol class="space-y-1 text-[14.5px] leading-snug list-none pl-0 m-0">
                        @foreach($tocItems as $tIdx => $tItem)
                            @php if ($tItem['level'] === 'h2') { $tocH2Index++; } @endphp
                            <li @if($tIdx >= 8) x-show="expanded" x-cloak @endif
                                class="{{ $tItem['level'] === 'h3' ? 'pl-6 text-[13.5px] border-l border-amber-200/80 dark:border-surya-gold/25 ml-2' : 'font-medium' }}">
                                <a href="#{{ $tItem['id'] }}"
                                   class="flex items-start gap-2 px-2 py-1 rounded-lg text-[#1a1208] dark:text-amber-100/90 hover:bg-amber-50/80 dark:hover:bg-white/5 hover:text-[#C46A0A] dark:hover:text-surya-gold transition">
                                    @if($tItem['level'] === 'h2')
                                        <span class="text-[#C46A0A] dark:text-surya-gold font-semibold text-[13px] shrink-0">{{ $tocH2Index }}.</span>
                                    @else
                                        <span class="text-[#C46A0A]/60 dark:text-surya-gold/60 text-[11px] mt-0.5 shrink-0">•</span>
                                    @endif
                                    <span>{{ $tItem['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            <!-- Main Article Body (Open Canvas — Crisp 17px/1.85 Prose) -->
            <div class="sp-article-prose mt-8">
                {!! $processedHtml !!}
            </div>

            <!-- Inline FAQs (Open Editorial Accordion) -->
            @if(!empty($blog->faqs) && is_array($blog->faqs))
                <section class="mt-10 pt-8 border-t border-[#1a120814] dark:border-white/10">
                    <h2 class="text-[24px] sm:text-[28px] font-semibold leading-[1.25] tracking-[-0.01em] text-[#1a1208] dark:text-white mb-4">
                        Frequently Asked Questions
                    </h2>
                    <div class="divide-y divide-[#1a120814] dark:divide-white/10">
                        @foreach($blog->faqs as $idx => $faq)
                            <div x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }} }" class="py-4">
                                <button type="button" @click="open = !open" :aria-expanded="open"
                                        class="w-full flex items-center justify-between gap-4 text-left font-semibold text-[16px] text-[#1a1208] dark:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-surya-gold rounded-lg cursor-pointer">
                                    <span>{{ $faq['question'] ?? '' }}</span>
                                    <i class="fa-solid fa-chevron-down text-xs text-[#C46A0A] dark:text-surya-gold transition-transform shrink-0" :class="open ? 'rotate-180' : ''"></i>
                                </button>
                                <p x-show="open" x-collapse class="mt-2.5 text-[15px] leading-[1.75] text-[#5a4a2e] dark:text-amber-100/80">
                                    {{ $faq['answer'] ?? '' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Bottom Tags -->
            @if(!empty($blog->blog_tags) && is_array($blog->blog_tags))
                <div class="mt-8 flex flex-wrap items-center gap-2">
                    @foreach($blog->blog_tags as $tag)
                        <a href="{{ url('/blog?q=' . urlencode($tag)) }}"
                           class="px-3.5 py-1.5 rounded-full bg-white dark:bg-white/5 border border-[#1a120814] dark:border-white/15 text-[12px] font-medium text-[#5a4a2e] dark:text-amber-100 hover:border-surya-gold transition">
                            #{{ $tag }}
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Bottom Share Bar -->
            <div class="mt-8 border-t border-[#1a120814] dark:border-white/10 pt-6 flex flex-wrap items-center gap-2.5">
                <span class="text-[12px] font-bold uppercase tracking-[0.14em] text-[#6b5a42] dark:text-amber-200/70 mr-1">Share</span>
                <a href="https://api.whatsapp.com/send?text={{ $encodedTitle }}%20{{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-emerald-500 hover:text-emerald-600 inline-flex items-center justify-center transition">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-[#1a1208] inline-flex items-center justify-center transition">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-blue-600 hover:text-blue-600 inline-flex items-center justify-center transition">
                    <i class="fa-brands fa-linkedin-in text-sm"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook"
                   class="h-10 w-10 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[#1a1208] dark:text-amber-100 hover:border-blue-700 hover:text-blue-700 inline-flex items-center justify-center transition">
                    <i class="fa-brands fa-facebook-f text-sm"></i>
                </a>
                <button type="button" @click="copyLink()"
                        class="h-10 px-4 rounded-full border border-[#1a12081a] dark:border-white/20 bg-white dark:bg-white/5 text-[13px] font-semibold text-[#1a1208] dark:text-amber-100 hover:border-surya-gold inline-flex items-center gap-1.5 transition cursor-pointer">
                    <i class="fa-regular fa-copy text-xs text-[#C46A0A] dark:text-surya-gold"></i> Copy link
                </button>
            </div>

            <!-- Warm Gold Consultation CTA Card -->
            <section class="mt-10 rounded-2xl bg-gradient-to-br from-surya-gold/90 to-amber-500 text-[#1c1304] p-6 sm:p-8 shadow-sm">
                <h2 class="text-[22px] sm:text-[26px] font-semibold leading-tight m-0">Need personalized guidance from your birth chart?</h2>
                <p class="mt-2 text-[14px] sm:text-[15px] text-[#3a280b] leading-relaxed">
                    Connect with verified Vedic astrologers for clear answers on marriage, career, doshas, and upcoming planetary transits.
                </p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="/talk-to-astrologer" class="px-6 py-2.5 rounded-full bg-white text-[#1c1304] text-[14px] font-semibold shadow-sm hover:bg-amber-50 transition">
                        Talk to Astrologer
                    </a>
                    <a href="/chat-with-astrologer" class="px-6 py-2.5 rounded-full bg-[#1c1304] text-white text-[14px] font-semibold shadow-sm hover:bg-slate-800 transition">
                        Chat with Astrologer
                    </a>
                </div>
            </section>
        </article>

        <!-- Fixed 340px Right Sidebar -->
        <aside class="space-y-6 min-w-0">
            @if(!empty($trendingBlogs) && $trendingBlogs->count())
                <div class="hidden lg:block rounded-2xl border border-[#1a120814] dark:border-surya-gold/25 bg-white dark:bg-[#25101A]/90 p-5">
                    <h3 class="text-[15px] font-semibold text-[#1a1208] dark:text-white mb-4">Trending Now</h3>
                    <div class="space-y-3.5">
                        @foreach($trendingBlogs as $tr)
                            <a href="{{ url('/blog/' . ($tr->slug ?: $tr->id)) }}" class="group flex items-start gap-3">
                                <div class="w-16 aspect-[16/10] rounded-lg overflow-hidden bg-stone-100 dark:bg-[#32121f] shrink-0">
                                    @if($tr->blog_image)
                                        <img src="{{ $tr->blog_image_url }}" alt="{{ $tr->image_alt ?: $tr->title }}" loading="lazy"
                                             onerror="this.onerror=null;this.style.display='none';"
                                             class="w-full h-full object-cover group-hover:scale-105 transition">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-surya-gold/70"><i class="fa-solid fa-sun text-sm"></i></div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-[13px] font-semibold leading-snug text-[#1a1208] dark:text-white line-clamp-2 group-hover:text-[#C46A0A] dark:group-hover:text-surya-gold transition">{{ $tr->title }}</div>
                                    <div class="text-[11px] text-[#6b5a42] dark:text-amber-100/60 mt-1"><i class="fa-regular fa-eye mr-1"></i>{{ $tr->formatted_views }} views</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($recentBlogs) && $recentBlogs->count())
                <div class="rounded-2xl border border-[#1a120814] dark:border-surya-gold/25 bg-white dark:bg-[#25101A]/90 p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-9 w-9 rounded-xl bg-surya-gold text-[#1c1304] flex items-center justify-center shadow-sm shrink-0">
                            <i class="fa-regular fa-clock text-[15px]"></i>
                        </div>
                        <div>
                            <h3 class="text-[17px] font-semibold leading-tight text-[#1a1208] dark:text-white m-0">Recent Blogs</h3>
                            <p class="text-[12px] text-[#6b5a42] dark:text-amber-100/60 m-0">Latest published posts</p>
                        </div>
                    </div>
                    <div class="space-y-3.5">
                        @foreach($recentBlogs as $rc)
                            <a href="{{ url('/blog/' . ($rc->slug ?: $rc->id)) }}" class="group flex items-start gap-3 pb-3 border-b border-stone-100 dark:border-white/10 last:border-0 last:pb-0">
                                <div class="w-16 aspect-[16/10] rounded-lg overflow-hidden bg-stone-100 dark:bg-[#32121f] shrink-0">
                                    @if($rc->blog_image)
                                        <img src="{{ $rc->blog_image_url }}" alt="{{ $rc->image_alt ?: $rc->title }}" loading="lazy"
                                             onerror="this.onerror=null;this.style.display='none';"
                                             class="w-full h-full object-cover group-hover:scale-105 transition">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-surya-gold/70"><i class="fa-solid fa-sun text-sm"></i></div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-[13px] font-semibold leading-snug text-[#1a1208] dark:text-white line-clamp-2 group-hover:text-[#C46A0A] dark:group-hover:text-surya-gold transition">{{ $rc->title }}</div>
                                    <div class="text-[11px] text-[#6b5a42] dark:text-amber-100/60 mt-1">{{ optional($rc->published_at ?? $rc->created_at)->format('M j, Y') }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="lg:sticky lg:top-[96px] space-y-6">
                <!-- 2-Column Categories Grid (Matches User Reference Screenshot) -->
                <div class="rounded-2xl border border-[#1a120814] dark:border-surya-gold/25 bg-white dark:bg-[#25101A]/90 p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-9 w-9 rounded-xl bg-surya-gold text-[#1c1304] flex items-center justify-center shadow-sm shrink-0">
                            <i class="fa-solid fa-table-cells-large text-[15px]"></i>
                        </div>
                        <div>
                            <h3 class="text-[17px] font-semibold leading-tight text-[#1a1208] dark:text-white m-0">Categories</h3>
                            <p class="text-[12px] text-[#6b5a42] dark:text-amber-100/60 m-0">Browse by topic</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach($categories as $cat)
                            <a href="{{ url('/blog?category=' . $cat['slug']) }}"
                               class="flex items-center gap-2.5 px-2.5 py-2.5 rounded-xl bg-[#f7f6f2] dark:bg-white/5 border border-[#1a120810] dark:border-white/10 text-[12.5px] font-semibold leading-tight text-[#1a1208] dark:text-amber-100 hover:border-surya-gold hover:bg-amber-50/70 dark:hover:bg-white/10 transition">
                                <span class="w-7 h-7 rounded-lg bg-[#c46a0a1a] dark:bg-white/10 text-[#C46A0A] dark:text-surya-gold flex items-center justify-center text-[11px] shrink-0">
                                    <i class="fa-solid {{ $cat['icon'] }}"></i>
                                </span>
                                <span class="leading-tight">{{ $cat['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Compact Astrologers Card -->
                @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
                    <div class="rounded-2xl border border-[#1a120814] dark:border-surya-gold/25 bg-white dark:bg-[#25101A]/90 p-5">
                        <h3 class="text-[15px] font-semibold text-[#1a1208] dark:text-white mb-3.5">Talk to Experts</h3>
                        <div class="space-y-3">
                            @foreach($sidebarAstrologers->take(4) as $exp)
                                @php
                                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                                    $expPhoto = $exp->profile_photo_url ?? null;
                                    $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                                @endphp
                                <div class="flex items-center gap-3">
                                    @if($expPhoto)
                                        <img src="{{ $expPhoto }}" alt="{{ $expName }}" loading="lazy"
                                             onerror="this.onerror=null;this.style.display='none';"
                                             class="w-10 h-10 rounded-full object-cover border-2 border-emerald-500/80 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-surya-red text-surya-gold flex items-center justify-center text-xs font-bold shrink-0">{{ strtoupper(substr($expName, 0, 1)) }}</div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="text-[13px] font-semibold text-[#1a1208] dark:text-white truncate">{{ $expName }}</div>
                                        @if($expRate)<div class="text-[11px] text-[#6b5a42] dark:text-amber-100/60">₹{{ (int) $expRate }}/min</div>@endif
                                    </div>
                                    <a href="/chat-with-astrologer" class="px-3 py-1 rounded-full border border-emerald-500/70 text-emerald-700 dark:text-emerald-300 text-[11px] font-semibold hover:bg-emerald-50 transition shrink-0">Chat</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </aside>
    </div>

    <!-- Full-Width Related Blogs Section -->
    @if(!empty($relatedBlogs) && $relatedBlogs->count())
        <section class="mt-14 rounded-[28px] border border-[#1a120814] dark:border-surya-gold/25 bg-white/80 dark:bg-[#25101A]/80 p-5 sm:p-8">
            <div class="flex items-center justify-between gap-3 mb-6">
                <h2 class="text-[22px] sm:text-[26px] font-semibold text-[#1a1208] dark:text-white m-0">Related Blogs</h2>
                <a href="{{ url('/blog') }}" class="text-[13px] font-semibold text-[#C46A0A] dark:text-surya-gold hover:underline">View all &rarr;</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
                @foreach($relatedBlogs as $rel)
                    <a href="{{ url('/blog/' . ($rel->slug ?: $rel->id)) }}"
                       class="group flex flex-col h-full rounded-2xl border border-[#1a120814] dark:border-surya-gold/20 bg-white dark:bg-[#1C1217] overflow-hidden hover:-translate-y-1 hover:shadow-md transition">
                        <div class="aspect-[16/9] bg-stone-100 dark:bg-[#32121f] overflow-hidden">
                            @if($rel->blog_image)
                                <img src="{{ $rel->blog_image_url }}" alt="{{ $rel->image_alt ?: $rel->title }}" loading="lazy"
                                     onerror="this.onerror=null;this.style.display='none';"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-surya-gold/70"><i class="fa-solid fa-sun text-2xl"></i></div>
                            @endif
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <span class="text-[10px] font-semibold uppercase tracking-[0.08em] text-[#C46A0A] dark:text-surya-gold mb-1">{{ $rel->author ?: 'Surya Path Team' }}</span>
                            <h3 class="text-[14px] font-semibold leading-snug text-[#1a1208] dark:text-white line-clamp-2 group-hover:text-[#C46A0A] dark:group-hover:text-surya-gold transition">{{ $rel->title }}</h3>
                            <time class="mt-auto pt-2 text-[11px] text-[#6b5a42] dark:text-amber-100/60">{{ optional($rel->published_at ?? $rel->created_at)->format('F j, Y') }}</time>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
