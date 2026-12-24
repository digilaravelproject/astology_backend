@section('title', 'Payment Policy - ' . config('app.name', 'Surya Path'))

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
                Payment Policy & Refunds
            </h1>
            
            <p class="type-body text-slate-700 dark:text-amber-100/90 italic">
                Please read the billing rules, card security policies, and refund criteria for consultations.
            </p>

            <div class="dynamic-content text-slate-700 dark:text-amber-100/80">
                <h4>1. Payment Methods</h4>
                <p>
                    We accept credit cards, debit cards, UPI, net banking, and popular mobile wallets. All transactions are securely routed through our PCI-DSS compliant payment gateway partners to ensure complete details safety.
                </p>

                <h4>2. Platform Wallet Recharge</h4>
                <p>
                    To consult an astrologer via call or chat, you must recharge your platform wallet beforehand. Debits from your wallet are automatically calculated per-minute based on the consultant's rates.
                </p>

                <h4>3. Refund Conditions</h4>
                <p>
                    Refunds are eligible only in case of complete technical failure, dropped calls caused by server faults, or verified astrologer misconduct. Wallet recharges are non-refundable to bank accounts but can be adjusted as credits inside your wallet balance.
                </p>

                <p class="mt-8 text-center type-subheading-15-600 text-surya-red dark:text-surya-gold">
                    For support queries regarding wallet balances, contact us at billing@suryapath.com
                </p>
            </div>
        @endif
    </div>
</div>

@include('layouts.footer')
