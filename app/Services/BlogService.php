<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\CacheHelper;
use App\Helpers\MediaHelper;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use App\Models\Language;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogService
{
    public const LIST_CACHE_TTL = 3600;
    public const DETAIL_CACHE_TTL = 3600;
    public const LANGUAGE_CACHE_TTL = 86400;

    public function resolveLanguage(int|string|null $langKey = null): ?Language
    {
        $language = null;

        if ($langKey !== null && $langKey !== '') {
            $cacheKey = "language:code:{$langKey}";
            $language = CacheHelper::remember($cacheKey, self::LANGUAGE_CACHE_TTL, function () use ($langKey) {
                return Language::where('code', $langKey)->orWhere('id', $langKey)->first();
            }, -1800, 1800);
        }

        if (!$language) {
            $language = CacheHelper::remember('language:default', self::LANGUAGE_CACHE_TTL, function () {
                return Language::where('is_active', true)->first() ?? Language::first();
            }, -1800, 1800);
        }

        return $language;
    }

    public function getActiveLanguages(): Collection
    {
        return Language::where('is_active', true)->orderBy('name')->get();
    }

    public function getActiveBlogs(int|string|null $langKey = null, ?int $limit = null): Collection
    {
        $language = $this->resolveLanguage($langKey);
        $cacheKey = $language ? "blogs:lang:{$language->id}" : 'blogs:all_active';

        $blogs = CacheHelper::remember($cacheKey, self::LIST_CACHE_TTL, function () use ($language) {
            $query = Blog::where('is_active', true);
            if ($language) {
                $query->where('language_id', $language->id);
            }

            return $query->select([
                'id',
                'language_id',
                'title',
                'slug',
                'subtitle',
                'tldr',
                'author',
                'blog_image',
                'image_alt',
                'blog_tags',
                'primary_keyword',
                'reading_time_minutes',
                'views_count',
                'type',
                'is_active',
                'published_at',
                'created_at',
            ])
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->get()
                ->map(fn (Blog $blog) => $this->formatSummary($blog));
        });

        return $limit !== null ? $blogs->take($limit)->values() : $blogs;
    }

    public function getActiveBlogById(int|string $id): ?Blog
    {
        return CacheHelper::remember("blog:detail:{$id}", self::DETAIL_CACHE_TTL, function () use ($id) {
            return Blog::where('id', $id)
                ->where('is_active', true)
                ->first();
        });
    }

    /**
     * Cursor-paginated active blogs for infinite-scroll API clients (summary columns only).
     *
     * @return array{blogs: array<int, array<string, mixed>>, pagination: array<string, mixed>}
     */
    public function getActiveBlogsCursor(int|string|null $langKey = null, int $perPage = 12, ?string $cursor = null): array
    {
        $perPage = max(1, min(50, $perPage));
        $language = $this->resolveLanguage($langKey);
        $query = Blog::where('is_active', true);

        if ($language) {
            $query->where('language_id', $language->id);
        }

        $paginator = $query->select([
            'id',
            'language_id',
            'title',
            'slug',
            'subtitle',
            'tldr',
            'author',
            'blog_image',
            'image_alt',
            'blog_tags',
            'primary_keyword',
            'reading_time_minutes',
            'views_count',
            'type',
            'is_active',
            'published_at',
            'created_at',
        ])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->cursorPaginate($perPage, ['*'], 'cursor', $cursor);

        return [
            'blogs' => collect($paginator->items())->map(fn (Blog $blog) => $this->formatSummary($blog))->values()->all(),
            'pagination' => [
                'per_page' => $paginator->perPage(),
                'next_cursor' => $paginator->nextCursor()?->encode(),
                'prev_cursor' => $paginator->previousCursor()?->encode(),
                'has_more' => $paginator->hasMorePages(),
            ],
        ];
    }

    /**
     * Cursor-paginated fast search (MySQL FULLTEXT on title/subtitle/keyword/author/content + JSON tags).
     *
     * @return array{blogs: array<int, array<string, mixed>>, pagination: array<string, mixed>}
     */
    public function searchActiveBlogsCursor(
        int|string|null $langKey = null,
        ?string $search = null,
        ?string $type = null,
        string|array|null $tags = null,
        int $perPage = 12,
        ?string $cursor = null
    ): array {
        $perPage = max(1, min(50, $perPage));
        $language = $this->resolveLanguage($langKey);
        $query = Blog::where('is_active', true);

        if ($language) {
            $query->where('language_id', $language->id);
        }

        $term = $search !== null ? mb_substr(trim($search), 0, 100) : '';
        if ($term !== '') {
            if (\Illuminate\Support\Facades\Schema::getConnection()->getDriverName() === 'mysql') {
                $boolean = $this->toFulltextBooleanQuery($term);
                if ($boolean !== '') {
                    $query->where(function ($q) use ($boolean, $term) {
                        $q->whereRaw(
                            'MATCH(title, subtitle, content) AGAINST(? IN BOOLEAN MODE)',
                            [$boolean]
                        )
                            ->orWhere('primary_keyword', 'like', $term . '%')
                            ->orWhere('author', 'like', $term . '%')
                            ->orWhere('slug', 'like', $term . '%');
                    });
                } else {
                    $query->where(function ($q) use ($term) {
                        $q->where('title', 'like', "%{$term}%")
                            ->orWhere('slug', 'like', $term . '%')
                            ->orWhere('primary_keyword', 'like', "%{$term}%");
                    });
                }
            } else {
                $query->where(function ($q) use ($term) {
                    $q->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('subtitle', 'like', "%{$term}%")
                        ->orWhere('primary_keyword', 'like', "%{$term}%")
                        ->orWhere('author', 'like', "%{$term}%")
                        ->orWhere('content', 'like', "%{$term}%");
                });
            }
        }

        if ($type !== null && trim($type) !== '') {
            $query->where('type', mb_substr(trim($type), 0, 60));
        }

        if (!empty($tags)) {
            $tagArray = is_string($tags) ? explode(',', $tags) : (array) $tags;
            $tagArray = array_slice($tagArray, 0, 10);
            foreach ($tagArray as $tagItem) {
                $tagItem = mb_substr(trim((string) $tagItem), 0, 50);
                if ($tagItem !== '') {
                    $query->whereJsonContains('blog_tags', $tagItem);
                }
            }
        }

        $paginator = $query->select([
            'id',
            'language_id',
            'title',
            'slug',
            'subtitle',
            'tldr',
            'author',
            'blog_image',
            'image_alt',
            'blog_tags',
            'primary_keyword',
            'reading_time_minutes',
            'views_count',
            'type',
            'is_active',
            'published_at',
            'created_at',
        ])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->cursorPaginate($perPage, ['*'], 'cursor', $cursor);

        return [
            'blogs' => collect($paginator->items())->map(fn (Blog $blog) => $this->formatSummary($blog))->values()->all(),
            'pagination' => [
                'per_page' => $paginator->perPage(),
                'next_cursor' => $paginator->nextCursor()?->encode(),
                'prev_cursor' => $paginator->previousCursor()?->encode(),
                'has_more' => $paginator->hasMorePages(),
            ],
        ];
    }

    /**
     * Convert raw search text into safe MySQL FULLTEXT boolean query tokens (prefix match).
     */
    private function toFulltextBooleanQuery(string $term): string
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', $term, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = [];
        foreach (array_slice($words, 0, 8) as $word) {
            if (mb_strlen($word) >= 2) {
                $tokens[] = '+' . $word . '*';
            }
        }
        return implode(' ', $tokens);
    }

    /**
     * Find a single active blog strictly by slug (cached; no numeric ID enumeration for public API).
     */
    public function getActiveBlogBySlugStrict(string $slug): ?Blog
    {
        $cleanSlug = trim($slug);
        if ($cleanSlug === '') {
            return null;
        }

        return CacheHelper::remember("blog:slug:{$cleanSlug}", self::DETAIL_CACHE_TTL, function () use ($cleanSlug) {
            return Blog::where('slug', $cleanSlug)
                ->where('is_active', true)
                ->first();
        });
    }

    /**
     * Cached formatted HTML + Table of Contents for a blog (never re-runs regex on every API hit).
     *
     * @return array{html: string, toc: array<int, array{level: string, id: string, label: string}>}
     */
    public function getFormattedContent(Blog $blog): array
    {
        return CacheHelper::remember("blog:formatted:{$blog->id}", self::DETAIL_CACHE_TTL, function () use ($blog) {
            return app(RichContentService::class)->formatForDisplay((string) ($blog->content ?? ''), true);
        });
    }

    /**
     * Read live view count from lightweight separate cache key (avoids busting detail cache on every view).
     */
    public function getLiveViewsCount(Blog $blog): int
    {
        try {
            $key = "blog:views:{$blog->id}";
            if (!Cache::has($key)) {
                $dbCount = (int) (Blog::where('id', $blog->id)->value('views_count') ?? $blog->views_count ?? 0);
                Cache::forever($key, $dbCount);
                return $dbCount;
            }
            return (int) Cache::get($key, (int) ($blog->views_count ?? 0));
        } catch (\Throwable) {
            return (int) ($blog->views_count ?? 0);
        }
    }

    /**
     * Record a unique view per visitor IP/blog within a 30-minute window (atomic DB increment + lightweight counter).
     */
    public function recordView(Blog $blog, ?string $viewerKey = null): void
    {
        try {
            $dedupKey = 'blog_viewed:' . $blog->id . ':' . sha1($viewerKey ?: (request()->ip() ?? 'guest'));
            if (Cache::add($dedupKey, 1, 1800)) {
                Blog::where('id', $blog->id)->increment('views_count');
                $viewsKey = "blog:views:{$blog->id}";
                if (Cache::has($viewsKey)) {
                    Cache::increment($viewsKey);
                } else {
                    $dbCount = (int) (Blog::where('id', $blog->id)->value('views_count') ?? ((int) $blog->views_count + 1));
                    Cache::forever($viewsKey, $dbCount);
                }
                $blog->views_count = (int) Cache::get($viewsKey, ((int) $blog->views_count) + 1);
            }
        } catch (\Throwable) {
            // Never block page render on view counter failure
        }
    }

    /**
     * Public website paginated list with optional search, type & language filters.
     */
    public function getPublicPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Blog::with('language')->where('is_active', true);

        if (!empty($filters['q'])) {
            $term = trim((string) $filters['q']);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('subtitle', 'like', "%{$term}%")
                    ->orWhere('tldr', 'like', "%{$term}%")
                    ->orWhere('primary_keyword', 'like', "%{$term}%")
                    ->orWhere('author', 'like', "%{$term}%")
                    ->orWhere('content', 'like', "%{$term}%");
            });
        }

        if (!empty($filters['type'])) {
            $query->where('type', trim((string) $filters['type']));
        }

        if (!empty($filters['category'])) {
            $catSlug = strtolower(trim((string) $filters['category']));
            $catMeta = collect(Blog::categories())->firstWhere('slug', $catSlug);
            $catLabel = $catMeta['label'] ?? str_replace('-', ' ', $catSlug);
            $query->where(function ($q) use ($catLabel, $catSlug) {
                $q->where('type', $catSlug)
                    ->orWhere('title', 'like', "%{$catLabel}%")
                    ->orWhere('primary_keyword', 'like', "%{$catLabel}%")
                    ->orWhere('blog_tags', 'like', "%{$catLabel}%");
            });
        }

        if (!empty($filters['lang'])) {
            $langCode = trim((string) $filters['lang']);
            $query->whereHas('language', fn ($lq) => $lq->where('code', $langCode));
        }

        return $query->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Cached JSON payload for live debounced /blog search (invalidated via version bump in clearCache).
     *
     * @return array{total: int, items: list<array<string, mixed>>}
     */
    public function searchPublicJson(array $filters = [], int $perPage = 12): array
    {
        $ver = (int) Cache::get('blogs:public:version', 1);
        $q = mb_strtolower(trim((string) ($filters['q'] ?? '')));
        $cat = mb_strtolower(trim((string) ($filters['category'] ?? '')));
        $lang = mb_strtolower(trim((string) ($filters['lang'] ?? '')));
        $cacheKey = 'blogs:public:search:v' . $ver . ':' . md5("{$q}|{$cat}|{$lang}|{$perPage}");

        return Cache::remember($cacheKey, 300, function () use ($filters, $perPage) {
            $paginator = $this->getPublicPaginated($filters, $perPage);
            $items = [];
            foreach ($paginator->items() as $blog) {
                $items[] = [
                    'id' => $blog->id,
                    'title' => $blog->title,
                    'url' => url('/blog/' . ($blog->slug ?: $blog->id)),
                    'author' => $blog->author ?: 'Surya Path Team',
                    'image' => $blog->blog_image ? $blog->blog_image_url : null,
                    'image_alt' => $blog->image_alt ?: $blog->title,
                    'views' => $blog->formatted_views,
                    'date' => optional($blog->published_at ?? $blog->created_at)->format('F j, Y'),
                ];
            }

            return [
                'total' => $paginator->total(),
                'items' => $items,
            ];
        });
    }

    /**
     * Exact 14 Astrotalk topic categories with live published counts.
     *
     * @return list<array{slug: string, label: string, icon: string, count: int}>
     */
    public function getPublicCategoriesWithCounts(?string $langCode = null): array
    {
        $base = Blog::where('is_active', true);
        if ($langCode) {
            $base->whereHas('language', fn ($lq) => $lq->where('code', $langCode));
        }
        $allBlogs = $base->select(['id', 'type', 'title', 'primary_keyword', 'blog_tags'])->get();

        $out = [];
        foreach (Blog::categories() as $cat) {
            $needle = mb_strtolower($cat['label']);
            $count = $allBlogs->filter(function (Blog $b) use ($needle, $cat) {
                $hay = mb_strtolower(
                    ($b->type ?? '') . ' ' .
                    ($b->title ?? '') . ' ' .
                    ($b->primary_keyword ?? '') . ' ' .
                    implode(' ', is_array($b->blog_tags) ? $b->blog_tags : [])
                );
                return str_contains($hay, $needle) || ($b->type ?? '') === $cat['slug'];
            })->count();

            $out[] = [
                'slug' => $cat['slug'],
                'label' => $cat['label'],
                'icon' => $cat['icon'],
                'count' => $count,
            ];
        }

        return $out;
    }

    public function getTotalPublishedCount(?string $langCode = null): int
    {
        $q = Blog::where('is_active', true);
        if ($langCode) {
            $q->whereHas('language', fn ($lq) => $lq->where('code', $langCode));
        }
        return $q->count();
    }

    /**
     * Languages that currently have at least one published blog (dynamic, no empty languages).
     */
    public function getPublicLanguagesWithCounts(): Collection
    {
        return Language::where('is_active', true)
            ->whereHas('blogs', fn ($q) => $q->where('is_active', true))
            ->withCount(['blogs as active_blogs_count' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();
    }

    /**
     * Find a single active blog by slug (or numeric ID fallback).
     */
    public function getActiveBlogBySlug(string $slug): ?Blog
    {
        $query = Blog::with('language')->where('is_active', true);
        $blog = (clone $query)->where('slug', $slug)->first();
        if (!$blog && ctype_digit($slug)) {
            $blog = (clone $query)->where('id', (int) $slug)->first();
        }
        return $blog;
    }

    /**
     * Related active blogs excluding the current post.
     */
    public function getRelatedBlogs(Blog $blog, int $limit = 3): Collection
    {
        return Blog::where('is_active', true)
            ->where('id', '!=', $blog->id)
            ->orderByRaw('CASE WHEN type = ? THEN 0 ELSE 1 END', [$blog->type])
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take($limit)
            ->get();
    }

    public function searchActiveBlogs(
        int|string|null $langKey = null,
        ?string $search = null,
        ?string $type = null,
        string|array|null $tags = null
    ): Collection {
        $language = $this->resolveLanguage($langKey);
        $query = Blog::where('is_active', true);

        if ($language) {
            $query->where('language_id', $language->id);
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%")
                    ->orWhere('subtitle', 'like', "%{$term}%")
                    ->orWhere('primary_keyword', 'like', "%{$term}%")
                    ->orWhere('author', 'like', "%{$term}%")
                    ->orWhere('content', 'like', "%{$term}%");
            });
        }

        if ($type !== null && trim($type) !== '') {
            $query->where('type', trim($type));
        }

        if (!empty($tags)) {
            $tagArray = is_string($tags) ? explode(',', $tags) : (array) $tags;
            foreach ($tagArray as $tagItem) {
                $tagItem = trim((string) $tagItem);
                if ($tagItem !== '') {
                    $query->whereJsonContains('blog_tags', $tagItem);
                }
            }
        }

        return $query->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Blog $blog) => $this->formatSummary($blog));
    }

    public function getAdminPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Blog::with('language');

        if (!empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('primary_keyword', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            if ($filters['status'] === 'active') {
                $query->where('is_active', true);
            } elseif ($filters['status'] === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();
    }

    /**
     * @return array{total: int, active: int, drafts: int}
     */
    public function getAdminStats(): array
    {
        return [
            'total' => Blog::count(),
            'active' => Blog::where('is_active', true)->count(),
            'drafts' => Blog::where('is_active', false)->count(),
        ];
    }

    public function findById(int|string $id): Blog
    {
        return Blog::findOrFail($id);
    }

    public function generateUniqueSlug(string $titleOrSlug, int $languageId, ?int $ignoreId = null): string
    {
        $base = Str::slug($titleOrSlug);
        if ($base === '') {
            $base = 'blog-post';
        }
        $base = rtrim(substr($base, 0, 180), '-');
        $slug = $base;
        $counter = 2;

        while (
            Blog::where('language_id', $languageId)
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function calculateReadingTime(?string $html): int
    {
        $plain = trim(strip_tags((string) $html));
        if ($plain === '') {
            return 1;
        }
        $words = preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY);
        return max(1, (int) ceil(count($words ?: []) / 200));
    }

    /**
     * Store an inline content image with SEO filename and return its public URL.
     *
     * @return array{url: string, path: string, filename: string}
     */
    public function storeInlineImage(UploadedFile $file, string $seoName): array
    {
        return app(RichContentService::class)->storeInlineImage($file, $seoName, 'blogs');
    }

    public function createBlog(array $data, ?UploadedFile $image = null): Blog
    {
        $langId = (int) $data['language_id'];
        $data['slug'] = $this->generateUniqueSlug((string) ($data['slug'] ?? $data['title']), $langId);
        $data['reading_time_minutes'] = $this->calculateReadingTime($data['content'] ?? '');
        $data['blog_tags'] = array_values($data['blog_tags'] ?? []);
        $data['meta_keywords'] = array_values($data['meta_keywords'] ?? []);
        $data['faqs'] = array_values($data['faqs'] ?? []);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        if (empty($data['image_alt'])) {
            $data['image_alt'] = trim((string) ($data['primary_keyword'] ?: $data['title']));
        }
        if ($data['is_active'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if ($image) {
            $seoName = (string) ($data['primary_keyword'] ?: $data['slug']);
            $data['blog_image'] = MediaHelper::optimizeAndStoreSeoImage($image, 'blogs/images', $seoName);
        }

        $blog = Blog::create($data);
        $this->clearCache($blog->id, $langId);

        return $blog;
    }

    public function updateBlog(Blog $blog, array $data, ?UploadedFile $image = null): Blog
    {
        $oldLangId = (int) $blog->language_id;
        $newLangId = (int) $data['language_id'];

        $data['slug'] = $this->generateUniqueSlug((string) ($data['slug'] ?? $data['title']), $newLangId, (int) $blog->id);
        $data['reading_time_minutes'] = $this->calculateReadingTime($data['content'] ?? '');
        $data['blog_tags'] = array_values($data['blog_tags'] ?? []);
        $data['meta_keywords'] = array_values($data['meta_keywords'] ?? []);
        $data['faqs'] = array_values($data['faqs'] ?? []);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        if (empty($data['image_alt'])) {
            $data['image_alt'] = trim((string) ($data['primary_keyword'] ?: $data['title']));
        }
        if ($data['is_active'] && empty($data['published_at']) && !$blog->published_at) {
            $data['published_at'] = now();
        }
        if ($image) {
            if ($blog->blog_image && Storage::disk('public')->exists($blog->blog_image)) {
                Storage::disk('public')->delete($blog->blog_image);
            }
            $seoName = (string) ($data['primary_keyword'] ?: $data['slug']);
            $data['blog_image'] = MediaHelper::optimizeAndStoreSeoImage($image, 'blogs/images', $seoName);
        }

        $blog->update($data);

        $this->clearCache($blog->id, $oldLangId);
        if ($newLangId !== $oldLangId) {
            $this->clearCache($blog->id, $newLangId);
        }

        return $blog;
    }

    public function deleteBlog(Blog $blog): void
    {
        $blogId = $blog->id;
        $langId = (int) $blog->language_id;

        // Soft-delete so Undo restore keeps the cover image intact
        $blog->delete();
        $this->clearCache($blogId, $langId);
    }

    public function restoreBlog(int|string $id): Blog
    {
        $blog = Blog::withTrashed()->findOrFail($id);
        $blog->restore();
        $this->clearCache($blog->id, (int) $blog->language_id);
        return $blog;
    }

    public function formatSummary(Blog $blog): array
    {
        return BlogResource::summary($blog);
    }

    public function clearCache(int|string|null $blogId = null, ?int $languageId = null): void
    {
        Cache::forget('blogs:all_active');
        $nextVer = ((int) Cache::get('blogs:public:version', 1)) + 1;
        Cache::forever('blogs:public:version', $nextVer);

        if ($languageId !== null) {
            Cache::forget("blogs:lang:{$languageId}");
        } else {
            foreach (Language::pluck('id') as $id) {
                Cache::forget("blogs:lang:{$id}");
            }
        }

        if ($blogId !== null) {
            Cache::forget("blog:detail:{$blogId}");
            Cache::forget("blog:formatted:{$blogId}");
            $slug = Blog::withTrashed()->where('id', $blogId)->value('slug');
            if ($slug) {
                Cache::forget("blog:slug:{$slug}");
            }
        }
    }
}
