@extends('admin.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">SEO Settings & Infrastructure Status</h1>
        <p class="text-sm text-gray-500">Configure canonical domain, app store URLs, verified trust counts, and active astrology API engine.</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('admin.seo.cache.clear') }}">
            @csrf
            <button type="submit" class="px-4 py-2 bg-amber-50 border border-amber-300 text-amber-900 rounded-lg text-sm font-semibold hover:bg-amber-100">Clear SEO Cache</button>
        </form>
        <a href="{{ route('admin.seo.pages.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold">← Back</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.seo.settings.update') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 space-y-6 mb-6">
    @csrf

    {{-- Hybrid Astrology Engine / AstrologyAPI Configuration --}}
    <div class="rounded-xl border border-amber-200 bg-amber-50/40 p-5 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-gray-800">Hybrid Astrology Engine (AstrologyAPI + Local Ephemeris)</h2>
                <p class="text-xs text-gray-500">Keys are encrypted server-side and never sent to mobile apps or browsers. Leave key fields blank to keep existing saved values.</p>
            </div>
            @if(!empty($engineStatus['astrologyapi_ready']) && ($engineStatus['resolved_driver'] ?? '') === 'astrologyapi')
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Live: AstrologyAPI + Fallback</span>
            @else
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Mode: Local Ephemeris Fallback</span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($engineSettings ?? [] as $es)
                <div class="{{ $es['key'] === 'astrology_engine_driver' ? 'md:col-span-2' : '' }}">
                    <label class="block text-xs font-bold text-gray-700 mb-1">
                        {{ $es['key'] }}
                        <span class="font-normal text-gray-400">({{ $es['group'] }})</span>
                        @if($es['is_secret'] && $es['has_saved'])
                            <span class="ml-1 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-emerald-100 text-emerald-700">Saved ({{ $es['value'] }})</span>
                        @endif
                    </label>
                    @if($es['key'] === 'astrology_engine_driver')
                        <select name="settings[{{ $es['key'] }}]" class="w-full border bg-white rounded-lg px-3 py-2 text-sm">
                            @foreach([
                                'astrologyapi' => 'AstrologyAPI (Hybrid: Live API + Local Ephemeris Fallback)',
                                'null' => 'Local Ephemeris Only (Zero API Cost)',
                                'prokerala' => 'Prokerala API (Kundli + Matching + Panchang)',
                                'divineapi' => 'DivineAPI (Daily Panchang)',
                                'panchangclick' => 'Panchang.click API',
                            ] as $drv => $lbl)
                                <option value="{{ $drv }}" @selected(($es['value'] ?? 'null') === $drv)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    @elseif($es['is_secret'])
                        <input type="password" name="settings[{{ $es['key'] }}]" autocomplete="new-password" placeholder="{{ $es['has_saved'] ? 'Saved — leave blank to keep unchanged' : 'Enter secret value' }}" class="w-full border bg-white rounded-lg px-3 py-2 text-sm">
                    @else
                        <input type="text" name="settings[{{ $es['key'] }}]" value="{{ $es['value'] }}" class="w-full border bg-white rounded-lg px-3 py-2 text-sm">
                    @endif
                    @if(!empty($es['description']))
                        <p class="text-xs text-gray-500 mt-0.5">{{ $es['description'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($settings as $s)
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">{{ $s->key }} <span class="font-normal text-gray-400">({{ $s->group }})</span></label>
            @if($s->key === 'global_noindex')
                <select name="settings[{{ $s->key }}]" class="w-full border rounded-lg px-3 py-2 text-sm font-semibold {{ $s->value === '1' ? 'border-rose-400 bg-rose-50 text-rose-800' : 'border-emerald-400 bg-emerald-50 text-emerald-800' }}">
                    <option value="1" @selected($s->value === '1' || $s->value === 'true')>ON — Block Search Indexing (noindex, nofollow + Empty Sitemap)</option>
                    <option value="0" @selected($s->value === '0' || $s->value === 'false')>OFF — Allow Normal Indexing (Use Per-Page Robots)</option>
                </select>
            @else
                <input type="text" name="settings[{{ $s->key }}]" value="{{ $s->value }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            @endif
            @if($s->description)<p class="text-xs text-gray-400 mt-0.5">{{ $s->description }}</p>@endif
        </div>
        @endforeach
    </div>
    <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg text-sm font-semibold">Save Settings</button>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <h2 class="font-bold mb-3">Seeded Panchang Cities ({{ $cities->count() }})</h2>
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach($cities as $c)
                <span class="px-2.5 py-1 text-xs rounded-full {{ $c->is_pilot ? 'bg-amber-100 text-amber-800 font-bold' : 'bg-gray-100 text-gray-700' }}">{{ $c->name }}</span>
            @endforeach
        </div>
        <form method="POST" action="{{ route('admin.seo.cities.store') }}" class="grid grid-cols-2 gap-2 pt-3 border-t">
            @csrf
            <input type="text" name="name" required placeholder="City Name" class="border rounded px-2.5 py-1.5 text-xs">
            <input type="text" name="slug" required placeholder="slug (e.g. surat)" class="border rounded px-2.5 py-1.5 text-xs">
            <input type="text" name="state" placeholder="State" class="border rounded px-2.5 py-1.5 text-xs">
            <input type="text" name="timezone" value="Asia/Kolkata" required class="border rounded px-2.5 py-1.5 text-xs">
            <input type="text" name="latitude" required placeholder="Latitude" class="border rounded px-2.5 py-1.5 text-xs">
            <input type="text" name="longitude" required placeholder="Longitude" class="border rounded px-2.5 py-1.5 text-xs">
            <button type="submit" class="col-span-2 py-1.5 bg-primary text-white rounded text-xs font-semibold">Add / Update City</button>
        </form>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <h2 class="font-bold mb-3">E-E-A-T Authors &amp; Reviewers ({{ $authors->count() }})</h2>
        <ul class="text-sm space-y-2 mb-4">
            @foreach($authors as $a)
                <li class="flex justify-between"><span><strong>{{ $a->name }}</strong> ({{ $a->role }})</span><span class="text-xs text-gray-400">{{ $a->slug }}</span></li>
            @endforeach
        </ul>
        <form method="POST" action="{{ route('admin.seo.authors.store') }}" class="space-y-2 pt-3 border-t">
            @csrf
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="name" required placeholder="Full Name" class="border rounded px-2.5 py-1.5 text-xs">
                <select name="role" class="border rounded px-2.5 py-1.5 text-xs"><option value="writer">Writer</option><option value="reviewer">Reviewer</option><option value="sme">SME</option></select>
            </div>
            <input type="text" name="credentials" placeholder="Credentials (e.g. Jyotish Acharya)" class="w-full border rounded px-2.5 py-1.5 text-xs">
            <button type="submit" class="w-full py-1.5 bg-primary text-white rounded text-xs font-semibold">Add / Update Author</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
    <h2 class="font-bold mb-1">Publish Horoscope Reading (Auto-Rolling by Date)</h2>
    <p class="text-xs text-gray-500 mb-3">Enter the target date (<code>YYYY-MM-DD</code>). Example: an entry saved for <strong>2026-12-25</strong> shows in <em>Tomorrow</em> on 24th, automatically moves to <em>Today</em> on 25th, and to <em>Yesterday</em> on 26th!</p>
    <form method="POST" action="{{ route('admin.seo.horoscopes.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-2 mb-4">
        @csrf
        <select name="sign" class="border rounded px-2.5 py-1.5 text-xs">
            @foreach(['aries','taurus','gemini','cancer','leo','virgo','libra','scorpio','sagittarius','capricorn','aquarius','pisces'] as $sg)<option value="{{ $sg }}">{{ ucfirst($sg) }}</option>@endforeach
        </select>
        <select name="period" class="border rounded px-2.5 py-1.5 text-xs">
            @foreach(['daily' => 'Daily (Auto-Rolls by Date)','weekly' => 'Weekly','monthly' => 'Monthly','yearly' => 'Yearly'] as $pd => $plbl)<option value="{{ $pd }}">{{ $plbl }}</option>@endforeach
        </select>
        <select name="category" class="border rounded px-2.5 py-1.5 text-xs">
            @foreach(['general','love','career','finance','health'] as $ct)<option value="{{ $ct }}">{{ ucfirst($ct) }}</option>@endforeach
        </select>
        <input type="text" name="period_key" value="{{ now('Asia/Kolkata')->toDateString() }}" placeholder="YYYY-MM-DD" required class="border rounded px-2.5 py-1.5 text-xs">
        <select name="language_id" class="border rounded px-2.5 py-1.5 text-xs">
            @foreach($languages as $lg)<option value="{{ $lg->id }}">{{ $lg->name }} ({{ $lg->code }})</option>@endforeach
        </select>
        <input type="text" name="headline" placeholder="Headline (optional)" class="md:col-span-2 border rounded px-2.5 py-1.5 text-xs">
        <input type="text" name="mood" placeholder="Mood (e.g. Focused)" class="border rounded px-2.5 py-1.5 text-xs">
        <input type="text" name="lucky_number" placeholder="Lucky No. (e.g. 3)" class="border rounded px-2.5 py-1.5 text-xs">
        <input type="text" name="lucky_color" placeholder="Lucky Color (e.g. Gold)" class="border rounded px-2.5 py-1.5 text-xs">
        <textarea name="overview" required rows="2" placeholder="Overall prediction overview..." class="md:col-span-5 border rounded px-2.5 py-1.5 text-xs"></textarea>
        <textarea name="love" rows="2" placeholder="Love prediction (optional)..." class="md:col-span-2 border rounded px-2.5 py-1.5 text-xs"></textarea>
        <textarea name="career" rows="2" placeholder="Career prediction (optional)..." class="md:col-span-3 border rounded px-2.5 py-1.5 text-xs"></textarea>
        <textarea name="finance" rows="2" placeholder="Finance prediction (optional)..." class="md:col-span-2 border rounded px-2.5 py-1.5 text-xs"></textarea>
        <textarea name="health" rows="2" placeholder="Health prediction (optional)..." class="md:col-span-3 border rounded px-2.5 py-1.5 text-xs"></textarea>
        <button type="submit" class="md:col-span-5 py-2 bg-primary text-white rounded text-xs font-semibold">Publish Horoscope Entry</button>
    </form>
</div>
@endsection
