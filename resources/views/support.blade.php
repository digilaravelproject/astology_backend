@section('title', 'Help & Support - ' . config('app.name', 'Surya Path'))

@include('layouts.header')

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
    <div class="bg-white dark:bg-[#1C1217]/95 backdrop-blur-md rounded-3xl p-6 sm:p-10 border border-amber-200/80 dark:border-surya-red/30 shadow-xl space-y-6 text-center">
        
        <h1 class="type-h1 text-surya-red dark:text-surya-gold border-b border-amber-200/40 dark:border-white/10 pb-4">
            Help & Support
        </h1>
        
        <p class="type-body text-slate-700 dark:text-amber-100/90 italic">
            Have queries or facing an issue? Reach out to our support team using the channels below.
        </p>

        <div class="max-w-md mx-auto p-6 rounded-2xl bg-amber-500/5 dark:bg-[#D1A167]/5 border border-surya-gold/30 text-left space-y-6 mt-4">
            <h4 class="type-large-body-18-600 text-surya-red dark:text-surya-gold mb-3 text-center">
                {{ isset($page) ? $page->title : 'Contact Details' }}
            </h4>

            @if(isset($page) && !empty($page->content))
                <div class="dynamic-content text-slate-700 dark:text-amber-100/80">
                    {!! $page->content !!}
                </div>
            @else
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-500/10 flex items-center justify-center text-red-500 text-xl">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <h6 class="type-subheading-14 text-slate-900 dark:text-white">Email Support</h6>
                        <p class="type-caption-12-400 text-slate-500 dark:text-amber-100/70 mt-0.5">support@suryapath.com</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-500 text-xl">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <h6 class="type-subheading-14 text-slate-900 dark:text-white">WhatsApp Support</h6>
                        <p class="type-body-12-400 text-slate-500 dark:text-amber-100/70 mt-0.5">{{ \App\Models\SeoSetting::getValue('support_phone', 'Available in Surya Path App') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-500 text-xl">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="type-subheading-14 text-slate-900 dark:text-white">Operation Hours</h6>
                        <p class="type-caption-12-400 text-slate-500 dark:text-amber-100/70 mt-0.5">Mon - Sun (24/7 Hours Support)</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('layouts.footer')
