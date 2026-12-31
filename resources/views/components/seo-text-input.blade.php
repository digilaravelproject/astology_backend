@props([
    'name' => '',
    'label' => '',
    'placeholder' => '',
    'value' => '',
    'required' => false,
    'icon' => null,
    'maxlength' => null,
    'autocomplete' => null,
])

<div>
    @if($label)
        <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
            {{ $label }}@if($required) <span class="text-rose-500">*</span>@endif
        </label>
    @endif
    <div class="relative">
        @if($icon)
            <i class="{{ $icon }} text-surya-gold pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm"></i>
        @endif
        <input type="text"
               name="{{ $name }}"
               value="{{ $value }}"
               @if($required) required @endif
               @if($maxlength) maxlength="{{ $maxlength }}" @endif
               @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               placeholder="{{ $placeholder }}"
               {{ $attributes->merge([
                   'class' => 'w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white '
                       . ($icon ? 'pl-10 pr-4' : 'px-4')
                       . ' type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40'
               ]) }}>
    </div>
</div>
