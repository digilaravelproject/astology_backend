@extends('admin.layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">SEO & Dynamic Pages Manager</h1>
        <p class="text-sm text-gray-500">Edit slugs per language, manage navigation menus, redirects, and schema markup.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.seo.tarot.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50"><i class="fas fa-star mr-1 text-amber-500"></i> Tarot Cards</a>
        <a href="{{ route('admin.seo.zodiac.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50"><i class="fas fa-sun mr-1 text-rose-500"></i> Zodiac &amp; Lucky</a>
        <a href="{{ route('admin.seo.blocks.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50"><i class="fas fa-question-circle mr-1 text-indigo-500"></i> FAQs &amp; Numerology</a>
        <a href="{{ route('admin.seo.menus.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50"><i class="fas fa-bars mr-1"></i> Menus</a>
        <a href="{{ route('admin.seo.redirects.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50"><i class="fas fa-directions mr-1"></i> Redirects</a>
        <a href="{{ route('admin.seo.settings.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold hover:bg-gray-50"><i class="fas fa-sliders-h mr-1"></i> Settings</a>
        <form action="{{ route('admin.seo.cache.clear') }}" method="POST" class="inline">@csrf
            <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-semibold hover:bg-amber-600"><i class="fas fa-broom mr-1"></i> Clear Cache</button>
        </form>
        <a href="{{ route('admin.seo.pages.create') }}" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:opacity-90"><i class="fas fa-plus mr-1"></i> New SEO Page</a>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
    @foreach([
        ['Total Pages', $stats['total_pages'], 'fa-file-alt'],
        ['Active', $stats['active_pages'], 'fa-check-circle'],
        ['301 Redirects', $stats['redirects'], 'fa-directions'],
        ['Panchang Cities', $stats['cities'], 'fa-city'],
        ['Menus', $stats['menus'], 'fa-sitemap'],
        ['Languages', $stats['languages'], 'fa-language'],
    ] as [$label, $val, $icon])
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div class="text-xs text-gray-500 uppercase font-semibold">{{ $label }}</div>
        <div class="text-2xl font-bold text-gray-800 mt-1"><i class="fas {{ $icon }} text-primary mr-2 text-base"></i>{{ $val }}</div>
    </div>
    @endforeach
</div>

<form method="GET" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-wrap gap-3 items-center">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search key, title, or slug..." class="border rounded-lg px-3 py-2 text-sm flex-1 min-w-[200px]">
    <select name="priority" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">All Priorities</option>
        @foreach(['P0','P1','P2','P3'] as $p)
            <option value="{{ $p }}" @selected(request('priority') === $p)>{{ $p }}</option>
        @endforeach
    </select>
    <select name="type" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">All Types</option>
        @foreach(['hub','tool','calculator','panchang','horoscope','kundli','matchmaking','astrologer_category','nakshatra','zodiac','year_hub','resource','static','blog_hub'] as $t)
            <option value="{{ $t }}" @selected(request('type') === $t)>{{ ucwords(str_replace('_',' ',$t)) }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold">Filter</button>
    <a href="{{ route('admin.seo.pages.index') }}" class="px-3 py-2 text-sm text-gray-600">Reset</a>
</form>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr>
                <th class="px-4 py-3">Key / Type</th>
                <th class="px-4 py-3">Primary Path</th>
                <th class="px-4 py-3">Languages</th>
                <th class="px-4 py-3">Priority</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($pages as $page)
            @php $def = $page->defaultTranslation(); @endphp
            <tr class="hover:bg-gray-50/70">
                <td class="px-4 py-3">
                    <div class="font-semibold text-gray-800">{{ $page->page_key }}</div>
                    <div class="text-xs text-gray-500">{{ $page->page_type }} @if($page->service_handler) · <span class="text-primary">{{ $page->service_handler }}</span>@endif</div>
                </td>
                <td class="px-4 py-3">
                    @if($def)
                        <a href="/{{ $def->full_path }}" target="_blank" class="text-blue-600 hover:underline">/{{ $def->full_path }}</a>
                        <div class="text-xs text-gray-500">{{ $def->title }}</div>
                    @endif
                </td>
                <td class="px-4 py-3">
                    @foreach($page->translations as $tr)
                        <span class="inline-block px-2 py-0.5 text-xs rounded bg-blue-50 text-blue-700 font-semibold mr-1">{{ strtoupper($tr->language?->code ?? '?') }}</span>
                    @endforeach
                </td>
                <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs font-bold bg-gray-100">{{ $page->priority }}</span></td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $page->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $page->is_active ? 'Active' : 'Disabled' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                    <a href="{{ route('admin.seo.pages.edit', $page->id) }}" class="text-primary font-semibold hover:underline mr-3">Edit</a>
                    <form action="{{ route('admin.seo.pages.destroy', $page->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this SEO page?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No SEO pages found. Run <code>php artisan db:seed --class=SeoMasterSeeder</code>.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $pages->links() }}</div>
@endsection
