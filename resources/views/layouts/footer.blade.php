    <!-- SECTION 8: FOOTER (BALANCED, COMPACT, SEO-RICH) -->
    @php
        $spFooterGroups = [];
        try {
            $spFooterNav = !empty($menus) ? $menus : app(\App\Services\Seo\SeoNavigationService::class)->getMenusForLocale($localeCode ?? (app()->getLocale() ?: 'en'));
            if (!empty($spFooterNav['footer'])) {
                $spFooterGroups = $spFooterNav['footer'];
            }
        } catch (\Throwable $e) {
            $spFooterGroups = [];
        }
        if (empty($spFooterGroups)) {
            $spFooterGroups = [
                ['heading' => 'Free Tools & Kundli', 'items' => [
                    ['label' => 'Free Janam Kundli', 'url' => '/kundli'],
                    ['label' => 'Kundli Matching', 'url' => '/kundli-matching'],
                    ['label' => 'Name Numerology', 'url' => '/numerology/name-numerology-calculator'],
                    ['label' => 'Mobile Numerology', 'url' => '/numerology/mobile-number-calculator'],
                    ['label' => 'Vehicle Numerology', 'url' => '/numerology/vehicle-number-calculator'],
                    ['label' => 'Lo Shu Grid', 'url' => '/numerology/lo-shu-grid-calculator'],
                    ['label' => 'Mangal Dosh', 'url' => '/mangal-dosh-calculator'],
                    ['label' => 'Sade Sati', 'url' => '/sade-sati-calculator'],
                    ['label' => 'Love Calculator', 'url' => '/love-calculator'],
                ]],
                ['heading' => 'Panchang & Horoscope', 'items' => [
                    ['label' => 'Today Panchang', 'url' => '/panchang/today'],
                    ['label' => 'Tomorrow Panchang', 'url' => '/panchang/tomorrow'],
                    ['label' => 'Rahu Kaal', 'url' => '/panchang/rahu-kaal'],
                    ['label' => 'Choghadiya', 'url' => '/panchang/choghadiya'],
                    ['label' => 'Daily Horoscope', 'url' => '/horoscope/daily-horoscope'],
                    ['label' => 'Tomorrow Horoscope', 'url' => '/horoscope/tomorrow-horoscope'],
                    ['label' => 'Horoscope 2027', 'url' => '/horoscope/yearly-horoscope-2027'],
                    ['label' => '27 Nakshatras', 'url' => '/nakshatras'],
                    ['label' => 'Shubh Muhurat', 'url' => '/shubh-muhurat'],
                ]],
                ['heading' => 'Corporate & Trust', 'items' => [
                    ['label' => 'About Us', 'url' => '/about-us'],
                    ['label' => 'Contact / Support', 'url' => '/support'],
                    ['label' => 'Pricing Policy', 'url' => '/pricing'],
                    ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
                    ['label' => 'Terms & Conditions', 'url' => '/terms-and-conditions'],
                    ['label' => 'Payment Policy', 'url' => '/payment-policy'],
                    ['label' => 'Refund & Cancellation', 'url' => '/refund-and-cancellation-policy'],
                    ['label' => 'Disclaimer', 'url' => '/disclaimer'],
                    ['label' => 'Sitemap XML', 'url' => '/sitemap.xml'],
                ]],
            ];
        }
    @endphp
    <footer id="contact" class="bg-[#12050B] text-amber-100 pt-12 pb-6 border-t border-surya-gold/30">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-x-6 gap-y-8 pb-10">

                <!-- Col 1-2: Brand + Social + App Buttons (Balanced Stack) -->
                <div class="col-span-2 md:col-span-3 lg:col-span-2 space-y-4 lg:pr-6">
                    <div class="flex items-center gap-3">
                        <img src="/images/logo.jpeg" alt="Surya Path Logo"
                            class="w-10 h-10 object-contain rounded-xl border border-surya-gold/50 shadow shrink-0">
                        <div>
                            <div class="type-h2-20-600 text-white">Surya Path</div>
                            <div class="type-small-10 uppercase text-surya-gold">Astrology Guide</div>
                        </div>
                    </div>
                    <p class="type-body-13 text-amber-200/75 max-w-xs">
                        Traditional Vedic astrology guidance, daily Panchang, Kundli matching, and free numerology tools for informational and cultural purposes.
                    </p>
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <a href="{{ !empty($androidAppUrl) ? $androidAppUrl : url('/astrology-app') }}"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-surya-red hover:bg-surya-red-dark text-white type-button-12 border border-surya-gold/40 transition">
                            <i class="fa-brands fa-google-play text-sm text-surya-gold"></i>
                            <span>Google Play</span>
                        </a>
                        <a href="{{ !empty($iosAppUrl) ? $iosAppUrl : url('/astrology-app') }}"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white type-button-12 border border-white/20 transition">
                            <i class="fa-brands fa-apple text-sm"></i>
                            <span>App Store</span>
                        </a>
                    </div>
                </div>

                <!-- Col 3: Quick Navigation -->
                <div>
                    <h4 class="type-small-11 text-surya-gold uppercase mb-3 pb-2 border-b border-white/10">Quick Links</h4>
                    <ul class="space-y-2 type-link-13-400 text-amber-200/80">
                        <li><a href="{{ url('/') }}" class="hover:text-surya-gold transition-colors">Home</a></li>
                        <li><a href="{{ url('/chat-with-astrologer') }}" class="hover:text-surya-gold transition-colors">Chat with Astrologer</a></li>
                        <li><a href="{{ url('/talk-to-astrologer') }}" class="hover:text-surya-gold transition-colors">Talk to Astrologer</a></li>
                        <li><a href="{{ url('/astrologers') }}" class="hover:text-surya-gold transition-colors">All Astrologers</a></li>
                        <li><a href="{{ url('/astrologer-signup') }}" class="hover:text-surya-gold transition-colors">Astrologer Signup</a></li>
                        <li><a href="{{ url('/hindu-festival-calendar-2027') }}" class="hover:text-surya-gold transition-colors">Festivals 2027</a></li>
                        <li><a href="{{ url('/blog') }}" class="hover:text-surya-gold transition-colors">Blogs &amp; Articles</a></li>
                    </ul>
                </div>

                <!-- Col 4-6: 3 Even SEO Groups (Single Clean Row on Desktop!) -->
                @foreach(array_slice($spFooterGroups, 0, 3) as $fGroup)
                <div>
                    <h4 class="type-small-11 text-surya-gold uppercase mb-3 pb-2 border-b border-white/10 whitespace-nowrap truncate" title="{{ $fGroup['heading'] }}">
                        {{ $fGroup['heading'] }}
                    </h4>
                    <ul class="space-y-2 type-link-13-400 text-amber-200/80">
                        @foreach($fGroup['items'] as $fItem)
                            <li>
                                <a href="{{ str_starts_with($fItem['url'], 'http') ? $fItem['url'] : url($fItem['url']) }}"
                                   class="hover:text-surya-gold transition-colors block truncate" title="{{ $fItem['label'] }}">
                                    {{ $fItem['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endforeach

            </div>

            <!-- Bottom Copyright & Credit (padded right so Back-to-Top button never overlaps) -->
            <div class="pt-5 border-t border-white/10 type-caption-12-400 text-amber-200/60 flex flex-col sm:flex-row justify-between items-center gap-2 sm:pr-14">
                <p>&copy; {{ date('Y') }} Surya Path. All rights reserved.</p>
                <p class="type-caption-12-500 text-amber-100">
                    Website Designed &amp; Developed by
                    <a href="https://digiemperor.com" target="_blank" rel="noopener noreferrer" class="text-surya-gold type-link-12 hover:underline">Digi Emperor</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- Floating Back to Top Button -->
    <button x-show="isScrolled" x-cloak @click="window.scrollTo({top: 0, behavior: 'smooth'})"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-6 right-6 z-50 w-11 h-11 rounded-full bg-surya-gold hover:bg-surya-gold-hover text-slate-950 flex items-center justify-center shadow-2xl border border-white hover:scale-110 transition-all cursor-pointer"
        title="Back to Top">
        <i class="fa-solid fa-arrow-up text-sm font-bold"></i>
    </button>

    <!-- Blog Details Tailwind+Alpine Modal -->
    <div x-show="showBlogModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100">

        <div @click.away="showBlogModal = false"
            class="bg-[#FFFDF7] dark:bg-gradient-to-b dark:from-[#2A0F1A] dark:to-[#12050B] text-slate-800 dark:text-white rounded-3xl border border-amber-200 dark:border-surya-gold shadow-2xl max-w-2xl w-full relative overflow-hidden flex flex-col max-h-[85vh]">
            
            <!-- Close Button -->
            <button @click="showBlogModal = false"
                class="absolute top-4 right-4 text-slate-700 dark:text-amber-200 hover:text-surya-red dark:hover:text-white text-lg bg-white/20 p-2 rounded-full z-20 backdrop-blur-md border border-white/10 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="overflow-y-auto">
                <!-- Blog Image -->
                <div class="h-64 relative bg-gradient-to-br from-surya-red via-surya-red-dark to-surya-maroon flex items-center justify-center">
                    <template x-if="activeBlog && activeBlog.image">
                        <img :src="activeBlog.image" :alt="activeBlog.title" class="absolute inset-0 w-full h-full object-cover">
                    </template>
                    <template x-if="!activeBlog || !activeBlog.image">
                        <div class="text-center relative z-10">
                            <div class="w-16 h-16 rounded-full bg-white/10 backdrop-blur-md border border-surya-gold/50 flex items-center justify-center text-3xl text-surya-gold shadow-lg mx-auto">
                                <i class="fa-solid fa-sun"></i>
                            </div>
                        </div>
                    </template>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-4 left-6">
                        <span class="type-small-10 uppercase text-surya-gold" x-text="activeBlog ? activeBlog.type : ''"></span>
                        <h4 class="type-subheading text-white mt-1" x-text="activeBlog ? activeBlog.title : ''"></h4>
                    </div>
                </div>

                <!-- Blog Content -->
                <div class="p-6 sm:p-8 space-y-4">
                    <div class="flex items-center gap-3 type-small-11-600 text-slate-500 dark:text-amber-200/60 border-b border-amber-200/20 dark:border-white/10 pb-3">
                        <span class="flex items-center gap-1"><i class="fa-regular fa-calendar"></i> <span x-text="activeBlog ? activeBlog.date : ''"></span></span>
                        <span x-text="activeBlog ? 'By ' + activeBlog.author : ''"></span>
                    </div>
                    <div class="type-body-14 text-slate-700 dark:text-amber-100/90 whitespace-pre-wrap" x-text="activeBlog ? activeBlog.content : ''"></div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
