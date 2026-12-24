@props(['sign' => 'aries', 'class' => 'w-7 h-7'])
@php $s = strtolower((string) $sign); @endphp
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($s)
        @case('aries')
            <path d="M12 20V8.5C12 5.5 9.8 3.5 7.5 3.5C5.5 3.5 4 5 4 6.8" />
            <path d="M12 8.5C12 5.5 14.2 3.5 16.5 3.5C18.5 3.5 20 5 20 6.8" />
            @break
        @case('taurus')
            <circle cx="12" cy="14" r="5" />
            <path d="M6 4.5C6.8 7.5 9.2 9 12 9C14.8 9 17.2 7.5 18 4.5" />
            @break
        @case('gemini')
            <path d="M6 4.5C8 6 10 6.5 12 6.5C14 6.5 16 6 18 4.5" />
            <path d="M6 19.5C8 18 10 17.5 12 17.5C14 17.5 16 18 18 19.5" />
            <path d="M9 6.3V17.7M15 6.3V17.7" />
            @break
        @case('cancer')
            <circle cx="7.5" cy="9" r="2.5" />
            <path d="M7.5 6.5C11.5 6.5 15.5 8 18.5 11" />
            <circle cx="16.5" cy="15" r="2.5" />
            <path d="M16.5 17.5C12.5 17.5 8.5 16 5.5 13" />
            @break
        @case('leo')
            <circle cx="7" cy="15.5" r="2.5" />
            <path d="M9.5 15.5C9.5 10.5 10.8 5.5 14 5.5C16.5 5.5 17.5 7.8 17 10.5C16.5 13 15.2 15.5 16.5 17.2C17.4 18.3 19 18 19.5 16.8" />
            @break
        @case('virgo')
            <path d="M5 6.5V16M5 9.5C5 7.5 6.5 6.5 8 6.5C9.5 6.5 10.5 7.5 10.5 9.5V16M10.5 9.5C10.5 7.5 12 6.5 13.5 6.5C15 6.5 16 7.5 16 9.5V16.5C16 18.5 17.5 19.5 19 19" />
            <path d="M16 12C17.8 10.5 19.5 11 19.5 13C19.5 15.2 16.8 17.5 14 19" />
            @break
        @case('libra')
            <path d="M4 18.5H20" />
            <path d="M4 14.5H8.5C8.1 13.8 7.8 13 7.8 12C7.8 9.6 9.7 7.8 12 7.8C14.3 7.8 16.2 9.6 16.2 12C16.2 13 15.9 13.8 15.5 14.5H20" />
            @break
        @case('scorpio')
            <path d="M4.5 6.5V16M4.5 9.5C4.5 7.5 6 6.5 7.5 6.5C9 6.5 10 7.5 10 9.5V16M10 9.5C10 7.5 11.5 6.5 13 6.5C14.5 6.5 15.5 7.5 15.5 9.5V16C15.5 17.5 16.5 18.5 18 18.5H20" />
            <path d="M18 16.5L20 18.5L18 20.5" />
            @break
        @case('sagittarius')
            <path d="M5 19L19 5M12.5 5H19V11.5M7 11L13 17" />
            @break
        @case('capricorn')
            <path d="M4.5 6.5V14.5M4.5 9.5C4.5 7.5 6 6.5 7.8 6.5C9.6 6.5 11 7.8 11 9.8V16.5" />
            <circle cx="15.5" cy="14.5" r="3" />
            <path d="M11 16.5C11 18.5 12.5 19.5 14.5 19.5C17 19.5 18.5 17.8 18.5 14.5" />
            @break
        @case('aquarius')
            <path d="M3.5 9.5L6.5 6.5L9.5 9.5L12.5 6.5L15.5 9.5L18.5 6.5L20.5 8.5" />
            <path d="M3.5 16L6.5 13L9.5 16L12.5 13L15.5 16L18.5 13L20.5 15" />
            @break
        @default
            <path d="M6.5 4.5C9 7.5 9 16.5 6.5 19.5" />
            <path d="M17.5 4.5C15 7.5 15 16.5 17.5 19.5" />
            <path d="M5 12H19" />
    @endswitch
</svg>
