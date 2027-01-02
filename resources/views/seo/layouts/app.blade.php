@section('title', $meta['title'] ?? 'Surya Path Kundli')
@section('meta_description', $meta['description'] ?? '')
@push('seo_head')
    @if(!\App\Http\Middleware\ApplyNoIndexHeader::isGlobalNoIndex())
        <meta name="robots" content="{{ $meta['robots'] ?? 'index,follow' }}">
    @endif
    <link rel="canonical" href="{{ $meta['canonical'] ?? url()->current() }}">
    @foreach($meta['hreflangs'] ?? [] as $hreflang => $hrefUrl)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $hrefUrl }}">
    @endforeach
    <meta property="og:title" content="{{ $meta['title'] ?? '' }}">
    <meta property="og:description" content="{{ $meta['description'] ?? '' }}">
    <meta property="og:url" content="{{ $meta['canonical'] ?? url()->current() }}">
    <meta property="og:site_name" content="{{ $meta['site_name'] ?? 'Surya Path Kundli' }}">
    <meta property="og:type" content="website">
    @if(!empty($meta['og_image']))
        <meta property="og:image" content="{{ $meta['og_image'] }}">
    @endif
    @foreach($schemas ?? [] as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach
@endpush

@include('layouts.header')

<main class="max-w-[1400px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16 min-h-[65vh]">
    <!-- Breadcrumbs (Clean 2-Item Uppercase Style Matching AstroTalk: HOME › CURRENT PAGE) -->
    @if(!empty($breadcrumbs) && count($breadcrumbs) > 1)
    @php
        $displayBreadcrumbs = (count($breadcrumbs) > 2 && !View::hasSection('full_breadcrumbs'))
            ? [$breadcrumbs[0], end($breadcrumbs)]
            : $breadcrumbs;
    @endphp
    <nav aria-label="Breadcrumb" class="mb-4 type-caption-12-600 uppercase text-[#9A8A6E] dark:text-amber-200/60">
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
            @foreach($displayBreadcrumbs as $i => $crumb)
                @if($i > 0)<li aria-hidden="true" class="text-[10px] opacity-60"><i class="fa-solid fa-chevron-right"></i></li>@endif
                <li>
                    @if($i < count($displayBreadcrumbs) - 1)
                        <a href="{{ $crumb['url'] }}" class="hover:text-surya-red dark:hover:text-surya-gold transition-colors">{{ $crumb['name'] }}</a>
                    @else
                        <span class="text-[#6E5F47] dark:text-surya-gold">{{ $crumb['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
    @endif

    @if(!empty($isFallback))
    <div class="mb-6 px-4 py-3 rounded-xl bg-amber-50/90 dark:bg-surya-maroon/40 border border-surya-gold/40 type-caption-12-500 text-amber-900 dark:text-amber-100">
        This page is currently shown in its primary language while the localized edition is being prepared.
    </div>
    @endif

    @yield('content')

    <!-- Long-Form SEO Content (only when template didn't render it inline inside its own 2-col grid) -->
    @if(!empty($translation->body_html) && !View::hasSection('inline_seo_body'))
    <article class="sp-seo-guide mt-12 bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm max-w-4xl">
        {!! $translation->body_html !!}
    </article>
    @endif

    <!-- Author / E-E-A-T + Conversion Trust Strip (Hidden on directory pages like /free-astrology-chat) -->
    @if(!View::hasSection('hide_author_strip') && isset($page) && ($page->author || $page->reviewer))
    <section class="mt-12 bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-7 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-center gap-4 lg:pr-6 lg:border-r lg:border-stone-200/80 dark:lg:border-white/10">
            <div class="w-14 h-14 rounded-full bg-surya-red/10 dark:bg-surya-gold/15 border-2 border-emerald-500/70 text-surya-red dark:text-surya-gold flex items-center justify-center type-h2-20-600 shrink-0">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
                <div class="type-caption-12-400 text-slate-500 dark:text-amber-200/60">Written By:</div>
                <div class="type-subheading-15-600 text-slate-900 dark:text-white flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                    <span>{{ $page->author?->name ?? 'Surya Path Editorial Team' }}</span>
                </div>
                @if($page->author?->credentials)
                    <div class="type-small-11-400 text-slate-500 dark:text-amber-100/60">{{ $page->author->credentials }}</div>
                @endif
            </div>
        </div>
        <div class="flex-1">
            <div class="type-subheading-15-600 text-slate-900 dark:text-white">Confused about love, career, or life?</div>
            <p class="type-caption-12-400 text-slate-500 dark:text-amber-100/70 mt-1">Get personalized guidance from verified Vedic astrologers.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="/chat-with-astrologer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-white/5 border border-emerald-500/50 text-emerald-700 dark:text-emerald-300 type-button-13-600 hover:bg-emerald-50 transition">
                <i class="fa-regular fa-comment-dots"></i> Chat now
            </a>
            <a href="/talk-to-astrologer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-white/5 border border-emerald-500/50 text-emerald-700 dark:text-emerald-300 type-button-13-600 hover:bg-emerald-50 transition">
                <i class="fa-solid fa-phone"></i> Call now
            </a>
        </div>
    </section>
    @endif

    <!-- Dynamic FAQs (only when template didn't render them inline inside its own 2-col grid) -->
    @if(!empty($translation->faqs_json) && is_array($translation->faqs_json) && !View::hasSection('inline_seo_faqs'))
    <section class="mt-12" x-data="{ openFaq: 1 }">
        <h2 class="type-h2-26 text-slate-900 dark:text-white mb-5">
            Frequently Asked Questions
        </h2>
        <div class="space-y-3">
            @foreach($translation->faqs_json as $idx => $faq)
                @if(!empty($faq['q']) && !empty($faq['a']))
                <div class="bg-white dark:bg-[#25101A]/85 rounded-2xl border border-stone-200/80 dark:border-surya-red/30 shadow-sm overflow-hidden">
                    <button type="button" @click="openFaq = (openFaq === {{ $idx + 1 }} ? 0 : {{ $idx + 1 }})"
                        class="w-full text-left p-5 type-subheading-14 text-slate-900 dark:text-white flex justify-between items-center gap-4">
                        <span>{{ $faq['q'] }}</span>
                        <span class="w-7 h-7 rounded-full bg-stone-100 dark:bg-white/10 flex items-center justify-center text-xs text-slate-600 dark:text-amber-200 shrink-0">
                            <i class="fa-solid" :class="openFaq === {{ $idx + 1 }} ? 'fa-xmark' : 'fa-plus'"></i>
                        </span>
                    </button>
                    <div x-show="openFaq === {{ $idx + 1 }}" x-cloak class="px-5 pb-5 type-body-14 text-slate-600 dark:text-amber-100/80">
                        {{ $faq['a'] }}
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </section>
    @endif
</main>

@include('layouts.footer')
