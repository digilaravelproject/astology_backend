@section('title', 'About Us - ' . config('app.name', 'Surya Path'))

@include('layouts.header')

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
    <div class="bg-white dark:bg-[#1C1217]/95 backdrop-blur-md rounded-3xl p-6 sm:p-10 border border-amber-200/80 dark:border-surya-red/30 shadow-xl space-y-6">
        @if(isset($page) && !empty($page->content))
            <h1 class="type-h1 text-surya-red dark:text-surya-gold border-b border-amber-200/40 dark:border-white/10 pb-4">
                {{ $page->title }}
            </h1>
            <div class="dynamic-content">
                {!! $page->content !!}
            </div>
        @else
            <h1 class="type-h1 text-surya-red dark:text-surya-gold border-b border-amber-200/40 dark:border-white/10 pb-4">
                About Surya Path
            </h1>
            
            <p class="type-body text-slate-700 dark:text-amber-100/90 italic">
                Guiding your life path through solar wisdom and verified celestial consultations.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start pt-4">
                <div class="space-y-4 type-body-15 text-slate-700 dark:text-amber-100/80">
                    <h3 class="type-h2-20-600 text-surya-red dark:text-surya-gold">Our Sacred Journey</h3>
                    <p>
                        Established in 2026, <strong>Surya Path</strong> (Path of the Sun) was founded to deliver accurate, authentic, and logical astrological advisory to users globally.
                    </p>
                    <p>
                        We align ancient astronomical sciences with modern algorithmic matchmaking. By analyzing birth coordinates, solar houses, and planetary transits, our panel helps you navigate professional changes, financial transits, and matchmaking concerns.
                    </p>
                </div>
                
                <div class="p-6 rounded-2xl bg-amber-500/5 dark:bg-[#D1A167]/5 border border-surya-gold/30">
                    <h5 class="type-large-body-18-600 text-surya-red dark:text-surya-gold mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-sun"></i> Why Surya Path?
                    </h5>
                    <ul class="space-y-2.5 type-body-14 text-slate-700 dark:text-amber-100/80">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> 100% Secure Consultations</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Verified Expert Panelists</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Real-time Call & Chat 24/7</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Rigorous 5-Stage Vetting Process</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6">
                <h3 class="type-h2-20-600 text-surya-red dark:text-surya-gold mb-4">Our Core Values</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="p-5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-amber-200/40 dark:border-white/10">
                        <h6 class="type-subheading-14 text-surya-red dark:text-surya-gold mb-2 flex items-center gap-1.5"><i class="fa-solid fa-scroll text-xs"></i> Authenticity</h6>
                        <p class="type-body-13 text-slate-600 dark:text-amber-100/70">Every astrologer undergoes strict reviews and interviews before onboarding.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-amber-200/40 dark:border-white/10">
                        <h6 class="type-subheading-14 text-surya-red dark:text-surya-gold mb-2 flex items-center gap-1.5"><i class="fa-solid fa-lock text-xs"></i> Privacy</h6>
                        <p class="type-body-13 text-slate-600 dark:text-amber-100/70">End-to-end encryption secures your personal chat history and contact information.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-amber-200/40 dark:border-white/10">
                        <h6 class="type-subheading-14 text-surya-red dark:text-surya-gold mb-2 flex items-center gap-1.5"><i class="fa-solid fa-hand-holding-heart text-xs"></i> Empathy</h6>
                        <p class="type-body-13 text-slate-600 dark:text-amber-100/70">Our panel is trained to address client struggles with maximum sensitivity and respect.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@include('layouts.footer')
