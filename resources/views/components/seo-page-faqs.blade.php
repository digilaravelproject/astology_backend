@props(['pageKey', 'title' => 'Frequently Asked Questions'])
@php
    try {
        $faqs = \App\Models\SeoPageFaq::where('page_key', $pageKey)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    } catch (\Throwable $e) {
        $faqs = collect();
    }
@endphp
@if($faqs->isNotEmpty())
<section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-7 shadow-sm">
    <h2 class="type-h2-20-600 text-slate-900 dark:text-white mb-4">{{ $title }}</h2>
    <div class="divide-y divide-stone-100 dark:divide-white/10">
        @foreach($faqs as $idx => $fq)
            <details class="group py-3.5" {{ $idx === 0 ? 'open' : '' }}>
                <summary class="flex items-center justify-between gap-4 cursor-pointer list-none type-subheading-14 text-slate-900 dark:text-white">
                    <span>{{ $fq->question }}</span>
                    <span class="w-6 h-6 rounded-full bg-stone-100 dark:bg-white/10 flex items-center justify-center text-xs text-slate-600 dark:text-amber-200 group-open:rotate-45 transition-transform shrink-0">+</span>
                </summary>
                <p class="mt-2 type-body-13 text-slate-600 dark:text-amber-100/80 leading-relaxed">{{ $fq->answer }}</p>
            </details>
        @endforeach
    </div>
</section>
@endif
