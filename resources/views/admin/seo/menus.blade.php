@extends('admin.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dynamic Navigation Menus</h1>
        <p class="text-sm text-gray-500">Add, remove, or reorder header dropdowns and footer links dynamically. Linked SEO page slugs auto-sync!</p>
    </div>
    <a href="{{ route('admin.seo.pages.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold">← Back to SEO Pages</a>
</div>

<div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 mb-6">
    <h2 class="text-base font-bold mb-4">Add Navigation Item</h2>
    <form method="POST" action="{{ route('admin.seo.menus.items.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        @csrf
        <select name="menu_id" required class="border rounded-lg px-3 py-2 text-sm">
            @foreach($menus as $m)<option value="{{ $m->id }}">{{ $m->name }} ({{ $m->location }})</option>@endforeach
        </select>
        <input type="text" name="label_en" required placeholder="Label (EN)" class="border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="label_hi" placeholder="Label (HI optional)" class="border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="label_mr" placeholder="Label (MR optional)" class="border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="label_kn" placeholder="Label (KN optional)" class="border rounded-lg px-3 py-2 text-sm">
        <select name="parent_id" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">-- Top-Level Item --</option>
            @foreach($menus as $m)
                @foreach($m->items->whereNull('parent_id') as $pi)
                    <option value="{{ $pi->id }}">{{ $m->name }} › {{ $pi->getLabelForLocale('en') }}</option>
                @endforeach
            @endforeach
        </select>
        <select name="seo_page_id" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">-- Link to SEO Page (Optional) --</option>
            @foreach($pages as $p)<option value="{{ $p->id }}">{{ $p->page_key }}</option>@endforeach
        </select>
        <input type="url" name="external_url" placeholder="Or External URL (https://...)" class="border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="badge_text" placeholder="Badge (FREE, NEW)" class="border rounded-lg px-3 py-2 text-sm">
        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold">Add Item</button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($menus as $menu)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 bg-gray-50 border-b flex justify-between items-center">
            <div class="font-bold text-gray-800">{{ $menu->name }}</div>
            <span class="text-xs px-2 py-0.5 rounded bg-blue-100 text-blue-700 font-semibold">{{ $menu->location }}</span>
        </div>
        <ul class="divide-y divide-gray-100 text-sm">
            @foreach($menu->items as $item)
            <li class="px-5 py-2.5 flex justify-between items-center {{ $item->parent_id ? 'pl-10 bg-gray-50/40' : '' }}">
                <div>
                    <span class="font-medium">{{ $item->getLabelForLocale('en') }}</span>
                    @if($item->badge_text)<span class="ml-1 text-[10px] px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-bold">{{ $item->badge_text }}</span>@endif
                    <div class="text-xs text-gray-400">{{ $item->external_url ?: ($item->page?->defaultTranslation()?->full_path ? '/' . $item->page->defaultTranslation()->full_path : 'Dropdown Parent') }}</div>
                </div>
                <form action="{{ route('admin.seo.menus.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Remove item?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-500 text-xs hover:underline">Remove</button>
                </form>
            </li>
            @endforeach
        </ul>
    </div>
    @endforeach
</div>
@endsection
