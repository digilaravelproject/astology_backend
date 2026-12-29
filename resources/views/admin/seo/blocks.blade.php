@extends('admin.layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">FAQs &amp; Numerology 1–9 Cards</h1>
        <p class="text-sm text-gray-500">Manage dynamic page FAQs and Numerology 2027 3×3 cards / calculator descriptions.</p>
    </div>
    <a href="{{ route('admin.seo.pages.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50">&larr; Back to SEO Manager</a>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
@endif

@php
    $faqPageKeys = [
        'home','horoscope','kundli','kundli-matching','compatibility','tarot','numerology-2027','calculators',
        'love-calculator','atmakaraka-darakaraka-calculator','name-numerology-calculator','sun-sign-calculator',
        'ascendant-calculator','rashi-calculator','dasha-calculator','nakshatra-calculator','mangal-dosh-calculator',
        'sade-sati-calculator','moon-phase-calculator','birth-natal-chart-calculator','flames-calculator',
        'vehicle-number-calculator','friendship-calculator','kaal-sarp-dosh-calculator','ishta-devata-calculator',
        'lo-shu-grid-calculator','transit-chart-calculator','name-compatibility-calculator','mulank-calculator',
        'destiny-number-calculator','age-calculator','mobile-number-calculator','lucky-name-calculator',
    ];
@endphp

<!-- Add New FAQ -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <h2 class="text-base font-bold text-gray-800 mb-3">Add Page FAQ</h2>
    <form method="POST" action="{{ route('admin.seo.faqs.store') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3">
        @csrf
        <select name="page_key" class="border rounded-lg px-3 py-2 text-sm">
            @foreach($faqPageKeys as $pk)
                <option value="{{ $pk }}">{{ $pk }}</option>
            @endforeach
        </select>
        <input name="question" placeholder="Question" required class="border rounded-lg px-3 py-2 text-sm md:col-span-4">
        <input name="sort_order" type="number" value="0" placeholder="Order" class="border rounded-lg px-3 py-2 text-sm">
        <textarea name="answer" rows="2" placeholder="Answer..." required class="border rounded-lg px-3 py-2 text-sm md:col-span-5"></textarea>
        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:opacity-90">+ Add FAQ</button>
    </form>
</div>

<!-- Existing FAQs -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8 space-y-3">
    <h2 class="text-base font-bold text-gray-800 mb-2">All Page FAQs ({{ $faqs->count() }})</h2>
    @foreach($faqs as $faq)
    <form method="POST" action="{{ route('admin.seo.faqs.update', $faq) }}" class="border border-gray-100 rounded-xl p-3 space-y-2 bg-gray-50/60">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-6 gap-2">
            <select name="page_key" class="border rounded-lg px-2.5 py-1.5 text-xs bg-white">
                @foreach($faqPageKeys as $pk)
                    <option value="{{ $pk }}" @selected($faq->page_key === $pk)>{{ $pk }}</option>
                @endforeach
            </select>
            <input name="question" value="{{ $faq->question }}" class="border rounded-lg px-2.5 py-1.5 text-xs bg-white md:col-span-3">
            <input name="sort_order" type="number" value="{{ $faq->sort_order }}" class="border rounded-lg px-2.5 py-1.5 text-xs bg-white">
            <label class="flex items-center gap-1.5 text-xs"><input type="checkbox" name="is_active" value="1" @checked($faq->is_active)> Active</label>
        </div>
        <textarea name="answer" rows="2" class="w-full border rounded-lg px-2.5 py-1.5 text-xs bg-white">{{ $faq->answer }}</textarea>
        <div class="flex justify-end gap-2">
            <button type="submit" class="px-3 py-1 bg-primary text-white rounded-lg text-xs font-semibold">Save</button>
            <button type="button" data-confirm-form="del-faq-{{ $faq->id }}" data-confirm-message="Delete this FAQ permanently?" class="px-3 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-lg text-xs font-semibold cursor-pointer">Delete</button>
        </div>
    </form>
    <form id="del-faq-{{ $faq->id }}" method="POST" action="{{ route('admin.seo.faqs.destroy', $faq) }}" class="hidden">@csrf @method('DELETE')</form>
    @endforeach
</div>

<!-- Numerology 1-9 Cards -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
    <h2 class="text-base font-bold text-gray-800 mb-4">Numerology 2027 Cards (Numbers 1–9)</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($numerology as $card)
        <form method="POST" action="{{ route('admin.seo.numerology.update', $card) }}" class="border border-gray-100 rounded-xl p-4 space-y-2 bg-gray-50/50">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between">
                <span class="font-bold text-gray-800">Number {{ $card->number }}</span>
                <button type="submit" class="px-3 py-1 bg-primary text-white rounded-lg text-xs font-semibold">Save</button>
            </div>
            <input name="planet" value="{{ $card->planet }}" placeholder="Ruling Planet" class="w-full border rounded-lg px-2.5 py-1.5 text-xs bg-white">
            <input name="theme_title" value="{{ $card->theme_title }}" placeholder="Theme Title" class="w-full border rounded-lg px-2.5 py-1.5 text-xs bg-white">
            <textarea name="short_card_text" rows="2" placeholder="3x3 Card text" class="w-full border rounded-lg px-2.5 py-1.5 text-xs bg-white">{{ $card->short_card_text }}</textarea>
            <textarea name="calculator_description" rows="2" placeholder="Calculator result text" class="w-full border rounded-lg px-2.5 py-1.5 text-xs bg-white">{{ $card->calculator_description }}</textarea>
        </form>
        @endforeach
    </div>
</div>
@endsection
