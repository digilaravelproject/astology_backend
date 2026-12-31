@props([
    'items' => [],
    'cols' => 'grid-cols-1 sm:grid-cols-3',
])

@if(!empty($items))
<div class="grid {{ $cols }} gap-3">
    @foreach($items as $item)
        <div class="p-3.5 rounded-xl bg-white dark:bg-[#1e0c15] border border-stone-200/70 dark:border-white/10">
            <div class="text-[10px] uppercase tracking-wider text-surya-gold font-semibold">{{ $item['label'] ?? '' }}</div>
            <div class="text-sm font-bold text-slate-900 dark:text-white mt-1">{{ $item['value'] ?? '' }}</div>
        </div>
    @endforeach
</div>
@endif
