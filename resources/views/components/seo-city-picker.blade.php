@props([
    'name' => 'place',
    'label' => 'Place of Birth',
    'placeholder' => 'Start typing a city',
    'value' => '',
    'required' => false,
])

<div class="relative" x-data="{
    query: @js((string) $value),
    items: [],
    open: false,
    loading: false,
    timer: null,
    search() {
        clearTimeout(this.timer);
        const q = (this.query || '').trim();
        if (q.length < 2) { this.items = []; this.open = false; return; }
        this.timer = setTimeout(async () => {
            this.loading = true;
            try {
                const res = await fetch('/api/v1/location/search?query=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                this.items = Array.isArray(json.data) ? json.data.slice(0, 6) : [];
                this.open = this.items.length > 0;
            } catch (_) {
                this.items = [];
                this.open = false;
            } finally {
                this.loading = false;
            }
        }, 280);
    },
    pick(item) {
        this.query = item.formatted_address || item.display_name || item.name || [item.city, item.state, item.country].filter(Boolean).join(', ');
        this.open = false;
        this.items = [];
    }
}" @click.outside="open = false" @keydown.escape.window="open = false">
    @if($label)
        <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
            {{ $label }}@if($required) <span class="text-rose-500">*</span>@endif
        </label>
    @endif
    <div class="relative">
        <i class="fa-solid fa-location-dot text-surya-gold pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
        <input type="text"
               name="{{ $name }}"
               x-model="query"
               @input="search()"
               @focus="if (items.length) open = true"
               autocomplete="off"
               @if($required) required @endif
               placeholder="{{ $placeholder }}"
               class="w-full h-11 rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-9 pr-9 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
        <button type="button" x-show="query.length > 0" x-cloak @click="query=''; items=[]; open=false"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500 text-sm cursor-pointer"
                aria-label="Clear place">&times;</button>
    </div>
    <div x-show="open" x-cloak
         class="absolute left-0 right-0 mt-1.5 rounded-2xl bg-white dark:bg-[#1e0c15] border border-amber-200 dark:border-surya-gold/40 shadow-xl overflow-hidden z-40">
        <template x-for="(item, idx) in items" :key="idx">
            <button type="button" @click="pick(item)"
                    class="w-full text-left px-3.5 py-2.5 text-xs text-slate-700 dark:text-amber-100 hover:bg-amber-50 dark:hover:bg-white/10 border-b border-stone-100 dark:border-white/5 last:border-b-0 flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-location-dot text-surya-gold/80 text-[10px] shrink-0"></i>
                <span class="truncate" x-text="item.formatted_address || item.display_name || item.name || [item.city, item.state, item.country].filter(Boolean).join(', ')"></span>
            </button>
        </template>
    </div>
    <p x-show="loading" x-cloak class="text-[10px] text-slate-400 mt-1">Searching cities...</p>
</div>
