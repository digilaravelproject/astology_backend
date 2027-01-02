<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <script>
        try {
            document.documentElement.classList.toggle('dark', localStorage.getItem('theme') === 'dark');
        } catch (error) {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Surya Path') . ' - Trusted Guide for Astrology & Life Guidance')</title>
    <meta name="description"
        content="@yield('meta_description', 'Surya Path Kundli - Your Trusted Guide for Astrology & Life Guidance. Accurate Predictions, Panchang & Muhurat, Expert Astrologers, and Numerology Analysis.')">
    @if(\App\Http\Middleware\ApplyNoIndexHeader::isGlobalNoIndex())
        <meta name="robots" content="noindex,nofollow,noarchive">
    @endif
    @stack('seo_head')

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">

    <!-- Master Typography Fonts: Raleway, Poppins & Tiro Devanagari Hindi -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Raleway:wght@400;500;600;700&family=Tiro+Devanagari+Hindi:ital@0;1&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/css/surya-typography.css?v=4">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Flatpickr Custom Beautiful Calendar Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_red.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- Tailwind CSS (via CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Configure Custom Tailwind Theme & Font Families -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'surya-red': '#8B0D31',
                        'surya-red-dark': '#650923',
                        'surya-crimson': '#74102D',
                        'surya-maroon': '#3D0717',
                        'surya-gold': '#D1A167',
                        'surya-gold-light': '#F2DEC2',
                        'surya-gold-hover': '#B9874E',
                        'cosmic-dark': '#120A0E',
                        'cosmic-card': '#1C1217',
                        'cosmic-border': '#2F1E26',
                        amber: {
                            50: '#FCF9F5', 100: '#F7EEE4', 200: '#ECD8C0', 300: '#DFC099',
                            400: '#D1A167', 500: '#D1A167', 600: '#B9874E', 700: '#96683C',
                            800: '#714A2D', 900: '#4D301E', 950: '#2E1B10'
                        },
                        yellow: {
                            50: '#FCF9F5', 100: '#F7EEE4', 200: '#ECD8C0', 300: '#DFC099',
                            400: '#D1A167', 500: '#D1A167', 600: '#B9874E', 700: '#96683C',
                            800: '#714A2D', 900: '#4D301E', 950: '#2E1B10'
                        },
                        red: {
                            50: '#FFF4F7', 100: '#FCE7EE', 200: '#F8CAD8', 300: '#EFA1B8',
                            400: '#C74469', 500: '#8B0D31', 600: '#7A0B2B', 700: '#650923',
                            800: '#4E071B', 900: '#3D0717', 950: '#26030D'
                        },
                        rose: {
                            50: '#FFF4F7', 100: '#FCE7EE', 200: '#F8CAD8', 300: '#EFA1B8',
                            400: '#C74469', 500: '#8B0D31', 600: '#7A0B2B', 700: '#650923',
                            800: '#4E071B', 900: '#3D0717', 950: '#26030D'
                        }
                    },
                    fontFamily: {
                        sans: ['"Raleway"', '"Poppins"', 'sans-serif'],
                        serif: ['"Raleway"', '"Poppins"', 'sans-serif'],
                        poppins: ['"Poppins"', 'sans-serif'],
                        hindi: ['"Tiro Devanagari Hindi"', 'sans-serif'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 5s ease-in-out infinite',
                        'float-reverse': 'floatReverse 6s ease-in-out infinite',
                        'twinkle': 'twinkle 2.5s ease-in-out infinite',
                        'spin-slow': 'spin 25s linear infinite',
                        'spin-reverse': 'spinReverse 35s linear infinite',
                        'shooting-star': 'shootingStar 4s ease-in-out infinite',
                        'orbit-glow': 'orbitGlow 8s ease-in-out infinite',
                        'drift-slow': 'driftSlow 12s ease-in-out infinite',
                        'drift-reverse': 'driftReverse 15s ease-in-out infinite'
                    },
                    keyframes: {
                        marqueeLeft: {
                            '0%': { transform: 'translateX(0%)' },
                            '100%': { transform: 'translateX(-100%)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-14px)' },
                        },
                        floatReverse: {
                            '0%, 100%': { transform: 'translateY(0px) translateX(0px)' },
                            '50%': { transform: 'translateY(14px) translateX(-10px)' },
                        },
                        floatWide: {
                            '0%, 100%': { transform: 'translateY(0px) translateX(0px) scale(1)' },
                            '50%': { transform: 'translateY(-20px) translateX(15px) scale(1.05)' },
                        },
                        driftSlow: {
                            '0%, 100%': { transform: 'translate(0px, 0px)' },
                            '33%': { transform: 'translate(30px, -20px)' },
                            '66%': { transform: 'translate(-20px, 25px)' },
                        },
                        driftReverse: {
                            '0%, 100%': { transform: 'translate(0px, 0px)' },
                            '33%': { transform: 'translate(-35px, 20px)' },
                            '66%': { transform: 'translate(25px, -30px)' },
                        },
                        cosmicOrbit: {
                            '0%': { transform: 'rotate(0deg) translateX(40px) rotate(0deg)' },
                            '100%': { transform: 'rotate(360deg) translateX(40px) rotate(-360deg)' },
                        },
                        twinkle: {
                            '0%, 100%': { opacity: '0.3', transform: 'scale(0.9)' },
                            '50%': { opacity: '1', transform: 'scale(1.2)' },
                        },
                        spinReverse: {
                            '0%': { transform: 'rotate(360deg)' },
                            '100%': { transform: 'rotate(0deg)' },
                        },
                        shootingStar: {
                            '0%': { transform: 'translateX(0) translateY(0) scale(0)', opacity: '0' },
                            '10%': { opacity: '1', transform: 'scale(1)' },
                            '40%': { transform: 'translateX(-350px) translateY(350px) scale(0.5)', opacity: '0' },
                            '100%': { opacity: '0' },
                        },
                        orbitGlow: {
                            '0%, 100%': { filter: 'drop-shadow(0 0 15px rgba(209, 161, 103, 0.4))' },
                            '50%': { filter: 'drop-shadow(0 0 35px rgba(139, 13, 49, 0.7))' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .no-scrollbar {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .sp-nav-panel {
            background-color: #FFFFFF !important;
        }
        html.dark .sp-nav-panel {
            background-color: #1C1217 !important;
        }

        /* Master Typography base smoothing — fonts & scales are controlled by /css/surya-typography.css */
        html, body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        /* Keep descenders (especially the "g" in Astrology) inside their line box. */
        .brand-tagline {
            display: block;
            line-height: 1.45;
            padding-bottom: 0.12em;
        }

        .hero-brand-heading {
            padding-bottom: 0.16em;
        }

        /* Responsive container styling */
        .max-w-7xl,
        .max-w-4xl,
        .max-w-3xl {
            max-width: 100% !important;
        }
        @media (min-width: 1024px) {
            .max-w-7xl, .max-w-4xl, .max-w-3xl {
                padding-left: 4rem !important;
                padding-right: 4rem !important;
            }
        }
        @media (min-width: 640px) and (max-width: 1023px) {
            .max-w-7xl, .max-w-4xl, .max-w-3xl {
                padding-left: 2rem !important;
                padding-right: 2rem !important;
            }
        }
        @media (max-width: 639px) {
            .max-w-7xl, .max-w-4xl, .max-w-3xl {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
        }

        /* Astrotalk Full-Page Pitch Dark & Warm Radial Glow Background */
        .starry-bg {
            background-color: #080406;
            background-image:
                radial-gradient(circle at 10% 10%, rgba(139, 13, 49, 0.24) 0%, transparent 40%),
                radial-gradient(circle at 90% 30%, rgba(209, 161, 103, 0.20) 0%, transparent 45%),
                radial-gradient(circle at 20% 60%, rgba(122, 0, 0, 0.18) 0%, transparent 45%),
                radial-gradient(circle at 80% 85%, rgba(209, 161, 103, 0.16) 0%, transparent 45%),
                radial-gradient(1.5px 1.5px at 30px 50px, rgba(255, 255, 255, 0.7), rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 150px 220px, rgba(209, 161, 103, 0.6), rgba(0, 0, 0, 0)),
                radial-gradient(1.5px 1.5px at 280px 110px, rgba(255, 255, 255, 0.65), rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 390px 290px, rgba(209, 161, 103, 0.5), rgba(0, 0, 0, 0));
            background-repeat: repeat;
            background-size: 100% 100%, 100% 100%, 100% 100%, 100% 100%, 300px 300px, 300px 300px, 300px 300px, 300px 300px;
            background-attachment: fixed;
        }

        html:not(.dark) .starry-bg,
        html:not(.dark) body {
            background-color: #FFFDF7;
            background-image:
                radial-gradient(circle at 15% 15%, rgba(209, 161, 103, 0.18) 0%, transparent 45%),
                radial-gradient(circle at 85% 45%, rgba(139, 13, 49, 0.11) 0%, transparent 45%),
                radial-gradient(circle at 50% 85%, rgba(209, 161, 103, 0.14) 0%, transparent 45%),
                radial-gradient(2px 2px at 50px 70px, rgba(139, 13, 49, 0.2), rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 180px 200px, rgba(209, 161, 103, 0.35), rgba(0, 0, 0, 0));
            background-repeat: repeat;
            background-size: 100% 100%, 100% 100%, 100% 100%, 300px 300px, 300px 300px;
            background-attachment: fixed;
        }

        .crimson-gradient-bg {
            background: linear-gradient(135deg, #8B0D31 0%, #74102D 50%, #3D0717 100%);
        }

        .gold-border-glow {
            border: 2px solid #D1A167;
            box-shadow: 0 0 20px rgba(209, 161, 103, 0.35);
        }

        /* Gold Red Shaded Headline Gradient */
        .surya-headline-gradient {
            background: linear-gradient(135deg, #8B0D31 0%, #D1A167 50%, #650923 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html.dark .surya-headline-gradient {
            background: linear-gradient(135deg, #D1A167 0%, #FFFDF7 50%, #D1A167 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Marquee horizontal animation */
        @keyframes marquee-left {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee-left {
            display: inline-flex;
            animation: marquee-left 25s linear infinite;
            width: max-content;
        }
    </style>
</head>

<body
    class="starry-bg text-slate-800 dark:text-slate-100 transition-colors duration-300 antialiased selection:bg-surya-red selection:text-white"
    x-data="{ 
        mobileMenuOpen: false, 
        darkMode: document.documentElement.classList.contains('dark'),
        isScrolled: false,
        activeBlog: null,
        showBlogModal: false,
        toggleTheme() {
            this.darkMode = !this.darkMode;
            if (this.darkMode) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            try {
                localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
            } catch (error) {}
        }
    }" @scroll.window="isScrolled = (window.pageYOffset > 20)">

    @php
        $spHeaderMenus = [];
        try {
            $spNav = !empty($menus) ? $menus : app(\App\Services\Seo\SeoNavigationService::class)->getMenusForLocale($localeCode ?? (app()->getLocale() ?: 'en'));
            if (!empty($spNav['header'])) {
                $spHeaderMenus = $spNav['header'];
            }
        } catch (\Throwable $e) {
            $spHeaderMenus = [];
        }
        if (empty($spHeaderMenus)) {
            $spHeaderMenus = [
                ['label' => 'Consult', 'url' => '/chat-with-astrologer', 'children' => [
                    ['label' => 'Chat with Astrologer', 'url' => '/chat-with-astrologer'],
                    ['label' => 'Talk to Astrologer', 'url' => '/talk-to-astrologer'],
                    ['label' => 'Free Astrology Chat', 'url' => '/free-astrology-chat'],
                    ['label' => 'All Astrologers', 'url' => '/astrologers'],
                    ['label' => 'Love Astrologer', 'url' => '/astrologer/love-astrologer'],
                    ['label' => 'Marriage Astrologer', 'url' => '/astrologer/marriage-astrologer'],
                    ['label' => 'Career Astrologer', 'url' => '/astrologer/career-astrologer'],
                ]],
                ['label' => 'Horoscope', 'url' => '/horoscope/daily-horoscope', 'children' => [
                    ['label' => 'Daily Horoscope', 'url' => '/horoscope/daily-horoscope'],
                    ['label' => 'Tomorrow Horoscope', 'url' => '/horoscope/tomorrow-horoscope'],
                    ['label' => 'Yesterday Horoscope', 'url' => '/horoscope/yesterday-horoscope'],
                    ['label' => 'Weekly Horoscope', 'url' => '/horoscope/weekly-horoscope'],
                    ['label' => 'Monthly Horoscope', 'url' => '/horoscope/monthly-horoscope'],
                    ['label' => 'Yearly Horoscope', 'url' => '/horoscope/yearly-horoscope'],
                    ['label' => 'Love Horoscope', 'url' => '/horoscope/daily-love-horoscope'],
                    ['label' => 'Career Horoscope', 'url' => '/horoscope/daily-career-horoscope'],
                    ['label' => 'Finance Horoscope', 'url' => '/horoscope/daily-finance-horoscope'],
                    ['label' => 'Health Horoscope', 'url' => '/horoscope/daily-health-horoscope'],
                ]],
                ['label' => '2027', 'url' => '/horoscope/yearly-horoscope-2027', 'children' => [
                    ['label' => 'Horoscope 2027', 'url' => '/horoscope/yearly-horoscope-2027'],
                    ['label' => 'Numerology 2027', 'url' => '/numerology/numerology-2027'],
                    ['label' => 'Love Horoscope 2027', 'url' => '/horoscope/yearly-horoscope-2027/love-horoscope-2027'],
                    ['label' => 'Planetary Transit 2027', 'url' => '/planetary-transit-2027'],
                    ['label' => 'Shubh Muhurat 2027', 'url' => '/shubh-muhurat'],
                    ['label' => 'Festival Calendar 2027', 'url' => '/hindu-festival-calendar-2027'],
                ]],
                ['label' => 'Free Services', 'url' => '/kundli', 'children' => [
                    ['label' => 'Free Janam Kundli', 'url' => '/kundli'],
                    ['label' => 'Kundli Matching', 'url' => '/kundli-matching'],
                    ['label' => 'Kundli Analysis', 'url' => '/kundli/analysis'],
                    ['label' => 'Compatibility Hub', 'url' => '/compatibility'],
                    ['label' => '27 Nakshatras', 'url' => '/nakshatras'],
                    ['label' => '12 Zodiac Signs', 'url' => '/zodiac-signs'],
                ]],
                ['label' => 'Calculators', 'url' => '/numerology', 'children' => [
                    ['label' => 'Name Numerology', 'url' => '/numerology/name-numerology-calculator'],
                    ['label' => 'Chaldean Calculator', 'url' => '/numerology/chaldean-calculator'],
                    ['label' => 'Mobile Number Numerology', 'url' => '/numerology/mobile-number-calculator'],
                    ['label' => 'Vehicle Number Numerology', 'url' => '/numerology/vehicle-number-calculator'],
                    ['label' => 'Life Path Number', 'url' => '/numerology/life-path-number-calculator'],
                    ['label' => 'Mulank Calculator', 'url' => '/numerology/mulank-calculator'],
                    ['label' => 'Lo Shu Grid', 'url' => '/numerology/lo-shu-grid-calculator'],
                    ['label' => 'Rashi Calculator', 'url' => '/rashi-calculator'],
                    ['label' => 'Ascendant Calculator', 'url' => '/ascendant-calculator'],
                    ['label' => 'Nakshatra Calculator', 'url' => '/nakshatra-calculator'],
                    ['label' => 'Mangal Dosh Calculator', 'url' => '/mangal-dosh-calculator'],
                    ['label' => 'Sade Sati Calculator', 'url' => '/sade-sati-calculator'],
                    ['label' => 'Kaal Sarp Dosh', 'url' => '/kaal-sarp-dosh-calculator'],
                    ['label' => 'Love Calculator', 'url' => '/love-calculator'],
                    ['label' => 'FLAMES Calculator', 'url' => '/flames-calculator'],
                    ['label' => 'Age Calculator', 'url' => '/age-calculator'],
                ]],
                ['label' => 'Panchang', 'url' => '/panchang/today-panchang', 'children' => [
                    ['label' => 'Today Panchang', 'url' => '/panchang/today-panchang'],
                    ['label' => 'Rahu Kaal', 'url' => '/panchang/rahu-kaal'],
                    ['label' => 'Choghadiya', 'url' => '/panchang/choghadiya'],
                    ['label' => 'Tithi', 'url' => '/panchang/tithi'],
                    ['label' => 'Vaar', 'url' => '/panchang/vaar'],
                    ['label' => 'Hora', 'url' => '/panchang/hora'],
                    ['label' => 'Karana', 'url' => '/panchang/karana'],
                    ['label' => 'Tomorrow Panchang', 'url' => '/panchang/tomorrow-panchang'],
                    ['label' => 'Shubh Muhurat', 'url' => '/shubh-muhurat'],
                    ['label' => 'Numerology Introduction', 'url' => '/numerology-introduction'],
                ]],
                ['label' => 'Blog', 'url' => '/blog', 'children' => []],
            ];
        }
    @endphp

    <!-- SECTION 1: NAVIGATION HEADER (ASTROTALK-GRADE POLISH + SURYA PATH BRAND) -->
    <header class="{{ request()->is('/') ? 'fixed top-0 left-0 right-0' : 'sticky top-0' }} z-50 transition-all duration-300"
        :class="isScrolled ? 'bg-[#FFFDF7]/95 dark:bg-[#120A0E]/95 backdrop-blur-md border-b border-amber-200/40 dark:border-surya-gold/20 shadow-sm' : 'bg-transparent border-b border-transparent'">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <!-- Brand Logo & Name -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                <img src="/images/logo.jpeg" alt="Surya Path Logo"
                    class="w-10 h-10 object-contain rounded-full border border-surya-gold/50 shadow-sm group-hover:scale-105 transition-transform duration-300 shrink-0">
                <span class="type-h2-20-600 text-surya-red dark:text-surya-gold whitespace-nowrap">Surya Path</span>
            </a>

            <!-- Desktop Dynamic Dropdown Navigation (No Scrollbars, 2-Col Mega Menu for Calculators) -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-3 type-button-13-500 whitespace-nowrap" aria-label="Main navigation">
                @foreach($spHeaderMenus as $navItem)
                    @php
                        $childCount = !empty($navItem['children']) ? count($navItem['children']) : 0;
                        $isMega = $childCount > 10;
                        $isYear = str_contains((string) $navItem['label'], '2027');
                    @endphp
                    @if($childCount > 0)
                        <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <button type="button" @click="open = !open"
                                class="relative inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg type-button-13-500 text-slate-800 dark:text-slate-100 hover:text-surya-red dark:hover:text-surya-gold transition-colors">
                                @if($isYear)
                                    <span class="absolute -top-2 right-0 px-1.5 py-[1px] rounded-full bg-surya-gold text-slate-950 type-small-10-700 shadow-sm">New</span>
                                @endif
                                <span>{{ $navItem['label'] }}</span>
                                <i class="fa-solid fa-chevron-down text-[9px] opacity-60 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="open" x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="absolute {{ $isMega ? '-left-24 w-[460px]' : 'left-0 w-60' }} top-full pt-2 z-50">
                                <ul class="sp-nav-panel border border-amber-200 dark:border-surya-gold/30 rounded-2xl shadow-2xl shadow-slate-900/20 p-2 {{ $isMega ? 'grid grid-cols-2 gap-0.5' : 'space-y-0.5' }} no-scrollbar overflow-y-auto max-h-[75vh]">
                                    @foreach($navItem['children'] as $child)
                                        <li>
                                            <a href="{{ url($child['url']) }}"
                                                class="block px-3.5 py-2 rounded-xl type-link-13 text-slate-700 dark:text-amber-100/90 hover:bg-amber-50 dark:hover:bg-surya-red/25 hover:text-surya-red dark:hover:text-surya-gold transition-colors truncate">
                                                {{ $child['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @else
                        <a href="{{ url($navItem['url']) }}"
                            class="px-2.5 py-2 rounded-lg type-button-13-500 text-slate-800 dark:text-slate-100 hover:text-surya-red dark:hover:text-surya-gold transition-colors">
                            {{ $navItem['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <!-- CTA Right Action Buttons -->
            <div class="hidden sm:flex items-center gap-2.5 shrink-0 whitespace-nowrap">
                <button @click="toggleTheme()"
                    class="w-9 h-9 rounded-full border border-amber-300/60 dark:border-surya-gold/35 bg-white/50 dark:bg-white/5 flex items-center justify-center text-amber-700 dark:text-surya-gold hover:bg-amber-50 dark:hover:bg-surya-gold/10 transition-all shrink-0"
                    title="Toggle Light/Dark Theme">
                    <i class="fa-solid text-sm" :class="darkMode ? 'fa-sun text-surya-gold' : 'fa-moon text-slate-700'"></i>
                </button>
                <!-- Language Switcher Dropdown (Per-Page Translation URLs — never jumps to a different page!) -->
                @php
                    $spLangSwitch = $meta['language_urls'] ?? [
                        'en' => url('/'),
                        'hi' => url('/hi/panchang/aaj-ka-panchang'),
                        'mr' => url('/mr/panchang/aajche-panchang'),
                        'kn' => url('/kn/panchang/indina-panchanga'),
                    ];
                @endphp
                <div class="relative" x-data="{ langOpen: false }" @mouseenter="langOpen = true" @mouseleave="langOpen = false">
                    <button type="button" @click="langOpen = !langOpen"
                        class="w-9 h-9 rounded-full border border-amber-300/60 dark:border-surya-gold/35 bg-white/50 dark:bg-white/5 flex items-center justify-center type-caption-12 text-slate-800 dark:text-surya-gold hover:bg-amber-50 dark:hover:bg-surya-gold/10 transition-all"
                        title="Change Language">अA</button>
                    <div x-show="langOpen" x-cloak class="absolute right-0 top-full pt-2 w-44 z-50">
                        <ul class="sp-nav-panel border border-amber-200 dark:border-surya-gold/30 rounded-2xl shadow-2xl shadow-slate-900/20 p-1.5 type-link-12 no-scrollbar">
                            <li><a href="{{ $spLangSwitch['en'] ?? url('/') }}" class="block px-3.5 py-2 rounded-xl hover:bg-amber-50 dark:hover:bg-surya-red/25 {{ ($localeCode ?? 'en') === 'en' ? 'type-caption-12 text-surya-red dark:text-surya-gold bg-amber-50/70 dark:bg-surya-gold/10' : '' }}">A English</a></li>
                            <li><a href="{{ $spLangSwitch['hi'] ?? url('/hi/panchang/aaj-ka-panchang') }}" class="block px-3.5 py-2 rounded-xl hover:bg-amber-50 dark:hover:bg-surya-red/25 {{ ($localeCode ?? 'en') === 'hi' ? 'type-caption-12 text-surya-red dark:text-surya-gold bg-amber-50/70 dark:bg-surya-gold/10' : '' }}">अ हिन्दी</a></li>
                            <li><a href="{{ $spLangSwitch['mr'] ?? url('/mr/panchang/aajche-panchang') }}" class="block px-3.5 py-2 rounded-xl hover:bg-amber-50 dark:hover:bg-surya-red/25 {{ ($localeCode ?? 'en') === 'mr' ? 'type-caption-12 text-surya-red dark:text-surya-gold bg-amber-50/70 dark:bg-surya-gold/10' : '' }}">म मराठी</a></li>
                            <li><a href="{{ $spLangSwitch['kn'] ?? url('/kn/panchang/indina-panchanga') }}" class="block px-3.5 py-2 rounded-xl hover:bg-amber-50 dark:hover:bg-surya-red/25 {{ ($localeCode ?? 'en') === 'kn' ? 'type-caption-12 text-surya-red dark:text-surya-gold bg-amber-50/70 dark:bg-surya-gold/10' : '' }}">ಕ ಕನ್ನಡ</a></li>
                        </ul>
                    </div>
                </div>
                <a href="{{ url('/chat-with-astrologer') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-13 shadow-md shadow-surya-gold/25 transition-all whitespace-nowrap shrink-0">
                    <span>Consult Now</span>
                    <span class="hidden 2xl:inline text-slate-900/40">|</span>
                    <span class="hidden 2xl:inline type-button-13-500">First Chat Free</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden p-2 rounded-lg text-slate-700 dark:text-slate-200 focus:outline-none shrink-0"
                    aria-label="Open menu">
                    <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark text-xl' : 'fa-bars text-xl'"></i>
                </button>
            </div>

            <!-- Mobile Action Bar -->
            <div class="flex items-center gap-2 sm:hidden shrink-0">
                <button @click="toggleTheme()"
                    class="w-9 h-9 rounded-full border border-amber-300/60 dark:border-surya-gold/40 flex items-center justify-center text-amber-600 dark:text-surya-gold bg-amber-50/50 dark:bg-white/5"
                    title="Toggle Light/Dark Theme">
                    <i class="fa-solid" :class="darkMode ? 'fa-sun text-surya-gold' : 'fa-moon text-slate-700'"></i>
                </button>
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="p-2 rounded-lg text-slate-700 dark:text-slate-200 focus:outline-none"
                    aria-label="Open menu">
                    <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark text-xl' : 'fa-bars text-xl'"></i>
                </button>
            </div>
        </div>

        <!-- Mobile / Tablet Left Slide-Over Drawer (AstroTalk-Style, Zero Scrollbar) -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden fixed inset-0 z-[70]">
            <!-- Dark Blurred Backdrop -->
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition-opacity ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileMenuOpen = false"
                 class="fixed inset-0 bg-[#06040A]/55 backdrop-blur-[2px]"></div>

            <!-- Slide-Over Panel -->
            <aside x-show="mobileMenuOpen"
                   x-transition:enter="transition-transform ease-out duration-250"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition-transform ease-in duration-200"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="-translate-x-full"
                   class="fixed top-0 left-0 bottom-0 w-[305px] max-w-[85vw] bg-[#FFFDF7] dark:bg-[#160B10] shadow-2xl flex flex-col z-[80]">

                <!-- Drawer Top Bar -->
                <div class="flex items-center justify-between px-4 py-4 border-b border-amber-200/50 dark:border-white/10 shrink-0">
                    <a href="{{ url('/') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5">
                        <img src="/images/logo.jpeg" alt="Surya Path Logo" class="w-9 h-9 rounded-full object-contain border border-surya-gold/50">
                        <span class="type-large-body-18-600 text-surya-red dark:text-surya-gold">Surya Path</span>
                    </a>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="Close menu"
                        class="w-9 h-9 rounded-xl bg-white dark:bg-white/10 border border-stone-200 dark:border-white/15 flex items-center justify-center text-slate-700 dark:text-white shadow-sm">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Scrollable Content (Hidden Scrollbar) -->
                <div class="flex-1 overflow-y-auto no-scrollbar px-4 py-4 space-y-4">
                    <!-- Primary CTA Button -->
                    <div class="text-center">
                        <a href="{{ url('/chat-with-astrologer') }}" @click="mobileMenuOpen = false"
                           class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-14 shadow-md transition">
                            <i class="fa-regular fa-user text-xs"></i> Consult Astrologer
                        </a>
                        <p class="type-small-11-400 text-slate-500 dark:text-amber-100/60 mt-1.5">Verified Vedic experts available online</p>
                    </div>

                    <!-- Language Quick Switcher -->
                    <div class="grid grid-cols-4 gap-1.5 type-small-11">
                        <a href="{{ $spLangSwitch['en'] ?? url('/') }}" class="text-center py-1.5 rounded-lg border {{ ($localeCode ?? 'en') === 'en' ? 'bg-amber-50 border-surya-gold text-surya-red dark:bg-surya-gold/15 dark:text-surya-gold' : 'bg-white dark:bg-white/5 border-stone-200/80 dark:border-white/10 text-slate-800 dark:text-amber-100' }}">EN</a>
                        <a href="{{ $spLangSwitch['hi'] ?? url('/hi/panchang/aaj-ka-panchang') }}" class="text-center py-1.5 rounded-lg border {{ ($localeCode ?? 'en') === 'hi' ? 'bg-amber-50 border-surya-gold text-surya-red dark:bg-surya-gold/15 dark:text-surya-gold' : 'bg-white dark:bg-white/5 border-stone-200/80 dark:border-white/10 text-slate-800 dark:text-amber-100' }}">HI</a>
                        <a href="{{ $spLangSwitch['mr'] ?? url('/mr/panchang/aajche-panchang') }}" class="text-center py-1.5 rounded-lg border {{ ($localeCode ?? 'en') === 'mr' ? 'bg-amber-50 border-surya-gold text-surya-red dark:bg-surya-gold/15 dark:text-surya-gold' : 'bg-white dark:bg-white/5 border-stone-200/80 dark:border-white/10 text-slate-800 dark:text-amber-100' }}">MR</a>
                        <a href="{{ $spLangSwitch['kn'] ?? url('/kn/panchang/indina-panchanga') }}" class="text-center py-1.5 rounded-lg border {{ ($localeCode ?? 'en') === 'kn' ? 'bg-amber-50 border-surya-gold text-surya-red dark:bg-surya-gold/15 dark:text-surya-gold' : 'bg-white dark:bg-white/5 border-stone-200/80 dark:border-white/10 text-slate-800 dark:text-amber-100' }}">KN</a>
                    </div>

                    @php
                        $drawerIcons = [
                            'Consult' => 'fa-comments',
                            'Consultations' => 'fa-comments',
                            'Horoscope' => 'fa-sun',
                            '2027' => 'fa-calendar-check',
                            'Year 2027' => 'fa-calendar-check',
                            'Free Services' => 'fa-star',
                            'Calculators' => 'fa-calculator',
                            'Panchang' => 'fa-calendar-days',
                            'Blog' => 'fa-newspaper',
                        ];
                    @endphp

                    <!-- Card-Based Accordion Menu Items -->
                    <div class="space-y-2">
                        @foreach($spHeaderMenus as $navItem)
                            @php
                                $mIcon = $drawerIcons[$navItem['label']] ?? 'fa-compass';
                                $isYear = str_contains((string) $navItem['label'], '2027');
                            @endphp
                            @if(!empty($navItem['children']))
                                <div x-data="{ sub: false }" class="bg-white dark:bg-[#25101A] border border-stone-200/80 dark:border-white/10 rounded-2xl overflow-hidden shadow-xs">
                                    <button type="button" @click="sub = !sub" class="w-full flex items-center gap-3 px-3.5 py-3 text-left">
                                        <span class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-surya-gold/15 text-surya-red dark:text-surya-gold flex items-center justify-center text-xs shrink-0">
                                            <i class="fa-solid {{ $mIcon }}"></i>
                                        </span>
                                        <span class="flex-1 type-button-14 text-slate-800 dark:text-white flex items-center gap-2">
                                            {{ $navItem['label'] }}
                                            @if($isYear)<span class="px-1.5 py-0.5 rounded-full bg-surya-gold text-slate-950 type-small-10-700">New</span>@endif
                                        </span>
                                        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 transition-transform duration-200" :class="sub ? 'rotate-90 text-surya-red' : ''"></i>
                                    </button>
                                    <div x-show="sub" x-cloak class="px-4 pb-3 pt-0.5 space-y-1 border-t border-stone-100 dark:border-white/5">
                                        @foreach($navItem['children'] as $child)
                                            <a href="{{ url($child['url']) }}" @click="mobileMenuOpen = false"
                                               class="block py-2 pl-9 type-link-13 text-slate-600 dark:text-amber-100/80 hover:text-surya-red dark:hover:text-surya-gold transition-colors">
                                                {{ $child['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <a href="{{ url($navItem['url']) }}" @click="mobileMenuOpen = false"
                                   class="flex items-center gap-3 px-3.5 py-3 bg-white dark:bg-[#25101A] border border-stone-200/80 dark:border-white/10 rounded-2xl shadow-xs">
                                    <span class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-surya-gold/15 text-surya-red dark:text-surya-gold flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid {{ $mIcon }}"></i>
                                    </span>
                                    <span class="flex-1 type-button-14 text-slate-800 dark:text-white">{{ $navItem['label'] }}</span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </header>
