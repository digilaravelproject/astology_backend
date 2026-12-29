@extends('admin.layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tarot Cards Manager</h1>
        <p class="text-sm text-gray-500">Upload custom artwork images, edit Upright/Reversed meanings, Yes/No polarity, and order for all Tarot cards.</p>
    </div>
    <a href="{{ route('admin.seo.pages.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50">&larr; Back to SEO Manager</a>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
        <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<!-- Add New Card -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <h2 class="text-base font-bold text-gray-800 mb-3">Add New Tarot Card</h2>
    <form method="POST" action="{{ route('admin.seo.tarot.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-6 gap-3">
        @csrf
        <input name="numeral" placeholder="Num (e.g. 0, I)" required class="border rounded-lg px-3 py-2 text-sm">
        <input name="name" placeholder="Card Name" required class="border rounded-lg px-3 py-2 text-sm md:col-span-2">
        <select name="arcana_type" class="border rounded-lg px-3 py-2 text-sm">
            <option value="major">Major Arcana</option>
            <option value="minor">Minor Arcana</option>
        </select>
        <select name="yes_no" class="border rounded-lg px-3 py-2 text-sm">
            <option value="Yes">Yes</option>
            <option value="No">No</option>
            <option value="Maybe">Maybe</option>
        </select>
        <input name="sort_order" type="number" value="0" placeholder="Order" class="border rounded-lg px-3 py-2 text-sm">
        <input name="keywords" placeholder="Keywords (comma separated)" class="border rounded-lg px-3 py-2 text-sm md:col-span-2">
        <input name="icon_class" placeholder="Icon (e.g. fa-sun)" value="fa-star" class="border rounded-lg px-3 py-2 text-sm">
        <input name="image" type="file" accept="image/*" class="border rounded-lg px-3 py-1.5 text-xs md:col-span-2">
        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:opacity-90">+ Add Card</button>
        <textarea name="upright_meaning" placeholder="Upright meaning..." rows="2" class="border rounded-lg px-3 py-2 text-sm md:col-span-3"></textarea>
        <textarea name="reversed_meaning" placeholder="Reversed meaning..." rows="2" class="border rounded-lg px-3 py-2 text-sm md:col-span-3"></textarea>
    </form>
</div>

<!-- Cards List & Inline Edit -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    @foreach($cards as $card)
    <form method="POST" action="{{ route('admin.seo.tarot.update', $card) }}" enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-3">
        @csrf
        @method('PUT')
        <div class="flex items-start gap-4">
            <div class="w-20 aspect-[2/3] rounded-xl border border-amber-300 bg-amber-50 flex items-center justify-center overflow-hidden shrink-0">
                @if($card->image_url)
                    <img src="{{ $card->image_url }}" alt="{{ $card->name }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center p-1">
                        <div class="text-[10px] font-bold text-rose-800">{{ $card->numeral }}</div>
                        <i class="fa-solid {{ $card->icon_class }} text-rose-800 text-lg mt-1"></i>
                    </div>
                @endif
            </div>
            <div class="flex-1 grid grid-cols-2 gap-2">
                <input name="numeral" value="{{ $card->numeral }}" class="border rounded-lg px-2.5 py-1.5 text-xs font-semibold">
                <input name="sort_order" type="number" value="{{ $card->sort_order }}" class="border rounded-lg px-2.5 py-1.5 text-xs">
                <input name="name" value="{{ $card->name }}" class="border rounded-lg px-2.5 py-1.5 text-sm font-semibold col-span-2">
                <select name="arcana_type" class="border rounded-lg px-2.5 py-1.5 text-xs">
                    <option value="major" @selected($card->arcana_type === 'major')>Major</option>
                    <option value="minor" @selected($card->arcana_type === 'minor')>Minor</option>
                </select>
                <select name="yes_no" class="border rounded-lg px-2.5 py-1.5 text-xs">
                    @foreach(['Yes','No','Maybe'] as $yn)
                        <option value="{{ $yn }}" @selected($card->yes_no === $yn)>{{ $yn }}</option>
                    @endforeach
                </select>
                <input name="icon_class" value="{{ $card->icon_class }}" placeholder="fa-star" class="border rounded-lg px-2.5 py-1.5 text-xs">
                <label class="flex items-center gap-1.5 text-xs font-medium text-gray-700">
                    <input type="checkbox" name="is_active" value="1" @checked($card->is_active)> Active
                </label>
            </div>
        </div>
        <input name="keywords" value="{{ $card->keywords }}" placeholder="Keywords" class="w-full border rounded-lg px-2.5 py-1.5 text-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <textarea name="upright_meaning" rows="2" placeholder="Upright meaning" class="border rounded-lg px-2.5 py-1.5 text-xs">{{ $card->upright_meaning }}</textarea>
            <textarea name="reversed_meaning" rows="2" placeholder="Reversed meaning" class="border rounded-lg px-2.5 py-1.5 text-xs">{{ $card->reversed_meaning }}</textarea>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-100">
            <input name="image" type="file" accept="image/*" class="text-xs max-w-[210px]">
            <div class="flex items-center gap-2">
                <button type="submit" class="px-3.5 py-1.5 bg-primary text-white rounded-lg text-xs font-semibold hover:opacity-90">Save</button>
                <button type="button" data-confirm-form="del-tarot-{{ $card->id }}" data-confirm-message="Delete this tarot card permanently?" class="px-3 py-1.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-lg text-xs font-semibold cursor-pointer">Delete</button>
            </div>
        </div>
    </form>
    <form id="del-tarot-{{ $card->id }}" method="POST" action="{{ route('admin.seo.tarot.destroy', $card) }}" class="hidden">@csrf @method('DELETE')</form>
    @endforeach
</div>
@endsection
