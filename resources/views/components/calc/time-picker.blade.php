@props([
    'name' => 'time',
    'label' => 'Birth Time',
    'value' => '',
    'optional' => true,
])

<div class="relative" :class="open ? 'z-50' : 'z-10'" x-data="{
    open: false, hour: '12', minute: '00', ampm: 'PM',
    hasValue: {{ $value ? 'true' : 'false' }},
    displayText() { return this.hasValue ? `${this.hour}:${this.minute} ${this.ampm}` : ''; },
    hiddenValue() {
        if (!this.hasValue || (typeof unknownTime !== 'undefined' && unknownTime)) return '';
        let h = parseInt(this.hour, 10);
        if (this.ampm === 'PM' && h < 12) h += 12;
        if (this.ampm === 'AM' && h === 12) h = 0;
        return String(h).padStart(2, '0') + ':' + this.minute;
    },
    init() {
        const initVal = @js((string) $value);
        if (initVal && initVal.includes(':')) {
            const p = initVal.split(':');
            let h = parseInt(p[0], 10);
            this.minute = p[1].padStart(2, '0');
            this.ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;
            this.hour = String(h).padStart(2, '0');
            this.hasValue = true;
        }
    }
}" @click.outside="open = false" @keydown.escape.window="open = false">
    <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
        {{ $label }} @if($optional)<span class="font-normal text-slate-400">(Optional)</span>@else<span class="text-rose-500">*</span>@endif
    </label>
    <input type="hidden" name="{{ $name }}" :value="hiddenValue()">
    <div class="relative">
        <button type="button" :disabled="typeof unknownTime !== 'undefined' && unknownTime" @click="open = !open"
                class="w-full h-11 text-left cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-4 pr-10 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40"
                :class="hasValue && !(typeof unknownTime !== 'undefined' && unknownTime) ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-amber-100/40'">
            <span x-text="(typeof unknownTime !== 'undefined' && unknownTime) ? 'Unknown birth time' : (hasValue ? displayText() : 'Select birth time')"></span>
        </button>
        <i class="fa-regular fa-clock text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2"></i>
    </div>
    <div x-show="open" x-cloak style="background-color: #ffffff; opacity: 1; z-index: 90;" class="dark:!bg-[#1e0c15] absolute left-0 right-0 sm:right-auto sm:w-72 mt-2 rounded-2xl border border-amber-200 dark:border-surya-gold/40 shadow-2xl p-4">
        <div class="flex items-center justify-between pb-2.5 mb-2.5 border-b border-stone-100 dark:border-white/10">
            <span class="text-xs font-semibold uppercase text-slate-500">Select Time</span>
            <span class="text-sm font-bold type-numeric text-surya-red dark:text-surya-gold" x-text="`${hour}:${minute} ${ampm}`"></span>
        </div>
        <div class="grid grid-cols-3 gap-2">
            <div>
                <div class="text-[10px] font-semibold uppercase text-center text-slate-500 mb-1">Hour</div>
                <div class="h-40 overflow-y-auto no-scrollbar space-y-1">
                    @for($h = 1; $h <= 12; $h++)
                        @php $hs = str_pad((string) $h, 2, '0', STR_PAD_LEFT); @endphp
                        <button type="button" @click="hour='{{ $hs }}'; hasValue=true" :class="hour==='{{ $hs }}' ? 'bg-surya-red text-white' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-1.5 rounded-lg text-xs font-semibold type-numeric cursor-pointer">{{ $hs }}</button>
                    @endfor
                </div>
            </div>
            <div>
                <div class="text-[10px] font-semibold uppercase text-center text-slate-500 mb-1">Min</div>
                <div class="h-40 overflow-y-auto no-scrollbar space-y-1">
                    @for($m = 0; $m < 60; $m++)
                        @php $ms = str_pad((string) $m, 2, '0', STR_PAD_LEFT); @endphp
                        <button type="button" @click="minute='{{ $ms }}'; hasValue=true" :class="minute==='{{ $ms }}' ? 'bg-surya-red text-white' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-1.5 rounded-lg text-xs font-semibold type-numeric cursor-pointer">{{ $ms }}</button>
                    @endfor
                </div>
            </div>
            <div class="flex flex-col">
                <div class="text-[10px] font-semibold uppercase text-center text-slate-500 mb-1">Period</div>
                <div class="space-y-1.5">
                    <button type="button" @click="ampm='AM'; hasValue=true" :class="ampm==='AM' ? 'bg-surya-gold text-slate-950 font-bold' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-2 rounded-xl text-xs cursor-pointer">AM</button>
                    <button type="button" @click="ampm='PM'; hasValue=true" :class="ampm==='PM' ? 'bg-surya-gold text-slate-950 font-bold' : 'bg-stone-100 dark:bg-white/5 text-slate-800 dark:text-amber-100'" class="w-full py-2 rounded-xl text-xs cursor-pointer">PM</button>
                </div>
                <button type="button" @click="hasValue=false; open=false" class="mt-auto w-full py-1.5 text-[11px] text-slate-500 hover:text-rose-600 cursor-pointer">Clear</button>
            </div>
        </div>
        <button type="button" @click="hasValue=true; open=false" class="mt-3 w-full py-2 rounded-xl bg-surya-red text-white text-xs font-semibold cursor-pointer">Done</button>
    </div>
</div>
