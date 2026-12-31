@props([
    'name' => '',
    'label' => '',
    'placeholder' => 'Select',
    'options' => [],
    'value' => '',
    'required' => false,
])

@php
    $normalized = collect($options)->map(function ($opt) {
        if (is_array($opt)) {
            return ['value' => (string) ($opt['value'] ?? ''), 'label' => (string) ($opt['label'] ?? '')];
        }
        return ['value' => (string) $opt, 'label' => (string) $opt];
    })->values()->all();
@endphp

@once
<style>
    [x-cloak] { display: none !important; }
    .sp-seo-select-list {
        scrollbar-width: thin;
        scrollbar-color: rgba(201, 154, 91, 0.55) transparent;
    }
    .sp-seo-select-list::-webkit-scrollbar { width: 5px; }
    .sp-seo-select-list::-webkit-scrollbar-track { background: transparent; margin: 6px 0; }
    .sp-seo-select-list::-webkit-scrollbar-thumb { background: rgba(201, 154, 91, 0.55); border-radius: 999px; }
    .sp-seo-select-list::-webkit-scrollbar-thumb:hover { background: rgba(139, 13, 49, 0.55); }
</style>
@endonce

<div class="relative w-full"
     x-data="{
        open: false,
        activeIdx: -1,
        value: @js((string) $value),
        options: @js($normalized),
        placeholder: @js($placeholder),
        selectedLabel() {
            const match = this.options.find(o => o.value === String(this.value));
            return match ? match.label : this.placeholder;
        },
        choose(val) {
            this.value = String(val);
            this.open = false;
            this.$nextTick(() => {
                const input = this.$refs.hiddenInput;
                if (input) input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        },
        move(delta) {
            if (!this.open) {
                this.open = true;
                this.activeIdx = Math.max(0, this.options.findIndex(o => o.value === String(this.value)));
                return;
            }
            if (!this.options.length) return;
            this.activeIdx = (this.activeIdx + delta + this.options.length) % this.options.length;
        },
        commitActive() {
            if (this.open && this.activeIdx >= 0 && this.options[this.activeIdx]) {
                this.choose(this.options[this.activeIdx].value);
            }
        }
     }"
     @keydown.arrow-down.prevent="move(1)"
     @keydown.arrow-up.prevent="move(-1)"
     @keydown.enter.prevent="if (open) { commitActive(); } else { open = true; }"
     @click.outside="open = false"
     @keydown.escape.window="open = false">
    <input type="hidden" x-ref="hiddenInput" name="{{ $name }}" :value="value" @if($required) data-sp-required="1" data-sp-label="{{ $label ?: $placeholder }}" @endif>

    <button type="button"
            @click="open = !open"
            :aria-expanded="open"
            aria-haspopup="listbox"
            aria-label="{{ $label ?: $placeholder }}"
            class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-3.5 pr-9 type-body-14 text-left flex items-center justify-between transition focus:outline-none focus:ring-2 focus:ring-surya-gold/40 cursor-pointer"
            :class="[
                open ? 'border-surya-gold ring-2 ring-surya-gold/30' : 'hover:border-surya-gold/70',
                value === '' ? 'text-slate-400 dark:text-amber-100/50' : 'text-slate-900 dark:text-white'
            ]">
        <span class="truncate" x-text="selectedLabel()"></span>
        <i class="fa-solid fa-chevron-down text-[11px] text-surya-red dark:text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 transition-transform duration-150"
           :class="open ? 'rotate-180' : ''"></i>
    </button>

    <div x-show="open"
         x-cloak
         x-transition.opacity.duration.120ms
         role="listbox"
         aria-label="{{ $label ?: $placeholder }}"
         class="sp-seo-select-list absolute left-0 right-0 z-50 mt-1.5 max-h-60 overflow-y-auto rounded-xl border border-stone-200 dark:border-surya-gold/35 bg-white dark:bg-[#1E0D15] shadow-xl py-1">
        <template x-for="opt in options" :key="opt.value">
            <button type="button"
                    role="option"
                    :aria-selected="value === opt.value"
                    @click="choose(opt.value)"
                    class="w-full px-3.5 py-2 text-left text-sm flex items-center justify-between gap-2 transition cursor-pointer"
                    :class="value === opt.value
                        ? 'bg-surya-red/10 dark:bg-surya-gold/20 text-surya-red dark:text-surya-gold font-semibold'
                        : 'text-slate-700 dark:text-amber-100/90 hover:bg-amber-50 dark:hover:bg-white/5'">
                <span class="truncate" x-text="opt.label"></span>
                <i x-show="value === opt.value" class="fa-solid fa-check text-[11px] shrink-0"></i>
            </button>
        </template>
    </div>
</div>
