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
    $resolvedMaxYear = $maxYear !== null ? (int) $maxYear : (int) now('Asia/Kolkata')->year;
@endphp

@once
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-calendar { background: #ffffff !important; opacity: 1 !important; z-index: 9999 !important; border-radius: 16px; border: 1px solid rgba(201,154,91,0.35); box-shadow: 0 18px 40px -12px rgba(28,19,4,0.22); overflow: hidden; }
    .flatpickr-calendar.open { opacity: 1 !important; visibility: visible !important; }
    .flatpickr-calendar .flatpickr-innerContainer,
    .flatpickr-calendar .flatpickr-rContainer,
    .flatpickr-calendar .flatpickr-days,
    .flatpickr-calendar .dayContainer,
    .flatpickr-calendar .flatpickr-weekdays { background: #ffffff !important; opacity: 1 !important; }
    .flatpickr-calendar .flatpickr-months { background: #8B0D31 !important; }
    .flatpickr-calendar .flatpickr-months .flatpickr-month,
    .flatpickr-calendar .flatpickr-months .flatpickr-prev-month,
    .flatpickr-calendar .flatpickr-months .flatpickr-next-month { color: #ffffff !important; fill: #ffffff !important; }
    .flatpickr-current-month { display: inline-flex; align-items: center; justify-content: center; gap: 4px; padding-top: 4px; }
    .flatpickr-current-month .flatpickr-monthDropdown-months { font-weight: 600; color: #ffffff !important; background: #8B0D31 !important; }
    .flatpickr-current-month .flatpickr-monthDropdown-months option { background: #ffffff; color: #1f2937; }
    .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #8B0D31 !important; border-color: #8B0D31 !important; color: #ffffff !important; }
    .flatpickr-day.today { border-color: #C99A5B; }
    .sp-fp-year-select {
        appearance: none;
        -webkit-appearance: none;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 8px;
        padding: 1px 8px;
        font-size: 13px;
        font-weight: 600;
        color: #ffffff;
        cursor: pointer;
        margin-left: 4px;
        outline: none;
    }
    .sp-fp-year-select option { background: #ffffff; color: #1f2937; }
    .dark .flatpickr-calendar,
    .dark .flatpickr-calendar .flatpickr-innerContainer,
    .dark .flatpickr-calendar .flatpickr-rContainer,
    .dark .flatpickr-calendar .flatpickr-days,
    .dark .flatpickr-calendar .dayContainer,
    .dark .flatpickr-calendar .flatpickr-weekdays { background: #1e0c15 !important; color: #fef3c7; border-color: rgba(201,154,91,0.45); }
    .dark .flatpickr-calendar .flatpickr-weekday { color: #fde68a !important; }
    .dark .flatpickr-day { color: #fef3c7; }
    .dark .flatpickr-day:hover { background: rgba(201,154,91,0.2); }
</style>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@endonce

<div>
    @if($label)
        <label for="{{ $id }}" class="block type-caption-12-600 text-slate-700 dark:text-amber-100 mb-1.5">
            {{ $label }}@if($required) <span class="text-rose-500">*</span>@endif
        </label>
    @endif
    <div class="relative">
        <input type="text"
               id="{{ $id }}"
               name="{{ $name }}"
               value="{{ $value }}"
               @if($required) required @endif
               readonly
               placeholder="{{ $placeholder }}"
               class="w-full h-11 cursor-pointer rounded-xl border border-stone-300 dark:border-surya-gold/30 bg-white dark:bg-[#120A0E] text-slate-900 dark:text-white pl-4 pr-10 type-body-14 focus:outline-none focus:ring-2 focus:ring-surya-gold/40">
        <i class="fa-regular fa-calendar text-surya-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2"></i>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById(@js($id));
    if (!el || typeof flatpickr === 'undefined' || el._flatpickr) return;

    const minYear = {{ (int) $minYear }};
    const maxYear = {{ $resolvedMaxYear }};

    const attachYearDropdown = (instance) => {
        const container = instance.calendarContainer.querySelector('.flatpickr-current-month');
        if (!container || container.querySelector('.sp-fp-year-select')) return;
        const numInputWrap = container.querySelector('.numInputWrapper');
        if (numInputWrap) numInputWrap.style.display = 'none';

        const sel = document.createElement('select');
        sel.className = 'sp-fp-year-select';
        sel.setAttribute('aria-label', 'Select Year');
        for (let y = maxYear; y >= minYear; y--) {
            const opt = document.createElement('option');
            opt.value = String(y);
            opt.textContent = String(y);
            if (y === instance.currentYear) opt.selected = true;
            sel.appendChild(opt);
        }
        sel.addEventListener('change', () => {
            instance.changeYear(parseInt(sel.value, 10));
        });
        container.appendChild(sel);
        instance._spYearSelect = sel;
    };

    const syncYearDropdown = (instance) => {
        if (instance._spYearSelect) {
            instance._spYearSelect.value = String(instance.currentYear);
        }
    };

    flatpickr(el, {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd F, Y',
        maxDate: @js($maxDate),
        minDate: `${minYear}-01-01`,
        disableMobile: true,
        allowInput: false,
        onReady: (_, __, inst) => attachYearDropdown(inst),
        onOpen: (_, __, inst) => { attachYearDropdown(inst); syncYearDropdown(inst); },
        onYearChange: (_, __, inst) => syncYearDropdown(inst),
        onMonthChange: (_, __, inst) => syncYearDropdown(inst),
    });
});
</script>
