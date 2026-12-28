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

class BlogService
{
    public const LIST_CACHE_TTL = 3600;
    public const DETAIL_CACHE_TTL = 3600;
    public const LANGUAGE_CACHE_TTL = 86400;

    /**
     * Resolve a language by code or ID, falling back to the active default language.
     */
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

    /**
     * Active languages list for forms/filters.
     */
    public function getActiveLanguages(): Collection
    {
        return Language::where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Get active blogs for API and Website reuse.
     */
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
                'subtitle',
                'author',
                'blog_image',
                'blog_tags',
                'type',
                'is_active',
                'created_at',
            ])
                ->orderByDesc('created_at')
                ->get()
                ->map(fn (Blog $blog) => $this->formatSummary($blog));
        });

        return $limit !== null ? $blogs->take($limit)->values() : $blogs;
    }

    /**
     * Get a single active blog by ID (cached).
     */
    public function getActiveBlogById(int|string $id): ?Blog
    {
        return CacheHelper::remember("blog:detail:{$id}", self::DETAIL_CACHE_TTL, function () use ($id) {
            return Blog::where('id', $id)
                ->where('is_active', true)
                ->first();
        });
    }

    /**
     * Search active blogs by keyword, type, and tags.
     */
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
                    ->orWhere('subtitle', 'like', "%{$term}%")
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

        return $query->orderByDesc('created_at')
            ->get()
            ->map(fn (Blog $blog) => $this->formatSummary($blog));
    }

    /**
     * Paginated list for Admin panel with filters.
     */
    public function getAdminPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Blog::with('language');

        if (!empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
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
     * Aggregate counts for Admin dashboard cards.
     *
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

    /**
     * Find any blog by ID (Admin use).
     */
    public function findById(int|string $id): Blog
    {
        return Blog::findOrFail($id);
    }

    /**
     * Create a new blog post, store optional image, and clear caches.
     */
    public function createBlog(array $data, ?UploadedFile $image = null): Blog
    {
        if ($image) {
            $data['blog_image'] = MediaHelper::optimizeAndStoreImage($image, 'blogs/images', 'blog');
        }

        $data['blog_tags'] = array_values($data['blog_tags'] ?? []);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $blog = Blog::create($data);
        $this->clearCache($blog->id, (int) $blog->language_id);

        return $blog;
    }

    /**
     * Update an existing blog post, replace image if provided, and clear caches.
     */
    public function updateBlog(Blog $blog, array $data, ?UploadedFile $image = null): Blog
    {
        $oldLangId = (int) $blog->language_id;

        if ($image) {
            if ($blog->blog_image && Storage::disk('public')->exists($blog->blog_image)) {
                Storage::disk('public')->delete($blog->blog_image);
            }
            $data['blog_image'] = MediaHelper::optimizeAndStoreImage($image, 'blogs/images', 'blog');
        }

        $data['blog_tags'] = array_values($data['blog_tags'] ?? []);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $blog->update($data);

        $this->clearCache($blog->id, $oldLangId);
        if ((int) $blog->language_id !== $oldLangId) {
            $this->clearCache($blog->id, (int) $blog->language_id);
        }

        return $blog;
    }

    /**
     * Delete a blog post, remove its stored image, and clear caches.
     */
    public function deleteBlog(Blog $blog): void
    {
        $blogId = $blog->id;
        $langId = (int) $blog->language_id;

        if ($blog->blog_image && Storage::disk('public')->exists($blog->blog_image)) {
            Storage::disk('public')->delete($blog->blog_image);
        }

        $blog->delete();
        $this->clearCache($blogId, $langId);
    }

    /**
     * Consistent summary payload delegated to BlogResource (zero duplication).
     */
    public function formatSummary(Blog $blog): array
    {
        return BlogResource::summary($blog);
    }

    /**
     * Invalidate blog caches after Admin create / update / delete.
     */
    public function clearCache(int|string|null $blogId = null, ?int $languageId = null): void
    {
        Cache::forget('blogs:all_active');

        if ($languageId !== null) {
            Cache::forget("blogs:lang:{$languageId}");
        } else {
            foreach (Language::pluck('id') as $id) {
                Cache::forget("blogs:lang:{$id}");
            }
        }

        if ($blogId !== null) {
            Cache::forget("blog:detail:{$blogId}");
        }
    }
}
