@extends('admin.layouts.app')

@section('content')
@php
    $isEdit = isset($blog) && $blog->id;
    $existingImageUrl = $isEdit && $blog->blog_image ? $blog->blog_image_url : '';
    $typeOptions = collect(\App\Models\Blog::categories())
        ->map(fn ($c) => ['value' => $c['slug'], 'label' => $c['label'], 'icon' => $c['icon']])
        ->values()
        ->all();
    $rawTypeValue = (string) old('type', $blog->type ?? 'vedic');
    $currentTypeValue = collect($typeOptions)->contains('value', $rawTypeValue) ? $rawTypeValue : 'vedic';
    $languageOptions = $languages->map(fn ($l) => ['value' => (string) $l->id, 'label' => "{$l->name} (" . strtoupper($l->code) . ')'])->values()->all();
    $robotsOptions = collect(\App\Models\Blog::ROBOTS_OPTIONS)->map(fn ($label, $value) => ['value' => $value, 'label' => $label])->values()->all();

    $editorConfig = [
        'isEdit' => $isEdit,
        'title' => (string) old('title', $blog->title ?? ''),
        'slug' => (string) old('slug', $blog->slug ?? ''),
        'subtitle' => (string) old('subtitle', $blog->subtitle ?? ''),
        'tldr' => (string) old('tldr', $blog->tldr ?? ''),
        'content' => (string) old('content', $blog->content ?? ''),
        'type' => $currentTypeValue,
        'languageId' => (string) old('language_id', $blog->language_id ?? ''),
        'robots' => (string) old('robots', $blog->robots ?? 'index,follow'),
        'primaryKeyword' => (string) old('primary_keyword', $blog->primary_keyword ?? ''),
        'metaTitle' => (string) old('meta_title', $blog->meta_title ?? ''),
        'metaDescription' => (string) old('meta_description', $blog->meta_description ?? ''),
        'canonicalUrl' => (string) old('canonical_url', $blog->canonical_url ?? ''),
        'imageAlt' => (string) old('image_alt', $blog->image_alt ?? ''),
        'existingImageUrl' => $existingImageUrl,
        'tags' => array_values(old('blog_tags', $blog->blog_tags ?? [])),
        'metaKeywords' => array_values(old('meta_keywords', $blog->meta_keywords ?? [])),
        'faqs' => array_values(old('faqs', $blog->faqs ?? [])),
        'status' => (string) old('is_active', $isEdit ? ($blog->is_active ? '1' : '0') : '1'),
        'uploadUrl' => route('admin.blogs.upload-image'),
        'csrfToken' => csrf_token(),
        'types' => $typeOptions,
        'languages' => $languageOptions,
        'robotsList' => $robotsOptions,
    ];
@endphp

<style>
    .blog-editor-wrap,
    .blog-editor-wrap > div {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    /* Strip NicEdit's hardcoded sharp outer wrapper border that creates double corners */
    .blog-editor-wrap > div {
        border: none !important;
        background: transparent !important;
        border-radius: 0 0 12px 12px !important;
    }
    .blog-editor-wrap > div:has(.nicEdit-panelContain) {
        border-radius: 12px 12px 0 0 !important;
    }
    .nicEdit-panelContain {
        position: sticky !important;
        top: 68px !important;
        z-index: 20 !important;
        width: 100% !important;
        box-sizing: border-box !important;
        border: 1px solid #d1d5db !important;
        border-bottom: 1px solid #e5e7eb !important;
        border-radius: 12px 12px 0 0 !important;
        background: #f9fafb !important;
        padding: 8px 10px !important;
        box-shadow: 0 2px 8px rgba(17, 24, 39, 0.05) !important;
        overflow: visible !important;
    }
    .nicEdit-panel {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 3px 3px !important;
        width: 100% !important;
        margin: 0 !important;
        overflow: visible !important;
    }
    .nicEdit-buttonContain {
        margin: 0 !important;
        padding: 0 !important;
        float: none !important;
        width: 26px !important;
        height: 26px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 auto !important;
    }
    .nicEdit-buttonContain > div {
        width: 26px !important;
        height: 26px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 6px !important;
        border: 1px solid #e5e7eb !important;
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        transition: all 0.15s ease !important;
    }
    .nicEdit-buttonContain > div:hover {
        border-color: #8B0D31 !important;
        background: #fff5f7 !important;
    }
    .nicEdit-button {
        margin: 0 !important;
        padding: 0 !important;
    }
    .sp-thin-scroll {
        scrollbar-width: thin;
        scrollbar-color: #d1d5db transparent;
    }
    .sp-thin-scroll::-webkit-scrollbar {
        width: 5px;
    }
    .sp-thin-scroll::-webkit-scrollbar-track {
        background: transparent;
        margin: 8px 0;
    }
    .sp-thin-scroll::-webkit-scrollbar-thumb {
        background-color: #d1d5db;
        border-radius: 999px;
    }
    .sp-thin-scroll::-webkit-scrollbar-thumb:hover {
        background-color: #9ca3af;
    }
    .sp-fmt-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        margin-left: 2px;
        flex: 0 0 auto;
    }
    .sp-fmt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        height: 26px;
        min-width: 96px;
        padding: 0 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #1f2937;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sp-fmt-btn:hover { border-color: #8B0D31; color: #8B0D31; }
    .sp-fmt-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        min-width: 145px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 12px 28px -8px rgba(17, 24, 39, 0.22);
        padding: 4px;
        z-index: 60;
        display: none;
    }
    .sp-fmt-menu.open { display: block; }
    .sp-fmt-menu button {
        width: 100%;
        text-align: left;
        padding: 6px 10px;
        border-radius: 7px;
        border: none;
        background: transparent;
        color: #1f2937;
        cursor: pointer;
        display: block;
    }
    .sp-fmt-menu button:hover { background: #fff5f7; color: #8B0D31; }
    .sp-tb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 26px;
        padding: 0 9px;
        margin-left: 2px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #1f2937;
        cursor: pointer;
        flex: 0 0 auto;
        transition: all 0.15s ease;
    }
    .sp-tb-btn-img { border-color: rgba(139, 13, 49, 0.35); background: #fff5f7; color: #8B0D31; }
    .sp-tb-btn-img:hover { background: #8B0D31; color: #ffffff; }
    .sp-tb-btn-tbl { border-color: #f59e0b; background: #fffbeb; color: #92400e; }
    .sp-tb-btn-tbl:hover { background: #d97706; color: #ffffff; border-color: #d97706; }
    @media (max-width: 640px) {
        .nicEdit-panelContain { top: 60px !important; padding: 6px !important; }
        .nicEdit-panel { gap: 4px !important; }
        .sp-tb-btn { padding: 0 8px; }
    }
    .nicEdit-main {
        width: 100% !important;
        box-sizing: border-box !important;
        border: 1px solid #d1d5db !important;
        border-top: none !important;
        border-radius: 0 0 12px 12px !important;
        background: #ffffff !important;
        padding: 16px !important;
        min-height: 360px !important;
        max-height: 70vh !important;
        overflow-y: auto !important;
        scrollbar-width: thin;
        scrollbar-color: #d1d5db transparent;
        margin: 0 !important;
        font-family: inherit !important;
        font-size: 14px !important;
        line-height: 1.7 !important;
        color: #1f2937 !important;
        outline: none !important;
        overflow-wrap: anywhere !important;
    }
    .nicEdit-main::-webkit-scrollbar { width: 6px; }
    .nicEdit-main::-webkit-scrollbar-track { background: transparent; }
    .nicEdit-main::-webkit-scrollbar-thumb { background-color: #d1d5db; border-radius: 999px; }
    .nicEdit-main::-webkit-scrollbar-thumb:hover { background-color: #9ca3af; }
    .nicEdit-main:focus {
        border-color: #8B0D31 !important;
        box-shadow: 0 0 0 3px rgba(139, 13, 49, 0.12) !important;
    }
    .nicEdit-main h1 { font-size: 1.75rem; font-weight: 700; margin: 1.25rem 0 0.6rem; color: #111827; line-height: 1.25; }
    .nicEdit-main h2 { font-size: 1.35rem; font-weight: 700; margin: 1.1rem 0 0.5rem; color: #111827; line-height: 1.3; }
    .nicEdit-main h3 { font-size: 1.125rem; font-weight: 600; margin: 0.9rem 0 0.4rem; color: #1f2937; line-height: 1.35; }
    .nicEdit-main h4 { font-size: 1rem; font-weight: 600; margin: 0.8rem 0 0.35rem; color: #1f2937; line-height: 1.4; }
    .nicEdit-main h5 { font-size: 0.92rem; font-weight: 600; margin: 0.7rem 0 0.3rem; color: #374151; line-height: 1.4; }
    .nicEdit-main h6 { font-size: 0.85rem; font-weight: 600; margin: 0.65rem 0 0.25rem; color: #4b5563; line-height: 1.4; text-transform: uppercase; letter-spacing: 0.03em; }
    .nicEdit-main blockquote { margin: 0.9rem 0; padding: 0.6rem 0.9rem; border-left: 3px solid #D1A167; background: rgba(209, 161, 103, 0.08); border-radius: 0 8px 8px 0; font-style: italic; color: #374151; }
    .nicEdit-main p { margin-bottom: 0.75rem; }
    .nicEdit-main ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 0.75rem; }
    .nicEdit-main ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 0.75rem; }
    .nicEdit-main a { color: #8B0D31; text-decoration: underline; }
    .nicEdit-main figure { margin: 1rem auto; position: relative; transition: box-shadow 0.15s ease; border-radius: 10px; }
    .nicEdit-main figure.sp-img-selected,
    .nicEdit-main img.sp-img-selected { outline: 2.5px solid #8B0D31; outline-offset: 3px; cursor: pointer; }
    .nicEdit-main figure img { display: block; width: 100%; max-width: 100%; height: auto; border-radius: 10px; cursor: pointer; }
    .nicEdit-main figcaption { font-size: 12px; color: #4b5563; margin-top: 6px; text-align: center; }
    .nicEdit-main .sp-img-sm { width: 35%; max-width: 100%; }
    .nicEdit-main .sp-img-md { width: 55%; max-width: 100%; }
    .nicEdit-main .sp-img-lg { width: 80%; max-width: 100%; }
    .nicEdit-main .sp-img-full { width: 100%; }
    .nicEdit-main .sp-align-left { margin-left: 0; margin-right: auto; }
    .nicEdit-main .sp-align-center { margin-left: auto; margin-right: auto; }
    .nicEdit-main .sp-align-right { margin-left: auto; margin-right: 0; }
    .nicEdit-main table { width: 100%; border-collapse: collapse; margin: 1rem 0; font-size: 13.5px; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; }
    .nicEdit-main th { background: #fdf6ec; color: #1f2937; font-weight: 600; text-align: left; padding: 10px 12px; border: 1px solid #e5e7eb; }
    .nicEdit-main td { padding: 9px 12px; border: 1px solid #e5e7eb; vertical-align: top; color: #374151; }
    .nicEdit-main tbody tr:nth-child(even) td { background: #fafafa; }
    .nicEdit-main blockquote { margin: 1rem 0; padding: 0.75rem 1rem; border-left: 3px solid #D1A167; background: #fffbf2; border-radius: 0 8px 8px 0; }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
    }
    @keyframes spFormShimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
    .sp-skeleton {
        background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
        background-size: 200% 100%;
        animation: spFormShimmer 1.3s ease-in-out infinite;
    }
</style>

<script id="blog-editor-config" type="application/json">{!! json_encode($editorConfig, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>

<div x-data="blogFormEditor()" x-init="init()" @keydown.escape.window="openType = false; openLang = false; openRobots = false; showImgModal = false" class="max-w-7xl mx-auto">

    <!-- Accessible Toast Notification -->
    <div x-show="toast.show" x-cloak x-transition role="status" aria-live="polite"
         class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl px-4 py-3 shadow-xl border text-sm font-medium flex items-center gap-2.5"
         :class="toast.type === 'error' ? 'bg-red-600 text-white border-red-700' : 'bg-gray-900 text-white border-gray-800'">
        <i class="fas" :class="toast.type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle text-emerald-400'"></i>
        <span x-text="toast.message"></span>
        <button type="button" @click="toast.show = false" aria-label="Dismiss notification" class="ml-2 opacity-75 hover:opacity-100 cursor-pointer"><i class="fas fa-times text-xs"></i></button>
    </div>

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-gray-200">
        <div class="min-w-0">
            <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:underline mb-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 rounded">
                <i class="fas fa-arrow-left text-xs"></i> Back to All Blogs
            </a>
            <h1 class="text-2xl font-bold text-gray-900 leading-snug tracking-tight">
                {{ $isEdit ? 'Edit SEO Blog Post' : 'Create SEO Blog Post' }}
            </h1>
            <p class="text-sm text-gray-500 mt-1">Write, format, and publish your blog post.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <button type="button" @click="submitWithStatus('0')" :disabled="isSubmitting"
                class="h-10 px-4 inline-flex items-center gap-2 bg-white border border-gray-300 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 disabled:opacity-60 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 transition cursor-pointer">
                <i class="fas" :class="isSubmitting && pendingStatus === '0' ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                <span x-text="isSubmitting && pendingStatus === '0' ? 'Saving...' : 'Save Draft'"></span>
            </button>
            <button type="button" @click="submitWithStatus('1')" :disabled="isSubmitting"
                class="h-10 px-5 inline-flex items-center gap-2 bg-primary text-white text-sm font-semibold rounded-xl hover:opacity-90 disabled:opacity-60 disabled:cursor-not-allowed shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 transition cursor-pointer">
                <i class="fas" :class="isSubmitting && pendingStatus === '1' ? 'fa-spinner fa-spin' : 'fa-paper-plane'"></i>
                <span x-text="isSubmitting && pendingStatus === '1' ? 'Publishing...' : '{{ $isEdit ? 'Update & Publish' : 'Publish Blog' }}'"></span>
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <div class="font-semibold mb-1">Please fix the following errors:</div>
            <ul class="list-disc pl-5 space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form x-ref="blogForm" id="blogForm"
          action="{{ $isEdit ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="is_active" :value="status">
        <input type="hidden" name="type" :value="type">
        <input type="hidden" name="language_id" :value="languageId">
        <input type="hidden" name="robots" :value="robots">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- Left Main Column (2/3) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- 1. Article Identity -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="fas fa-heading text-primary mr-2"></i> 1. Title, URL Slug &amp; Summary
                        </h2>
                        <span class="text-[11px] text-gray-400"><span class="text-red-500">*</span> Required</span>
                    </div>

                    <!-- Title H1 -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="blog-title" class="text-xs font-semibold text-gray-700">Blog Title <span class="text-red-500">*</span></label>
                            <span class="text-[11px] font-semibold" :class="title.length >= 45 && title.length <= 60 ? 'text-emerald-600' : (title.length > 60 ? 'text-rose-600' : 'text-gray-400')">
                                <span x-text="title.length">0</span> / 60 chars
                            </span>
                        </div>
                        <input id="blog-title" type="text" name="title" x-model="title" @input="onTitleInput(); markDirty()" required
                               @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                               placeholder="e.g. Mangal Dosha Remedies: 7 Simple Vedic Steps"
                               class="w-full rounded-xl border @error('title') border-red-400 @else border-gray-300 @enderror px-4 py-2.5 text-sm font-medium text-gray-900 placeholder:text-gray-500 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                        @error('title') <p id="title-error" class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Auto Slug (smart 5-word limit + full visibility) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="blog-slug" class="text-xs font-semibold text-gray-700">Page Link (Slug) <span class="text-gray-400 font-normal">(3–5 words recommended)</span></label>
                            <button type="button" @click="regenerateSlug()" class="text-[11px] font-semibold text-primary hover:underline cursor-pointer">
                                <i class="fas fa-sync-alt mr-0.5"></i> Regenerate
                            </button>
                        </div>
                        <div class="flex items-center rounded-xl border border-gray-300 bg-gray-50 overflow-hidden focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                            <span class="px-3 py-2.5 text-xs text-gray-500 bg-gray-100 border-r border-gray-200 whitespace-nowrap shrink-0">/blogs/</span>
                            <input id="blog-slug" type="text" name="slug" x-model="slug" @input="slugTouched = true"
                                   placeholder="mangal-dosha-remedies"
                                   class="flex-1 min-w-0 bg-white px-3 py-2.5 text-xs font-semibold text-gray-800 outline-none">
                            <span class="px-3 text-xs font-semibold whitespace-nowrap shrink-0" :class="slugWordCount() >= 2 && slugWordCount() <= 6 ? 'text-emerald-600' : 'text-amber-600'" x-text="slugWordCount() + ' words'"></span>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-1 truncate" x-text="'Preview: https://suryapathkundli.com/blogs/' + (slug || 'your-slug')"></p>
                    </div>

                    <!-- Subtitle (multi-line textarea with word & char counter) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="blog-subtitle" class="text-xs font-semibold text-gray-700">Short Summary / Subtitle <span class="text-gray-400 font-normal">(recommended: 15–30 words)</span></label>
                            <span class="text-xs font-medium" :class="subtitle.length > 240 ? 'text-amber-600' : 'text-gray-400'">
                                <span x-text="wordCountOf(subtitle)">0</span> words · <span x-text="subtitle.length">0</span> / 255 chars
                            </span>
                        </div>
                        <textarea id="blog-subtitle" name="subtitle" rows="3" maxlength="255" x-model="subtitle"
                                  x-init="$nextTick(() => { $el.style.height = 'auto'; $el.style.height = Math.max(88, $el.scrollHeight) + 'px'; })"
                                  @input="$el.style.height = 'auto'; $el.style.height = Math.max(88, $el.scrollHeight) + 'px'; markDirty()"
                                  placeholder="Brief 1–2 sentence hook shown on blog cards..."
                                  class="w-full min-h-[88px] overflow-hidden resize-none rounded-xl border border-gray-300 px-4 py-2.5 text-sm leading-relaxed text-gray-800 placeholder:text-gray-400 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"></textarea>
                    </div>

                    <!-- TL;DR Answer-First Block (auto-growing textarea, zero scrollbar overflow) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="blog-tldr" class="text-xs font-semibold text-gray-700">Quick Summary / Key Answer <span class="text-gray-400 font-normal">(35–60 words recommended)</span></label>
                            <span class="text-xs font-medium" :class="wordCountOf(tldr) >= 25 && wordCountOf(tldr) <= 70 ? 'text-emerald-600' : 'text-gray-400'">
                                <span x-text="wordCountOf(tldr)">0</span> words
                            </span>
                        </div>
                        <div class="rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition">
                            <textarea id="blog-tldr" name="tldr" rows="4" x-model="tldr" @input="markDirty()"
                                      placeholder="Direct answer to the reader's core question including your primary keyword naturally..."
                                      class="sp-thin-scroll block w-full h-[120px] overflow-y-auto resize-none border-0 bg-transparent px-4 py-2.5 text-sm leading-relaxed text-gray-800 placeholder:text-gray-400 outline-none"></textarea>
                        </div>
                    </div>

                    <!-- Custom Dropdowns: Type, Language + Author + Published Date (spacious 2x2 grid) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Custom Category Dropdown -->
                        <div class="relative" @click.outside="openType = false">
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                            <button type="button" aria-haspopup="listbox" :aria-expanded="openType" @click="openType = !openType; openLang = false; openRobots = false"
                                    class="w-full h-10 flex items-center justify-between rounded-xl border border-gray-300 bg-white px-3.5 text-sm text-gray-800 hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 transition cursor-pointer">
                                <span x-text="labelFor(types, type, 'Select Category')"></span>
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform" :class="openType ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="openType" x-cloak x-transition role="listbox"
                                 class="sp-thin-scroll absolute z-40 mt-1.5 w-full max-h-64 overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl p-1.5 space-y-0.5">
                                <template x-for="opt in types" :key="opt.value">
                                    <button type="button" role="option" :aria-selected="type === opt.value" @click="type = opt.value; openType = false; markDirty()"
                                            :class="type === opt.value ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full h-9 rounded-lg flex items-center justify-between px-3 text-sm text-left transition cursor-pointer">
                                        <span class="flex items-center gap-2 truncate">
                                            <i x-show="opt.icon" class="fas text-xs opacity-75 w-4 text-center" :class="opt.icon"></i>
                                            <span class="truncate" x-text="opt.label"></span>
                                        </span>
                                        <i x-show="type === opt.value" class="fas fa-check text-xs shrink-0"></i>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Custom Language Dropdown -->
                        <div class="relative" @click.outside="openLang = false">
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Language <span class="text-red-500">*</span></label>
                            <button type="button" aria-haspopup="listbox" :aria-expanded="openLang" @click="openLang = !openLang; openType = false; openRobots = false"
                                    class="w-full h-10 flex items-center justify-between rounded-xl border border-gray-300 bg-white px-3.5 text-sm text-gray-800 hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 transition cursor-pointer">
                                <span class="truncate" x-text="labelFor(languages, languageId, 'Select Language')"></span>
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform" :class="openLang ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="openLang" x-cloak x-transition role="listbox"
                                 class="absolute z-40 mt-1.5 w-full rounded-xl border border-gray-200 bg-white shadow-xl p-1.5 space-y-0.5 max-h-60 overflow-y-auto overflow-x-hidden">
                                <template x-for="opt in languages" :key="opt.value">
                                    <button type="button" role="option" :aria-selected="languageId === opt.value" @click="languageId = opt.value; openLang = false; markDirty()"
                                            :class="languageId === opt.value ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full h-9 rounded-lg flex items-center justify-between px-3 text-sm text-left transition cursor-pointer">
                                        <span class="truncate" x-text="opt.label"></span>
                                        <i x-show="languageId === opt.value" class="fas fa-check text-xs shrink-0"></i>
                                    </button>
                                </template>
                            </div>
                            @error('language_id') <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Author -->
                        <div>
                            <label for="blog-author" class="block text-xs font-semibold text-gray-700 mb-1.5">Author</label>
                            <input id="blog-author" type="text" name="author" value="{{ old('author', $blog->author ?? '') }}"
                                   placeholder="Acharya Prem"
                                   class="w-full h-10 rounded-xl border border-gray-300 px-3.5 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                        </div>

                        <!-- Published Date (Custom Flatpickr Calendar, defaults to today) -->
                        <div>
                            <label for="blog-published-at" class="block text-xs font-semibold text-gray-700 mb-1.5">Publish Date</label>
                            <div class="relative">
                                <input id="blog-published-at" type="text" name="published_at" readonly
                                       value="{{ old('published_at', optional($blog->published_at)->format('Y-m-d') ?? now('Asia/Kolkata')->format('Y-m-d')) }}"
                                       placeholder="Select publish date"
                                       class="w-full h-10 cursor-pointer rounded-xl border border-gray-300 bg-white pl-3.5 pr-10 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                                <i class="far fa-calendar-alt text-primary pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-sm"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Rich Text Content Editor (nicEdit.js) -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="fas fa-align-left text-primary mr-2"></i> 2. Article Content
                        </h2>
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span x-show="draftSavedLabel" x-cloak class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600" x-text="draftSavedLabel"></span>
                            <span><strong class="text-gray-800" x-text="stats.words">0</strong> words</span>
                            <span>•</span>
                            <span><strong class="text-gray-800" x-text="stats.readMins">0</strong> min read</span>
                            <span>•</span>
                            <span><strong class="text-gray-800" x-text="stats.h2">0</strong> headings</span>
                        </div>
                    </div>

                    <!-- Local Draft Restore Banner -->
                    <div x-show="pendingDraft" x-cloak x-transition
                         class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900">
                        <span class="inline-flex items-center gap-2">
                            <i class="fas fa-history text-amber-600"></i>
                            <span>Unsaved local draft found<span x-show="pendingDraft && pendingDraft.savedAt" x-text="' (' + new Date(pendingDraft.savedAt).toLocaleString() + ')'"></span>.</span>
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="restoreDraft()"
                                    class="px-2.5 py-1 rounded-lg bg-amber-600 text-white font-semibold hover:bg-amber-700 cursor-pointer">Restore</button>
                            <button type="button" @click="discardDraft()"
                                    class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-amber-800 font-semibold hover:bg-amber-100 cursor-pointer">Discard</button>
                        </div>
                    </div>

                    <!-- Floating Text Selection Format Bar (appears right above highlighted text!) -->
                    <div x-show="textBarVisible" x-cloak x-transition.opacity.duration.120ms
                         x-ref="textFloatingBar"
                         :style="'position:fixed; z-index:46; top:' + textBarPos.top + 'px; left:' + textBarPos.left + 'px; transform:translateX(-50%);'"
                         @mousedown.prevent
                         @keydown.escape.window="textBarVisible = false"
                         role="toolbar" aria-label="Quick text formatting"
                         class="flex flex-wrap sm:flex-nowrap items-center justify-center gap-1 rounded-xl border border-gray-200 bg-white/95 backdrop-blur-md shadow-2xl px-2 py-1.5 text-xs whitespace-nowrap max-w-[96vw]">
                        <button type="button" @click="applyInlineCmd('bold')" title="Bold" aria-label="Bold"
                                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-800 font-bold hover:border-primary hover:text-primary cursor-pointer shrink-0">B</button>
                        <button type="button" @click="applyInlineCmd('italic')" title="Italic" aria-label="Italic"
                                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-800 italic hover:border-primary hover:text-primary cursor-pointer shrink-0">I</button>
                        <button type="button" @click="applyInlineCmd('underline')" title="Underline" aria-label="Underline"
                                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-800 underline hover:border-primary hover:text-primary cursor-pointer shrink-0">U</button>
                        <span class="mx-0.5 text-gray-300">|</span>
                        <template x-for="qf in [{tag:'p',label:'P'},{tag:'h1',label:'H1'},{tag:'h2',label:'H2'},{tag:'h3',label:'H3'},{tag:'h4',label:'H4'},{tag:'h5',label:'H5'},{tag:'h6',label:'H6'},{tag:'blockquote',label:'Quote'}]" :key="qf.tag">
                            <button type="button" @click="applyQuickFormat(qf.tag)" :title="'Format as ' + qf.label"
                                    class="h-7 px-1.5 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-700 font-semibold hover:border-primary hover:text-primary cursor-pointer shrink-0"
                                    x-text="qf.label"></button>
                        </template>
                        <span class="mx-0.5 text-gray-300">|</span>
                        <button type="button" @click="applyQuickLink()" title="Add Link" aria-label="Add link"
                                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-700 hover:border-primary hover:text-primary cursor-pointer shrink-0">
                            <i class="fas fa-link text-[11px]"></i>
                        </button>
                        <button type="button" @click="textBarVisible = false" title="Close" aria-label="Close formatting bar"
                                class="h-7 w-7 inline-flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 cursor-pointer shrink-0">
                            <i class="fas fa-times text-[11px]"></i>
                        </button>
                    </div>

                    <!-- Floating Selected Image Control Bar (appears right above the clicked image!) -->
                    <div x-show="selectedImgNode" x-cloak x-transition.opacity.duration.120ms
                         x-ref="imgFloatingBar"
                         :style="'position:fixed; z-index:45; top:' + imgBarPos.top + 'px; left:' + imgBarPos.left + 'px; transform:translateX(-50%);'"
                         @keydown.escape.window="clearSelectedImg()"
                         class="flex flex-wrap items-center justify-center gap-1.5 rounded-xl border border-gray-200 bg-white/95 backdrop-blur-md shadow-2xl px-2.5 py-2 text-xs max-w-[94vw]">
                        <span class="font-semibold text-primary px-1 hidden sm:inline"><i class="fas fa-image"></i></span>
                        <template x-for="sz in [{k:'sm',l:'S'},{k:'md',l:'M'},{k:'lg',l:'L'},{k:'full',l:'XL'}]" :key="sz.k">
                            <button type="button" @click="setSelectedImgSize(sz.k)" :title="'Resize: ' + sz.l"
                                    class="h-7 min-w-[28px] px-2 rounded-lg font-semibold border transition cursor-pointer"
                                    :class="selectedImgSize === sz.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'"
                                    x-text="sz.l"></button>
                        </template>
                        <span class="mx-0.5 text-gray-300">|</span>
                        <template x-for="al in [{k:'left',i:'fa-align-left',t:'Align Left'},{k:'center',i:'fa-align-center',t:'Align Center'},{k:'right',i:'fa-align-right',t:'Align Right'}]" :key="al.k">
                            <button type="button" @click="setSelectedImgAlign(al.k)" :title="al.t"
                                    class="h-7 w-7 inline-flex items-center justify-center rounded-lg border transition cursor-pointer"
                                    :class="selectedImgAlign === al.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'">
                                <i class="fas text-[11px]" :class="al.i"></i>
                            </button>
                        </template>
                        <span class="mx-0.5 text-gray-300">|</span>
                        <button type="button" @click="moveSelectedImg(-1)" title="Move image up"
                                class="h-7 px-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 font-semibold hover:border-primary cursor-pointer">
                            <i class="fas fa-arrow-up text-[10px]"></i>
                        </button>
                        <button type="button" @click="moveSelectedImg(1)" title="Move image down"
                                class="h-7 px-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 font-semibold hover:border-primary cursor-pointer">
                            <i class="fas fa-arrow-down text-[10px]"></i>
                        </button>
                        <button type="button" @click="removeSelectedImg()" title="Remove image"
                                class="h-7 px-2 rounded-lg bg-red-50 border border-red-200 text-red-700 font-semibold hover:bg-red-100 cursor-pointer">
                            <i class="fas fa-trash-alt text-[10px]"></i>
                        </button>
                        <button type="button" @click="clearSelectedImg()" title="Close"
                                class="h-7 w-7 inline-flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 cursor-pointer">
                            <i class="fas fa-times text-[11px]"></i>
                        </button>
                    </div>

                    <div class="relative min-h-[380px]">
                        <div x-show="!editorReady" aria-busy="true" aria-label="Loading editor" class="absolute inset-0 z-10 rounded-xl border border-gray-200 p-4 space-y-3 bg-white">
                            <div class="h-8 w-full rounded-lg sp-skeleton"></div>
                            <div class="h-4 w-5/6 rounded sp-skeleton"></div>
                            <div class="h-4 w-2/3 rounded sp-skeleton"></div>
                            <div class="h-4 w-4/5 rounded sp-skeleton"></div>
                            <div class="h-48 w-full rounded-lg sp-skeleton"></div>
                        </div>
                        <div class="blog-editor-wrap w-full">
                            <textarea id="blog-content" name="content" rows="16" class="w-full rounded-xl border border-gray-300 p-4 text-sm">{{ old('content', $blog->content ?? '') }}</textarea>
                        </div>
                    </div>
                    <p class="text-[11px] text-gray-400">
                        Tip: Click where you want an image or table, then use <strong>Insert Image</strong> / <strong>Insert Table</strong>. Click any inserted image to resize (S/M/L/XL), align, or move it up/down.
                    </p>
                </div>

                <!-- 3. Structured AEO FAQ Builder -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-3">
                        <div>
                            <h2 class="text-sm font-bold text-gray-800">
                                <i class="fas fa-question-circle text-primary mr-2"></i> 3. Frequently Asked Questions <span class="text-xs font-normal text-gray-400">(5 short Q&amp;As recommended)</span>
                            </h2>
                        </div>
                        <button type="button" @click="addFaq()"
                                class="px-3 py-1.5 rounded-lg bg-primary/10 text-primary text-xs font-semibold hover:bg-primary/20 transition cursor-pointer">
                            <i class="fas fa-plus mr-1"></i> Add FAQ
                        </button>
                    </div>

                    <div class="space-y-3" x-show="faqs.length > 0">
                        <template x-for="(faq, idx) in faqs" :key="idx">
                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold text-gray-500" x-text="'FAQ #' + (idx + 1)"></span>
                                    <div class="flex items-center gap-3">
                                        <span class="text-[11px] font-semibold" :class="wordCountOf(faq.answer) <= 50 ? 'text-emerald-600' : 'text-amber-600'" x-text="wordCountOf(faq.answer) + ' / 50 words'"></span>
                                        <button type="button" @click="removeFaq(idx)" class="text-xs text-red-500 hover:text-red-700 cursor-pointer"><i class="fas fa-trash-alt"></i></button>
                                    </div>
                                </div>
                                <input type="text" :name="'faqs[' + idx + '][question]'" x-model="faq.question"
                                       placeholder="Question (e.g. Can a Manglik marry a non-Manglik?)"
                                       class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-800 focus:border-primary outline-none">
                                <textarea :name="'faqs[' + idx + '][answer]'" x-model="faq.answer" rows="2"
                                          placeholder="Self-contained direct answer under 50 words..."
                                          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-700 focus:border-primary outline-none resize-y"></textarea>
                            </div>
                        </template>
                    </div>
                    <p x-show="faqs.length === 0" class="text-xs text-gray-400">No FAQs added yet. Click <strong>+ Add FAQ</strong> to answer common reader questions.</p>
                </div>

                <!-- 4. SEO & Visibility Metadata -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-5">
                    <div class="border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="fas fa-search text-primary mr-2"></i> 4. Search Engine Settings &amp; Preview
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="blog-primary-kw" class="block text-xs font-semibold text-gray-700 mb-1.5">Primary Focus Keyword</label>
                            <input id="blog-primary-kw" type="text" name="primary_keyword" x-model="primaryKeyword"
                                   placeholder="e.g. mangal dosha remedies"
                                   class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                        </div>

                        <!-- Custom Robots Dropdown -->
                        <div class="relative" @click.outside="openRobots = false">
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Search Visibility</label>
                            <button type="button" aria-haspopup="listbox" :aria-expanded="openRobots" @click="openRobots = !openRobots; openType = false; openLang = false"
                                    class="w-full h-10 flex items-center justify-between rounded-xl border border-gray-300 bg-white px-3.5 text-sm text-gray-800 hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 transition cursor-pointer">
                                <span x-text="labelFor(robotsList, robots, 'Index, Follow')"></span>
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform" :class="openRobots ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="openRobots" x-cloak x-transition role="listbox"
                                 class="absolute z-40 mt-1.5 w-full rounded-xl border border-gray-200 bg-white shadow-xl p-1.5 space-y-0.5 overflow-hidden">
                                <template x-for="opt in robotsList" :key="opt.value">
                                    <button type="button" role="option" :aria-selected="robots === opt.value" @click="robots = opt.value; openRobots = false"
                                            :class="robots === opt.value ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full h-9 rounded-lg flex items-center justify-between px-3 text-sm text-left transition cursor-pointer">
                                        <span class="truncate" x-text="opt.label"></span>
                                        <i x-show="robots === opt.value" class="fas fa-check text-xs shrink-0"></i>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Secondary Keywords (Comma Chips) -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">SEO Keywords <span class="text-gray-400 font-normal">(type comma <code>,</code> or Enter to create chip)</span></label>
                        <div class="rounded-xl border border-gray-300 bg-white px-3 py-2 flex flex-wrap gap-1.5 items-center focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                            <template x-for="(kw, idx) in metaKeywords" :key="idx">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary/10 text-primary text-xs font-medium border border-primary/20">
                                    <input type="hidden" name="meta_keywords[]" :value="kw">
                                    <span x-text="kw"></span>
                                    <button type="button" aria-label="Remove keyword" @click="removeKeyword(idx)" class="hover:text-red-600 focus-visible:outline-none cursor-pointer"><i class="fas fa-times text-[10px]"></i></button>
                                </span>
                            </template>
                            <input type="text" x-model="newKeyword"
                                   @keydown.enter.prevent="commitKeywords()"
                                   @keydown.,.prevent="commitKeywords()"
                                   @input="if (newKeyword.includes(',')) commitKeywords()"
                                   @paste.prevent="pasteKeywords($event)"
                                   @blur="commitKeywords()"
                                   placeholder="Type keyword & press comma..."
                                   class="flex-1 min-w-[160px] text-xs py-1 outline-none bg-transparent">
                        </div>
                    </div>

                    <!-- Meta Title -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="blog-meta-title" class="text-xs font-semibold text-gray-700">Meta Title</label>
                            <span class="text-[11px] font-semibold" :class="(metaTitle || title).length >= 45 && (metaTitle || title).length <= 60 ? 'text-emerald-600' : ((metaTitle || title).length > 60 ? 'text-rose-600' : 'text-gray-400')">
                                <span x-text="(metaTitle || title).length">0</span> / 60 chars
                            </span>
                        </div>
                        <input id="blog-meta-title" type="text" name="meta_title" x-model="metaTitle" maxlength="70"
                               @error('meta_title') aria-invalid="true" aria-describedby="meta-title-error" @enderror
                               placeholder="Defaults to your blog title if left blank"
                               class="w-full rounded-xl border @error('meta_title') border-red-400 @else border-gray-300 @enderror px-3.5 py-2.5 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                        @error('meta_title') <p id="meta-title-error" class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Meta Description -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="blog-meta-desc" class="text-xs font-semibold text-gray-700">Meta Description <span class="text-gray-400 font-normal">(150–160 chars ideal)</span></label>
                            <span class="text-[11px] font-semibold" :class="metaDescription.length >= 140 && metaDescription.length <= 160 ? 'text-emerald-600' : (metaDescription.length > 160 ? 'text-rose-600' : 'text-gray-400')">
                                <span x-text="metaDescription.length">0</span> / 160 chars
                            </span>
                        </div>
                        <textarea id="blog-meta-desc" name="meta_description" rows="2" x-model="metaDescription" maxlength="170"
                                  @error('meta_description') aria-invalid="true" aria-describedby="meta-desc-error" @enderror
                                  placeholder="Compelling 150–160 character summary with primary keyword and reason to click..."
                                  class="w-full rounded-xl border @error('meta_description') border-red-400 @else border-gray-300 @enderror px-3.5 py-2.5 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none resize-none"></textarea>
                        @error('meta_description') <p id="meta-desc-error" class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Canonical URL -->
                    <div>
                        <label for="blog-canonical" class="block text-xs font-semibold text-gray-700 mb-1.5">Original Page URL <span class="text-gray-400 font-normal">(optional — leave blank for new posts)</span></label>
                        <input id="blog-canonical" type="url" name="canonical_url" x-model="canonicalUrl"
                               @error('canonical_url') aria-invalid="true" aria-describedby="canonical-error" @enderror
                               placeholder="https://suryapathkundli.com/blogs/..."
                               class="w-full rounded-xl border @error('canonical_url') border-red-400 @else border-gray-300 @enderror px-3.5 py-2.5 text-xs text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                        @error('canonical_url') <p id="canonical-error" class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Google Search Snippet Preview -->
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 space-y-1">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-2">Live Google Snippet Preview</div>
                        <div class="text-[12px] text-emerald-700 truncate" x-text="'https://suryapathkundli.com/blogs/' + (slug || 'your-slug')"></div>
                        <div class="text-[16px] font-semibold text-blue-700 leading-snug line-clamp-1" x-text="metaTitle || title || 'Your SEO Blog Title Appears Here'"></div>
                        <div class="text-[12px] text-gray-600 leading-relaxed line-clamp-2" x-text="metaDescription || subtitle || tldr || 'Write a 150–160 character meta description with your primary keyword to preview how this article appears in search results.'"></div>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Sidebar (1/3) — docked below 70px fixed admin header -->
            <div class="lg:col-span-1 space-y-6 lg:sticky lg:top-24">

                <!-- Live SEO / AEO Score Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-3">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="fas fa-chart-line text-primary mr-2"></i> Readiness Score
                        </h2>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                              :class="seoScore() >= 80 ? 'bg-emerald-100 text-emerald-700' : (seoScore() >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-700')"
                              x-text="seoScore() + '%'"></span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full transition-all duration-300"
                             :class="seoScore() >= 80 ? 'bg-emerald-500' : (seoScore() >= 50 ? 'bg-amber-500' : 'bg-rose-500')"
                             :style="'width:' + seoScore() + '%'"></div>
                    </div>
                    <ul class="space-y-1.5 text-xs">
                        <template x-for="item in seoChecks()" :key="item.label">
                            <li class="flex items-center gap-2">
                                <i class="fas text-[11px]" :class="item.ok ? 'fa-check-circle text-emerald-500' : 'fa-circle text-gray-300'"></i>
                                <span :class="item.ok ? 'text-gray-800 font-medium' : 'text-gray-500'" x-text="item.label"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <!-- Publication Status -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-4">
                    <h2 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-3">
                        <i class="fas fa-toggle-on text-primary mr-2"></i> Publication Status
                    </h2>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="status = '1'"
                                :class="status === '1' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                                class="py-2.5 rounded-xl border text-xs font-semibold transition cursor-pointer">
                            <i class="fas fa-check-circle mr-1"></i> Active
                        </button>
                        <button type="button" @click="status = '0'"
                                :class="status === '0' ? 'bg-amber-500 text-white border-amber-500 shadow-sm' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                                class="py-2.5 rounded-xl border text-xs font-semibold transition cursor-pointer">
                            <i class="far fa-file-alt mr-1"></i> Draft
                        </button>
                    </div>
                </div>

                <!-- Featured Image + Auto SEO Name & Alt Text -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-3.5">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="far fa-image text-primary mr-2"></i> Featured Image
                        </h2>
                        <button type="button" x-show="fileName" @click="clearSelectedFile()"
                                class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                    </div>

                    <input x-ref="imageInput" id="blog-image" type="file" name="blog_image"
                           accept="image/jpeg,image/png,image/webp" class="hidden" @change="handleFileChange($event)">

                    <label for="blog-image"
                           class="block relative rounded-xl border-2 border-dashed border-gray-300 hover:border-primary bg-gray-50/70 overflow-hidden cursor-pointer transition group">
                        <template x-if="previewUrl">
                            <div class="relative aspect-[16/10] w-full bg-gray-100">
                                <img :src="previewUrl" :alt="imageAlt || title || 'Blog preview'" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                    <span class="px-3 py-1.5 bg-white text-gray-900 rounded-lg text-xs font-semibold shadow">Change Image</span>
                                </div>
                            </div>
                        </template>
                        <template x-if="!previewUrl">
                            <div class="aspect-[16/10] flex flex-col items-center justify-center p-4 text-center">
                                <div class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-primary mb-2 shadow-sm">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <span class="text-xs font-semibold text-gray-800">Click to upload image</span>
                                <span class="text-[11px] text-gray-400 mt-0.5">JPG, PNG or WebP (max 10 MB)</span>
                            </div>
                        </template>
                    </label>

                    <div class="text-[11px] text-gray-500 bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1.5 truncate">
                        <span class="font-semibold text-gray-700">Saved as:</span>
                        <span x-text="(slugify(primaryKeyword || slug || title || 'surya-path-blog')) + '.webp'"></span>
                    </div>

                    <div>
                        <label for="blog-image-alt" class="block text-xs font-semibold text-gray-700 mb-1">Image Alt Text</label>
                        <input id="blog-image-alt" type="text" name="image_alt" x-model="imageAlt"
                               :placeholder="primaryKeyword || title || 'Describe image honestly...'"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs text-gray-800 focus:border-primary outline-none">
                    </div>
                </div>

                <!-- Tags (Comma Chips) -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-3">
                    <h2 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-3">
                        <i class="fas fa-tags text-primary mr-2"></i> Tags <span class="text-[11px] font-normal text-gray-400">(comma <code>,</code> or Enter)</span>
                    </h2>
                    <div class="rounded-xl border border-gray-300 bg-white px-2.5 py-2 flex flex-wrap gap-1.5 items-center focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                        <template x-for="(tag, idx) in tags" :key="idx">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary/10 text-primary text-xs font-medium border border-primary/20">
                                <input type="hidden" name="blog_tags[]" :value="tag">
                                <span x-text="tag"></span>
                                <button type="button" @click="removeTag(idx)" class="hover:text-red-600 cursor-pointer"><i class="fas fa-times text-[9px]"></i></button>
                            </span>
                        </template>
                        <input type="text" x-model="newTag"
                               @keydown.enter.prevent="commitTags()"
                               @keydown.,.prevent="commitTags()"
                               @input="if (newTag.includes(',')) commitTags()"
                               @paste.prevent="pasteTags($event)"
                               @blur="commitTags()"
                               placeholder="Add tag & press comma..."
                               class="flex-1 min-w-[130px] text-xs py-1 outline-none bg-transparent">
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Inline Content Image Upload Modal -->
    <div x-show="showImgModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="showImgModal = false">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 w-full max-w-md p-6 space-y-4" @click.outside="showImgModal = false">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-bold text-gray-900"><i class="fas fa-image text-primary mr-2"></i> Insert Image</h3>
                <button type="button" @click="showImgModal = false" class="text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fas fa-times"></i></button>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Choose Image (JPG, PNG or WebP)</label>
                <input x-ref="inlineImgFile" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs border border-gray-300 rounded-lg p-2 bg-gray-50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Image Name</label>
                <input type="text" x-model="inlineSeoName" placeholder="e.g. mangal-dosha-chart" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Image Description (Alt Text)</label>
                <input type="text" x-model="inlineAlt" placeholder="Describe the image honestly..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Caption (optional)</label>
                <input type="text" x-model="inlineCaption" placeholder="Short caption under image..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Image Size</label>
                    <div class="grid grid-cols-2 gap-1.5">
                        <template x-for="sz in [{k:'sm',l:'Small'},{k:'md',l:'Medium'},{k:'lg',l:'Large'},{k:'full',l:'Full'}]" :key="sz.k">
                            <button type="button" @click="inlineSize = sz.k"
                                    class="py-1.5 rounded-lg border text-[11px] font-semibold transition cursor-pointer"
                                    :class="inlineSize === sz.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'"
                                    x-text="sz.l"></button>
                        </template>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Alignment</label>
                    <div class="grid grid-cols-3 gap-1.5">
                        <template x-for="al in [{k:'left',i:'fa-align-left'},{k:'center',i:'fa-align-center'},{k:'right',i:'fa-align-right'}]" :key="al.k">
                            <button type="button" @click="inlineAlign = al.k"
                                    class="py-1.5 rounded-lg border text-xs transition cursor-pointer"
                                    :class="inlineAlign === al.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'">
                                <i class="fas" :class="al.i"></i>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
            <div x-show="inlineError" class="flex items-center justify-between gap-2 rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700">
                <span x-text="inlineError"></span>
                <button type="button" @click="uploadInlineImage()" class="font-semibold underline shrink-0 cursor-pointer">Retry</button>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showImgModal = false" class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-semibold text-gray-700 cursor-pointer">Cancel</button>
                <button type="button" @click="uploadInlineImage()" :disabled="inlineUploading"
                        class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 disabled:opacity-50 cursor-pointer">
                    <span x-text="inlineUploading ? 'Uploading...' : 'Upload & Insert'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Insert Table Modal -->
    <div x-show="showTableModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="showTableModal = false">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 w-full max-w-md p-6 space-y-4" @click.outside="showTableModal = false">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-bold text-gray-900"><i class="fas fa-table text-amber-700 mr-2"></i> Insert Table</h3>
                <button type="button" @click="showTableModal = false" class="text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fas fa-times"></i></button>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Rows</label>
                    <input type="number" min="2" max="20" x-model.number="tableRows" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Columns</label>
                    <input type="number" min="2" max="8" x-model.number="tableCols" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-gray-700 cursor-pointer">
                <input type="checkbox" x-model="tableHasHeader" class="rounded border-gray-300 text-primary focus:ring-primary">
                <span>Use first row as header</span>
            </label>
            <div class="pt-1 border-t border-gray-100">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Or paste table text <span class="font-normal text-gray-400">(optional, copied from Word / Excel / Docs)</span></label>
                <textarea x-model="tablePasteRaw" rows="4" placeholder="Festival&#9;Date&#10;Makar Sankranti&#9;15 Jan 2027"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs font-mono outline-none focus:border-primary resize-y"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showTableModal = false" class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-semibold text-gray-700 cursor-pointer">Cancel</button>
                <button type="button" @click="insertTable()" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 cursor-pointer">
                    Insert Table
                </button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-calendar { border-radius: 14px; border: 1px solid #e5e7eb; box-shadow: 0 18px 38px -12px rgba(17, 24, 39, 0.22); }
    .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #8B0D31; border-color: #8B0D31; }
    .flatpickr-day.today { border-color: #8B0D31; }
</style>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://js.nicedit.com/nicEdit-latest.js"></script>
<script>
function blogFormEditor() {
    const cfg = JSON.parse(document.getElementById('blog-editor-config').textContent);
    let editorInstance = null;

    return {
        isEdit: cfg.isEdit,
        title: cfg.title,
        slug: cfg.slug,
        slugTouched: cfg.isEdit && cfg.slug !== '',
        subtitle: cfg.subtitle,
        tldr: cfg.tldr,
        content: cfg.content,
        type: cfg.type,
        languageId: cfg.languageId,
        robots: cfg.robots,
        primaryKeyword: cfg.primaryKeyword,
        metaTitle: cfg.metaTitle,
        metaDescription: cfg.metaDescription,
        canonicalUrl: cfg.canonicalUrl,
        imageAlt: cfg.imageAlt,
        previewUrl: cfg.existingImageUrl,
        fileName: '',
        tags: Array.isArray(cfg.tags) ? cfg.tags : [],
        newTag: '',
        metaKeywords: Array.isArray(cfg.metaKeywords) ? cfg.metaKeywords : [],
        newKeyword: '',
        faqs: Array.isArray(cfg.faqs) ? cfg.faqs : [],
        status: cfg.status,
        types: cfg.types,
        languages: cfg.languages,
        robotsList: cfg.robotsList,
        openType: false,
        openLang: false,
        openRobots: false,
        showImgModal: false,
        showTableModal: false,
        tableRows: 4,
        tableCols: 3,
        tableHasHeader: true,
        tablePasteRaw: '',
        inlineSeoName: '',
        inlineAlt: '',
        inlineCaption: '',
        inlineSize: 'lg',
        inlineAlign: 'center',
        inlineUploading: false,
        inlineError: '',
        selectedImgNode: null,
        selectedImgSize: 'lg',
        selectedImgAlign: 'center',
        imgBarPos: { top: 80, left: 320 },
        textBarVisible: false,
        textBarPos: { top: 80, left: 320 },
        draftKey: 'sp_blog_draft_{{ $isEdit ? $blog->id : "new" }}',
        pendingDraft: null,
        draftSaveTimer: null,
        draftSavedLabel: '',
        lastEditorRange: null,
        isSubmitting: false,
        pendingStatus: '1',
        isDirty: false,
        editorReady: false,
        toast: { show: false, message: '', type: 'success' },
        stats: { words: 0, readMins: 0, h2: 0 },

        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3200);
        },

        markDirty() {
            this.isDirty = true;
            this.scheduleDraftSave();
        },

        scheduleDraftSave() {
            clearTimeout(this.draftSaveTimer);
            this.draftSaveTimer = setTimeout(() => {
                try {
                    const payload = {
                        title: this.title,
                        subtitle: this.subtitle,
                        tldr: this.tldr,
                        content: this.content,
                        savedAt: Date.now(),
                    };
                    localStorage.setItem(this.draftKey, JSON.stringify(payload));
                    this.draftSavedLabel = 'Draft saved';
                } catch (e) {}
            }, 2000);
        },

        checkSavedDraft() {
            try {
                const raw = localStorage.getItem(this.draftKey);
                if (!raw) return;
                const d = JSON.parse(raw);
                if (!d || (!d.content && !d.title)) return;
                const differs = (d.content && d.content !== this.content)
                    || (d.title && d.title !== this.title)
                    || (d.tldr && d.tldr !== this.tldr);
                if (differs) this.pendingDraft = d;
            } catch (e) {}
        },

        restoreDraft() {
            if (!this.pendingDraft) return;
            if (typeof this.pendingDraft.title === 'string') this.title = this.pendingDraft.title;
            if (typeof this.pendingDraft.subtitle === 'string') this.subtitle = this.pendingDraft.subtitle;
            if (typeof this.pendingDraft.tldr === 'string') this.tldr = this.pendingDraft.tldr;
            if (typeof this.pendingDraft.content === 'string') {
                this.content = this.pendingDraft.content;
                const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor('blog-content') : null;
                if (ed) ed.setContent(this.content);
                this.recalcStats(this.content);
            }
            this.pendingDraft = null;
            this.isDirty = true;
            this.showToast('Local draft restored.');
        },

        discardDraft() {
            try { localStorage.removeItem(this.draftKey); } catch (e) {}
            this.pendingDraft = null;
            this.draftSavedLabel = '';
            this.showToast('Local draft discarded.');
        },

        clearDraft() {
            clearTimeout(this.draftSaveTimer);
            try { localStorage.removeItem(this.draftKey); } catch (e) {}
        },

        updateTextBar() {
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            const sel = window.getSelection();
            if (!main || !sel || !sel.rangeCount || sel.isCollapsed || this.selectedImgNode) {
                this.textBarVisible = false;
                return;
            }
            const range = sel.getRangeAt(0);
            if (!main.contains(range.commonAncestorContainer)) {
                this.textBarVisible = false;
                return;
            }
            const rect = range.getBoundingClientRect();
            if (!rect || (rect.width === 0 && rect.height === 0)) {
                this.textBarVisible = false;
                return;
            }
            this.lastEditorRange = range.cloneRange();
            this.textBarVisible = true;
            this.$nextTick(() => {
                const bar = this.$refs.textFloatingBar;
                const barW = bar ? bar.offsetWidth : 520;
                const barH = bar ? bar.offsetHeight : 44;
                const gap = 10;
                const halfW = Math.min(barW / 2, window.innerWidth / 2 - 12);
                const left = Math.min(Math.max(rect.left + rect.width / 2, halfW + 12), window.innerWidth - halfW - 12);
                const top = rect.top > barH + gap + 12 ? rect.top - barH - gap : rect.bottom + gap;
                this.textBarPos = { top: Math.max(12, Math.round(top)), left: Math.round(left) };
            });
        },

        applyInlineCmd(cmd) {
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            if (!main) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            document.execCommand(cmd, false, null);
            this.syncEditorNow();
            this.$nextTick(() => this.updateTextBar());
        },

        applyQuickFormat(tag) {
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            if (!main) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            document.execCommand('formatBlock', false, '<' + tag + '>');
            if (tag === 'p') {
                const activeSel = window.getSelection();
                const anchorEl = activeSel && activeSel.anchorNode
                    ? (activeSel.anchorNode.nodeType === 1 ? activeSel.anchorNode : activeSel.anchorNode.parentElement)
                    : null;
                const h1Parent = anchorEl ? anchorEl.closest('h1') : null;
                if (h1Parent && main.contains(h1Parent)) {
                    if (h1Parent.querySelector('p, div, h2, h3, h4, ul, ol, blockquote')) {
                        while (h1Parent.firstChild) h1Parent.parentNode.insertBefore(h1Parent.firstChild, h1Parent);
                        h1Parent.parentNode.removeChild(h1Parent);
                    } else {
                        const pEl = document.createElement('p');
                        while (h1Parent.firstChild) pEl.appendChild(h1Parent.firstChild);
                        h1Parent.parentNode.replaceChild(pEl, h1Parent);
                    }
                }
            }
            this.syncEditorNow();
            this.textBarVisible = false;
        },

        applyQuickLink() {
            const url = prompt('Enter URL (https://...):', 'https://');
            if (!url || !url.trim() || url.trim() === 'https://') return;
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            if (!main) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            document.execCommand('createLink', false, url.trim());
            this.syncEditorNow();
            this.textBarVisible = false;
        },

        init() {
            this.recalcStats(this.content);
            this.checkSavedDraft();
            window.addEventListener('beforeunload', (e) => {
                if (this.isDirty && !this.isSubmitting) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
            if (typeof flatpickr !== 'undefined' && document.getElementById('blog-published-at')) {
                const pubEl = document.getElementById('blog-published-at');
                flatpickr(pubEl, {
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'd F, Y',
                    defaultDate: pubEl.value || 'today',
                    disableMobile: true,
                    allowInput: false,
                });
            }
            if (typeof bkLib !== 'undefined' && document.getElementById('blog-content')) {
                bkLib.onDomLoaded(() => {
                    editorInstance = new nicEditor({
                        buttonList: [
                            'bold', 'italic', 'underline', 'strikethrough',
                            'left', 'center', 'right', 'justify',
                            'ol', 'ul', 'indent', 'outdent',
                            'link', 'unlink', 'removeformat', 'xhtml'
                        ]
                    }).panelInstance('blog-content');
                    this.editorReady = true;

                    const self = this;
                    const getMain = () => document.querySelector('.blog-editor-wrap .nicEdit-main');
                    const injectToolbarButtons = () => {
                        const panel = document.querySelector('.blog-editor-wrap .nicEdit-panel');
                        if (!panel || panel.querySelector('.sp-tb-btn-img')) return;

                        // Custom reliable Format dropdown (replaces NicEdit's broken fontFormat widget)
                        const fmtWrap = document.createElement('div');
                        fmtWrap.className = 'sp-fmt-wrap';
                        const fmtBtn = document.createElement('button');
                        fmtBtn.type = 'button';
                        fmtBtn.className = 'sp-fmt-btn';
                        fmtBtn.setAttribute('aria-haspopup', 'menu');
                        fmtBtn.setAttribute('aria-expanded', 'false');
                        fmtBtn.innerHTML = '<span>Format</span><i class="fas fa-chevron-down" style="font-size:9px;opacity:0.7;"></i>';
                        fmtBtn.title = 'Text Format (Paragraph / Heading / Quote)';
                        const fmtMenu = document.createElement('div');
                        fmtMenu.className = 'sp-fmt-menu';
                        fmtMenu.setAttribute('role', 'menu');
                        const closeFmtMenu = (restoreFocus = false) => {
                            fmtMenu.classList.remove('open');
                            fmtBtn.setAttribute('aria-expanded', 'false');
                            if (restoreFocus) fmtBtn.focus();
                        };
                        const formats = [
                            { tag: 'p', label: 'Paragraph', style: 'font-size:13px;font-weight:400;' },
                            { tag: 'h1', label: 'Heading 1', style: 'font-size:17px;font-weight:700;' },
                            { tag: 'h2', label: 'Heading 2', style: 'font-size:15.5px;font-weight:700;' },
                            { tag: 'h3', label: 'Heading 3', style: 'font-size:14.5px;font-weight:600;' },
                            { tag: 'h4', label: 'Heading 4', style: 'font-size:13.5px;font-weight:600;' },
                            { tag: 'h5', label: 'Heading 5', style: 'font-size:12.5px;font-weight:600;' },
                            { tag: 'h6', label: 'Heading 6', style: 'font-size:11.5px;font-weight:600;text-transform:uppercase;letter-spacing:0.03em;' },
                            { tag: 'blockquote', label: 'Quote', style: 'font-size:13px;font-style:italic;border-left:2px solid #D1A167;padding-left:8px;border-radius:0 7px 7px 0;' },
                        ];
                        formats.forEach(f => {
                            const item = document.createElement('button');
                            item.type = 'button';
                            item.setAttribute('role', 'menuitem');
                            item.textContent = f.label;
                            item.setAttribute('style', f.style);
                            item.addEventListener('mousedown', (e) => {
                                e.preventDefault();
                                const main = getMain();
                                if (!main) return;
                                main.focus();
                                const sel = window.getSelection();
                                if (self.lastEditorRange && main.contains(self.lastEditorRange.commonAncestorContainer)) {
                                    sel.removeAllRanges();
                                    sel.addRange(self.lastEditorRange);
                                }
                                document.execCommand('formatBlock', false, '<' + f.tag + '>');
                                // Unwrap accidental outer <h1> when converting nested content back to Paragraph
                                if (f.tag === 'p') {
                                    const activeSel = window.getSelection();
                                    const anchorEl = activeSel && activeSel.anchorNode
                                        ? (activeSel.anchorNode.nodeType === 1 ? activeSel.anchorNode : activeSel.anchorNode.parentElement)
                                        : null;
                                    const h1Parent = anchorEl ? anchorEl.closest('h1') : null;
                                    if (h1Parent && main.contains(h1Parent)) {
                                        if (h1Parent.querySelector('p, div, h2, h3, h4, ul, ol, blockquote')) {
                                            while (h1Parent.firstChild) {
                                                h1Parent.parentNode.insertBefore(h1Parent.firstChild, h1Parent);
                                            }
                                            h1Parent.parentNode.removeChild(h1Parent);
                                        } else {
                                            const pEl = document.createElement('p');
                                            while (h1Parent.firstChild) pEl.appendChild(h1Parent.firstChild);
                                            h1Parent.parentNode.replaceChild(pEl, h1Parent);
                                        }
                                    }
                                }
                                closeFmtMenu(false);
                                self.syncEditorNow();
                            });
                            fmtMenu.appendChild(item);
                        });
                        fmtBtn.addEventListener('mousedown', (e) => { e.preventDefault(); self.saveEditorRange(); });
                        fmtBtn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const open = fmtMenu.classList.toggle('open');
                            fmtBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                        });
                        document.addEventListener('click', (e) => {
                            if (!fmtWrap.contains(e.target)) closeFmtMenu(false);
                        });
                        document.addEventListener('keydown', (e) => {
                            if (e.key === 'Escape' && fmtMenu.classList.contains('open')) {
                                closeFmtMenu(true);
                            }
                        });
                        fmtWrap.appendChild(fmtBtn);
                        fmtWrap.appendChild(fmtMenu);

                        const imgBtn = document.createElement('button');
                        imgBtn.type = 'button';
                        imgBtn.className = 'sp-tb-btn sp-tb-btn-img';
                        imgBtn.innerHTML = '<i class="fas fa-image"></i><span>Image</span>';
                        imgBtn.title = 'Insert Image at cursor';
                        imgBtn.addEventListener('mousedown', (e) => { e.preventDefault(); self.saveEditorRange(); });
                        imgBtn.addEventListener('click', () => self.openImageModal());

                        const tblBtn = document.createElement('button');
                        tblBtn.type = 'button';
                        tblBtn.className = 'sp-tb-btn sp-tb-btn-tbl';
                        tblBtn.innerHTML = '<i class="fas fa-table"></i><span>Table</span>';
                        tblBtn.title = 'Insert Table at cursor';
                        tblBtn.addEventListener('mousedown', (e) => { e.preventDefault(); self.saveEditorRange(); });
                        tblBtn.addEventListener('click', () => self.openTableModal());

                        panel.appendChild(fmtWrap);
                        panel.appendChild(imgBtn);
                        panel.appendChild(tblBtn);
                    };
                    const autoLinkTextNode = (textNode) => {
                        const val = textNode.nodeValue;
                        if (!val || !/https?:\/\//i.test(val)) return false;
                        const parent = textNode.parentNode;
                        if (!parent || parent.closest('a, code, pre, script, style')) return false;
                        const urlRe = /(https?:\/\/[^\s<>"'\)]+)/gi;
                        const parts = val.split(urlRe);
                        if (parts.length <= 1) return false;
                        const frag = document.createDocumentFragment();
                        parts.forEach((part, idx) => {
                            if (idx % 2 === 1) {
                                const a = document.createElement('a');
                                a.href = part;
                                a.target = '_blank';
                                a.rel = 'noopener noreferrer';
                                a.textContent = part;
                                frag.appendChild(a);
                            } else if (part) {
                                frag.appendChild(document.createTextNode(part));
                            }
                        });
                        parent.replaceChild(frag, textNode);
                        return true;
                    };
                    const autoLinkUrlsInEditor = (root) => {
                        if (!root) return false;
                        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
                        const nodes = [];
                        let n;
                        while ((n = walker.nextNode())) {
                            if (n.nodeValue && /https?:\/\//i.test(n.nodeValue) && n.parentNode && !n.parentNode.closest('a, code, pre, script, style')) {
                                nodes.push(n);
                            }
                        }
                        let changed = false;
                        nodes.forEach(tn => { if (autoLinkTextNode(tn)) changed = true; });
                        if (changed) self.syncEditorNow();
                        return changed;
                    };
                    const attachEditorEvents = () => {
                        const main = getMain();
                        if (!main) return;
                        injectToolbarButtons();
                        // Auto-link any plain URLs already inside saved content once on load
                        autoLinkUrlsInEditor(main);
                        // Auto-link plain URLs immediately after pasting
                        main.addEventListener('paste', () => {
                            setTimeout(() => autoLinkUrlsInEditor(main), 40);
                        });
                        // Auto-link only the current text node when Space or Enter is pressed (won't re-link after Unlink)
                        main.addEventListener('keyup', (e) => {
                            if (e.key === ' ' || e.key === 'Enter') {
                                const sel = window.getSelection();
                                if (sel && sel.rangeCount) {
                                    const node = sel.getRangeAt(0).startContainer;
                                    if (node && node.nodeType === 3 && /https?:\/\//i.test(node.nodeValue || '')) {
                                        autoLinkTextNode(node);
                                        self.syncEditorNow();
                                    }
                                }
                            }
                        });
                        ['mouseup', 'keyup', 'focus'].forEach(ev => {
                            main.addEventListener(ev, () => {
                                self.saveEditorRange();
                                self.updateTextBar();
                            });
                        });
                        main.addEventListener('scroll', () => {
                            if (self.textBarVisible) self.textBarVisible = false;
                            if (self.selectedImgNode) self.positionImgBar();
                        }, { passive: true });
                        main.addEventListener('blur', () => {
                            setTimeout(() => { self.textBarVisible = false; }, 160);
                        });
                        main.addEventListener('click', (e) => {
                            const fig = e.target.closest('figure');
                            const img = e.target.closest('img');
                            main.querySelectorAll('.sp-img-selected').forEach(el => el.classList.remove('sp-img-selected'));
                            if (fig || img) {
                                const target = fig || img;
                                target.classList.add('sp-img-selected');
                                self.selectedImgNode = target;
                                self.selectedImgSize = target.classList.contains('sp-img-sm') ? 'sm'
                                    : (target.classList.contains('sp-img-md') ? 'md'
                                    : (target.classList.contains('sp-img-full') ? 'full' : 'lg'));
                                self.selectedImgAlign = target.classList.contains('sp-align-left') ? 'left'
                                    : (target.classList.contains('sp-align-right') ? 'right' : 'center');
                                self.$nextTick(() => self.positionImgBar());
                            } else {
                                self.selectedImgNode = null;
                            }
                        });
                        window.addEventListener('scroll', () => { if (self.selectedImgNode) self.positionImgBar(); }, { passive: true });
                        window.addEventListener('resize', () => { if (self.selectedImgNode) self.positionImgBar(); }, { passive: true });
                        document.addEventListener('click', (e) => {
                            if (!self.selectedImgNode) return;
                            const bar = self.$refs.imgFloatingBar;
                            if (bar && bar.contains(e.target)) return;
                            if (main.contains(e.target)) return;
                            self.clearSelectedImg();
                        });
                    };
                    setTimeout(attachEditorEvents, 120);
                    const sync = () => {
                        const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor('blog-content') : null;
                        if (ed) {
                            const html = ed.getContent();
                            self.content = html;
                            self.recalcStats(html);
                        }
                    };
                    setInterval(sync, 1200);
                });
            } else {
                this.editorReady = true;
            }
        },

        slugify(text, limitWords = 0) {
            const stopWords = new Set(['a','an','the','and','or','for','of','to','in','on','with','at','by','from','is','are','your']);
            let clean = String(text || '')
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, ' ')
                .trim()
                .split(/[\s-]+/)
                .filter(Boolean);
            if (limitWords > 0 && clean.length > limitWords) {
                const filtered = clean.filter(w => !stopWords.has(w));
                clean = (filtered.length >= 2 ? filtered : clean).slice(0, limitWords);
            }
            return clean.join('-').slice(0, 70);
        },

        onTitleInput() {
            if (!this.slugTouched) {
                this.slug = this.slugify(this.title, 5);
            }
        },

        regenerateSlug() {
            this.slugTouched = false;
            this.slug = this.slugify(this.primaryKeyword || this.title, 5);
        },

        slugWordCount() {
            const s = (this.slug || '').trim();
            return s ? s.split('-').filter(Boolean).length : 0;
        },

        labelFor(list, val, fallback) {
            const found = list.find(i => String(i.value) === String(val));
            return found ? found.label : fallback;
        },

        wordCountOf(str) {
            const plain = String(str || '').replace(/<[^>]*>/g, ' ').trim();
            return plain ? plain.split(/\s+/).filter(Boolean).length : 0;
        },

        recalcStats(html) {
            const raw = String(html || '');
            const words = this.wordCountOf(raw);
            const h2Matches = raw.match(/<h2[\s>]/gi);
            this.stats = {
                words,
                readMins: words ? Math.max(1, Math.ceil(words / 200)) : 0,
                h2: h2Matches ? h2Matches.length : 0,
            };
        },

        addChipsFromString(targetArr, raw) {
            String(raw || '').split(',').forEach(part => {
                const v = part.trim();
                if (v && !targetArr.some(x => x.toLowerCase() === v.toLowerCase())) {
                    targetArr.push(v.slice(0, 50));
                }
            });
        },

        commitTags() {
            if (this.newTag.trim() !== '') {
                this.addChipsFromString(this.tags, this.newTag);
                this.newTag = '';
            }
        },
        pasteTags(e) {
            const txt = (e.clipboardData || window.clipboardData).getData('text');
            this.addChipsFromString(this.tags, txt);
        },
        removeTag(idx) {
            this.tags.splice(idx, 1);
        },

        commitKeywords() {
            if (this.newKeyword.trim() !== '') {
                this.addChipsFromString(this.metaKeywords, this.newKeyword);
                this.newKeyword = '';
            }
        },
        pasteKeywords(e) {
            const txt = (e.clipboardData || window.clipboardData).getData('text');
            this.addChipsFromString(this.metaKeywords, txt);
        },
        removeKeyword(idx) {
            this.metaKeywords.splice(idx, 1);
        },

        addFaq() {
            this.faqs.push({ question: '', answer: '' });
        },
        removeFaq(idx) {
            this.faqs.splice(idx, 1);
        },

        handleFileChange(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => { this.previewUrl = e.target.result; };
            reader.readAsDataURL(file);
            if (!this.imageAlt) {
                this.imageAlt = this.primaryKeyword || this.title || '';
            }
        },
        clearSelectedFile() {
            this.previewUrl = cfg.existingImageUrl;
            this.fileName = '';
            if (this.$refs.imageInput) this.$refs.imageInput.value = '';
        },

        saveEditorRange() {
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            const sel = window.getSelection();
            if (!main || !sel || !sel.rangeCount) return;
            const range = sel.getRangeAt(0);
            if (main.contains(range.commonAncestorContainer)) {
                this.lastEditorRange = range.cloneRange();
            }
        },

        insertHtmlAtCursor(html) {
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor('blog-content') : null;
            if (!main || !ed) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            const range = (sel && sel.rangeCount && main.contains(sel.getRangeAt(0).commonAncestorContainer))
                ? sel.getRangeAt(0)
                : null;
            if (range) {
                range.deleteContents();
                const temp = document.createElement('div');
                temp.innerHTML = html;
                const frag = document.createDocumentFragment();
                let lastNode = null;
                while (temp.firstChild) {
                    lastNode = frag.appendChild(temp.firstChild);
                }
                range.insertNode(frag);
                if (lastNode) {
                    range.setStartAfter(lastNode);
                    range.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(range);
                    this.lastEditorRange = range.cloneRange();
                }
            } else {
                ed.setContent(ed.getContent() + html);
            }
            this.content = ed.getContent();
            this.recalcStats(this.content);
            this.markDirty();
        },

        positionImgBar() {
            const node = this.selectedImgNode;
            if (!node) return;
            const rect = node.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const clampedX = Math.max(200, Math.min(window.innerWidth - 200, centerX));
            let topY = rect.top - 52;
            if (topY < 76) {
                topY = Math.min(window.innerHeight - 60, Math.max(76, rect.top + 12));
            }
            this.imgBarPos = { top: Math.round(topY), left: Math.round(clampedX) };
        },

        clearSelectedImg() {
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            if (main) {
                main.querySelectorAll('.sp-img-selected').forEach(el => el.classList.remove('sp-img-selected'));
            }
            this.selectedImgNode = null;
        },

        setSelectedImgSize(size) {
            if (!this.selectedImgNode) return;
            this.selectedImgNode.classList.remove('sp-img-sm', 'sp-img-md', 'sp-img-lg', 'sp-img-full');
            this.selectedImgNode.classList.add('sp-img-' + size);
            this.selectedImgSize = size;
            this.syncEditorNow();
            this.$nextTick(() => this.positionImgBar());
        },

        setSelectedImgAlign(align) {
            if (!this.selectedImgNode) return;
            this.selectedImgNode.classList.remove('sp-align-left', 'sp-align-center', 'sp-align-right');
            this.selectedImgNode.classList.add('sp-align-' + align);
            this.selectedImgAlign = align;
            this.syncEditorNow();
            this.$nextTick(() => this.positionImgBar());
        },

        moveSelectedImg(dir) {
            const node = this.selectedImgNode;
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            if (!node || !main) return;
            if (dir < 0 && node.previousElementSibling) {
                main.insertBefore(node, node.previousElementSibling);
                node.scrollIntoView({ behavior: 'smooth', block: 'center' });
                this.syncEditorNow();
                setTimeout(() => this.positionImgBar(), 250);
            } else if (dir > 0 && node.nextElementSibling) {
                main.insertBefore(node.nextElementSibling, node);
                node.scrollIntoView({ behavior: 'smooth', block: 'center' });
                this.syncEditorNow();
                setTimeout(() => this.positionImgBar(), 250);
            }
        },

        removeSelectedImg() {
            if (!this.selectedImgNode) return;
            this.selectedImgNode.remove();
            this.selectedImgNode = null;
            this.syncEditorNow();
        },

        syncEditorNow() {
            const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor('blog-content') : null;
            if (ed) {
                this.content = ed.getContent();
                this.recalcStats(this.content);
                this.markDirty();
            }
        },

        openTableModal() {
            this.tablePasteRaw = '';
            this.showTableModal = true;
        },

        insertTable() {
            const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            let rows = [];
            const raw = (this.tablePasteRaw || '').trim();
            if (raw) {
                rows = raw.split(/\r?\n/).filter(l => l.trim() !== '').map(line =>
                    line.includes('\t') ? line.split('\t') : line.split('|').map(c => c.trim()).filter((c, i, arr) => !(i === 0 && c === '') && !(i === arr.length - 1 && c === ''))
                );
            } else {
                const rCount = Math.min(20, Math.max(2, Number(this.tableRows) || 3));
                const cCount = Math.min(8, Math.max(2, Number(this.tableCols) || 3));
                for (let r = 0; r < rCount; r++) {
                    const row = [];
                    for (let c = 0; c < cCount; c++) {
                        row.push(this.tableHasHeader && r === 0 ? `Header ${c + 1}` : `Cell ${r + 1}.${c + 1}`);
                    }
                    rows.push(row);
                }
            }
            if (!rows.length) return;
            let html = '<div class="sp-table-scroll"><table>';
            rows.forEach((cells, rIdx) => {
                if (this.tableHasHeader && rIdx === 0) {
                    html += '<thead><tr>' + cells.map(c => `<th>${esc(c.trim())}</th>`).join('') + '</tr></thead><tbody>';
                } else {
                    if (rIdx === 0) html += '<tbody>';
                    html += '<tr>' + cells.map(c => `<td>${esc(c.trim())}</td>`).join('') + '</tr>';
                }
            });
            html += '</tbody></table></div><p><br></p>';
            this.insertHtmlAtCursor(html);
            this.showTableModal = false;
            this.showToast('Table inserted at cursor position.');
        },

        openImageModal() {
            this.inlineError = '';
            this.inlineSeoName = this.primaryKeyword || this.slug || this.title || '';
            this.inlineAlt = this.primaryKeyword || this.title || '';
            this.inlineCaption = '';
            this.inlineSize = 'lg';
            this.inlineAlign = 'center';
            this.showImgModal = true;
        },

        async uploadInlineImage() {
            const fileInput = this.$refs.inlineImgFile;
            const file = fileInput && fileInput.files && fileInput.files[0];
            if (!file) {
                this.inlineError = 'Please select an image file first.';
                return;
            }
            this.inlineUploading = true;
            this.inlineError = '';
            try {
                const fd = new FormData();
                fd.append('image', file);
                fd.append('seo_name', this.inlineSeoName);
                fd.append('alt', this.inlineAlt);
                const res = await fetch(cfg.uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': cfg.csrfToken, 'Accept': 'application/json' },
                    body: fd
                });
                const json = await res.json();
                if (!res.ok || json.status !== 'success') {
                    this.inlineError = json.message || 'Upload failed. Please check image type/size.';
                    return;
                }
                const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                const cap = this.inlineCaption.trim();
                const fig = `<figure class="sp-img-${this.inlineSize} sp-align-${this.inlineAlign}"><img src="${esc(json.url)}" alt="${esc(json.alt || this.inlineAlt)}" loading="lazy" />${cap ? `<figcaption>${esc(cap)}</figcaption>` : ''}</figure><p><br></p>`;
                this.insertHtmlAtCursor(fig);
                fileInput.value = '';
                this.showImgModal = false;
                this.showToast('Image inserted at cursor position.');
            } catch (err) {
                this.inlineError = 'Network error while uploading image.';
                this.showToast('Image upload failed. Please retry.', 'error');
            } finally {
                this.inlineUploading = false;
            }
        },

        seoChecks() {
            const kw = (this.primaryKeyword || '').trim().toLowerCase();
            const mt = this.metaTitle || this.title;
            const first100 = (this.tldr + ' ' + String(this.content || '').replace(/<[^>]*>/g, ' ')).trim().split(/\s+/).slice(0, 100).join(' ').toLowerCase();
            const validFaqs = this.faqs.filter(f => (f.question || '').trim() && (f.answer || '').trim()).length;
            return [
                { label: 'Title (45–60 chars)', ok: this.title.length >= 45 && this.title.length <= 60 },
                { label: 'Clean URL slug (2–6 words)', ok: this.slugWordCount() >= 2 && this.slugWordCount() <= 6 },
                { label: 'Primary keyword set', ok: kw.length >= 3 },
                { label: 'Keyword in Title & first 100 words', ok: kw !== '' && this.title.toLowerCase().includes(kw) && first100.includes(kw) },
                { label: 'Meta description (140–160 chars)', ok: this.metaDescription.length >= 140 && this.metaDescription.length <= 160 },
                { label: 'Quick summary written', ok: this.wordCountOf(this.tldr) >= 12 },
                { label: 'Headings added in content', ok: this.stats.h2 >= 1 },
                { label: 'Content length (800+ words)', ok: this.stats.words >= 800 },
                { label: 'Featured image + description', ok: Boolean(this.previewUrl) && (this.imageAlt || '').trim().length >= 5 },
                { label: 'FAQs added (5+ recommended)', ok: validFaqs >= 5 },
            ];
        },

        seoScore() {
            const checks = this.seoChecks();
            const passed = checks.filter(c => c.ok).length;
            return Math.round((passed / checks.length) * 100);
        },

        submitWithStatus(val) {
            if (this.isSubmitting) return;
            this.commitTags();
            this.commitKeywords();
            const main = document.querySelector('.blog-editor-wrap .nicEdit-main');
            if (main) {
                main.querySelectorAll('.sp-img-selected').forEach(el => el.classList.remove('sp-img-selected'));
            }
            const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor('blog-content') : null;
            if (ed) {
                ed.saveContent();
                this.content = ed.getContent();
            }
            this.status = val;
            this.pendingStatus = val;
            this.isSubmitting = true;
            this.isDirty = false;
            this.clearDraft();
            this.$nextTick(() => this.$refs.blogForm.submit());
        }
    };
}
</script>
@endsection
