@props([
    'id' => 'calc-dob',
    'name' => 'dob',
    'label' => 'Date of Birth',
    'placeholder' => 'Select date of birth',
    'value' => '',
    'required' => true,
    'maxDate' => 'today',
    'minYear' => 1927,
    'maxYear' => null,
])

@php
    $todayIst = now('Asia/Kolkata');
    $resolvedMaxYear = $maxYear !== null ? (int) $maxYear : (int) $todayIst->year;
    $resolvedMaxDate = $maxDate === 'today' ? $todayIst->format('Y-m-d') : (string) $maxDate;
@endphp

<div class="relative w-full"
     x-data="{
        open: false,
        view: 'days', // 'days' | 'months' | 'years'
        value: @js((string) $value),
        minYear: {{ (int) $minYear }},
        maxYear: {{ $resolvedMaxYear }},
        maxDateStr: @js($resolvedMaxDate),
        viewYear: {{ $resolvedMaxYear }},
        viewMonth: {{ (int) $todayIst->month - 1 }},
        yearRangeStart: 0,
        months: ['January','February','March','April','May','June','July','August','September','October','November','December'],
        monthsShort: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        weekdays: ['Su','Mo','Tu','We','Th','Fr','Sa'],

        init() {
            if (this.value && /^\d{4}-\d{2}-\d{2}$/.test(this.value)) {
                const [y, m] = this.value.split('-').map(Number);
                this.viewYear = y;
                this.viewMonth = m - 1;
            }
            this.yearRangeStart = Math.floor(this.viewYear / 12) * 12;
        },

        displayLabel() {
            if (!this.value || !/^\d{4}-\d{2}-\d{2}$/.test(this.value)) return '';
            const [y, m, d] = this.value.split('-').map(Number);
            return String(d).padStart(2, '0') + ' ' + this.months[m - 1] + ', ' + y;
        },

        pad(n) { return String(n).padStart(2, '0'); },

        iso(y, m, d) { return y + '-' + this.pad(m + 1) + '-' + this.pad(d); },

        isDisabled(y, m, d) {
            const s = this.iso(y, m, d);
            if (y < this.minYear || y > this.maxYear) return true;
            if (this.maxDateStr && s > this.maxDateStr) return true;
            return false;
        },

        isToday(y, m, d) {
            return this.iso(y, m, d) === @js($todayIst->format('Y-m-d'));
        },

        calendarCells() {
            const firstDay = new Date(this.viewYear, this.viewMonth, 1).getDay();
            const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
            const cells = [];
            for (let i = 0; i < firstDay; i++) cells.push({ empty: true, key: 'e-' + i });
            for (let d = 1; d <= daysInMonth; d++) {
                cells.push({
                    empty: false,
                    day: d,
                    key: this.iso(this.viewYear, this.viewMonth, d),
                    selected: this.value === this.iso(this.viewYear, this.viewMonth, d),
                    today: this.isToday(this.viewYear, this.viewMonth, d),
                    disabled: this.isDisabled(this.viewYear, this.viewMonth, d),
                });
            }
            return cells;
        },

        yearGrid() {
            const years = [];
            for (let y = this.yearRangeStart; y < this.yearRangeStart + 12; y++) {
                years.push({
                    year: y,
                    selected: y === this.viewYear,
                    disabled: y < this.minYear || y > this.maxYear,
                });
            }
            return years;
        },

        canPrev() {
            if (this.view === 'days') return !(this.viewYear === this.minYear && this.viewMonth === 0);
            if (this.view === 'months') return this.viewYear > this.minYear;
            return this.yearRangeStart - 12 >= this.minYear - 11;
        },

        canNext() {
            if (this.view === 'days') return !(this.viewYear === this.maxYear && this.viewMonth === 11);
            if (this.view === 'months') return this.viewYear < this.maxYear;
            return this.yearRangeStart + 12 <= this.maxYear;
        },

        prev() {
            if (this.view === 'days') {
                if (this.viewMonth === 0) {
                    if (this.viewYear > this.minYear) { this.viewYear--; this.viewMonth = 11; }
                } else {
                    this.viewMonth--;
                }
            } else if (this.view === 'months') {
                if (this.viewYear > this.minYear) this.viewYear--;
            } else if (this.view === 'years') {
                if (this.yearRangeStart - 12 >= this.minYear - 11) this.yearRangeStart -= 12;
            }
        },

        next() {
            if (this.view === 'days') {
                if (this.viewMonth === 11) {
                    if (this.viewYear < this.maxYear) { this.viewYear++; this.viewMonth = 0; }
                } else {
                    this.viewMonth++;
                }
            } else if (this.view === 'months') {
                if (this.viewYear < this.maxYear) this.viewYear++;
            } else if (this.view === 'years') {
                if (this.yearRangeStart + 12 <= this.maxYear) this.yearRangeStart += 12;
            }
        },

        pickDay(cell) {
            if (cell.empty || cell.disabled) return;
            this.value = cell.key;
            this.open = false;
            this.view = 'days';
        },

        pickMonth(mIdx) {
            this.viewMonth = mIdx;
            this.view = 'days';
        },

        pickYear(y) {
            if (y < this.minYear || y > this.maxYear) return;
            this.viewYear = y;
            this.view = 'months';
        },

        toggleOpen() {
            this.open = !this.open;
            if (this.open) {
                this.view = 'days';
                this.yearRangeStart = Math.floor(this.viewYear / 12) * 12;
            }
        }
     }"
     @click.outside="open = false; view = 'days'"
     @keydown.escape.window="open = false; view = 'days'">
    @if($label)
        <label for="{{ $id }}" class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
            {{ $label }}@if($required) <span class="text-rose-500">*</span>@endif
        </label>
    @endif

    <input type="hidden" name="{{ $name }}" :value="value" @if($required) data-sp-required="1" data-sp-label="{{ $label }}" @endif>

    <button type="button"
            id="{{ $id }}"
            @click="toggleOpen()"
            :aria-expanded="open"
            aria-haspopup="dialog"
            class="w-full h-11 cursor-pointer rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] pl-4 pr-10 type-body-14 text-left flex items-center transition focus:outline-none focus:ring-2 focus:ring-surya-gold/40"
            :class="[
                open ? 'border-surya-gold ring-2 ring-surya-gold/30' : 'hover:border-surya-gold/70',
                value ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-amber-100/50'
            ]">
        <span class="truncate" x-text="value ? displayLabel() : @js($placeholder)"></span>
        <i class="fa-regular fa-calendar text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-sm"></i>
    </button>

    <!-- Clean Minimal Calendar Popover (Zero Native OS Select Popups) -->
    <div x-show="open"
         x-cloak
         x-transition.opacity.duration.120ms
         role="dialog"
         aria-label="Choose date"
         class="absolute left-0 z-50 mt-2 w-[296px] max-w-[92vw] rounded-2xl border border-stone-200 dark:border-surya-gold/35 bg-white dark:bg-[#1E0D15] p-4 shadow-2xl select-none">

        <!-- Header: <  Month Year  > -->
        <div class="flex items-center justify-between mb-3.5">
            <button type="button" @click="prev()" :disabled="!canPrev()" aria-label="Previous"
                    :class="canPrev() ? 'text-slate-500 dark:text-amber-100/70 hover:bg-stone-100 dark:hover:bg-white/10 hover:text-slate-900 dark:hover:text-white cursor-pointer' : 'text-slate-300 dark:text-white/20 cursor-not-allowed'"
                    class="w-8 h-8 rounded-lg flex items-center justify-center transition">
                <i class="fa-solid fa-chevron-left text-[11px]"></i>
            </button>

            <div class="flex items-center gap-1">
                <button type="button" @click="view = view === 'months' ? 'days' : 'months'"
                        class="px-2 py-1 rounded-lg text-[14px] font-semibold text-slate-900 dark:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition cursor-pointer"
                        x-text="view === 'years' ? (yearRangeStart + ' – ' + Math.min(yearRangeStart + 11, maxYear)) : months[viewMonth]"></button>
                <button type="button" x-show="view !== 'years'"
                        @click="yearRangeStart = Math.floor(viewYear / 12) * 12; view = 'years'"
                        class="px-2 py-1 rounded-lg text-[14px] font-semibold text-slate-900 dark:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition cursor-pointer"
                        x-text="viewYear"></button>
            </div>

            <button type="button" @click="next()" :disabled="!canNext()" aria-label="Next"
                    :class="canNext() ? 'text-slate-500 dark:text-amber-100/70 hover:bg-stone-100 dark:hover:bg-white/10 hover:text-slate-900 dark:hover:text-white cursor-pointer' : 'text-slate-300 dark:text-white/20 cursor-not-allowed'"
                    class="w-8 h-8 rounded-lg flex items-center justify-center transition">
                <i class="fa-solid fa-chevron-right text-[11px]"></i>
            </button>
        </div>

        <!-- Days View -->
        <div x-show="view === 'days'">
            <div class="grid grid-cols-7 mb-1.5">
                <template x-for="wd in weekdays" :key="wd">
                    <div class="text-center text-[12px] font-medium text-slate-400 dark:text-amber-200/50 py-1" x-text="wd"></div>
                </template>
            </div>
            <div class="grid grid-cols-7 gap-y-1">
                <template x-for="cell in calendarCells()" :key="cell.key">
                    <div class="flex items-center justify-center">
                        <template x-if="cell.empty">
                            <span class="w-9 h-9"></span>
                        </template>
                        <template x-if="!cell.empty">
                            <button type="button"
                                    @click="pickDay(cell)"
                                    :disabled="cell.disabled"
                                    class="w-9 h-9 rounded-xl text-[13.5px] font-medium flex items-center justify-center transition"
                                    :class="cell.selected
                                        ? 'bg-surya-red text-white font-semibold shadow-sm cursor-pointer'
                                        : (cell.disabled
                                            ? 'text-slate-300 dark:text-white/20 cursor-not-allowed'
                                            : (cell.today
                                                ? 'ring-1 ring-surya-gold text-surya-red dark:text-surya-gold font-semibold hover:bg-amber-50 dark:hover:bg-white/10 cursor-pointer'
                                                : 'text-slate-800 dark:text-amber-50 hover:bg-stone-100 dark:hover:bg-white/10 cursor-pointer'))"
                                    x-text="cell.day"></button>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <!-- Months Grid View (3x4, no native select!) -->
        <div x-show="view === 'months'" class="grid grid-cols-3 gap-2 py-1">
            <template x-for="(mName, mIdx) in monthsShort" :key="mName">
                <button type="button"
                        @click="pickMonth(mIdx)"
                        class="h-10 rounded-xl text-[13px] font-medium transition cursor-pointer"
                        :class="mIdx === viewMonth
                            ? 'bg-surya-red text-white font-semibold shadow-sm'
                            : 'text-slate-700 dark:text-amber-100 hover:bg-stone-100 dark:hover:bg-white/10'"
                        x-text="mName"></button>
            </template>
        </div>

        <!-- Years Grid View (4x3 with pagination, no native select!) -->
        <div x-show="view === 'years'" class="grid grid-cols-3 gap-2 py-1">
            <template x-for="yr in yearGrid()" :key="yr.year">
                <button type="button"
                        @click="pickYear(yr.year)"
                        :disabled="yr.disabled"
                        class="h-10 rounded-xl text-[13px] font-medium transition"
                        :class="yr.selected
                            ? 'bg-surya-red text-white font-semibold shadow-sm cursor-pointer'
                            : (yr.disabled
                                ? 'text-slate-300 dark:text-white/20 cursor-not-allowed'
                                : 'text-slate-700 dark:text-amber-100 hover:bg-stone-100 dark:hover:bg-white/10 cursor-pointer')"
                        x-text="yr.year"></button>
            </template>
        </div>
    </div>
</div>
