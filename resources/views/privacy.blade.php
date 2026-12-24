@section('title', 'Privacy Policy - ' . config('app.name', 'Surya Path'))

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
                Privacy Policy
            </h1>
            
            <p class="type-body text-slate-700 dark:text-amber-100/90 italic">
                Your privacy is sacred. Learn how we secure your data at Surya Path.
            </p>

            <div class="dynamic-content text-slate-700 dark:text-amber-100/80">
                <h4>1. Information Collection</h4>
                <p>
                    At Surya Path, we collect the necessary coordinates to calculate precise astrological charts. This includes your <strong>Date of Birth</strong>, <strong>Time of Birth</strong>, and <strong>Place of Birth</strong>. We do not access or share these details with any external third parties.
                </p>

                <h4>2. Call & Chat Confidentiality</h4>
                <p>
                    All voice calls and chat log histories between you and the astrologer are end-to-end encrypted and strictly confidential. Astrologers do not have access to your personal contact numbers, email addresses, or payment details.
                </p>

                <h4>3. Payment Security</h4>
                <p>
                    All wallet transactions, credit cards, or net banking entries are processed through fully PCI-DSS compliant secure payment gateway providers. We do not store your bank account passwords or card numbers on our servers.
                </p>

                <h4>4. Cookies & Usage Data</h4>
                <p>
                    We collect minor usage logs and cookie session tags to maintain your login credentials and improve responsiveness of the landing page. You can configure your browser to reject cookies, though it may disrupt session logins.
                </p>

                <p class="mt-8 text-center type-subheading-15-600 text-surya-red dark:text-surya-gold">
                    If you have queries regarding data deletion, contact us at support@suryapath.com
                </p>
            </div>
        @endif
    </div>
</div>

@include('layouts.footer')
