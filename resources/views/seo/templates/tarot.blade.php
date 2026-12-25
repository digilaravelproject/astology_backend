@extends('seo.layouts.app')

@section('inline_seo_body', '1')

@section('content')
@php
    $todayLabel = now('Asia/Kolkata')->format('d F, Y');
    $heading = trim((string) str_replace('{date}', $todayLabel, $translation->h1 ?: 'Tarot Cards Reading'));
    $heroSubtitle = trim((string) str_replace('{date}', $todayLabel, $translation->subtitle ?: strip_tags((string) $translation->intro_html)));

    $majorArcana = [
        ['num' => '0',     'name' => 'The Fool',          'icon' => 'fa-feather',          'yesno' => 'Yes',   'kw' => 'New beginnings, leap of faith, optimism',       'up' => 'Fresh opportunities await. Trust the journey and stay open to spontaneous growth.',          'rev' => 'Pause before leaping. Check practical details to avoid unnecessary risks.'],
        ['num' => 'I',     'name' => 'The Magician',      'icon' => 'fa-wand-magic-sparkles','yesno' => 'Yes', 'kw' => 'Manifestation, skill, willpower',               'up' => 'You already hold every tool needed to turn your ideas into real results.',                   'rev' => 'Scatter or hesitation may slow momentum. Re-focus on one clear intention.'],
        ['num' => 'II',    'name' => 'The High Priestess','icon' => 'fa-moon',             'yesno' => 'Maybe', 'kw' => 'Intuition, inner wisdom, stillness',            'up' => 'Listen quietly to your inner voice—answers are revealed through patience.',                  'rev' => 'Ignoring your instincts or rushing outward noise creates confusion.'],
        ['num' => 'III',   'name' => 'The Empress',       'icon' => 'fa-crown',            'yesno' => 'Yes',   'kw' => 'Abundance, creativity, nurturing',              'up' => 'Comfort, warmth, and flourishing creative or romantic blessings surround you.',              'rev' => 'Remember to nurture yourself too before pouring endlessly into others.'],
        ['num' => 'IV',    'name' => 'The Emperor',       'icon' => 'fa-chess-king',       'yesno' => 'Yes',   'kw' => 'Structure, authority, stability',               'up' => 'Discipline and clear leadership create solid long-term foundations.',                        'rev' => 'Soften rigid expectations to keep harmony in close partnerships.'],
        ['num' => 'V',     'name' => 'The Hierophant',    'icon' => 'fa-landmark',         'yesno' => 'Maybe', 'kw' => 'Tradition, wisdom, guidance',                   'up' => 'Trusted mentors, timeless values, and structured learning serve you well.',                  'rev' => 'Question outdated rules and honor what genuinely feels aligned.'],
        ['num' => 'VI',    'name' => 'The Lovers',        'icon' => 'fa-heart',            'yesno' => 'Yes',   'kw' => 'Harmony, union, conscious choice',              'up' => 'Deep connection, mutual respect, and heartfelt alignment shine brightly.',                   'rev' => 'Clear up mixed signals and choose what matches your core values.'],
        ['num' => 'VII',   'name' => 'The Chariot',       'icon' => 'fa-shield-halved',    'yesno' => 'Yes',   'kw' => 'Determination, victory, focus',                 'up' => 'Stay steady—focused willpower carries you straight toward your goal.',                       'rev' => 'Slow down and align your direction before pushing harder.'],
        ['num' => 'VIII',  'name' => 'Strength',          'icon' => 'fa-fire-flame-curved','yesno' => 'Yes',   'kw' => 'Courage, compassion, patience',                 'up' => 'Gentle resilience overcomes obstacles far more gracefully than force.',                      'rev' => 'Reconnect with calm self-belief and release lingering self-doubt.'],
        ['num' => 'IX',    'name' => 'The Hermit',        'icon' => 'fa-lantern',          'yesno' => 'Maybe', 'kw' => 'Reflection, solitude, truth',                   'up' => 'Stepping back for quiet reflection brings crystal-clear insight.',                           'rev' => 'Don’t isolate too long—reach out to a trusted friend or guide.'],
        ['num' => 'X',     'name' => 'Wheel of Fortune',  'icon' => 'fa-compass',          'yesno' => 'Yes',   'kw' => 'Destiny, turning point, luck',                  'up' => 'A positive shift is turning in your favor—welcome the new cycle.',                           'rev' => 'Temporary delays clear soon; stay adaptable and grounded.'],
        ['num' => 'XI',    'name' => 'Justice',           'icon' => 'fa-scale-balanced',   'yesno' => 'Maybe', 'kw' => 'Fairness, truth, karma',                        'up' => 'Honest actions and balanced decisions bring well-earned rewards.',                           'rev' => 'Take a closer look at all facts before making final commitments.'],
        ['num' => 'XII',   'name' => 'The Hanged Man',    'icon' => 'fa-hourglass-half',   'yesno' => 'Maybe', 'kw' => 'Pause, perspective, surrender',                 'up' => 'A brief pause reveals a wiser perspective you would have missed by rushing.',                'rev' => 'Release resistance so stagnant energy can start moving again.'],
        ['num' => 'XIII',  'name' => 'Death',             'icon' => 'fa-rotate',           'yesno' => 'No',    'kw' => 'Transformation, release, rebirth',              'up' => 'Closing an outdated chapter clears space for powerful renewal.',                             'rev' => 'Holding onto what has ended delays the fresh start waiting for you.'],
        ['num' => 'XIV',   'name' => 'Temperance',        'icon' => 'fa-droplet',          'yesno' => 'Yes',   'kw' => 'Balance, moderation, healing',                  'up' => 'Patience and calm blending of priorities bring lasting harmony.',                            'rev' => 'Notice where extremes are draining your peace and restore balance.'],
        ['num' => 'XV',    'name' => 'The Devil',         'icon' => 'fa-link',             'yesno' => 'No',    'kw' => 'Attachment, awareness, freedom',                'up' => 'Spot habits or expectations that bind you—awareness breaks the cycle.',                      'rev' => 'You are ready to release limiting patterns and reclaim your freedom.'],
        ['num' => 'XVI',   'name' => 'The Tower',         'icon' => 'fa-bolt',             'yesno' => 'No',    'kw' => 'Breakthrough, sudden change, truth',            'up' => 'Unexpected shifts clear fragile foundations to make room for truth.',                        'rev' => 'Embrace needed change calmly instead of resisting it.'],
        ['num' => 'XVII',  'name' => 'The Star',          'icon' => 'fa-star',             'yesno' => 'Yes',   'kw' => 'Hope, renewal, inspiration',                    'up' => 'Healing light returns—stay hopeful and trust your unfolding path.',                          'rev' => 'Reignite faith with small daily moments of gratitude and rest.'],
        ['num' => 'XVIII', 'name' => 'The Moon',          'icon' => 'fa-cloud-moon',       'yesno' => 'No',    'kw' => 'Mystery, intuition, dreams',                    'up' => 'Not every detail is visible yet; rely on calm intuition and patience.',                      'rev' => 'Fog lifts soon, bringing emotional clarity and peace of mind.'],
        ['num' => 'XIX',   'name' => 'The Sun',           'icon' => 'fa-sun',              'yesno' => 'Yes',   'kw' => 'Joy, success, vitality',                        'up' => 'Radiant clarity, confidence, and heartfelt happiness illuminate your path.',                 'rev' => 'Bright days remain close—focus on steady warmth and optimism.'],
        ['num' => 'XX',    'name' => 'Judgement',         'icon' => 'fa-bell',             'yesno' => 'Yes',   'kw' => 'Awakening, clarity, calling',                   'up' => 'A meaningful breakthrough invites you to step confidently into your next chapter.',          'rev' => 'Release harsh self-criticism and forgive past mistakes.'],
        ['num' => 'XXI',   'name' => 'The World',         'icon' => 'fa-globe',            'yesno' => 'Yes',   'kw' => 'Completion, mastery, fulfillment',              'up' => 'A proud milestone arrives—celebrate your growth and readiness for more.',                    'rev' => 'Tie up final loose ends so you can complete this cycle smoothly.'],
    ];

    // Load Tarot cards dynamically from Admin DB (SeoTarotCard)
    $dbTarotCards = \App\Models\SeoTarotCard::where('arcana_type', 'major')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    if ($dbTarotCards->isNotEmpty()) {
        $majorArcana = $dbTarotCards->map(fn ($tc) => [
            'num'   => $tc->numeral,
            'name'  => $tc->name,
            'slug'  => $tc->slug,
            'icon'  => $tc->icon_class ?: 'fa-star',
            'yesno' => $tc->yes_no ?: 'Yes',
            'kw'    => $tc->keywords ?: '',
            'up'    => $tc->upright_meaning ?: '',
            'rev'   => $tc->reversed_meaning ?: '',
            'image' => $tc->image_url,
        ])->values()->all();
    } else {
        // Safe fallback if table not seeded yet
        $majorArcana = [];
    }

    $minorSuits = [
        ['name' => 'Wands (Fire)',     'icon' => 'fa-fire-flame-curved', 'color' => 'text-orange-600 bg-orange-50 dark:bg-orange-950/30 border-orange-200/70', 'desc' => 'Passion, creativity, ambition, career energy, and bold action.'],
        ['name' => 'Cups (Water)',     'icon' => 'fa-droplet',           'color' => 'text-sky-600 bg-sky-50 dark:bg-sky-950/30 border-sky-200/70',             'desc' => 'Love, emotions, intuition, relationships, and heartfelt healing.'],
        ['name' => 'Swords (Air)',     'icon' => 'fa-wind',              'color' => 'text-indigo-600 bg-indigo-50 dark:bg-indigo-950/30 border-indigo-200/70', 'desc' => 'Thoughts, clarity, communication, truth, and sharp decisions.'],
        ['name' => 'Pentacles (Earth)','icon' => 'fa-coins',             'color' => 'text-emerald-600 bg-emerald-50 dark:bg-emerald-950/30 border-emerald-200/70','desc' => 'Wealth, work, health, stability, home, and tangible growth.'],
    ];
@endphp

<!-- Compact Hero Banner -->
<section class="relative mb-6 rounded-2xl bg-gradient-to-br from-amber-50/90 via-white to-rose-50/50 dark:from-[#25101A]/95 dark:via-[#1E0C15]/95 dark:to-[#2B111C]/90 border border-amber-200/70 dark:border-surya-gold/25 px-5 py-4 sm:px-6 sm:py-5 shadow-sm overflow-hidden">
    <div class="relative z-10 max-w-3xl">
        @php
            $tWords = explode(' ', $heading);
            $tFirst = implode(' ', array_slice($tWords, 0, 2));
            $tRest = implode(' ', array_slice($tWords, 2));
        @endphp
        <h1 class="type-h1 text-slate-900 dark:text-white leading-tight">
            {{ $tFirst }} @if($tRest)<span class="surya-headline-gradient">{{ $tRest }}</span>@endif
        </h1>
        <p class="type-body-13 text-slate-600 dark:text-amber-100/80 mt-2 leading-snug">
            {{ $heroSubtitle !== '' && !str_contains($heroSubtitle, 'traditional Vedic astrology guidance')
                ? $heroSubtitle
                : 'Draw your free Tarot card online for instant clarity on love, career, finances, and yes/no questions across the 78-card Major & Minor Arcana.' }}
        </p>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    <!-- Main Column -->
    <div class="lg:col-span-8 space-y-8">

        <!-- Interactive Tarot Draw Engine -->
        <section class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 sm:p-7 shadow-sm"
                 x-data="{
                    deck: {{ \Illuminate\Support\Js::from($majorArcana) }},
                    mode: 'one',
                    drawn: [],
                    setMode(m) { this.mode = m; this.drawn = []; },
                    drawCards() {
                        const count = this.mode === 'three' ? 3 : 1;
                        const shuffled = [...this.deck].sort(() => Math.random() - 0.5);
                        const labels = this.mode === 'three' ? ['Past', 'Present', 'Future'] : (this.mode === 'love' ? ['Love Reading'] : (this.mode === 'yesno' ? ['Yes / No Answer'] : ['Your Card Today']));
                        this.drawn = shuffled.slice(0, count).map((c, idx) => ({
                            ...c,
                            label: labels[idx],
                            reversed: Math.random() < 0.35
                        }));
                    }
                 }">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="type-h2-20-600 text-slate-900 dark:text-white">Pick Your Tarot Card</h2>
                    <p class="type-body-13 text-slate-500 dark:text-amber-100/65">Choose a spread, focus on your question, and pick a card.</p>
                </div>
                <button type="button" @click="drawCards()"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 type-button-12 font-semibold shadow-sm transition cursor-pointer">
                    <i class="fa-solid fa-shuffle text-[11px]"></i> Draw Randomly
                </button>
            </div>

            <!-- Spread Tabs -->
            <div class="flex flex-wrap gap-2 mb-5">
                @foreach([
                    ['one',   'One Card Reading'],
                    ['three', 'Three Card (Past / Present / Future)'],
                    ['love',  'Love Tarot'],
                    ['yesno', 'Yes / No Tarot'],
                ] as [$mKey, $mLabel])
                    <button type="button" @click="setMode('{{ $mKey }}')"
                            :class="mode === '{{ $mKey }}' ? 'bg-surya-red text-white border-surya-red shadow-xs' : 'bg-stone-50 dark:bg-white/5 text-slate-700 dark:text-amber-100 border-stone-200 dark:border-white/10 hover:border-surya-gold'"
                            class="px-3.5 py-1.5 rounded-full border type-button-12 transition cursor-pointer">{{ $mLabel }}</button>
                @endforeach
            </div>

            <!-- Face-Down Card Deck -->
            <div x-show="drawn.length === 0" class="grid grid-cols-4 sm:grid-cols-6 gap-2.5 sm:gap-3">
                @for($c = 0; $c < 12; $c++)
                    <button type="button" @click="drawCards()"
                            aria-label="Pick Tarot Card {{ $c + 1 }}"
                            class="group aspect-[2/3] rounded-xl bg-gradient-to-br from-[#6B0A26] via-[#8B0D31] to-[#3B0616] border-2 border-surya-gold/70 shadow-sm hover:-translate-y-1.5 hover:shadow-lg transition-all flex items-center justify-center cursor-pointer relative overflow-hidden">
                        <span class="absolute inset-1.5 rounded-lg border border-surya-gold/40 pointer-events-none"></span>
                        <i class="fa-solid fa-star-of-life text-surya-gold/80 text-lg group-hover:scale-125 group-hover:rotate-45 transition-transform"></i>
                    </button>
                @endfor
            </div>

            <!-- Revealed Cards -->
            <div x-show="drawn.length > 0" x-cloak class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" :class="drawn.length === 1 ? 'sm:grid-cols-1 max-w-md mx-auto' : ''">
                    <template x-for="card in drawn" :key="card.name + card.label">
                        <div class="rounded-2xl bg-amber-50/70 dark:bg-white/5 border border-surya-gold/50 p-4 flex flex-col items-center text-center shadow-sm">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-surya-red dark:text-surya-gold mb-2" x-text="card.label"></span>
                            <template x-if="card.image">
                                <img :src="card.image" :alt="card.name" class="w-28 aspect-[2/3] object-cover rounded-xl border-2 border-surya-gold shadow mb-3 transition-transform" :class="card.reversed ? 'rotate-180' : ''">
                            </template>
                            <template x-if="!card.image">
                                <div class="w-24 h-36 rounded-xl bg-gradient-to-br from-[#FFF9DC] to-[#FDE68A] dark:from-[#3B0616] dark:to-[#1E0C15] border-2 border-surya-gold flex flex-col items-center justify-center shadow mb-3 transition-transform"
                                     :class="card.reversed ? 'rotate-180' : ''">
                                    <span class="text-[10px] font-bold text-surya-red dark:text-surya-gold" x-text="card.num"></span>
                                    <i class="fa-solid text-2xl text-surya-red dark:text-surya-gold my-2" :class="card.icon"></i>
                                    <span class="text-[10px] font-semibold text-slate-800 dark:text-amber-100 px-1 leading-tight" x-text="card.name"></span>
                                </div>
                            </template>
                            <h3 class="type-subheading-14 text-slate-900 dark:text-white" x-text="card.name"></h3>
                            <div class="flex items-center gap-2 mt-1 mb-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                      :class="card.reversed ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-200' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200'"
                                      x-text="card.reversed ? 'Reversed' : 'Upright'"></span>
                                <span x-show="mode === 'yesno'" class="px-2 py-0.5 rounded-full bg-amber-200/80 text-amber-950 text-[10px] font-bold" x-text="'Answer: ' + card.yesno"></span>
                            </div>
                            <p class="text-[11px] font-medium text-surya-red dark:text-surya-gold mb-1.5" x-text="card.kw"></p>
                            <p class="type-body-13 text-slate-700 dark:text-amber-100/85" x-text="card.reversed ? card.rev : card.up"></p>
                        </div>
                    </template>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    <button type="button" @click="drawn = []"
                            class="px-5 py-2 rounded-full border border-surya-gold/70 text-surya-red dark:text-surya-gold type-button-12 font-semibold hover:bg-amber-50 dark:hover:bg-white/5 transition cursor-pointer">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Draw Again
                    </button>
                    <a href="/chat-with-astrologer"
                       class="px-5 py-2 rounded-full bg-surya-red hover:bg-surya-red-dark text-white type-button-12 font-semibold shadow-sm transition">
                        Consult Tarot Reader &rarr;
                    </a>
                </div>
            </div>
        </section>

        <!-- Minor Arcana 4 Suits Overview -->
        <section>
            <h2 class="type-h2-26 text-slate-900 dark:text-white mb-4">The 4 Minor Arcana Suits (56 Cards)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($minorSuits as $suit)
                    <div class="flex items-start gap-3.5 p-4 rounded-2xl border {{ $suit['color'] }} dark:border-white/10">
                        <div class="w-10 h-10 rounded-full bg-white/80 dark:bg-white/10 flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid {{ $suit['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 class="type-subheading-14 text-slate-900 dark:text-white">{{ $suit['name'] }}</h3>
                            <p class="type-body-13 text-slate-600 dark:text-amber-100/75 mt-0.5">{{ $suit['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 22 Major Arcana Cards Directory -->
        <section>
            <h2 class="type-h2-26 text-slate-900 dark:text-white mb-4">22 Major Arcana Tarot Cards</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                @foreach($majorArcana as $card)
                    <div class="rounded-2xl bg-white dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-gold/25 p-3 text-center shadow-xs hover:border-surya-gold hover:-translate-y-0.5 transition-all">
                        @if(!empty($card['image']))
                            <img src="{{ $card['image'] }}" alt="{{ $card['name'] }}" class="w-full aspect-[2/3] object-cover rounded-xl border border-surya-gold/50 mb-2" loading="lazy">
                        @else
                            <div class="w-full aspect-[2/3] max-w-[110px] mx-auto rounded-xl bg-gradient-to-br from-[#FFF9DC] to-[#FDE68A] dark:from-[#3B0616] dark:to-[#1E0C15] border-2 border-surya-gold/70 flex flex-col items-center justify-center mb-2 relative overflow-hidden">
                                <span class="absolute inset-1 rounded-lg border border-surya-gold/40 pointer-events-none"></span>
                                <span class="text-[10px] font-bold text-surya-red dark:text-surya-gold">{{ $card['num'] }}</span>
                                <i class="fa-solid {{ $card['icon'] }} text-surya-red dark:text-surya-gold text-2xl my-1.5"></i>
                                <span class="text-[9px] font-semibold uppercase tracking-wide text-slate-700 dark:text-amber-200 px-1">{{ $card['name'] }}</span>
                            </div>
                        @endif
                        <div class="type-caption-12-600 text-slate-900 dark:text-white truncate">{{ $card['name'] }}</div>
                        <div class="text-[10px] text-slate-500 dark:text-amber-100/60 mt-0.5 line-clamp-2">{{ $card['kw'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        @if(!empty($translation->body_html))
            <article class="sp-seo-guide bg-white/95 dark:bg-[#25101A]/85 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 sm:p-8 shadow-sm">
                {!! $translation->body_html !!}
            </article>
        @endif

        <x-seo-page-faqs page-key="tarot" title="Tarot Card Reading FAQs" />
    </div>

    <!-- Right Sidebar -->
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
        @if(!empty($sidebarAstrologers) && $sidebarAstrologers->count())
        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-gold/30 rounded-3xl p-5 shadow-sm">
            <h3 class="type-subheading-15-600 text-slate-900 dark:text-white mb-4">Talk to Tarot Readers</h3>
            <div class="space-y-3">
                @foreach($sidebarAstrologers as $exp)
                @php
                    $expName = $exp->display_name ?? $exp->user?->name ?? 'Tarot Reader';
                    $expPhoto = $exp->profile_photo_url ?? null;
                    $expRating = number_format((float) ($exp->average_rating ?? $exp->rating ?? 5), 1);
                    $expRate = $exp->chat_price_per_minute ?? $exp->price_per_minute ?? null;
                    $expSkills = is_array($exp->areas_of_expertise) ? implode(', ', array_slice($exp->areas_of_expertise, 0, 3)) : 'Tarot, Vedic';
                @endphp
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-amber-50/40 dark:bg-white/5 border border-stone-100 dark:border-white/10">
                    @if($expPhoto)
                        <img src="{{ $expPhoto }}" alt="{{ $expName }}" class="w-12 h-12 rounded-full object-cover border-2 border-emerald-500/80 shrink-0" loading="lazy">
                    @else
                        <div class="w-12 h-12 rounded-full bg-surya-red text-surya-gold border-2 border-emerald-500/80 flex items-center justify-center type-button-14 shrink-0">
                            {{ strtoupper(substr($expName, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="type-subheading-14 text-slate-900 dark:text-white truncate">{{ $expName }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-amber-100/60 truncate">{{ $expSkills }}</div>
                        <div class="text-[11px] text-amber-600 dark:text-amber-300 font-semibold flex items-center gap-1.5 mt-0.5">
                            <span><i class="fa-solid fa-star text-[9px]"></i> {{ $expRating }}</span>
                            @if($expRate)<span class="text-slate-400">·</span><span class="type-numeric">₹{{ (int) $expRate }}/min</span>@endif
                        </div>
                    </div>
                    <a href="/chat-with-astrologer" class="px-4 py-1.5 rounded-xl bg-white dark:bg-white/10 border border-emerald-500/70 text-emerald-700 dark:text-emerald-300 type-button-12 font-semibold hover:bg-emerald-50 transition shrink-0">Chat</a>
                </div>
                @endforeach
            </div>
            <a href="/astrologers" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl border border-amber-300/80 dark:border-surya-gold/40 text-slate-800 dark:text-amber-100 type-button-12 font-semibold hover:bg-amber-50 dark:hover:bg-white/5 transition">
                View all astrologers
            </a>
        </div>
        @endif

        <div class="bg-white dark:bg-[#25101A]/90 border border-stone-200/80 dark:border-surya-red/30 rounded-3xl p-6 shadow-sm">
            <h3 class="type-small-11 uppercase text-slate-400 dark:text-amber-200/60 mb-4">Quick Links</h3>
            <ul class="space-y-1 type-link-14">
                @foreach([
                    ['/tarot-2027', 'Tarot 2027 Predictions'],
                    ['/horoscope/daily-horoscope', 'Daily Horoscope'],
                    ['/kundli', 'Free Janam Kundli'],
                    ['/kundli-matching', 'Kundli Matching'],
                    ['/love-calculator', 'Love Calculator'],
                ] as [$qUrl, $qLbl])
                    <li>
                        <a href="{{ $qUrl }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-700 dark:text-amber-100/90 hover:bg-stone-50 dark:hover:bg-white/5 transition">
                            <span>{{ $qLbl }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
</div>
@endsection
