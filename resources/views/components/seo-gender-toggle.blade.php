@props([
    'name' => 'gender',
    'label' => 'Gender',
    'value' => 'male',
    'required' => false,
    'pill' => false,
])

@php
    $btnShape = $pill ? 'h-9 rounded-full' : 'h-11 rounded-xl';
    $inactiveBg = $pill ? 'bg-white dark:bg-[#120A0E] text-slate-600' : 'bg-stone-50 dark:bg-[#120A0E] text-slate-700';
@endphp

<div x-data="{ val: @js((string) ($value ?: 'male')) }">
    @if($label)
        <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
            {{ $label }}@if($required) <span class="text-rose-500">*</span>@endif
        </label>
    @endif
    <input type="hidden" name="{{ $name }}" :value="val">
    <div class="grid grid-cols-2 gap-2">
        <button type="button" @click="val='male'" :aria-pressed="val==='male'"
                :class="val==='male' ? 'bg-surya-red text-white border-surya-red shadow-xs' : '{{ $inactiveBg }} dark:text-amber-100 border-stone-200 dark:border-white/15'"
                :style="val==='male' ? 'background-color:#8B0D31;color:#ffffff;border-color:#8B0D31;' : ''"
                class="{{ $btnShape }} border text-xs font-semibold transition cursor-pointer">
            <i class="fa-solid fa-mars mr-1"></i> Male
        </button>
        <button type="button" @click="val='female'" :aria-pressed="val==='female'"
                :class="val==='female' ? 'bg-surya-red text-white border-surya-red shadow-xs' : '{{ $inactiveBg }} dark:text-amber-100 border-stone-200 dark:border-white/15'"
                :style="val==='female' ? 'background-color:#8B0D31;color:#ffffff;border-color:#8B0D31;' : ''"
                class="{{ $btnShape }} border text-xs font-semibold transition cursor-pointer">
            <i class="fa-solid fa-venus mr-1"></i> Female
        </button>
    </div>
</div>
