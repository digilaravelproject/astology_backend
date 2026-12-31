@props([
    'shareTitle' => '',
    'shareText' => '',
    'shareUrl' => '',
    'shareLabel' => 'Share It with others',
    'copiedLabel' => 'Copied!',
    'resetUrl' => '',
    'resetLabel' => 'Calculate Again',
    'layout' => 'stacked', // stacked | inline
    'extraUrl' => null,
    'extraLabel' => null,
])

@php
    $wrapperClass = $layout === 'inline'
        ? 'flex flex-wrap items-center justify-center gap-3 pt-1'
        : 'flex flex-col items-center gap-3';
@endphp

<div class="{{ $wrapperClass }}" x-data="{ copied: false }">
    <button type="button"
            @click="const url = @js($shareUrl ?: url()->current()); const txt = @js($shareText ? ($shareText . ' ') : '') + url; if (navigator.share) { navigator.share({ title: @js($shareTitle ?: 'Surya Path Kundli Report'), text: txt, url: url }); } else if (navigator.clipboard) { navigator.clipboard.writeText(txt); copied = true; setTimeout(() => copied = false, 2000); }"
            class="{{ $layout === 'stacked' ? 'min-w-[200px] px-7' : 'px-6' }} py-2.5 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 text-xs font-bold shadow-sm transition cursor-pointer">
        <i class="fa-solid fa-share-nodes mr-1.5"></i><span x-text="copied ? @js($copiedLabel) : @js($shareLabel)"></span>
    </button>
    <a href="{{ $resetUrl }}"
       class="{{ $layout === 'stacked' ? 'min-w-[160px] text-center' : '' }} px-6 py-2.5 rounded-full bg-surya-red hover:bg-surya-red-dark text-white text-xs font-semibold shadow-sm transition">
        {{ $resetLabel }}
    </a>
    @if($extraUrl && $extraLabel)
        <a href="{{ $extraUrl }}"
           class="px-5 py-2.5 rounded-full border border-stone-300 dark:border-white/20 text-slate-700 dark:text-amber-100 text-xs font-semibold hover:border-surya-gold transition">
            {{ $extraLabel }}
        </a>
    @endif
</div>
