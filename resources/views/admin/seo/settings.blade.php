@extends('admin.layouts.app')

@section('content')
@php
    $prettyLabels = [
        'astrology_engine_driver' => 'Active Astrology Engine',
        'astrologyapi_user_id' => 'AstrologyAPI User ID',
        'astrologyapi_api_key' => 'AstrologyAPI API Key',
        'astrologyapi_base_url' => 'AstrologyAPI Base URL',
        'astrologyapi_access_token' => 'Access Token (Optional)',
        'global_noindex' => 'Search Engine Indexing (Global Noindex)',
        'canonical_base_url' => 'Canonical Website URL',
        'canonical_url' => 'Canonical Website URL',
        'site_name' => 'Site Name',
        'default_locale' => 'Default Language',
        'android_app_url' => 'Google Play Store URL',
        'ios_app_url' => 'Apple App Store URL',
        'ai_crawler_policy' => 'AI Crawler Policy',
        'verified_astrologers_count' => 'Verified Astrologers Count',
        'verified_consultations_count' => 'Verified Consultations Count',
    ];
    $prettyDescriptions = [
        'astrology_engine_driver' => 'Choose which astrology engine powers Panchang. Select AstrologyAPI for Hybrid mode (Live API + automatic Local Ephemeris fallback).',
    ];
    $humanizeKey = function (string $key) use ($prettyLabels): string {
        return $prettyLabels[$key] ?? ucwords(str_replace(['_', '-'], ' ', $key));
    };
    $isLiveApi = !empty($engineStatus['astrologyapi_ready']) && ($engineStatus['resolved_driver'] ?? '') === 'astrologyapi';
    $settingsByGroup = $settings->groupBy(fn ($item) => $item->group ?: 'general');
@endphp

<style>
    .seo-settings-wrap {
        max-width: 1120px;
        margin: 0 auto;
        font-family: var(--font-sans, 'Poppins', Arial, sans-serif);
        color: var(--color-text-primary, #2b0a0a);
    }
    .seo-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }
    .seo-page-title {
        font-size: 24px;
        font-weight: 700;
        color: #2b0a0a;
        margin: 0 0 4px 0;
        line-height: 1.3;
    }
    .seo-page-subtitle {
        font-size: 13.5px;
        color: #6b5750;
        margin: 0;
    }
    .seo-header-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .seo-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        text-decoration: none;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }
    .seo-btn-primary {
        background: var(--color-primary, #8B0D31);
        color: var(--color-white, #ffffff);
        border-color: var(--color-primary, #8B0D31);
    }
    .seo-btn-primary:hover {
        background: var(--color-primary-dark, #650923);
    }
    .seo-btn:focus-visible,
    .seo-tab-btn:focus-visible,
    .seo-eye-btn:focus-visible {
        outline: 2px solid var(--color-primary, #8B0D31);
        outline-offset: 2px;
    }
    .seo-btn-amber {
        background: #fffbeb;
        color: #78350f;
        border-color: #fcd34d;
    }
    .seo-btn-amber:hover {
        background: #fef3c7;
    }
    .seo-btn-outline {
        background: #ffffff;
        color: #3f2e28;
        border-color: #dfd2c4;
    }
    .seo-btn-outline:hover {
        background: #faf6f1;
    }

    /* Alert banners */
    .seo-alert {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 18px;
        border: 1px solid;
    }
    .seo-alert-success {
        background: #ecfdf5;
        border-color: #6ee7b7;
        color: #065f46;
    }
    .seo-alert-error {
        background: #fef2f2;
        border-color: #fca5a5;
        color: #991b1b;
    }

    /* Tabs */
    .seo-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
        border-bottom: 2px solid #eadfd2;
        padding-bottom: 0;
    }
    .seo-tab-btn {
        appearance: none;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        padding: 12px 18px;
        font-size: 13.5px;
        font-weight: 600;
        color: #6b5750;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 8px 8px 0 0;
        transition: all 0.15s ease;
    }
    .seo-tab-btn:hover {
        color: #8B0D31;
        background: rgba(139, 13, 49, 0.04);
    }
    .seo-tab-btn.is-active {
        color: #8B0D31;
        border-bottom-color: #8B0D31;
        background: #ffffff;
    }

    /* Card */
    .seo-card {
        background: #ffffff;
        border: 1px solid #eadfd2;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(43, 10, 10, 0.04);
        margin-bottom: 22px;
    }
    .seo-card-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 1px solid #f0e6da;
    }
    .seo-card-title {
        font-size: 17px;
        font-weight: 700;
        color: #2b0a0a;
        margin: 0 0 4px 0;
    }
    .seo-card-desc {
        font-size: 12.5px;
        color: #6b5750;
        margin: 0;
        line-height: 1.5;
    }

    /* Status pill */
    .seo-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .seo-badge-live {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }
    .seo-badge-fallback {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }
    .seo-badge-saved {
        background: #dcfce7;
        color: #166534;
        padding: 2px 8px;
        font-size: 11px;
        border-radius: 999px;
        font-weight: 600;
        margin-left: 8px;
    }

    /* Form grid & controls */
    .seo-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }
    .seo-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }
    .seo-col-full {
        grid-column: 1 / -1;
    }
    @media (max-width: 768px) {
        .seo-grid-2,
        .seo-grid-3 {
            grid-template-columns: 1fr;
        }
        .seo-card {
            padding: 18px;
        }
    }

    .seo-field label {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        font-size: 13px;
        font-weight: 600;
        color: #2b0a0a;
        margin-bottom: 6px;
    }
    .seo-field-key {
        font-size: 11px;
        font-weight: 400;
        color: #9b8980;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        margin-left: 8px;
    }
    .seo-input,
    .seo-select,
    .seo-textarea {
        width: 100%;
        box-sizing: border-box;
        background: #ffffff;
        color: #2b0a0a;
        border: 1px solid #d6c8b8;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13.5px;
        font-family: inherit;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .seo-input:focus,
    .seo-select:focus,
    .seo-textarea:focus {
        outline: none;
        border-color: #8B0D31;
        box-shadow: 0 0 0 3px rgba(139, 13, 49, 0.1);
    }
    .seo-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .seo-input-wrap .seo-input {
        padding-right: 44px;
    }
    .seo-eye-btn {
        position: absolute;
        right: 10px;
        background: transparent;
        border: none;
        color: #6b5750;
        cursor: pointer;
        padding: 4px;
        font-size: 14px;
    }
    .seo-help {
        font-size: 11.5px;
        color: #7c675d;
        margin: 5px 0 0 0;
        line-height: 1.45;
    }
    .seo-card-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 18px;
        margin-top: 22px;
        border-top: 1px solid #f0e6da;
    }

    /* Info callout */
    .seo-info-box {
        background: #fff8e8;
        border: 1px solid #e4c399;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
        font-size: 12.5px;
        color: #5c4239;
        line-height: 1.55;
    }
    .seo-info-box strong {
        color: #2b0a0a;
    }

    /* Cities & Authors */
    .seo-chip-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        max-height: 190px;
        overflow-y: auto;
        padding: 4px 0 12px 0;
        margin-bottom: 16px;
        border-bottom: 1px solid #f0e6da;
    }
    .seo-chip {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
        background: #f5f0ea;
        color: #3f2e28;
        border: 1px solid #e5d8ca;
    }
    .seo-chip.is-pilot {
        background: #fef3c7;
        color: #92400e;
        border-color: #fcd34d;
        font-weight: 700;
    }
    .seo-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-bottom: 18px;
    }
    .seo-table th {
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #7c675d;
        padding: 8px 10px;
        border-bottom: 1px solid #eadfd2;
    }
    .seo-table td {
        padding: 10px;
        border-bottom: 1px solid #f5eee6;
        vertical-align: middle;
    }
    .seo-section-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #8B0D31;
        margin: 0 0 12px 0;
    }
</style>

<div class="seo-settings-wrap" x-data="{ tab: 'engine' }">
    {{-- Page Header --}}
    <div class="seo-page-header">
        <div>
            <h1 class="seo-page-title">SEO &amp; Astrology API Settings</h1>
            <p class="seo-page-subtitle">Manage AstrologyAPI credentials, general SEO configuration, Panchang cities, authors, and horoscopes.</p>
        </div>
        <div class="seo-header-actions">
            <form method="POST" action="{{ route('admin.seo.cache.clear') }}" style="margin:0;">
                @csrf
                <button type="submit" class="seo-btn seo-btn-amber">
                    <i class="fas fa-broom"></i> Clear SEO Cache
                </button>
            </form>
            <a href="{{ route('admin.seo.pages.index') }}" class="seo-btn seo-btn-outline">
                &larr; Back to SEO Pages
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="seo-alert seo-alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="seo-alert seo-alert-error">
            <strong>Please fix the following:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Clean Tab Navigation --}}
    <div class="seo-tabs" role="tablist" aria-label="SEO Settings Sections">
        <button type="button" role="tab" id="tab-engine" aria-controls="panel-engine" :aria-selected="tab === 'engine'" class="seo-tab-btn" :class="{ 'is-active': tab === 'engine' }" @click="tab = 'engine'">
            <i class="fas fa-key" aria-hidden="true"></i> Astrology API &amp; Engine
        </button>
        <button type="button" role="tab" id="tab-general" aria-controls="panel-general" :aria-selected="tab === 'general'" class="seo-tab-btn" :class="{ 'is-active': tab === 'general' }" @click="tab = 'general'">
            <i class="fas fa-sliders-h" aria-hidden="true"></i> General &amp; SEO
        </button>
        <button type="button" role="tab" id="tab-locations" aria-controls="panel-locations" :aria-selected="tab === 'locations'" class="seo-tab-btn" :class="{ 'is-active': tab === 'locations' }" @click="tab = 'locations'">
            <i class="fas fa-map-marker-alt" aria-hidden="true"></i> Cities &amp; Authors
        </button>
        <button type="button" role="tab" id="tab-horoscope" aria-controls="panel-horoscope" :aria-selected="tab === 'horoscope'" class="seo-tab-btn" :class="{ 'is-active': tab === 'horoscope' }" @click="tab = 'horoscope'">
            <i class="fas fa-moon" aria-hidden="true"></i> Horoscope Publisher
        </button>
    </div>

    {{-- TAB 1: Astrology API & Engine --}}
    <div id="panel-engine" role="tabpanel" aria-labelledby="tab-engine" x-show="tab === 'engine'">
        <form method="POST" action="{{ route('admin.seo.settings.update') }}" class="seo-card">
            @csrf
            <div class="seo-card-header">
                <div>
                    <h2 class="seo-card-title">Hybrid Astrology Engine (AstrologyAPI + Local Ephemeris)</h2>
                    <p class="seo-card-desc">Credentials are encrypted at rest on the server and never exposed to browsers or the mobile app.</p>
                </div>
                @if($isLiveApi)
                    <span class="seo-badge seo-badge-live">
                        <i class="fas fa-circle" style="font-size:8px;"></i> Live: AstrologyAPI + Fallback
                    </span>
                @else
                    <span class="seo-badge seo-badge-fallback">
                        <i class="fas fa-circle" style="font-size:8px;"></i> Mode: Local Ephemeris Fallback
                    </span>
                @endif
            </div>

            <div class="seo-info-box">
                <strong>How Hybrid Mode Works:</strong>
                When <strong>AstrologyAPI</strong> is selected with valid credentials, live Panchang is fetched once per city &amp; date and cached in Redis + MySQL (past dates cached 30 days to save API credits). If the API is unreachable or missing keys, your built-in <strong>Local Ephemeris</strong> automatically takes over.
                <br>
                <strong>Safe Secret Handling:</strong> Leave any API Key / Token field <em>blank</em> to keep your existing saved value unchanged.
            </div>

            <div class="seo-grid-2">
                @foreach($engineSettings ?? [] as $es)
                    @php
                        $fieldId = 'seo_engine_' . $es['key'];
                        $fieldDesc = $prettyDescriptions[$es['key']] ?? ($es['description'] ?? '');
                    @endphp
                    <div class="seo-field {{ $es['key'] === 'astrology_engine_driver' ? 'seo-col-full' : '' }}" @if($es['is_secret']) x-data="{ show: false }" @endif>
                        <label for="{{ $fieldId }}">
                            <span>{{ $humanizeKey($es['key']) }}</span>
                            <span class="seo-field-key">{{ $es['key'] }}</span>
                            @if($es['is_secret'] && $es['has_saved'])
                                <span class="seo-badge-saved">Saved ({{ $es['value'] }})</span>
                            @endif
                        </label>

                        @if($es['key'] === 'astrology_engine_driver')
                            <select id="{{ $fieldId }}" name="settings[{{ $es['key'] }}]" class="seo-select">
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
                            <div class="seo-input-wrap">
                                <input
                                    id="{{ $fieldId }}"
                                    :type="show ? 'text' : 'password'"
                                    name="settings[{{ $es['key'] }}]"
                                    autocomplete="new-password"
                                    placeholder="{{ $es['has_saved'] ? 'Saved — leave blank to keep unchanged' : 'Enter value' }}"
                                    class="seo-input"
                                >
                                <button type="button" class="seo-eye-btn" @click="show = !show" :aria-label="show ? 'Hide secret' : 'Show secret'" :title="show ? 'Hide' : 'Show'">
                                    <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                                </button>
                            </div>
                        @else
                            <input
                                id="{{ $fieldId }}"
                                type="text"
                                name="settings[{{ $es['key'] }}]"
                                value="{{ $es['value'] }}"
                                placeholder="{{ $es['key'] === 'astrologyapi_base_url' ? 'https://json.astrologyapi.com/v1' : '' }}"
                                class="seo-input"
                            >
                        @endif

                        @if($fieldDesc !== '')
                            <p class="seo-help">{{ $fieldDesc }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="seo-card-footer">
                <span class="seo-card-desc">
                    Mobile app endpoint: <code>/api/v1/panchang/today?city=mumbai</code>
                </span>
                <button type="submit" class="seo-btn seo-btn-primary">
                    <i class="fas fa-save"></i> Save API Settings
                </button>
            </div>
        </form>
    </div>

    {{-- TAB 2: General & SEO Settings --}}
    <div id="panel-general" role="tabpanel" aria-labelledby="tab-general" x-show="tab === 'general'" x-cloak>
        <form method="POST" action="{{ route('admin.seo.settings.update') }}" class="seo-card">
            @csrf
            <div class="seo-card-header">
                <div>
                    <h2 class="seo-card-title">General &amp; SEO Configuration</h2>
                    <p class="seo-card-desc">Domain, indexing controls, app links, and site-wide metadata defaults.</p>
                </div>
            </div>

            @forelse($settingsByGroup as $groupName => $groupItems)
                <div style="margin-bottom:24px;">
                    <h3 class="seo-section-label">{{ ucwords(str_replace(['_', '-'], ' ', $groupName)) }}</h3>
                    <div class="seo-grid-2">
                        @foreach($groupItems as $s)
                            <div class="seo-field {{ $s->key === 'global_noindex' ? 'seo-col-full' : '' }}">
                                <label>
                                    <span>{{ $humanizeKey($s->key) }}</span>
                                    <span class="seo-field-key">{{ $s->key }}</span>
                                </label>
                                @if($s->key === 'global_noindex')
                                    <select
                                        name="settings[{{ $s->key }}]"
                                        class="seo-select"
                                        style="{{ ($s->value === '1' || $s->value === 'true') ? 'border-color:#ef4444;background:#fef2f2;color:#991b1b;font-weight:600;' : 'border-color:#10b981;background:#ecfdf5;color:#065f46;font-weight:600;' }}"
                                    >
                                        <option value="1" @selected($s->value === '1' || $s->value === 'true')>ON — Block Search Indexing (noindex, nofollow + Empty Sitemap)</option>
                                        <option value="0" @selected($s->value === '0' || $s->value === 'false')>OFF — Allow Normal Indexing (Use Per-Page Robots)</option>
                                    </select>
                                @else
                                    <input type="text" name="settings[{{ $s->key }}]" value="{{ $s->value }}" class="seo-input">
                                @endif
                                @if($s->description)
                                    <p class="seo-help">{{ $s->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="seo-card-desc">No additional general SEO settings found.</p>
            @endforelse

            <div class="seo-card-footer">
                <span class="seo-card-desc">Changes apply immediately after saving.</span>
                <button type="submit" class="seo-btn seo-btn-primary">
                    <i class="fas fa-save"></i> Save General Settings
                </button>
            </div>
        </form>
    </div>

    {{-- TAB 3: Cities & Authors --}}
    <div id="panel-locations" role="tabpanel" aria-labelledby="tab-locations" x-show="tab === 'locations'" x-cloak>
        <div class="seo-grid-2">
            {{-- Cities Card --}}
            <div class="seo-card">
                <div class="seo-card-header">
                    <div>
                        <h2 class="seo-card-title">Panchang Cities ({{ $cities->count() }})</h2>
                        <p class="seo-card-desc">Supported cities for web Panchang &amp; mobile API.</p>
                    </div>
                </div>

                <div class="seo-chip-list">
                    @foreach($cities as $c)
                        <span class="seo-chip {{ $c->is_pilot ? 'is-pilot' : '' }}" title="{{ $c->latitude }}, {{ $c->longitude }} ({{ $c->timezone }})">
                            {{ $c->name }}
                        </span>
                    @endforeach
                </div>

                <h3 class="seo-section-label">Add / Update City</h3>
                <form method="POST" action="{{ route('admin.seo.cities.store') }}" class="seo-grid-2" style="gap:12px;">
                    @csrf
                    <div class="seo-field">
                        <label>City Name</label>
                        <input type="text" name="name" required placeholder="e.g. Surat" class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Slug</label>
                        <input type="text" name="slug" required placeholder="e.g. surat" class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>State</label>
                        <input type="text" name="state" placeholder="e.g. Gujarat" class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Timezone</label>
                        <input type="text" name="timezone" value="Asia/Kolkata" required class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Latitude</label>
                        <input type="text" name="latitude" required placeholder="e.g. 21.1702" class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Longitude</label>
                        <input type="text" name="longitude" required placeholder="e.g. 72.8311" class="seo-input">
                    </div>
                    <div class="seo-col-full">
                        <button type="submit" class="seo-btn seo-btn-primary" style="width:100%;">
                            <i class="fas fa-plus"></i> Add / Update City
                        </button>
                    </div>
                </form>
            </div>

            {{-- Authors Card --}}
            <div class="seo-card">
                <div class="seo-card-header">
                    <div>
                        <h2 class="seo-card-title">E-E-A-T Authors &amp; Reviewers ({{ $authors->count() }})</h2>
                        <p class="seo-card-desc">Astrologers and editors credited on SEO content.</p>
                    </div>
                </div>

                <div style="overflow-x:auto;">
                    <table class="seo-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Slug</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($authors as $a)
                                <tr>
                                    <td><strong>{{ $a->name }}</strong></td>
                                    <td style="text-transform:capitalize;color:#6b5750;">{{ $a->role }}</td>
                                    <td style="font-family:ui-monospace,monospace;font-size:11.5px;color:#8f796e;">{{ $a->slug }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="color:#8f796e;text-align:center;">No authors added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h3 class="seo-section-label">Add / Update Author</h3>
                <form method="POST" action="{{ route('admin.seo.authors.store') }}" class="seo-grid-2" style="gap:12px;">
                    @csrf
                    <div class="seo-field">
                        <label>Full Name</label>
                        <input type="text" name="name" required placeholder="e.g. Pt. Sharma" class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Role</label>
                        <select name="role" class="seo-select">
                            <option value="writer">Writer</option>
                            <option value="reviewer">Reviewer</option>
                            <option value="sme">SME</option>
                        </select>
                    </div>
                    <div class="seo-field seo-col-full">
                        <label>Credentials</label>
                        <input type="text" name="credentials" placeholder="e.g. Jyotish Acharya, 15 yrs experience" class="seo-input">
                    </div>
                    <div class="seo-col-full">
                        <button type="submit" class="seo-btn seo-btn-primary" style="width:100%;">
                            <i class="fas fa-user-plus"></i> Add / Update Author
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- TAB 4: Horoscope Publisher --}}
    <div id="panel-horoscope" role="tabpanel" aria-labelledby="tab-horoscope" x-show="tab === 'horoscope'" x-cloak>
        <div class="seo-card">
            <div class="seo-card-header">
                <div>
                    <h2 class="seo-card-title">Publish Horoscope Reading (Auto-Rolling by Date)</h2>
                    <p class="seo-card-desc">
                        Target date format: <code>YYYY-MM-DD</code>. Example: an entry saved for <strong>2027-01-03</strong> shows in <em>Tomorrow</em> today, moves to <em>Today</em> tomorrow, and <em>Yesterday</em> the day after.
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.seo.horoscopes.store') }}">
                @csrf

                <h3 class="seo-section-label">1. Target &amp; Language</h3>
                <div class="seo-grid-3" style="margin-bottom:20px;">
                    <div class="seo-field">
                        <label>Zodiac Sign</label>
                        <select name="sign" class="seo-select">
                            @foreach(['aries','taurus','gemini','cancer','leo','virgo','libra','scorpio','sagittarius','capricorn','aquarius','pisces'] as $sg)
                                <option value="{{ $sg }}">{{ ucfirst($sg) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="seo-field">
                        <label>Period</label>
                        <select name="period" class="seo-select">
                            @foreach(['daily' => 'Daily (Auto-Rolls by Date)','weekly' => 'Weekly','monthly' => 'Monthly','yearly' => 'Yearly'] as $pd => $plbl)
                                <option value="{{ $pd }}">{{ $plbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="seo-field">
                        <label>Category</label>
                        <select name="category" class="seo-select">
                            @foreach(['general','love','career','finance','health'] as $ct)
                                <option value="{{ $ct }}">{{ ucfirst($ct) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="seo-field">
                        <label>Target Date (YYYY-MM-DD)</label>
                        <input type="text" name="period_key" value="{{ now('Asia/Kolkata')->toDateString() }}" placeholder="YYYY-MM-DD" required class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Language</label>
                        <select name="language_id" class="seo-select">
                            @foreach($languages as $lg)
                                <option value="{{ $lg->id }}">{{ $lg->name }} ({{ $lg->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <h3 class="seo-section-label">2. Highlights (Optional)</h3>
                <div class="seo-grid-3" style="margin-bottom:20px;">
                    <div class="seo-field">
                        <label>Headline</label>
                        <input type="text" name="headline" placeholder="Short summary headline" class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Mood</label>
                        <input type="text" name="mood" placeholder="e.g. Focused" class="seo-input">
                    </div>
                    <div class="seo-field">
                        <label>Lucky Number / Color</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                            <input type="text" name="lucky_number" placeholder="No. (3)" class="seo-input">
                            <input type="text" name="lucky_color" placeholder="Gold" class="seo-input">
                        </div>
                    </div>
                </div>

                <h3 class="seo-section-label">3. Predictions</h3>
                <div class="seo-grid-2">
                    <div class="seo-field seo-col-full">
                        <label>Overall Prediction *</label>
                        <textarea name="overview" required rows="3" placeholder="Overall prediction overview..." class="seo-textarea"></textarea>
                    </div>
                    <div class="seo-field">
                        <label>Love Prediction</label>
                        <textarea name="love" rows="2" placeholder="Love prediction (optional)..." class="seo-textarea"></textarea>
                    </div>
                    <div class="seo-field">
                        <label>Career Prediction</label>
                        <textarea name="career" rows="2" placeholder="Career prediction (optional)..." class="seo-textarea"></textarea>
                    </div>
                    <div class="seo-field">
                        <label>Finance Prediction</label>
                        <textarea name="finance" rows="2" placeholder="Finance prediction (optional)..." class="seo-textarea"></textarea>
                    </div>
                    <div class="seo-field">
                        <label>Health Prediction</label>
                        <textarea name="health" rows="2" placeholder="Health prediction (optional)..." class="seo-textarea"></textarea>
                    </div>
                </div>

                <div class="seo-card-footer">
                    <span class="seo-card-desc">Saved readings automatically appear on matching horoscope pages.</span>
                    <button type="submit" class="seo-btn seo-btn-primary">
                        <i class="fas fa-paper-plane"></i> Publish Horoscope Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
