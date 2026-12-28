@extends('admin.layouts.app')

@section('content')
@php
    $isEdit = isset($blog) && $blog->id;
    $existingImageUrl = $isEdit && $blog->blog_image ? $blog->blog_image_url : '';
    $initialStatus = (string) old('is_active', $isEdit ? ($blog->is_active ? '1' : '0') : '1');
@endphp

<div x-data="blogFormEditor()" class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-5 border-b border-gray-200">
        <div>
            <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:underline mb-2">
                <i class="fas fa-arrow-left text-[11px]"></i> Back to All Blogs
            </a>
            <h1 class="text-2xl font-bold text-gray-900">
                {{ $isEdit ? 'Edit Blog Post' : 'Create New Blog Post' }}
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Write and publish articles shared across the mobile app API and website.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button" @click="submitWithStatus('0')"
                class="px-4 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition cursor-pointer">
                <i class="far fa-save mr-1.5"></i> Save Draft
            </button>
            <button type="button" @click="submitWithStatus('1')"
                class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-xl hover:opacity-90 shadow-sm transition cursor-pointer">
                <i class="fas fa-paper-plane mr-1.5"></i> {{ $isEdit ? 'Update & Publish' : 'Publish Blog' }}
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

    <!-- Main Form -->
    <form x-ref="blogForm" id="blogForm"
          action="{{ $isEdit ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="is_active" :value="status">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- Left Main Column (2/3) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Article Details Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="fas fa-heading text-primary mr-2"></i> Article Details
                        </h2>
                        <span class="text-[11px] text-gray-400">Fields marked <span class="text-red-500">*</span> are required</span>
                    </div>

                    <div>
                        <label for="blog-title" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Title <span class="text-red-500">*</span>
                        </label>
                        <input id="blog-title" type="text" name="title" value="{{ old('title', $blog->title ?? '') }}" required
                               placeholder="e.g. Mercury Retrograde Explained: Myths vs Vedic Truth"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-900 placeholder:text-gray-400 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                        @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="blog-subtitle" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Subtitle / Short Summary
                        </label>
                        <input id="blog-subtitle" type="text" name="subtitle" value="{{ old('subtitle', $blog->subtitle ?? '') }}"
                               placeholder="A short one-line summary shown on blog cards..."
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                        @error('subtitle') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label for="blog-type" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Type <span class="text-red-500">*</span>
                            </label>
                            <select id="blog-type" name="type" required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                                @foreach(\App\Models\Blog::types() as $value => $label)
                                    <option value="{{ $value }}" @selected(old('type', $blog->type ?? 'article') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="blog-language" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Language <span class="text-red-500">*</span>
                            </label>
                            <select id="blog-language" name="language_id" required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                                <option value="">Select Language</option>
                                @foreach($languages as $language)
                                    <option value="{{ $language->id }}" @selected(old('language_id', $blog->language_id ?? '') == $language->id)>
                                        {{ $language->name }} ({{ strtoupper($language->code) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('language_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2 lg:col-span-1">
                            <label for="blog-author" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Author
                            </label>
                            <input id="blog-author" type="text" name="author" value="{{ old('author', $blog->author ?? '') }}"
                                   placeholder="e.g. Acharya Prem"
                                   class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                            @error('author') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Content Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="fas fa-align-left text-primary mr-2"></i> Article Content
                        </h2>
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <span><strong class="text-gray-800" x-text="wordCount()">0</strong> words</span>
                            <span>•</span>
                            <span><strong class="text-gray-800" x-text="readMinutes()">0</strong> min read</span>
                        </div>
                    </div>

                    <textarea id="blog-content" name="content" rows="16" x-model="content"
                              placeholder="Write your full article content here..."
                              class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm leading-relaxed text-gray-800 placeholder:text-gray-400 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition resize-y">{{ old('content', $blog->content ?? '') }}</textarea>
                    @error('content') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Right Sidebar Column (1/3) -->
            <div class="lg:col-span-1 space-y-6 lg:sticky lg:top-6">

                <!-- Status Card -->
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

                    @if($isEdit)
                        <div class="pt-2 border-t border-gray-100 text-xs text-gray-500 space-y-1">
                            <div class="flex justify-between">
                                <span>Created</span>
                                <span class="font-medium text-gray-700">{{ optional($blog->created_at)->format('d M Y, h:i A') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Last Updated</span>
                                <span class="font-medium text-gray-700">{{ optional($blog->updated_at)->format('d M Y, h:i A') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Featured Image Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800">
                            <i class="far fa-image text-primary mr-2"></i> Featured Image
                        </h2>
                        <button type="button" x-show="fileName" @click="clearSelectedFile()"
                                class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">
                            Remove
                        </button>
                    </div>

                    <input x-ref="imageInput" id="blog-image" type="file" name="blog_image"
                           accept="image/jpeg,image/png,image/webp" class="hidden" @change="handleFileChange($event)">

                    <label for="blog-image"
                           class="block relative rounded-xl border-2 border-dashed border-gray-300 hover:border-primary bg-gray-50/70 overflow-hidden cursor-pointer transition group">
                        <template x-if="previewUrl">
                            <div class="relative aspect-[16/10] w-full bg-gray-100">
                                <img :src="previewUrl" alt="Blog preview" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                    <span class="px-3 py-1.5 bg-white text-gray-900 rounded-lg text-xs font-semibold shadow">
                                        <i class="fas fa-sync-alt mr-1"></i> Change Image
                                    </span>
                                </div>
                            </div>
                        </template>
                        <template x-if="!previewUrl">
                            <div class="aspect-[16/10] flex flex-col items-center justify-center p-4 text-center">
                                <div class="w-11 h-11 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-primary mb-2.5 shadow-sm">
                                    <i class="fas fa-cloud-upload-alt text-lg"></i>
                                </div>
                                <span class="text-xs font-semibold text-gray-800">Click to upload image</span>
                                <span class="text-[11px] text-gray-400 mt-1">JPG, PNG or WebP (max 10 MB)</span>
                            </div>
                        </template>
                    </label>

                    <p x-show="fileName" class="text-[11px] text-gray-500 truncate" x-text="'Selected: ' + fileName"></p>
                    @error('blog_image') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Tags Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-4">
                    <h2 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-3">
                        <i class="fas fa-tags text-primary mr-2"></i> Tags
                    </h2>

                    <div class="flex gap-2">
                        <input type="text" x-model="newTag" @keydown.enter.prevent="addTag()"
                               placeholder="Add tag & press Enter..."
                               class="flex-1 min-w-0 rounded-xl border border-gray-300 px-3 py-2 text-xs text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                        <button type="button" @click="addTag()"
                                class="px-3.5 py-2 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-primary transition shrink-0 cursor-pointer">
                            Add
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-1.5" x-show="tags.length > 0">
                        <template x-for="(tag, index) in tags" :key="index">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary/10 text-primary text-xs font-medium border border-primary/20">
                                <input type="hidden" name="blog_tags[]" :value="tag">
                                <span x-text="tag"></span>
                                <button type="button" @click="removeTag(index)" class="text-primary/70 hover:text-red-600 cursor-pointer" aria-label="Remove tag">
                                    <i class="fas fa-times text-[10px]"></i>
                                </button>
                            </span>
                        </template>
                    </div>
                    <p x-show="tags.length === 0" class="text-[11px] text-gray-400">No tags added yet.</p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function blogFormEditor() {
    const initialImage = @json($existingImageUrl);
    return {
        tags: @json(array_values(old('blog_tags', $blog->blog_tags ?? []))),
        newTag: '',
        status: @json($initialStatus),
        content: @json(old('content', $blog->content ?? '')),
        previewUrl: initialImage,
        fileName: '',
        addTag() {
            const val = this.newTag.trim();
            if (val !== '' && !this.tags.includes(val)) {
                this.tags.push(val);
                this.newTag = '';
            }
        },
        removeTag(index) {
            this.tags.splice(index, 1);
        },
        wordCount() {
            const txt = (this.content || '').trim();
            return txt ? txt.split(/\s+/).length : 0;
        },
        readMinutes() {
            const words = this.wordCount();
            return words ? Math.max(1, Math.ceil(words / 200)) : 0;
        },
        handleFileChange(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => { this.previewUrl = e.target.result; };
            reader.readAsDataURL(file);
        },
        clearSelectedFile() {
            this.previewUrl = initialImage;
            this.fileName = '';
            if (this.$refs.imageInput) this.$refs.imageInput.value = '';
        },
        submitWithStatus(val) {
            this.status = val;
            this.$nextTick(() => this.$refs.blogForm.submit());
        }
    };
}
</script>
@endsection
