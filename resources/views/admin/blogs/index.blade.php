@extends('admin.layouts.app')

@section('content')
@php
    $typeOptions = array_merge(
        [['value' => '', 'label' => 'All Types']],
        collect(\App\Models\Blog::types())->map(fn ($label, $value) => ['value' => $value, 'label' => $label])->values()->all()
    );
    $statusOptions = [
        ['value' => '', 'label' => 'All Status'],
        ['value' => 'active', 'label' => 'Published'],
        ['value' => 'inactive', 'label' => 'Draft'],
    ];
    $blogListConfig = [
        'type' => (string) request('type', ''),
        'status' => (string) request('status', ''),
        'types' => $typeOptions,
        'statuses' => $statusOptions,
    ];
@endphp

<script id="blog-list-config" type="application/json">{!! json_encode($blogListConfig, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>

<style>
    @keyframes spAdminShimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
    .sp-skeleton {
        background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
        background-size: 200% 100%;
        animation: spAdminShimmer 1.3s ease-in-out infinite;
    }
    @media (prefers-reduced-motion: reduce) {
        .sp-skeleton { animation: none !important; }
    }
</style>

<div x-data="blogListPage()" @keydown.escape.window="openType = false; openStatus = false; previewOpen = false" class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-gray-200">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 leading-snug tracking-tight">Blogs</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your published articles, drafts, and updates.</p>
        </div>
        <a href="{{ route('admin.blogs.create') }}"
           class="h-10 px-5 inline-flex items-center justify-center gap-2 bg-primary text-white text-sm font-semibold rounded-xl hover:opacity-90 shadow-sm transition shrink-0">
            <i class="fas fa-plus text-xs"></i> New Blog
        </a>
    </div>

    @if(session('success'))
        <div role="status" aria-live="polite" class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            @if(session('undo_blog_id'))
                <form action="{{ route('admin.blogs.restore', session('undo_blog_id')) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition cursor-pointer">
                        <i class="fas fa-undo mr-1"></i> Undo
                    </button>
                </form>
            @endif
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="text-xs font-semibold text-gray-500">Total Blogs</div>
            <div class="text-2xl font-bold text-gray-900 mt-1">{{ $total ?? 0 }}</div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="text-xs font-semibold text-gray-500">Published</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $active ?? 0 }}</div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="text-xs font-semibold text-gray-500">Drafts</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $drafts ?? 0 }}</div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="text-xs font-semibold text-gray-500">Showing Now</div>
            <div class="text-2xl font-bold text-gray-900 mt-1">{{ $blogs->count() }}</div>
        </div>
    </div>

    <!-- Unified Filter Bar (keeps Search + Type + Status together) -->
    <form method="GET" action="{{ route('admin.blogs.index') }}" @submit="isFiltering = true"
          class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
        <input type="hidden" name="type" :value="type">
        <input type="hidden" name="status" :value="status">

        <div class="lg:col-span-5 relative">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
            <input name="search" value="{{ request('search') }}" type="text"
                   placeholder="Search by title, keyword, or author..."
                   class="w-full h-10 rounded-xl border border-gray-300 pl-9 pr-3.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
        </div>

        <!-- Custom Type Dropdown -->
        <div class="lg:col-span-2 relative" @click.outside="openType = false">
            <button type="button" aria-haspopup="listbox" :aria-expanded="openType"
                    @click="openType = !openType; openStatus = false"
                    class="w-full h-10 flex items-center justify-between rounded-xl border border-gray-300 bg-white px-3.5 text-sm text-gray-800 hover:border-primary transition cursor-pointer">
                <span class="truncate" x-text="labelFor(types, type, 'All Types')"></span>
                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform" :class="openType ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openType" x-cloak x-transition role="listbox"
                 class="absolute z-40 mt-1.5 w-full rounded-xl border border-gray-200 bg-white shadow-xl p-1.5 space-y-0.5 overflow-hidden">
                <template x-for="opt in types" :key="opt.value">
                    <button type="button" role="option" :aria-selected="type === opt.value"
                            @click="type = opt.value; openType = false"
                            :class="type === opt.value ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-700 hover:bg-gray-50'"
                            class="w-full h-9 rounded-lg flex items-center justify-between px-3 text-sm text-left transition cursor-pointer">
                        <span class="truncate" x-text="opt.label"></span>
                        <i x-show="type === opt.value" class="fas fa-check text-xs shrink-0"></i>
                    </button>
                </template>
            </div>
        </div>

        <!-- Custom Status Dropdown -->
        <div class="lg:col-span-2 relative" @click.outside="openStatus = false">
            <button type="button" aria-haspopup="listbox" :aria-expanded="openStatus"
                    @click="openStatus = !openStatus; openType = false"
                    class="w-full h-10 flex items-center justify-between rounded-xl border border-gray-300 bg-white px-3.5 text-sm text-gray-800 hover:border-primary transition cursor-pointer">
                <span class="truncate" x-text="labelFor(statuses, status, 'All Status')"></span>
                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform" :class="openStatus ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openStatus" x-cloak x-transition role="listbox"
                 class="absolute z-40 mt-1.5 w-full rounded-xl border border-gray-200 bg-white shadow-xl p-1.5 space-y-0.5 overflow-hidden">
                <template x-for="opt in statuses" :key="opt.value">
                    <button type="button" role="option" :aria-selected="status === opt.value"
                            @click="status = opt.value; openStatus = false"
                            :class="status === opt.value ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-700 hover:bg-gray-50'"
                            class="w-full h-9 rounded-lg flex items-center justify-between px-3 text-sm text-left transition cursor-pointer">
                        <span class="truncate" x-text="opt.label"></span>
                        <i x-show="status === opt.value" class="fas fa-check text-xs shrink-0"></i>
                    </button>
                </template>
            </div>
        </div>

        <div class="lg:col-span-3 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 h-10 px-4 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-primary transition cursor-pointer">
                Filter
            </button>
            <a href="{{ route('admin.blogs.index') }}"
               class="h-10 px-4 inline-flex items-center justify-center rounded-xl border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                Reset
            </a>
        </div>
    </form>

    <!-- Loading Skeleton Rows (shown while applying filters) -->
    <div x-show="isFiltering" x-cloak aria-busy="true" aria-label="Loading blogs" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-4">
        @for($i = 0; $i < 5; $i++)
            <div class="flex items-center gap-4">
                <div class="w-16 h-11 rounded-lg sp-skeleton shrink-0"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-4 w-2/3 rounded sp-skeleton"></div>
                    <div class="h-3 w-1/3 rounded sp-skeleton"></div>
                </div>
                <div class="hidden sm:block h-6 w-20 rounded-full sp-skeleton"></div>
                <div class="h-8 w-24 rounded-lg sp-skeleton"></div>
            </div>
        @endfor
    </div>

    <!-- Desktop Table View -->
    <div x-show="!isFiltering" class="hidden md:block bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Blog</th>
                        <th class="px-4 py-3.5 font-semibold">Type &amp; Language</th>
                        <th class="px-4 py-3.5 font-semibold">Author &amp; Date</th>
                        <th class="px-4 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($blogs as $blog)
                        @php
                            $previewPayload = [
                                'id' => $blog->id,
                                'title' => $blog->title,
                                'slug' => $blog->slug,
                                'subtitle' => $blog->subtitle,
                                'tldr' => $blog->tldr,
                                'content' => $blog->content,
                                'author' => $blog->author ?: 'Surya Path Team',
                                'type' => \App\Models\Blog::types()[$blog->type] ?? ucfirst((string) $blog->type),
                                'language' => $blog->language?->name ?? 'N/A',
                                'image' => $blog->blog_image ? $blog->blog_image_url : '',
                                'reading_time' => $blog->reading_time_minutes ?? 1,
                                'is_active' => (bool) $blog->is_active,
                                'date' => optional($blog->published_at ?? $blog->created_at)->format('d M Y'),
                                'edit_url' => route('admin.blogs.edit', $blog->id),
                            ];
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="px-5 py-4 max-w-md">
                                <div class="flex items-center gap-3.5">
                                    @if($blog->blog_image)
                                        <img src="{{ $blog->blog_image_url }}" alt="{{ $blog->image_alt ?: $blog->title }}"
                                             class="w-16 h-11 rounded-lg object-cover border border-gray-200 shrink-0" loading="lazy">
                                    @else
                                        <div class="w-16 h-11 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400 shrink-0">
                                            <i class="far fa-image"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <button type="button" data-blog="{{ json_encode($previewPayload, JSON_UNESCAPED_UNICODE) }}"
                                                @click="openPreview($event)"
                                                class="text-left font-semibold text-gray-900 hover:text-primary line-clamp-1 transition cursor-pointer">
                                            {{ $blog->title }}
                                        </button>
                                        <div class="text-xs text-gray-500 truncate mt-0.5">
                                            {{ $blog->slug ? '/blogs/' . $blog->slug : ($blog->subtitle ?: 'No summary') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-semibold text-gray-800">{{ \App\Models\Blog::types()[$blog->type] ?? ucfirst((string) $blog->type) }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ $blog->language?->name ?? 'N/A' }} ({{ strtoupper($blog->language?->code ?? '-') }})</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-semibold text-gray-800">{{ $blog->author ?: '-' }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ optional($blog->published_at ?? $blog->created_at)->format('d M Y') }}
                                    @if(!empty($blog->reading_time_minutes)) · {{ $blog->reading_time_minutes }} min @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($blog->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                                        <i class="fas fa-circle text-[6px]"></i> Published
                                    </span>
                                @elseif($blog->published_at && $blog->published_at->isFuture())
                                    <div class="flex flex-col items-start gap-0.5">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold">
                                            <i class="far fa-clock text-[9px]"></i> Scheduled
                                        </span>
                                        <span class="text-[11px] text-blue-600/80 pl-1">{{ $blog->published_at->format('d M Y, h:i A') }}</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold">
                                        <i class="fas fa-circle text-[6px]"></i> Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" data-blog="{{ json_encode($previewPayload, JSON_UNESCAPED_UNICODE) }}"
                                            @click="openPreview($event)" title="Preview"
                                            class="w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 inline-flex items-center justify-center transition cursor-pointer">
                                        <i class="far fa-eye text-xs"></i>
                                    </button>
                                    <a href="{{ route('admin.blogs.edit', $blog->id) }}" title="Edit"
                                       class="w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-700 hover:bg-primary hover:text-white hover:border-primary inline-flex items-center justify-center transition">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this blog post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete"
                                                class="w-9 h-9 rounded-lg border border-gray-200 bg-white text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600 inline-flex items-center justify-center transition cursor-pointer">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <i class="far fa-newspaper text-3xl text-gray-300 mb-2 block"></i>
                                <div class="text-sm font-medium">No blog posts found.</div>
                                <a href="{{ route('admin.blogs.create') }}" class="inline-block mt-3 text-xs font-semibold text-primary hover:underline">Create your first blog →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View (no horizontal scroll on phones) -->
    <div x-show="!isFiltering" class="md:hidden space-y-3">
        @forelse($blogs as $blog)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 space-y-3">
                <div class="flex items-start gap-3">
                    @if($blog->blog_image)
                        <img src="{{ $blog->blog_image_url }}" alt="{{ $blog->image_alt ?: $blog->title }}"
                             class="w-20 h-14 rounded-lg object-cover border border-gray-200 shrink-0" loading="lazy">
                    @else
                        <div class="w-20 h-14 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400 shrink-0">
                            <i class="far fa-image"></i>
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="text-[11px] font-semibold text-gray-500">{{ \App\Models\Blog::types()[$blog->type] ?? ucfirst((string) $blog->type) }} · {{ strtoupper($blog->language?->code ?? '-') }}</span>
                            @if($blog->is_active)
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-semibold border border-emerald-200">Published</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-200">Draft</span>
                            @endif
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 line-clamp-2">{{ $blog->title }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $blog->author ?: '-' }} · {{ optional($blog->published_at ?? $blog->created_at)->format('d M Y') }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                    <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                       class="h-9 px-4 inline-flex items-center gap-1.5 rounded-lg bg-primary text-white text-xs font-semibold">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this blog post?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="h-9 px-3.5 inline-flex items-center gap-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-semibold cursor-pointer">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center text-gray-500 text-sm">
                No blog posts found.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($blogs->total() > 0)
        <div class="mt-5 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-gray-500">
            <div>Showing <strong>{{ $blogs->firstItem() ?? 0 }}</strong> to <strong>{{ $blogs->lastItem() ?? 0 }}</strong> of <strong>{{ $blogs->total() }}</strong> blogs</div>
            <div>{{ $blogs->withQueryString()->links() }}</div>
        </div>
    @endif

    <!-- Clean Real Preview Modal -->
    <div x-show="previewOpen" x-cloak @keydown.escape.window="previewOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white w-full max-w-2xl max-h-[88vh] rounded-2xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden"
             @click.outside="previewOpen = false">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center gap-2 text-xs">
                    <span class="px-2.5 py-0.5 rounded-full font-semibold"
                          :class="selected.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                          x-text="selected.is_active ? 'Published' : 'Draft'"></span>
                    <span class="text-gray-500" x-text="selected.type + ' · ' + selected.language"></span>
                </div>
                <button type="button" @click="previewOpen = false" class="w-8 h-8 rounded-lg hover:bg-gray-200 text-gray-500 flex items-center justify-center cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-4">
                <template x-if="selected.image">
                    <img :src="selected.image" :alt="selected.title" class="w-full max-h-64 object-cover rounded-xl border border-gray-200">
                </template>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 leading-snug" x-text="selected.title"></h2>
                    <p class="text-xs text-gray-500 mt-1" x-text="selected.author + ' · ' + selected.date + ' · ' + selected.reading_time + ' min read'"></p>
                    <p class="text-xs text-primary mt-1" x-show="selected.slug" x-text="'/blogs/' + selected.slug"></p>
                </div>
                <div x-show="selected.tldr" class="rounded-xl bg-amber-50/70 border border-amber-200 p-3.5 text-sm text-gray-800 leading-relaxed">
                    <div class="text-[11px] font-bold uppercase text-amber-800 mb-1">Quick Summary</div>
                    <p x-text="selected.tldr"></p>
                </div>
                <div class="text-sm text-gray-700 leading-relaxed space-y-3 prose max-w-none" x-html="selected.content || '<p class=&quot;text-gray-400&quot;>No content written yet.</p>'"></div>
            </div>

            <div class="px-5 py-3.5 border-t border-gray-200 bg-gray-50 flex items-center justify-end gap-2">
                <button type="button" @click="previewOpen = false" class="h-9 px-4 rounded-lg border border-gray-300 text-xs font-semibold text-gray-700 cursor-pointer">Close</button>
                <a :href="selected.edit_url || '#'" class="h-9 px-4 inline-flex items-center gap-1.5 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90">
                    <i class="fas fa-edit"></i> Edit Blog
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function blogListPage() {
    const cfg = JSON.parse(document.getElementById('blog-list-config').textContent);
    return {
        type: cfg.type,
        status: cfg.status,
        types: cfg.types,
        statuses: cfg.statuses,
        openType: false,
        openStatus: false,
        previewOpen: false,
        isFiltering: false,
        selected: {},
        labelFor(list, val, fallback) {
            const found = list.find(i => String(i.value) === String(val));
            return found ? found.label : fallback;
        },
        openPreview(event) {
            try {
                this.selected = JSON.parse(event.currentTarget.getAttribute('data-blog') || '{}');
                this.previewOpen = true;
            } catch (e) {
                this.selected = {};
            }
        }
    };
}
</script>
@endsection
