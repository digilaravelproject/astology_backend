@extends('seo.layouts.app')

@section('content')
@php
    $blogTypes = \App\Models\Blog::types();
    $typeLabel = $blogTypes[$blog->type] ?? ucfirst((string) $blog->type);
    $pubDate = optional($blog->published_at ?? $blog->created_at)->format('d F Y');
    $readMins = max(1, (int) ($blog->reading_time_minutes ?? 1));
    $shareUrl = url()->current();
@endphp

<style>
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
    }
</style>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start min-w-0 overflow-x-clip" x-data="{ toast: false, toastMsg: '' }">
    <!-- Accessible Toast -->
    <div x-show="toast" x-cloak x-transition role="status" aria-live="polite"
         class="fixed bottom-5 right-5 z-50 rounded-xl bg-slate-900 text-white px-4 py-3 text-xs font-semibold shadow-xl flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-400"></i>
        <span x-text="toastMsg"></span>
    </div>
    <!-- Article Column -->
    <article class="lg:col-span-8 space-y-6 min-w-0">
        <header class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/25 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <a href="{{ url('/blog?type=' . $blog->type) }}"
                   class="px-3 py-1 rounded-full bg-surya-gold/20 text-amber-900 dark:text-amber-200 font-semibold hover:bg-surya-gold/30 transition">
                    {{ $typeLabel }}
                </a>
                @if($pubDate)
                    <span class="text-slate-500 dark:text-amber-100/60"><i class="fa-regular fa-calendar mr-1"></i>{{ $pubDate }}</span>
                @endif
                <span class="text-slate-500 dark:text-amber-100/60"><i class="fa-regular fa-clock mr-1"></i>{{ $readMins }} min read</span>
                <span class="text-slate-500 dark:text-amber-100/60"><i class="fa-regular fa-eye mr-1"></i>{{ $blog->formatted_views }} views</span>
            </div>

            <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">{{ $blog->title }}</h1>

            @if(!empty($blog->subtitle))
                <p class="type-body-15 text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $blog->subtitle }}</p>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-stone-100 dark:border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-surya-red text-surya-gold flex items-center justify-center font-bold text-sm shrink-0">
                        {{ strtoupper(substr((string) ($blog->author ?: 'S'), 0, 1)) }}
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $blog->author ?: 'Surya Path Editorial Team' }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-amber-100/60">Vedic Astrology Contributor</div>
                    </div>
                </div>
                <button type="button"
                        @click="if (navigator.share) { navigator.share({ title: @js($blog->title), url: @js($shareUrl) }).catch(() => {}); } else if (navigator.clipboard) { navigator.clipboard.writeText(@js($shareUrl)); toastMsg = 'Link copied to clipboard!'; toast = true; setTimeout(() => toast = false, 2500); }"
                        class="px-4 py-2 rounded-full border border-stone-200 dark:border-white/20 text-xs font-semibold text-slate-700 dark:text-amber-100 hover:border-surya-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-surya-gold transition cursor-pointer">
                    <i class="fa-solid fa-share-nodes mr-1.5 text-surya-gold"></i>
                    <span>Share</span>
                </button>
            </div>
        </header>

        <!-- Featured Cover Image (Fixed 16:9 prevents CLS) -->
        @if($blog->blog_image)
            <figure class="aspect-[16/9] rounded-3xl overflow-hidden border border-stone-200/80 dark:border-surya-gold/25 shadow-sm bg-stone-100 dark:bg-[#25101A]">
                <img src="{{ $blog->blog_image_url }}" alt="{{ $blog->image_alt ?: $blog->title }}"
                     class="w-full h-full object-cover">
            </figure>
        @endif

        <!-- Quick Summary / Answer-First Callout -->
        @if(!empty($blog->tldr))
            <section class="rounded-3xl bg-amber-50/90 dark:bg-[#2e101c] border border-surya-gold/50 p-5 sm:p-6">
                <div class="text-xs font-bold uppercase tracking-wider text-surya-red dark:text-surya-gold mb-2">
                    <i class="fa-solid fa-lightbulb mr-1.5"></i> Quick Summary
                </div>
                <p class="type-body-14 text-slate-800 dark:text-amber-100/90 leading-relaxed">{{ $blog->tldr }}</p>
            </section>
        @endif

        <!-- Rich Article Body -->
        <section class="sp-seo-guide bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
            {!! $blog->content !!}
        </section>

        <!-- FAQs Accordion -->
        @if(!empty($blog->faqs) && is_array($blog->faqs))
            <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Frequently Asked Questions</h2>
                <div class="divide-y divide-stone-100 dark:divide-white/10">
                    @foreach($blog->faqs as $idx => $faq)
                        <div x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }} }" class="py-3.5">
                            <button type="button" @click="open = !open" :aria-expanded="open"
                                    class="w-full flex items-center justify-between gap-3 text-left font-semibold text-sm text-slate-900 dark:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-surya-gold rounded-lg py-1 cursor-pointer">
                                <span>{{ $faq['question'] ?? '' }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-surya-gold transition-transform shrink-0" :class="open ? 'rotate-180' : ''"></i>
                            </button>
                            <p x-show="open" x-collapse class="mt-2 type-body-13 text-slate-600 dark:text-amber-100/80 leading-relaxed">
                                {{ $faq['answer'] ?? '' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Tags -->
        @if(!empty($blog->blog_tags) && is_array($blog->blog_tags))
            <div class="flex flex-wrap items-center gap-2 pt-2">
                <span class="text-xs font-semibold text-slate-500 dark:text-amber-200/60 mr-1">Tags:</span>
                @foreach($blog->blog_tags as $tag)
                    <a href="{{ url('/blog?q=' . urlencode($tag)) }}"
                       class="px-3 py-1 rounded-full bg-white dark:bg-white/5 border border-stone-200 dark:border-white/15 text-xs font-medium text-slate-700 dark:text-amber-100 hover:border-surya-gold transition">
                        #{{ $tag }}
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Related Articles -->
        @if(!empty($relatedBlogs) && $relatedBlogs->count())
            <section class="pt-4 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Related Articles</h2>
                    <a href="{{ url('/blog') }}" class="text-xs font-semibold text-surya-red dark:text-surya-gold hover:underline">View all &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($relatedBlogs as $rel)
                        @php $rUrl = url('/blog/' . ($rel->slug ?: $rel->id)); @endphp
                        <a href="{{ $rUrl }}" class="group bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 hover:border-surya-gold rounded-2xl overflow-hidden shadow-sm transition flex flex-col">
                            <div class="aspect-[16/10] bg-amber-50 dark:bg-[#32121f] overflow-hidden">
                                @if($rel->blog_image)
                                    <img src="{{ $rel->blog_image_url }}" alt="{{ $rel->image_alt ?: $rel->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-surya-gold/70"><i class="fa-solid fa-sun text-2xl"></i></div>
                                @endif
                            </div>
                            <div class="p-3.5">
                                <h3 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-2 group-hover:text-surya-red dark:group-hover:text-surya-gold transition">{{ $rel->title }}</h3>
                                <div class="text-[11px] text-slate-400 mt-1">{{ optional($rel->published_at ?? $rel->created_at)->format('d M Y') }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>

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

        <div class="bg-gradient-to-br from-surya-red to-surya-maroon text-white rounded-3xl p-6 shadow-md space-y-3">
            <h3 class="text-base font-bold">Need Personalized Guidance?</h3>
            <p class="text-xs text-amber-100/90 leading-relaxed">Generate your free birth chart or chat directly with a verified Vedic astrologer.</p>
            <div class="flex flex-wrap gap-2 pt-1">
                <a href="/kundli" class="px-4 py-2 rounded-full bg-surya-gold text-slate-950 text-xs font-bold hover:bg-surya-gold-hover transition">Free Kundli</a>
                <a href="/chat-with-astrologer" class="px-4 py-2 rounded-full bg-white/15 border border-white/30 text-white text-xs font-semibold hover:bg-white/25 transition">Chat Now</a>
            </div>
        </div>
    </aside>
</div>
@endsection
