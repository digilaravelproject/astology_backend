@extends('admin.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ $page->exists ? 'Edit SEO Page: ' . $page->page_key : 'Create New SEO Page' }}</h1>
        <p class="text-sm text-gray-500">Editing a slug/path automatically creates a 301 redirect from the old URL.</p>
    </div>
    <a href="{{ route('admin.seo.pages.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold">← Back</a>
</div>

<form method="POST" action="{{ $page->exists ? route('admin.seo.pages.update', $page->id) : route('admin.seo.pages.store') }}" class="space-y-6">
    @csrf
    @if($page->exists) @method('PUT') @endif

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Page Key *</label>
            <input type="text" name="page_key" value="{{ old('page_key', $page->page_key) }}" @if($page->exists) readonly @endif required class="w-full border rounded-lg px-3 py-2 text-sm {{ $page->exists ? 'bg-gray-100' : '' }}">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Page Type *</label>
            <select name="page_type" class="w-full border rounded-lg px-3 py-2 text-sm">
                @foreach(['hub','tool','calculator','panchang','horoscope','kundli','matchmaking','astrologer_category','nakshatra','zodiac','year_hub','resource','static','blog_hub'] as $t)
                    <option value="{{ $t }}" @selected(old('page_type', $page->page_type) === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Template View *</label>
            <input type="text" name="template_view" value="{{ old('template_view', $page->template_view ?: 'seo.templates.page') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Service / Calculator Handler</label>
            <input type="text" name="service_handler" value="{{ old('service_handler', $page->service_handler) }}" placeholder="e.g. name-numerology, panchang" class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Parent Page (Hierarchy / Breadcrumbs)</label>
            <select name="parent_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                <option value="">— None (Top Level) —</option>
                @foreach($parents ?? [] as $parentPage)
                    <option value="{{ $parentPage->id }}" @selected((int) old('parent_id', $page->parent_id) === $parentPage->id)>{{ $parentPage->page_key }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Default Language *</label>
            <select name="default_language_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                @foreach($languages as $lang)
                    <option value="{{ $lang->id }}" @selected((int) old('default_language_id', $page->default_language_id) === $lang->id)>{{ $lang->name }} ({{ $lang->code }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Priority / Robots</label>
            <div class="flex gap-2">
                <select name="priority" class="border rounded-lg px-3 py-2 text-sm w-1/3">
                    @foreach(['P0','P1','P2','P3'] as $p)
                        <option value="{{ $p }}" @selected(old('priority', $page->priority ?: 'P1') === $p)>{{ $p }}</option>
                    @endforeach
                </select>
                <input type="text" name="robots" value="{{ old('robots', $page->robots ?: 'index,follow') }}" class="border rounded-lg px-3 py-2 text-sm w-2/3">
            </div>
        </div>
        <div class="md:col-span-3 flex flex-wrap gap-6 pt-2">
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->exists ? $page->is_active : true))> Active</label>
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_in_sitemap" value="1" @checked(old('is_in_sitemap', $page->exists ? $page->is_in_sitemap : true))> Include in Sitemap</label>
            <div class="flex flex-wrap items-center gap-3 text-sm">
                <span class="font-semibold text-gray-600">Enabled Languages:</span>
                @foreach($languages as $lang)
                    <label class="inline-flex items-center gap-1">
                        <input type="checkbox" name="enabled_language_ids[]" value="{{ $lang->id }}" @checked(in_array($lang->id, $page->enabled_language_ids ?? [$lang->id]))>
                        {{ $lang->name }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Dedicated Page-Level SEO, Sitemap, E-E-A-T & Schema Section -->
    <div class="bg-white rounded-xl p-6 shadow-sm border border-amber-200/80 space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <div>
                <h2 class="text-base font-bold text-gray-800">SEO, Sitemap, E-E-A-T &amp; Schema Settings</h2>
                <p class="text-xs text-gray-500">All settings here reflect live inside the page &lt;head&gt;, XML Sitemap, Author trust bar, and JSON-LD Schema.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">Live Synced</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Sitemap Priority</label>
                <input type="number" step="0.1" min="0.1" max="1.0" name="sitemap_priority" value="{{ old('sitemap_priority', $page->sitemap_priority ?? 0.7) }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Sitemap Changefreq</label>
                <select name="sitemap_changefreq" class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['always','hourly','daily','weekly','monthly','yearly','never'] as $freq)
                        <option value="{{ $freq }}" @selected(old('sitemap_changefreq', $page->sitemap_changefreq ?? 'weekly') === $freq)>{{ ucfirst($freq) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Author (Written By)</label>
                <select name="author_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">— None —</option>
                    @foreach($authors ?? [] as $author)
                        <option value="{{ $author->id }}" @selected((int) old('author_id', $page->author_id) === $author->id)>{{ $author->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Reviewer (E-E-A-T)</label>
                <select name="reviewer_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">— None —</option>
                    @foreach($authors ?? [] as $author)
                        <option value="{{ $author->id }}" @selected((int) old('reviewer_id', $page->reviewer_id) === $author->id)>{{ $author->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-4 pt-1 text-sm">
            <span class="text-xs font-semibold text-gray-600">JSON-LD Schema Types:</span>
            @php $selectedSchemas = old('schema_types', $page->schema_types ?? ['Organization', 'BreadcrumbList']); @endphp
            @foreach(['Organization','BreadcrumbList','WebApplication','MobileApplication'] as $st)
                <label class="inline-flex items-center gap-1.5 text-xs">
                    <input type="checkbox" name="schema_types[]" value="{{ $st }}" @checked(in_array($st, $selectedSchemas, true))>
                    {{ $st }}
                </label>
            @endforeach
        </div>
    </div>

    <!-- Per-Language Editable Slug & Content Tabs -->
    <div x-data="{ tab: {{ $languages->first()?->id ?? 1 }} }" class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex border-b border-gray-100 px-4 pt-3 gap-2 overflow-x-auto">
            @foreach($languages as $lang)
                <button type="button" @click="tab = {{ $lang->id }}" :class="tab === {{ $lang->id }} ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-semibold border-b-2 rounded-t-lg whitespace-nowrap">
                    {{ $lang->name }} ({{ strtoupper($lang->code) }})
                </button>
            @endforeach
        </div>
        @foreach($languages as $lang)
            @php $tr = $page->exists ? $page->translations->firstWhere('language_id', $lang->id) : null; @endphp
            <div x-show="tab === {{ $lang->id }}" class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Full URL Path (Editable Slug)</label>
                        <input type="text" name="translations[{{ $lang->id }}][full_path]" value="{{ $tr?->full_path }}" placeholder="e.g. {{ $lang->code === 'en' ? 'panchang/today' : $lang->code . '/panchang/today' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                        <select name="translations[{{ $lang->id }}][status]" class="w-full border rounded-lg px-3 py-2 text-sm">
                            <option value="published" @selected(($tr?->status ?? 'published') === 'published')>Published</option>
                            <option value="draft" @selected(($tr?->status ?? '') === 'draft')>Draft (falls back to default language)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Title</label>
                        <input type="text" name="translations[{{ $lang->id }}][title]" value="{{ $tr?->title }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">H1 Heading</label>
                        <input type="text" name="translations[{{ $lang->id }}][h1]" value="{{ $tr?->h1 }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Subtitle (Shown under H1)</label>
                        <input type="text" name="translations[{{ $lang->id }}][subtitle]" value="{{ $tr?->subtitle }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>

                <!-- Per-Language Dedicated SEO Meta & Custom Schema Box -->
                <div class="p-4 rounded-xl bg-amber-50/60 border border-amber-200/80 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-900">SEO Meta &amp; Structured Data ({{ strtoupper($lang->code) }})</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Meta Title (supports {date})</label>
                            <input type="text" name="translations[{{ $lang->id }}][meta_title]" value="{{ $tr?->meta_title }}" class="w-full bg-white border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Canonical URL Override (optional)</label>
                            <input type="text" name="translations[{{ $lang->id }}][canonical_override]" value="{{ $tr?->canonical_override }}" placeholder="Leave blank for self-canonical" class="w-full bg-white border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Meta Description (max 160 chars recommended)</label>
                            <textarea name="translations[{{ $lang->id }}][meta_description]" rows="2" class="w-full bg-white border rounded-lg px-3 py-2 text-sm">{{ $tr?->meta_description }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">HowTo Steps JSON (optional)</label>
                            <textarea name="translations[{{ $lang->id }}][howto_steps_raw]" rows="2" placeholder='[{"name":"Step 1","text":"..."}]' class="w-full bg-white border rounded-lg px-3 py-2 font-mono text-xs">{{ $tr?->howto_steps_json ? json_encode($tr->howto_steps_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '' }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Custom JSON-LD Schema (optional)</label>
                            <textarea name="translations[{{ $lang->id }}][custom_schema_raw]" rows="2" placeholder='{"@context":"https://schema.org","@type":"Article",...}' class="w-full bg-white border rounded-lg px-3 py-2 font-mono text-xs">{{ $tr?->custom_schema_json ? json_encode($tr->custom_schema_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '' }}</textarea>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Intro HTML</label>
                    <textarea name="translations[{{ $lang->id }}][intro_html]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $tr?->intro_html }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Long-Form SEO Body HTML</label>
                    <textarea name="translations[{{ $lang->id }}][body_html]" rows="6" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $tr?->body_html }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">FAQs JSON ([{"q":"...","a":"..."}])</label>
                    <textarea name="translations[{{ $lang->id }}][faqs_raw]" rows="3" class="w-full border rounded-lg px-3 py-2 font-mono text-xs">{{ $tr?->faqs_json ? json_encode($tr->faqs_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '' }}</textarea>
                </div>
            </div>
        @endforeach
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg font-semibold hover:opacity-90">Save SEO Page</button>
    </div>
</form>
@endsection
