@props([
    'label' => 'Date of Birth',
    'namePrefix' => '',
    'dayValue' => '',
    'monthValue' => '',
    'yearValue' => '',
    'required' => true,
    'minYear' => 1927,
    'maxYear' => null,
])

@php
    $resolvedMaxYear = $maxYear !== null ? (int) $maxYear : (int) now('Asia/Kolkata')->year;
    $months = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
    ];
    $dayOptions = collect(range(1, 31))->map(fn ($d) => ['value' => (string) $d, 'label' => (string) $d])->all();
    $monthOptions = collect($months)->map(fn ($mName, $mNum) => ['value' => (string) $mNum, 'label' => $mName])->values()->all();
    $yearOptions = collect(range($resolvedMaxYear, (int) $minYear))->map(fn ($y) => ['value' => (string) $y, 'label' => (string) $y])->all();
    $dayName = $namePrefix . 'day';
    $monthName = $namePrefix . 'month';
    $yearName = $namePrefix . 'year';
@endphp

<div x-data="{
        dayName: @js($dayName),
        monthName: @js($monthName),
        yearName: @js($yearName),
        syncDays() {
            const root = this.$el;
            const dInput = root.querySelector(`input[name='${this.dayName}']`);
            const mInput = root.querySelector(`input[name='${this.monthName}']`);
            const yInput = root.querySelector(`input[name='${this.yearName}']`);
            const m = parseInt(mInput?.value || '0', 10);
            const y = parseInt(yInput?.value || '2000', 10) || 2000;
            if (!m) return;
            const maxDay = new Date(y, m, 0).getDate();
            const dComp = dInput?.closest('[x-data]');
            if (dComp && window.Alpine) {
                const data = Alpine.$data(dComp);
                if (data) {
                    data.options = Array.from({ length: maxDay }, (_, i) => ({ value: String(i + 1), label: String(i + 1) }));
                    if (parseInt(data.value || '0', 10) > maxDay) {
                        data.value = String(maxDay);
                    }
                }
            }
        }
     }"
     x-init="$nextTick(() => syncDays())"
     @change="if ($event.target.name === monthName || $event.target.name === yearName) syncDays()">
    @if($label)
        <label class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
            {{ $label }}@if($required) <span class="text-rose-500">*</span>@endif
        </label>
    @endif
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <x-seo-select :name="$dayName" :label="trim($label . ' Day')" placeholder="Select Day" :options="$dayOptions" :value="$dayValue" :required="$required" />
        <x-seo-select :name="$monthName" :label="trim($label . ' Month')" placeholder="Select Month" :options="$monthOptions" :value="$monthValue" :required="$required" />
        <x-seo-select :name="$yearName" :label="trim($label . ' Year')" placeholder="Select Year" :options="$yearOptions" :value="$yearValue" :required="$required" />
    </div>
</div>
