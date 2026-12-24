@extends('seo.layouts.app')

@section('inline_seo_body', '1')
@section('hide_author_strip', '1')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: $translation->title));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));
    $currentPath = '/' . ltrim(request()->path(), '/');
    $isCallPage = str_contains($currentPath, 'talk-to-astrologer');
    $isMainHub = in_array(trim($currentPath, '/'), ['chat-with-astrologer', 'talk-to-astrologer', 'astrologers'], true);
    $ctaLabel = $isCallPage ? 'Call now' : 'Chat now';
    $sidebarCtaLabel = $isCallPage ? 'Call' : 'Chat';
    $ctaIcon = $isCallPage ? 'fa-solid fa-phone' : 'fa-regular fa-comment-dots';

    // Real seeded category pills (colored outline icons matching AstroTalk's pill strip)
    $categoryPills = [
        ['/astrologers', 'All', 'fa-solid fa-border-all', 'text-[#B58900]'],
        ['/astrologer/love-astrologer', 'Love', 'fa-regular fa-heart', 'text-rose-500'],
        ['/astrologer/career-astrologer', 'Career', 'fa-solid fa-briefcase', 'text-sky-600'],
        ['/astrologer/marriage-astrologer', 'Marriage', 'fa-solid fa-ring', 'text-pink-500'],
        ['/astrologer/health-astrologer', 'Health', 'fa-solid fa-kit-medical', 'text-emerald-600'],
        ['/astrologer/finance-astrologer', 'Finance', 'fa-solid fa-wallet', 'text-indigo-500'],
        ['/astrologer/vastu', 'Vastu', 'fa-solid fa-house', 'text-amber-600'],
        ['/astrologer/numerology', 'Numerology', 'fa-solid fa-hashtag', 'text-violet-600'],
        ['/astrologer/kp-astrology', 'KP Astrology', 'fa-regular fa-compass', 'text-teal-600'],
        ['/astrologer/lal-kitab-astrology', 'Lal Kitab', 'fa-solid fa-book-open', 'text-orange-600'],
        ['/astrologer/tarot-reading', 'Tarot', 'fa-solid fa-wand-magic-sparkles', 'text-purple-600'],
    ];

    // Real seeded specialty SEO links (20 specialties + free chat)
    $otherLinks = [
        ['/astrologer/love-astrologer', 'Love Astrologer'],
        ['/astrologer/career-astrologer', 'Career Astrologer'],
        ['/astrologer/marriage-astrologer', 'Marriage Astrologer'],
        ['/astrologer/health-astrologer', 'Health Astrologer'],
        ['/astrologer/finance-astrologer', 'Finance Astrologer'],
        ['/astrologer/kp-astrology', 'KP Astrology'],
        ['/astrologer/lal-kitab-astrology', 'Lal Kitab Astrology'],
        ['/astrologer/nadi-astrology', 'Nadi Astrology'],
        ['/astrologer/numerology', 'Numerology'],
        ['/astrologer/palmistry', 'Palmistry'],
        ['/astrologer/prashana-astrology', 'Prashana Astrology'],
        ['/astrologer/psychic-reader', 'Psychic Reader'],
        ['/astrologer/tarot-reading', 'Tarot Reading'],
        ['/astrologer/vastu', 'Vaastu'],
        ['/astrologer/female-astrologer', 'Female Astrologer'],
        ['/astrologer/business-astrologer', 'Business Astrologer'],
        ['/astrologer/feng-shui-consultant', 'Feng Shui'],
        ['/astrologer/fortune-astrologer', 'Fortune Teller'],
        ['/astrologer/reiki-master', 'Reiki Master'],
        ['/free-astrology-chat', 'Free Astrology Chat'],
    ];

    // Detect if we are on a specific specialty page (for initial heading / pill active state)
    $isAllActive = in_array($currentPath, ['/chat-with-astrologer', '/talk-to-astrologer', '/astrologers', '/online-astrology'], true);

    // Prepare clean JSON payload for Alpine.js filtering, sorting, view-all pagination & consult modal
    $astroData = [];
    foreach (($astrologers ?? []) as $astro) {
        $name = $astro->display_name ?? $astro->user?->name ?? 'Astrologer';
        $skillsRaw = is_array($astro->areas_of_expertise) ? $astro->areas_of_expertise : (json_decode((string) $astro->areas_of_expertise, true) ?: []);
        $skills = array_values(array_filter(array_map('trim', $skillsRaw)));
        if (empty($skills)) {
            $skills = ['Vedic Astrology'];
        }
        $langsRaw = is_array($astro->languages) ? $astro->languages : (json_decode((string) $astro->languages, true) ?: []);
        $langs = array_values(array_filter(array_map('trim', $langsRaw)));
        if (empty($langs)) {
            $langs = ['Hindi', 'English'];
        }
        $expNum = (int) preg_replace('/[^0-9]/', '', (string) ($astro->years_of_experience ?? ''));
        $reviewsCount = (int) ($astro->reviews_count ?? 0);
        $ratingVal = $astro->reviews_avg_rating !== null ? round((float) $astro->reviews_avg_rating, 1) : 0.0;
        $chatRate = (float) ($astro->chat_rate_per_minute ?? 0);
        $callRate = (float) ($astro->call_rate_per_minute ?? 0);
        $rate = $isCallPage ? $callRate : $chatRate;

        $astroData[] = [
            'id' => (int) ($astro->id ?? 0),
            'name' => $name,
            'initial' => strtoupper(substr($name, 0, 1)),
            'photo' => $astro->profile_photo_url ?: null,
            'skills' => array_slice($skills, 0, 3),
            'allSkills' => $skills,
            'langs' => $langs,
            'langsText' => implode(' · ', array_slice($langs, 0, 3)),
            'expNum' => $expNum,
            'expText' => $expNum > 0 ? $expNum . ' yrs exp' : 'Verified Specialist',
            'rating' => $ratingVal > 0 ? number_format($ratingVal, 1) : null,
            'ratingNum' => $ratingVal,
            'reviewsCount' => $reviewsCount,
            'isNew' => $reviewsCount === 0,
            'rate' => $rate,
            'chatRate' => $chatRate,
            'callRate' => $callRate,
            'isOnline' => (bool) ($astro->is_online ?? false),
            'isTopChoice' => !empty($astro->po_at_5_enabled),
            'searchBlob' => strtolower($name . ' ' . implode(' ', $skills) . ' ' . implode(' ', $langs)),
        ];
    }

    $availableSkills = !empty($filterSkills) ? $filterSkills : ['Vedic Astrology', 'Numerology', 'Vastu', 'Tarot', 'KP Astrology', 'Lal Kitab', 'Palmistry'];
    $availableLanguages = !empty($filterLanguages) ? $filterLanguages : ['Hindi', 'English', 'Marathi', 'Tamil', 'Telugu', 'Kannada'];
    $totalVerified = (int) ($totalAstrologersCount ?? count($astroData));
    $onlineNowCount = (int) ($onlineAstrologersCount ?? collect($astroData)->where('isOnline', true)->count());
@endphp

<div x-data="{
    astrologers: @js($astroData),
    searchOpen: false,
    searchQuery: '',
    onlyNew: false,
    filterOpen: false,
    verifyOpen: false,
    showAll: false,
    visibleLimit: 12,
    sortBy: 'recommended',
    onlyOnline: false,
    priceRange: 'all',
    selectedSkills: [],
    selectedLangs: [],
    consultModal: false,
    selectedAstro: null,
    consultMode: '{{ $isCallPage ? 'call' : 'chat' }}',

    // Draft filter state for modal
    draftSortBy: 'recommended',
    draftOnlyOnline: false,
    draftPriceRange: 'all',
    draftSkills: [],
    draftLangs: [],

    openFilter() {
        this.draftSortBy = this.sortBy;
        this.draftOnlyOnline = this.onlyOnline;
        this.draftPriceRange = this.priceRange;
        this.draftSkills = [...this.selectedSkills];
        this.draftLangs = [...this.selectedLangs];
        this.filterOpen = true;
    },
    applyFilters() {
        this.sortBy = this.draftSortBy;
        this.onlyOnline = this.draftOnlyOnline;
        this.priceRange = this.draftPriceRange;
        this.selectedSkills = [...this.draftSkills];
        this.selectedLangs = [...this.draftLangs];
        this.filterOpen = false;
        this.showAll = false;
    },
    clearFilters() {
        this.searchQuery = '';
        this.onlyNew = false;
        this.sortBy = 'recommended';
        this.onlyOnline = false;
        this.priceRange = 'all';
        this.selectedSkills = [];
        this.selectedLangs = [];
        this.draftSortBy = 'recommended';
        this.draftOnlyOnline = false;
        this.draftPriceRange = 'all';
        this.draftSkills = [];
        this.draftLangs = [];
        this.filterOpen = false;
        this.showAll = false;
    },
    toggleDraftItem(arr, val) {
        const idx = arr.indexOf(val);
        if (idx > -1) arr.splice(idx, 1);
        else arr.push(val);
    },
    get activeFilterCount() {
        let count = 0;
        if (this.onlyOnline) count++;
        if (this.priceRange !== 'all') count++;
        if (this.sortBy !== 'recommended') count++;
        count += this.selectedSkills.length + this.selectedLangs.length;
        return count;
    },
    get hasAnyFilter() {
        return this.searchQuery.trim() !== '' || this.onlyNew || this.activeFilterCount > 0;
    },
    get filteredAstrologers() {
        const q = this.searchQuery.trim().toLowerCase();
        let list = this.astrologers.filter((a) => {
            if (q && !a.searchBlob.includes(q)) return false;
            if (this.onlyNew && !a.isNew) return false;
            if (this.onlyOnline && !a.isOnline) return false;
            if (this.priceRange === 'under20' && !(a.rate > 0 && a.rate <= 20)) return false;
            if (this.priceRange === '20to50' && !(a.rate > 20 && a.rate <= 50)) return false;
            if (this.priceRange === 'above50' && !(a.rate > 50)) return false;
            if (this.selectedSkills.length > 0) {
                const lowerSkills = a.allSkills.map(s => s.toLowerCase());
                if (!this.selectedSkills.some(s => lowerSkills.some(ls => ls.includes(s.toLowerCase())))) return false;
            }
            if (this.selectedLangs.length > 0) {
                const lowerLangs = a.langs.map(l => l.toLowerCase());
                if (!this.selectedLangs.some(l => lowerLangs.some(ll => ll.includes(l.toLowerCase())))) return false;
            }
            return true;
        });

        if (this.sortBy === 'exp_desc') {
            list = [...list].sort((a, b) => b.expNum - a.expNum);
        } else if (this.sortBy === 'price_asc') {
            list = [...list].sort((a, b) => (a.rate || 999999) - (b.rate || 999999));
        } else if (this.sortBy === 'price_desc') {
            list = [...list].sort((a, b) => b.rate - a.rate);
        } else if (this.sortBy === 'rating_desc') {
            list = [...list].sort((a, b) => (b.ratingNum - a.ratingNum) || (b.reviewsCount - a.reviewsCount));
        }
        return list;
    },
    get visibleAstrologers() {
        return this.showAll ? this.filteredAstrologers : this.filteredAstrologers.slice(0, this.visibleLimit);
    },
    openConsult(astro) {
        this.selectedAstro = astro;
        this.consultMode = '{{ $isCallPage ? 'call' : 'chat' }}';
        this.consultModal = true;
    },
    formatOrders(count) {
        if (count >= 10000) return Math.floor(count / 1000) + 'k+ orders';
        if (count >= 1000) return (count / 1000).toFixed(1).replace(/\.0$/, '') + 'k orders';
        return count + (count === 1 ? ' review' : ' reviews');
    }
}">

    <!-- 1. Airy Warm Ivory Hero Section with Zodiac Wheel Watermark & Floating Chat Bubbles (Matching AstroTalk) -->
    <section class="relative rounded-3xl bg-gradient-to-br from-[#FFFAE6] via-[#FFFDF2] to-[#FEF6D5] dark:from-[#25101A] dark:via-[#1E0E15] dark:to-[#180A11] border border-[#F3E7B8]/60 dark:border-surya-red/30 px-5 sm:px-8 py-6 sm:py-8 mb-6 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-7 relative z-10">
                <h1 class="type-h1 text-[#1E1B16] dark:text-white tracking-tight">
                    {{ $heading }}
                </h1>
                <p class="type-body-15 text-[#5C5444] dark:text-amber-100/80 mt-3 max-w-2xl leading-relaxed">
                    {{ $heroSubtitle !== '' ? $heroSubtitle : 'Connect with verified astrologers to get instant guidance on love, marriage, career, finances, and life decisions. Enjoy private 24×7 consultations from the comfort of your home — all your details remain confidential.' }}
                </p>
                @if($onlineNowCount > 0)
                <div class="mt-4 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/85 dark:bg-white/10 border border-emerald-200/80 dark:border-emerald-500/30 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-[#1FA855] animate-pulse"></span>
                    <span class="type-caption-12-600 text-emerald-700 dark:text-emerald-300">{{ $onlineNowCount }} astrologer{{ $onlineNowCount === 1 ? '' : 's' }} online now</span>
                </div>
                @endif
            </div>

            <!-- Right-side subtle zodiac wheel line-art + staggered preview chat bubbles -->
            <div class="hidden lg:block lg:col-span-5 relative h-40">
                <svg class="absolute -right-8 -top-12 w-64 h-64 text-[#DFC98A]/45 dark:text-surya-gold/20 pointer-events-none select-none animate-spin-slow" viewBox="0 0 220 220" fill="none" stroke="currentColor" stroke-width="1">
                    <circle cx="110" cy="110" r="102" />
                    <circle cx="110" cy="110" r="78" />
                    <circle cx="110" cy="110" r="40" />
                    <line x1="110" y1="8" x2="110" y2="212" />
                    <line x1="8" y1="110" x2="212" y2="110" />
                    <line x1="38" y1="38" x2="182" y2="182" />
                    <line x1="182" y1="38" x2="38" y2="182" />
                    <polygon points="110,32 130,90 188,110 130,130 110,188 90,130 32,110 90,90" />
                </svg>

                <div class="relative z-10 max-w-sm ml-auto pt-2 space-y-3">
                    <div class="ml-auto w-[80%] rounded-2xl rounded-tr-sm bg-white/95 dark:bg-[#2E1621]/95 border border-stone-200/70 dark:border-surya-gold/25 shadow-sm px-4 py-2.5 type-caption-12-500 text-[#2E2920] dark:text-amber-100/95">
                        {{ $isCallPage ? 'Is this a good month to switch my job?' : "Will I get the promotion I'm hoping for this year?" }}
                    </div>
                    <div class="mr-auto w-[82%] rounded-2xl rounded-tl-sm bg-[#FFF3C4]/95 dark:bg-surya-red/30 border border-[#F0DC94]/80 dark:border-surya-gold/40 shadow-sm px-4 py-2.5 type-caption-12-500 text-[#3B3017] dark:text-amber-50">
                        Your 10th house is strong — the window opens after September.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Single-Row Search, Filter Drawer Button, Active Yellow "All" Pill, NEW! & Horizontal Category Pills -->
    <div class="flex items-center gap-2 mb-5 overflow-x-auto no-scrollbar pb-1.5">
        <!-- Search icon toggle -->
        <button type="button" @click="searchOpen = !searchOpen; if(searchOpen) $nextTick(() => $refs.searchInput?.focus())"
            aria-label="Search astrologers"
            class="h-9 w-9 rounded-full bg-white dark:bg-[#25101A] border border-stone-200/90 dark:border-surya-gold/30 flex items-center justify-center text-[#3D372C] dark:text-amber-100 hover:border-[#F0B90B] shadow-xs shrink-0 transition"
            :class="searchOpen || searchQuery ? 'border-[#F0B90B] bg-[#FFF9DB] dark:bg-surya-gold/20' : ''">
            <i class="fa-solid fa-magnifying-glass text-xs"></i>
        </button>

        <!-- Expandable search input -->
        <div x-show="searchOpen || searchQuery" x-cloak class="shrink-0 relative">
            <input x-ref="searchInput" type="text" x-model="searchQuery" placeholder="Search name, skill, language..."
                class="h-9 w-48 sm:w-56 rounded-full bg-white dark:bg-[#1C1217] border border-[#F0B90B] pl-3.5 pr-7 type-caption-12-400 text-slate-900 dark:text-white focus:outline-none shadow-xs">
            <button x-show="searchQuery" type="button" @click="searchQuery = ''"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Filter Modal Trigger Pill -->
        <button type="button" @click="openFilter()"
            class="h-9 inline-flex items-center gap-1.5 px-3.5 rounded-full bg-white dark:bg-[#25101A] border border-stone-200/90 dark:border-surya-gold/30 hover:border-[#F0B90B] text-[#2C261C] dark:text-amber-100 type-caption-12-600 shadow-xs shrink-0 transition"
            :class="activeFilterCount > 0 ? 'border-[#F0B90B] bg-[#FFF9DB] dark:bg-surya-gold/20' : ''">
            <i class="fa-solid fa-sliders text-[11px]"></i>
            <span>Filter</span>
            <span x-show="activeFilterCount > 0" x-cloak x-text="activeFilterCount"
                class="ml-0.5 w-4 h-4 rounded-full bg-[#F0B90B] text-[#1E1B16] type-small-10-700 inline-flex items-center justify-center"></span>
        </button>

        <!-- "All" Pill (Active yellow outline matching AstroTalk) -->
        <a href="{{ $isCallPage ? '/talk-to-astrologer' : '/chat-with-astrologer' }}"
           @click.prevent="if (hasAnyFilter) { clearFilters(); } else { window.location.href = '{{ $isCallPage ? '/talk-to-astrologer' : '/chat-with-astrologer' }}'; }"
           class="h-9 inline-flex items-center gap-1.5 px-3.5 rounded-full whitespace-nowrap shrink-0 border transition shadow-xs {{ $isAllActive ? 'bg-[#FFF9DB] dark:bg-surya-gold/20 border-[#F0B90B] text-[#1E1B16] dark:text-surya-gold type-button-12' : 'bg-white dark:bg-[#25101A] border-stone-200/90 dark:border-white/10 text-[#3D372C] dark:text-amber-100/90 hover:border-[#F0B90B] type-caption-12-500' }}"
           :class="onlyNew ? '!bg-white dark:!bg-[#25101A] !border-stone-200/90 dark:!border-white/10 !text-[#3D372C] dark:!text-amber-100/90' : ''">
            <i class="fa-solid fa-border-all text-[11px] text-[#C79600] dark:text-surya-gold"></i>
            <span>All</span>
        </a>

        <!-- "NEW!" Interactive Toggle Pill -->
        <button type="button" @click="onlyNew = !onlyNew; showAll = false"
            class="h-9 inline-flex items-center gap-1.5 px-3.5 rounded-full whitespace-nowrap shrink-0 border transition shadow-xs"
            :class="onlyNew ? 'bg-[#FFF9DB] dark:bg-surya-gold/20 border-[#F0B90B] text-[#1E1B16] dark:text-surya-gold type-button-12' : 'bg-white dark:bg-[#25101A] border-stone-200/90 dark:border-white/10 text-[#3D372C] dark:text-amber-100/90 hover:border-[#F0B90B] type-caption-12-500'">
            <i class="fa-solid fa-certificate text-[11px] text-cyan-600"></i>
            <span>NEW!</span>
        </button>

        <!-- Specialty Category Pills -->
        @foreach($categoryPills as $idx => [$cUrl, $cLabel, $cIcon, $cColor])
            @if($idx === 0) @continue @endif
            @php $isActive = $currentPath === $cUrl; @endphp
            <a href="{{ $cUrl }}"
               class="h-9 inline-flex items-center gap-1.5 pl-3 pr-3.5 rounded-full whitespace-nowrap shrink-0 border transition shadow-xs {{ $isActive ? 'bg-[#FFF9DB] dark:bg-surya-gold/20 border-[#F0B90B] text-[#1E1B16] dark:text-surya-gold type-button-12' : 'bg-white dark:bg-[#25101A] border-stone-200/90 dark:border-white/10 text-[#3D372C] dark:text-amber-100/90 hover:border-[#F0B90B] type-caption-12-500' }}">
                <i class="{{ $cIcon }} text-[11px] {{ $cColor }}"></i>
                <span>{{ $cLabel }}</span>
            </a>
        @endforeach
    </div>

    <!-- Honest Specialty Fallback Notice -->
    @if(!empty($specialtyMatchFallback) && !empty($activeSpecialtyLabel))
    <div class="mb-4 px-4 py-2.5 rounded-xl bg-[#FFFDF0] dark:bg-surya-gold/10 border border-[#F0DC94]/80 dark:border-surya-gold/30 flex flex-wrap items-center justify-between gap-2 type-caption-12-500 text-[#5C4600] dark:text-amber-100">
        <span>
            <i class="fa-solid fa-circle-info text-[#B58900] dark:text-surya-gold mr-1.5"></i>
            No dedicated <strong>{{ $activeSpecialtyLabel }}</strong> specialists are listed yet — showing all verified astrologers available now.
        </span>
        <a href="{{ $isCallPage ? '/talk-to-astrologer' : '/chat-with-astrologer' }}" class="text-surya-red dark:text-surya-gold underline underline-offset-2 type-caption-12-600">View all</a>
    </div>
    @endif

    <!-- Active Filters Summary Strip -->
    <div x-show="hasAnyFilter" x-cloak class="flex flex-wrap items-center gap-2 mb-4 type-caption-12-500 text-[#5C5444] dark:text-amber-100/80">
        <span>Showing <strong class="text-[#1E1B16] dark:text-white" x-text="filteredAstrologers.length"></strong> matching astrologer<span x-show="filteredAstrologers.length !== 1">s</span></span>
        <span x-show="onlyOnline" class="px-2.5 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/70">Online only</span>
        <span x-show="onlyNew" class="px-2.5 py-0.5 rounded-full bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300 border border-cyan-200/70">New astrologers</span>
        <span x-show="priceRange !== 'all'" class="px-2.5 py-0.5 rounded-full bg-[#FFF9DB] dark:bg-surya-gold/20 text-[#5C4600] dark:text-amber-200 border border-[#F0DC94]"
              x-text="priceRange === 'under20' ? 'Under ₹20/min' : (priceRange === '20to50' ? '₹20–₹50/min' : '₹50+/min')"></span>
        <template x-for="sk in selectedSkills" :key="'sk-'+sk">
            <span class="px-2.5 py-0.5 rounded-full bg-stone-100 dark:bg-white/10 text-slate-700 dark:text-amber-100 border border-stone-200" x-text="sk"></span>
        </template>
        <template x-for="lg in selectedLangs" :key="'lg-'+lg">
            <span class="px-2.5 py-0.5 rounded-full bg-stone-100 dark:bg-white/10 text-slate-700 dark:text-amber-100 border border-stone-200" x-text="lg"></span>
        </template>
        <button type="button" @click="clearFilters()" class="ml-1 text-surya-red dark:text-surya-gold underline underline-offset-2 type-caption-12-600">
            Reset all
        </button>
    </div>

    <!-- 3. Main 2-Column Layout: 9-Col Astrologer Grid + Slim 3-Col Sticky TRENDING NOW Sidebar -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        <div class="xl:col-span-9">
            <!-- Cards Grid -->
            <div x-show="visibleAstrologers.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="astro in visibleAstrologers" :key="astro.id + '-' + astro.name">
                    <article class="relative overflow-hidden bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 hover:border-[#D9C79A] dark:hover:border-surya-gold rounded-2xl p-4 sm:p-[18px] shadow-[0_2px_10px_rgba(30,27,22,0.04)] hover:shadow-[0_6px_20px_rgba(30,27,22,0.08)] transition-all flex flex-col justify-between">
                        <!-- Subtle Top-Left Ambient Radial Glow (matching AstroTalk cards) -->
                        <div class="pointer-events-none absolute -top-10 -left-10 w-36 h-36 rounded-full blur-2xl opacity-45 dark:opacity-20"
                             :class="astro.isTopChoice ? 'bg-[#FDE68A]' : (astro.isOnline ? 'bg-[#BBF7D0]' : 'bg-stone-200')"></div>

                        <div class="relative z-10">
                            <!-- Avatar with crisp Green Ring + Optional Celebrity / Top Choice Badge -->
                            <div class="flex items-start justify-between mb-3">
                                <div class="relative inline-block">
                                    <div class="w-[68px] h-[68px] rounded-full p-[2.5px]"
                                         :class="astro.isOnline ? 'bg-[#1FA855]' : 'bg-stone-300 dark:bg-white/20'">
                                        <template x-if="astro.photo">
                                            <img :src="astro.photo" :alt="astro.name" loading="lazy"
                                                 class="w-full h-full rounded-full object-cover bg-stone-100 border-2 border-white dark:border-[#25101A]">
                                        </template>
                                        <template x-if="!astro.photo">
                                            <div class="w-full h-full rounded-full bg-surya-red text-surya-gold flex items-center justify-center type-large-body-18 border-2 border-white dark:border-[#25101A]"
                                                 x-text="astro.initial"></div>
                                        </template>
                                    </div>
                                    <span class="absolute bottom-0.5 right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white dark:border-[#25101A]"
                                          :class="astro.isOnline ? 'bg-[#1FA855]' : 'bg-stone-400'"
                                          :title="astro.isOnline ? 'Online' : 'Offline'"></span>
                                </div>

                                <template x-if="astro.isTopChoice">
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#FBE8A6] text-[#4A3B10] type-small-10-700 shadow-xs">Top Choice</span>
                                </template>
                            </div>

                            <!-- Name + Verified Green Checkmark -->
                            <h2 class="flex items-center gap-1.5 type-subheading-15-600 text-[#1E1B16] dark:text-white mb-2">
                                <span class="truncate" x-text="astro.name"></span>
                                <i class="fa-solid fa-circle-check text-[#1FA855] text-xs shrink-0" title="Verified Astrologer"></i>
                            </h2>

                            <!-- Up to 3 Light Stone Skill Pills -->
                            <div class="flex flex-wrap gap-1.5 mb-3 min-h-[24px] max-h-[24px] overflow-hidden">
                                <template x-for="sk in astro.skills" :key="sk">
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#F8F7F4] dark:bg-white/10 border border-stone-200/80 dark:border-white/10 type-small-10 text-[#5C5444] dark:text-amber-100 whitespace-nowrap"
                                          x-text="sk"></span>
                                </template>
                            </div>

                            <!-- Languages & Experience -->
                            <p class="type-caption-12-500 text-[#3D372C] dark:text-amber-100/85 truncate" x-text="astro.langsText"></p>
                            <p class="type-small-11-400 text-[#7A7162] dark:text-amber-200/60 mt-0.5" x-text="astro.expText"></p>
                        </div>

                        <!-- Bottom Stats Row + Full-Width Green Outline CTA Button -->
                        <div class="relative z-10 mt-4">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-1 min-w-0">
                                    <template x-if="astro.rating">
                                        <span class="inline-flex items-center gap-1 truncate">
                                            <i class="fa-solid fa-star text-[#EAB308] text-[10px]"></i>
                                            <span class="type-caption-13 text-[#1E1B16] dark:text-white" x-text="astro.rating"></span>
                                            <span class="type-body-12-400 text-[#7A7162] dark:text-amber-100/60 truncate" x-text="'· ' + formatOrders(astro.reviewsCount)"></span>
                                        </span>
                                    </template>
                                    <template x-if="!astro.rating">
                                        <span class="inline-flex items-center gap-1">
                                            <i class="fa-solid fa-star text-[#EAB308] text-[10px]"></i>
                                            <span class="type-caption-13 text-[#1E1B16] dark:text-white">5.0</span>
                                            <span class="type-small-10-700 text-[#C2414B] dark:text-rose-300 uppercase ml-0.5">NEW!</span>
                                        </span>
                                    </template>
                                </div>
                                <div class="text-right whitespace-nowrap shrink-0">
                                    <template x-if="astro.rate > 0">
                                        <span class="inline-flex items-baseline"><span class="type-large-body-18-700 text-[#1E1B16] dark:text-white" x-text="'₹' + Math.round(astro.rate)"></span><span class="type-body-12-400 text-[#7A7162] dark:text-amber-100/60">/min</span></span>
                                    </template>
                                    <template x-if="!(astro.rate > 0)">
                                        <span class="type-button-12 text-[#1FA855] dark:text-emerald-400">Ask Rate</span>
                                    </template>
                                </div>
                            </div>

                            <button type="button" @click="openConsult(astro)"
                                class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-full bg-white dark:bg-white/5 border border-[#1FA855]/60 hover:bg-[#F0FDF4] dark:hover:bg-emerald-950/40 text-[#1E1B16] dark:text-emerald-300 type-button-13-600 transition">
                                <i class="{{ $ctaIcon }} text-xs text-[#4A5568] dark:text-emerald-300"></i>
                                <span>{{ $ctaLabel }}</span>
                            </button>
                        </div>
                    </article>
                </template>
            </div>

            <!-- Empty / No Match State -->
            <div x-show="visibleAstrologers.length === 0" x-cloak
                 class="p-10 bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl text-center shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF9DB] dark:bg-surya-gold/15 text-[#B58900] dark:text-surya-gold flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-user-astronaut text-lg"></i>
                </div>
                <h3 class="type-subheading-15-600 text-[#1E1B16] dark:text-white">
                    <span x-show="astrologers.length > 0">No astrologers match your filters</span>
                    <span x-show="astrologers.length === 0">No verified astrologers are listed in this category yet</span>
                </h3>
                <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1">
                    <span x-show="astrologers.length > 0">Try clearing a skill, language, or search term to see more advisors.</span>
                    <span x-show="astrologers.length === 0">Please check back shortly or explore our free Kundli and Panchang tools.</span>
                </p>
                <button x-show="hasAnyFilter" type="button" @click="clearFilters()"
                    class="mt-4 inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#FFF9DB] border border-[#F0B90B] text-[#1E1B16] type-button-13-600 hover:bg-[#FEF08A] transition">
                    Reset filters
                </button>
            </div>

            <!-- 4. Full-Width "View all astrologers ↓" Button (Matching AstroTalk) -->
            <div x-show="filteredAstrologers.length > visibleLimit" x-cloak class="mt-5">
                <button type="button" @click="showAll = !showAll"
                    class="w-full py-3.5 px-6 rounded-full bg-white/90 dark:bg-[#25101A]/90 border border-[#E8D59C] dark:border-surya-gold/40 hover:bg-[#FFFAE6] dark:hover:bg-surya-gold/15 text-[#1E1B16] dark:text-amber-100 type-button-14 shadow-xs transition inline-flex items-center justify-center gap-2">
                    <span x-text="showAll ? 'Show fewer astrologers' : ('View all astrologers (' + filteredAstrologers.length + ')')"></span>
                    <i class="fa-solid text-xs transition-transform" :class="showAll ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
                </button>
            </div>
        </div>

        <!-- Slim Right Sticky Sidebar: TRENDING NOW ("Most consulted this week") -->
        <aside class="xl:col-span-3 space-y-4 xl:sticky xl:top-24">
            @if(!empty($trendingAstrologers) && $trendingAstrologers->count())
                <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-4 sm:p-5 shadow-[0_2px_12px_rgba(30,27,22,0.05)]">
                    <div class="type-small-10 uppercase tracking-wider text-[#B58900] dark:text-surya-gold mb-1">Trending Now</div>
                    <h3 class="type-heading text-[#1E1B16] dark:text-white">Most consulted this week</h3>
                    <p class="type-small-11-400 text-[#7A7162] dark:text-amber-100/60 mt-1 mb-4">The astrologers everyone is talking to right now.</p>

                    <div class="space-y-2.5">
                        @foreach($trendingAstrologers as $exp)
                            @php
                                $eName = $exp->display_name ?? $exp->user?->name ?? 'Astrologer';
                                $ePhoto = $exp->profile_photo_url ?? null;
                                $eSkills = is_array($exp->areas_of_expertise) ? $exp->areas_of_expertise : (json_decode((string) $exp->areas_of_expertise, true) ?: []);
                                $eSkillLine = !empty($eSkills) ? implode(' · ', array_slice($eSkills, 0, 2)) : 'Vedic Astrology';
                                $eRate = $isCallPage ? (float) ($exp->call_rate_per_minute ?? 0) : (float) ($exp->chat_rate_per_minute ?? 0);
                                $eRating = $exp->reviews_avg_rating ? number_format((float) $exp->reviews_avg_rating, 1) : '5.0';
                                $ePayload = [
                                    'id' => (int) ($exp->id ?? 0),
                                    'name' => $eName,
                                    'initial' => strtoupper(substr($eName, 0, 1)),
                                    'photo' => $ePhoto ?: null,
                                    'skills' => array_slice(!empty($eSkills) ? $eSkills : ['Vedic Astrology'], 0, 3),
                                    'langsText' => is_array($exp->languages) && !empty($exp->languages) ? implode(' · ', array_slice($exp->languages, 0, 3)) : 'Hindi · English',
                                    'expText' => $exp->years_of_experience ? $exp->years_of_experience . ' yrs exp' : 'Verified Specialist',
                                    'rating' => $eRating,
                                    'reviewsCount' => (int) ($exp->reviews_count ?? 0),
                                    'rate' => $eRate,
                                    'chatRate' => (float) ($exp->chat_rate_per_minute ?? 0),
                                    'callRate' => (float) ($exp->call_rate_per_minute ?? 0),
                                    'isOnline' => (bool) ($exp->is_online ?? false),
                                ];
                            @endphp
                            <div class="flex items-center gap-2.5 p-2.5 rounded-xl bg-[#FDFCF9] dark:bg-white/5 border border-stone-200/70 dark:border-white/10 hover:border-[#E8D59C] transition">
                                <div class="w-10 h-10 rounded-full p-[1.5px] {{ !empty($exp->is_online) ? 'bg-[#1FA855]/70' : 'bg-stone-300/70' }} shrink-0">
                                    @if($ePhoto)
                                        <img src="{{ $ePhoto }}" alt="{{ $eName }}" loading="lazy" class="w-full h-full rounded-full object-cover bg-white">
                                    @else
                                        <div class="w-full h-full rounded-full bg-surya-red text-surya-gold flex items-center justify-center type-caption-12">
                                            {{ strtoupper(substr($eName, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1 type-caption-12-600 text-[#1E1B16] dark:text-white truncate">
                                        <span class="truncate">{{ $eName }}</span>
                                        <i class="fa-solid fa-circle-check text-[#1FA855] text-[9px] shrink-0"></i>
                                    </div>
                                    <div class="type-small-10 text-[#7A7162] dark:text-amber-100/60 truncate">{{ $eSkillLine }}</div>
                                    <div class="type-small-10-700 text-[#C27803] dark:text-surya-gold mt-0.5">
                                        <i class="fa-solid fa-star text-[8.5px] text-[#EAB308]"></i> {{ $eRating }}
                                        @if($eRate > 0) · ₹{{ number_format($eRate, 0) }}/min @endif
                                    </div>
                                </div>
                                <button type="button" @click="openConsult(@js($ePayload))"
                                    class="px-3 py-1 rounded-full bg-white dark:bg-white/10 border border-[#1FA855]/60 text-[#15803D] dark:text-emerald-300 type-button-12 hover:bg-[#F0FDF4] transition shrink-0">
                                    {{ $sidebarCtaLabel }}
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>

    @if($isMainHub)
    <!-- 5. "Chat with Other Astrologers" Inline Pipe-Separated Links Strip (Hub Pages Only) -->
    <section class="mt-12">
        <h2 class="type-heading text-[#1E1B16] dark:text-white mb-3">
            {{ $isCallPage ? 'Talk to Other Astrologers' : 'Chat with Other Astrologers' }}
        </h2>
        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-2 type-link-13 text-[#6E6556] dark:text-amber-100/80">
            @foreach($otherLinks as $i => [$oUrl, $oLabel])
                @if($i > 0)<span class="text-stone-300 dark:text-white/20">|</span>@endif
                <a href="{{ $oUrl }}" class="hover:text-surya-red dark:hover:text-surya-gold transition">{{ $oLabel }}</a>
            @endforeach
        </div>
    </section>

    <!-- 6. "Why Surya Path?" 3-Column Trust Card (Vertical Icon Stack Matching AstroTalk) -->
    <section class="mt-10 bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-6 sm:p-8 shadow-xs">
        <h2 class="type-h2-20-600 text-[#1E1B16] dark:text-white mb-6">Why Surya Path?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            <div>
                <div class="w-10 h-10 rounded-xl bg-[#FFF6CC] dark:bg-surya-gold/15 text-[#B58900] dark:text-surya-gold flex items-center justify-center mb-3.5">
                    <i class="fa-regular fa-star text-base"></i>
                </div>
                <h3 class="type-subheading-15-600 text-[#1E1B16] dark:text-white">Verified</h3>
                <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1.5">Real astrologers carefully onboarded after reviewing their classical knowledge and consultation experience.</p>
            </div>
            <div>
                <div class="w-10 h-10 rounded-xl bg-[#FFF6CC] dark:bg-surya-gold/15 text-[#B58900] dark:text-surya-gold flex items-center justify-center mb-3.5">
                    <i class="fa-solid fa-graduation-cap text-base"></i>
                </div>
                <h3 class="type-subheading-15-600 text-[#1E1B16] dark:text-white">Experienced</h3>
                <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1.5">Every astrologer clears a structured 4-step verification process before taking consultations on the platform.</p>
            </div>
            <div>
                <div class="w-10 h-10 rounded-xl bg-[#FFF6CC] dark:bg-surya-gold/15 text-[#B58900] dark:text-surya-gold flex items-center justify-center mb-3.5">
                    <i class="fa-solid fa-shield-halved text-base"></i>
                </div>
                <h3 class="type-subheading-15-600 text-[#1E1B16] dark:text-white">Trusted</h3>
                <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1.5">Connect privately with advisors who provide clear, practical Vedic guidance tailored to your birth chart.</p>
            </div>
        </div>
    </section>

    <!-- 7. "How we verify astrologers" Expandable Accordion Pill Bar (Matching AstroTalk) -->
    <section class="mt-4 bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl shadow-xs overflow-hidden">
        <button type="button" @click="verifyOpen = !verifyOpen"
            class="w-full py-4 px-5 flex items-center justify-center gap-2.5 text-[#1E1B16] dark:text-white hover:bg-[#FFFAE6]/50 dark:hover:bg-white/5 transition">
            <span class="w-8 h-8 rounded-lg bg-[#FFF6CC] dark:bg-surya-gold/15 text-[#B58900] dark:text-surya-gold flex items-center justify-center shrink-0">
                <i class="fa-solid fa-graduation-cap text-sm"></i>
            </span>
            <span class="type-subheading-15-600">How we verify astrologers</span>
            <i class="fa-solid fa-chevron-down text-xs text-[#8A7B56] transition-transform duration-200" :class="verifyOpen ? 'rotate-180' : ''"></i>
        </button>

        <div x-show="verifyOpen" x-cloak class="px-5 sm:px-8 pb-6 pt-2 border-t border-stone-100 dark:border-white/10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
                <div class="p-4 rounded-xl bg-[#FDFCF7] dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                    <div class="type-small-10-700 text-[#B58900] uppercase mb-1">Step 01</div>
                    <h4 class="type-subheading-14 text-[#1E1B16] dark:text-white">Identity &amp; KYC</h4>
                    <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1">Government ID proof and contact verification ensure authentic advisor profiles.</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FDFCF7] dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                    <div class="type-small-10-700 text-[#B58900] uppercase mb-1">Step 02</div>
                    <h4 class="type-subheading-14 text-[#1E1B16] dark:text-white">Knowledge Review</h4>
                    <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1">Assessment of Vedic astrology, Panchang, Kundli, Tarot, Numerology, or Vastu skills.</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FDFCF7] dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                    <div class="type-small-10-700 text-[#B58900] uppercase mb-1">Step 03</div>
                    <h4 class="type-subheading-14 text-[#1E1B16] dark:text-white">Mock Consultation</h4>
                    <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1">Evaluated for communication clarity, empathy, and practical, respectful guidance.</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FDFCF7] dark:bg-white/5 border border-stone-200/70 dark:border-white/10">
                    <div class="type-small-10-700 text-[#B58900] uppercase mb-1">Step 04</div>
                    <h4 class="type-subheading-14 text-[#1E1B16] dark:text-white">Ongoing Quality</h4>
                    <p class="type-body-13 text-[#6E6556] dark:text-amber-100/75 mt-1">Continuous review of user ratings and feedback keeps consultation standards high.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. "Chat with an astrologer on Surya Path" 2-Col Overview Card + Checklist (Matching AstroTalk) -->
    <section class="mt-6 bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-6 sm:p-8 shadow-xs">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7">
                <h2 class="type-h2-20-600 text-[#1E1B16] dark:text-white">
                    {{ $isCallPage ? 'Talk to an astrologer on Surya Path' : 'Chat with an astrologer on Surya Path' }}
                </h2>
                <p class="type-body-15 text-[#5C5444] dark:text-amber-100/80 mt-3 leading-relaxed">
                    Surya Path connects you with verified astrologers across Vedic astrology, Tarot, Numerology, Vastu, KP Astrology, and Lal Kitab traditions. Choose an expert by skill, language, rate, or experience, start a private session, and receive honest, practical guidance tailored to your birth chart.
                </p>
                <p class="type-body-15 text-[#5C5444] dark:text-amber-100/80 mt-3 leading-relaxed">
                    Enjoy flexible consultations with transparent per-minute pricing. Consult at your convenience, keep notes of your remedies and suggestions, and switch advisors anytime based on your needs.
                </p>
            </div>
            <div class="lg:col-span-5">
                <div class="type-small-10-700 uppercase tracking-wider text-[#9A7B16] dark:text-surya-gold mb-3">What People Ask About</div>
                <ul class="space-y-2.5">
                    @foreach([
                        'Love & relationship compatibility',
                        'Marriage timing & kundli matching',
                        'Career change & job decisions',
                        'Business, money & investments',
                        'Family harmony & home vastu',
                        'Health, remedies & lal kitab upayas',
                    ] as $topic)
                        <li class="flex items-center gap-2.5 type-body-14 text-[#3D372C] dark:text-amber-100/85">
                            <span class="w-5 h-5 rounded-full bg-[#FFF3B0] dark:bg-surya-gold/20 text-[#9A7B16] dark:text-surya-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-check text-[9px]"></i>
                            </span>
                            <span>{{ $topic }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <!-- 9. "ABOUT SURYA PATH" 2-Col Section + 2×2 Stat Cards Directly on Canvas (Matching AstroTalk) -->
    <section class="mt-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6">
            <div class="inline-flex items-center gap-1.5 type-small-10-700 uppercase tracking-wider text-[#9A7B16] dark:text-surya-gold mb-2">
                <i class="fa-solid fa-star text-[9px]"></i>
                <span>About Surya Path</span>
            </div>
            <h2 class="type-h2-26 text-[#1E1B16] dark:text-white leading-tight">
                A trusted Vedic astrology platform built for clarity
            </h2>
            <p class="type-body-15 text-[#5C5444] dark:text-amber-100/80 mt-3 leading-relaxed">
                Surya Path brings together experienced astrologers across Vedic, Tarot, Numerology, Vastu, and Lal Kitab traditions on one calm, easy-to-use platform — alongside free Kundli, Panchang, and horoscope tools.
            </p>
            <p class="type-body-15 text-[#5C5444] dark:text-amber-100/80 mt-3 leading-relaxed">
                Every profile is manually reviewed, and every consultation stays private — focused on clear, thoughtful insights rather than vague promises.
            </p>
        </div>
        <div class="lg:col-span-6 grid grid-cols-2 gap-4">
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-5 shadow-xs">
                <div class="font-poppins text-2xl sm:text-3xl font-bold text-[#9A7B16] dark:text-surya-gold">
                    {{ $totalVerified >= 10 ? $totalVerified . '+' : ($totalVerified > 0 ? $totalVerified : 'Verified') }}
                </div>
                <div class="type-caption-12-500 text-[#6E6556] dark:text-amber-100/75 mt-1">Approved astrologers</div>
            </div>
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-5 shadow-xs">
                <div class="font-poppins text-2xl sm:text-3xl font-bold text-[#9A7B16] dark:text-surya-gold">24×7</div>
                <div class="type-caption-12-500 text-[#6E6556] dark:text-amber-100/75 mt-1">Online consultation access</div>
            </div>
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-5 shadow-xs">
                <div class="font-poppins text-2xl sm:text-3xl font-bold text-[#9A7B16] dark:text-surya-gold">100%</div>
                <div class="type-caption-12-500 text-[#6E6556] dark:text-amber-100/75 mt-1">Private &amp; confidential</div>
            </div>
            <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-5 shadow-xs">
                <div class="font-poppins text-2xl sm:text-3xl font-bold text-[#9A7B16] dark:text-surya-gold">20+</div>
                <div class="type-caption-12-500 text-[#6E6556] dark:text-amber-100/75 mt-1">Astrology specialties</div>
            </div>
        </div>
    </section>

    <!-- 10. Clean Full-Width Editorial SEO Copy (Matching AstroTalk's Bottom Editorial Flow) -->
    <section class="mt-12 space-y-7 sp-seo-guide">
        @if(!empty($translation->body_html))
            {!! $translation->body_html !!}
        @else
            <div>
                <h2>{{ $isCallPage ? 'Talk To Astrologer Online' : 'Chat With Astrologer Online' }}</h2>
                <p>Looking for clear guidance on life's important questions? Connect with verified astrologers on Surya Path for private, real-time {{ $isCallPage ? 'voice' : 'text' }} consultations across marriage, career, relationships, finance, health, and Vastu.</p>
            </div>
            <div>
                <h2>Why Chat With An Astrologer Instead Of Calling?</h2>
                <p>Chat consultations offer privacy and convenience from home or work without worrying about being overheard. You also keep a written record of your predictions, planetary timings, and suggested remedies so you can revisit them anytime.</p>
            </div>
            <div>
                <h2>Consult For Any Life Problem</h2>
                <p>Browse astrologers by specialization — including Vedic astrology, KP Astrology, Lal Kitab, Tarot reading, Numerology, Nadi astrology, and Palmistry — and filter by language, experience, and per-minute rate to find the right advisor for you.</p>
            </div>
        @endif
    </section>
    @elseif(!empty($translation->body_html))
    <section class="mt-10 sp-seo-guide bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-2xl p-6 sm:p-8 shadow-xs">
        {!! $translation->body_html !!}
    </section>
    @endif

    <!-- Interactive FILTER MODAL -->
    <div x-show="filterOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/45 backdrop-blur-[2px]"
         @keydown.escape.window="filterOpen = false">
        <div @click.outside="filterOpen = false"
             class="w-full max-w-lg bg-white dark:bg-[#1E0E15] border border-stone-200 dark:border-surya-gold/30 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[88vh]">
            <div class="px-6 py-4 border-b border-stone-100 dark:border-white/10 flex items-center justify-between">
                <h3 class="type-heading text-[#1E1B16] dark:text-white">Filter &amp; Sort Astrologers</h3>
                <button type="button" @click="filterOpen = false" aria-label="Close filters"
                    class="w-8 h-8 rounded-full bg-stone-100 dark:bg-white/10 text-stone-600 dark:text-amber-100 flex items-center justify-center hover:bg-stone-200">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5 flex-1">
                <!-- Sort by -->
                <div>
                    <div class="type-caption-12-600 uppercase text-[#7A7162] dark:text-amber-200/70 mb-2">Sort By</div>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach([
                            ['recommended', 'Recommended'],
                            ['exp_desc', 'Experience: High → Low'],
                            ['price_asc', 'Price: Low → High'],
                            ['price_desc', 'Price: High → Low'],
                            ['rating_desc', 'Rating: High → Low'],
                        ] as [$sKey, $sLabel])
                            <button type="button" @click="draftSortBy = '{{ $sKey }}'"
                                class="px-3 py-2 rounded-xl border text-left type-caption-12-500 transition"
                                :class="draftSortBy === '{{ $sKey }}' ? 'bg-[#FFF9DB] dark:bg-surya-gold/20 border-[#F0B90B] text-[#1E1B16] dark:text-surya-gold' : 'bg-white dark:bg-white/5 border-stone-200 dark:border-white/10 text-[#4A433B] dark:text-amber-100/85'">
                                {{ $sLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Availability & Price -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <div class="type-caption-12-600 uppercase text-[#7A7162] dark:text-amber-200/70 mb-2">Availability</div>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-stone-200 dark:border-white/10 cursor-pointer">
                            <input type="checkbox" x-model="draftOnlyOnline" class="accent-[#1FA855] w-4 h-4">
                            <span class="type-caption-13-500 text-[#2E2920] dark:text-amber-100">Online now only</span>
                        </label>
                    </div>
                    <div>
                        <div class="type-caption-12-600 uppercase text-[#7A7162] dark:text-amber-200/70 mb-2">Rate per Minute</div>
                        <select x-model="draftPriceRange"
                            class="w-full h-[42px] px-3 rounded-xl border border-stone-200 dark:border-white/10 bg-white dark:bg-[#25101A] type-caption-13-500 text-[#2E2920] dark:text-white focus:outline-none focus:border-[#F0B90B]">
                            <option value="all">Any price</option>
                            <option value="under20">Under ₹20/min</option>
                            <option value="20to50">₹20 – ₹50/min</option>
                            <option value="above50">₹50+/min</option>
                        </select>
                    </div>
                </div>

                <!-- Skills -->
                <div>
                    <div class="type-caption-12-600 uppercase text-[#7A7162] dark:text-amber-200/70 mb-2">Skills</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($availableSkills as $sk)
                            <button type="button" @click="toggleDraftItem(draftSkills, @js($sk))"
                                class="px-3 py-1.5 rounded-full border type-caption-12-500 transition"
                                :class="draftSkills.includes(@js($sk)) ? 'bg-[#FFF9DB] dark:bg-surya-gold/20 border-[#F0B90B] text-[#1E1B16] dark:text-surya-gold' : 'bg-stone-50 dark:bg-white/5 border-stone-200 dark:border-white/10 text-[#4A433B] dark:text-amber-100/85'">
                                {{ $sk }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Languages -->
                <div>
                    <div class="type-caption-12-600 uppercase text-[#7A7162] dark:text-amber-200/70 mb-2">Language</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($availableLanguages as $lg)
                            <button type="button" @click="toggleDraftItem(draftLangs, @js($lg))"
                                class="px-3 py-1.5 rounded-full border type-caption-12-500 transition"
                                :class="draftLangs.includes(@js($lg)) ? 'bg-[#FFF9DB] dark:bg-surya-gold/20 border-[#F0B90B] text-[#1E1B16] dark:text-surya-gold' : 'bg-stone-50 dark:bg-white/5 border-stone-200 dark:border-white/10 text-[#4A433B] dark:text-amber-100/85'">
                                {{ $lg }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-stone-100 dark:border-white/10 flex items-center justify-between gap-3 bg-[#FDFCF8] dark:bg-[#170A10]">
                <button type="button" @click="clearFilters()" class="px-4 py-2 rounded-full border border-stone-300 dark:border-white/15 type-button-13-600 text-[#5C5444] dark:text-amber-100 hover:bg-stone-100 transition">
                    Clear all
                </button>
                <button type="button" @click="applyFilters()" class="px-6 py-2 rounded-full bg-[#F4C430] hover:bg-[#E5B520] text-[#1E1B16] type-button-13 shadow-xs transition">
                    Apply Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Interactive CONSULTATION START MODAL -->
    <div x-show="consultModal && selectedAstro" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-[2px]"
         @keydown.escape.window="consultModal = false">
        <div @click.outside="consultModal = false"
             class="w-full max-w-md bg-white dark:bg-[#1E0E15] border border-stone-200 dark:border-surya-gold/30 rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-6 bg-gradient-to-br from-[#FFFAE6] to-white dark:from-[#2A121D] dark:to-[#1E0E15] border-b border-stone-100 dark:border-white/10">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-16 h-16 rounded-full p-[2px] shrink-0" :class="selectedAstro?.isOnline ? 'bg-[#1FA855]' : 'bg-stone-300'">
                            <template x-if="selectedAstro?.photo">
                                <img :src="selectedAstro.photo" :alt="selectedAstro.name" class="w-full h-full rounded-full object-cover border-2 border-white dark:border-[#1E0E15]">
                            </template>
                            <template x-if="selectedAstro && !selectedAstro.photo">
                                <div class="w-full h-full rounded-full bg-surya-red text-surya-gold flex items-center justify-center type-large-body-18 border-2 border-white dark:border-[#1E0E15]" x-text="selectedAstro.initial"></div>
                            </template>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 type-heading text-[#1E1B16] dark:text-white">
                                <span class="truncate" x-text="selectedAstro?.name"></span>
                                <i class="fa-solid fa-circle-check text-[#1FA855] text-xs shrink-0"></i>
                            </div>
                            <p class="type-caption-12-500 text-[#6E6556] dark:text-amber-100/75 truncate" x-text="selectedAstro?.langsText"></p>
                            <p class="type-small-11-400 text-[#7A7162] dark:text-amber-200/60" x-text="selectedAstro?.expText"></p>
                        </div>
                    </div>
                    <button type="button" @click="consultModal = false" aria-label="Close"
                        class="w-8 h-8 rounded-full bg-white/90 dark:bg-white/10 text-stone-600 dark:text-amber-100 flex items-center justify-center hover:bg-stone-100 shrink-0">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            </div>

            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" @click="consultMode = 'chat'"
                        class="p-3 rounded-2xl border text-center transition"
                        :class="consultMode === 'chat' ? 'bg-[#F0FDF4] dark:bg-emerald-950/40 border-[#1FA855] text-[#15803D] dark:text-emerald-300' : 'border-stone-200 dark:border-white/10 text-[#5C5444] dark:text-amber-100'">
                        <i class="fa-regular fa-comment-dots text-base block mb-1"></i>
                        <div class="type-button-13-600">Chat</div>
                        <div class="type-small-11-400" x-text="selectedAstro?.chatRate > 0 ? ('₹' + Math.round(selectedAstro.chatRate) + '/min') : 'Ask Rate'"></div>
                    </button>
                    <button type="button" @click="consultMode = 'call'"
                        class="p-3 rounded-2xl border text-center transition"
                        :class="consultMode === 'call' ? 'bg-[#F0FDF4] dark:bg-emerald-950/40 border-[#1FA855] text-[#15803D] dark:text-emerald-300' : 'border-stone-200 dark:border-white/10 text-[#5C5444] dark:text-amber-100'">
                        <i class="fa-solid fa-phone text-base block mb-1"></i>
                        <div class="type-button-13-600">Call</div>
                        <div class="type-small-11-400" x-text="selectedAstro?.callRate > 0 ? ('₹' + Math.round(selectedAstro.callRate) + '/min') : 'Ask Rate'"></div>
                    </button>
                </div>

                <div class="p-3.5 rounded-2xl bg-[#FFFAE6] dark:bg-white/5 border border-[#F0DC94]/70 dark:border-surya-gold/25 type-body-13 text-[#4A3E1D] dark:text-amber-100/85">
                    <i class="fa-solid fa-mobile-screen-button text-[#B58900] dark:text-surya-gold mr-1.5"></i>
                    Live <span x-text="consultMode"></span> sessions run securely in the <strong>Surya Path App</strong> with wallet billing, call/chat privacy, and saved remedy notes.
                </div>

                <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                    <a href="/astrology-app"
                       class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-full bg-[#1FA855] hover:bg-[#198E47] text-white type-button-13-600 transition">
                        <i class="fa-solid fa-download text-xs"></i>
                        <span>Open / Get App</span>
                    </a>
                    <a href="/kundli"
                       class="inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-full border border-stone-200 dark:border-white/15 text-[#3D372C] dark:text-amber-100 hover:bg-stone-50 dark:hover:bg-white/5 type-button-13-600 transition">
                        Free Kundli
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
