@section('title', $page->title . ' - ' . config('app.name', 'Surya Path'))

@include('layouts.header')

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
    <div class="bg-white dark:bg-[#1C1217]/95 backdrop-blur-md rounded-3xl p-6 sm:p-10 border border-amber-200/80 dark:border-surya-red/30 shadow-xl space-y-6">
        <h1 class="type-h1 text-surya-red dark:text-surya-gold border-b border-amber-200/40 dark:border-white/10 pb-4">
            {{ $page->title }}
        </h1>
        
        <div class="dynamic-content text-slate-700 dark:text-amber-100/90">
            {!! $page->content !!}
        </div>
    </div>
</div>

@include('layouts.footer')
