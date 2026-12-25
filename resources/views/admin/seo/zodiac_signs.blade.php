@extends('admin.layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Zodiac Signs &amp; Lucky Elements</h1>
        <p class="text-sm text-gray-500">Manage Hindi names, date ranges, elements, planets, lucky color swatches, auspicious times, stones &amp; tarot cards dynamically across Horoscope &amp; Compatibility pages.</p>
    </div>
    <a href="{{ route('admin.seo.pages.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50">&larr; Back to SEO Manager</a>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
@endif

<div class="space-y-4">
    @foreach($signs as $sign)
    <form method="POST" action="{{ route('admin.seo.zodiac.update', $sign) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        @csrf
        @method('PUT')
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-bold text-gray-800">{{ $sign->glyph }} {{ ucfirst($sign->sign) }}</h2>
            <button type="submit" class="px-4 py-1.5 bg-primary text-white rounded-lg text-xs font-semibold hover:opacity-90">Save {{ ucfirst($sign->sign) }}</button>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-6 gap-3 text-xs">
            <div><label class="block text-gray-500 mb-1">Hindi Name</label><input name="hindi_name" value="{{ $sign->hindi_name }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Date Range</label><input name="date_range" value="{{ $sign->date_range }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Element</label>
                <select name="element" class="w-full border rounded-lg px-2.5 py-1.5">
                    @foreach(['Fire','Earth','Air','Water'] as $el)<option value="{{ $el }}" @selected($sign->element === $el)>{{ $el }}</option>@endforeach
                </select>
            </div>
            <div><label class="block text-gray-500 mb-1">Ruling Planet</label><input name="ruling_planet" value="{{ $sign->ruling_planet }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Symbol</label><input name="symbol" value="{{ $sign->symbol }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Tarot Card</label><input name="tarot_card" value="{{ $sign->tarot_card }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Lucky Stone</label><input name="lucky_stone" value="{{ $sign->lucky_stone }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Auspicious Time</label><input name="auspicious_time" value="{{ $sign->auspicious_time }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Default Mood</label><input name="default_mood" value="{{ $sign->default_mood }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Lucky Number</label><input name="default_lucky_number" type="number" value="{{ $sign->default_lucky_number }}" class="w-full border rounded-lg px-2.5 py-1.5"></div>
            <div><label class="block text-gray-500 mb-1">Swatch 1</label><input name="swatch_color_1" type="color" value="{{ $sign->swatch_color_1 }}" class="w-full h-8 border rounded-lg p-0.5"></div>
            <div><label class="block text-gray-500 mb-1">Swatch 2</label><input name="swatch_color_2" type="color" value="{{ $sign->swatch_color_2 }}" class="w-full h-8 border rounded-lg p-0.5"></div>
        </div>
    </form>
    @endforeach
</div>
@endsection
