<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Blog */
class BlogResource extends JsonResource
{
    /**
     * Full detail payload for API & future web views.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $attributes = $this->resource->getAttributes();

        return [
            'id' => $this->id,
            'language_id' => $this->language_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'subtitle' => $this->subtitle,
            'tldr' => $this->tldr,
            'content' => $this->when(array_key_exists('content', $attributes), fn () => $this->content),
            'author' => $this->author,
            'type' => $this->type,
            'blog_image' => $this->blog_image,
            'blog_image_url' => $this->blog_image_url,
            'image' => $this->blog_image_url,
            'image_alt' => $this->image_alt ?: $this->title,
            'blog_tags' => $this->blog_tags ?? [],
            'meta_title' => $this->meta_title ?: $this->title,
            'meta_description' => $this->meta_description ?: $this->subtitle,
            'primary_keyword' => $this->primary_keyword,
            'meta_keywords' => $this->meta_keywords ?? [],
            'robots' => $this->robots ?: 'index,follow',
            'canonical_url' => $this->canonical_url,
            'faqs' => $this->faqs ?? [],
            'reading_time_minutes' => (int) ($this->reading_time_minutes ?? 1),
            'views_count' => (int) ($this->views_count ?? 0),
            'is_active' => (bool) $this->is_active,
            'published_at' => $this->published_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->when(array_key_exists('updated_at', $attributes), fn () => $this->updated_at?->toIso8601String()),
        ];
    }

    /**
     * Lightweight summary array for lists, search, and caching.
     *
     * @return array<string, mixed>
     */
    public static function summary($blog): array
    {
        return [
            'id' => $blog->id,
            'language_id' => $blog->language_id,
            'title' => $blog->title,
            'slug' => $blog->slug,
            'subtitle' => $blog->subtitle,
            'tldr' => $blog->tldr,
            'author' => $blog->author,
            'type' => $blog->type,
            'blog_image' => $blog->blog_image,
            'blog_image_url' => $blog->blog_image_url,
            'image' => $blog->blog_image_url,
            'image_alt' => $blog->image_alt ?: $blog->title,
            'blog_tags' => $blog->blog_tags ?? [],
            'primary_keyword' => $blog->primary_keyword,
            'reading_time_minutes' => (int) ($blog->reading_time_minutes ?? 1),
            'views_count' => (int) ($blog->views_count ?? 0),
            'is_active' => (bool) $blog->is_active,
            'published_at' => $blog->published_at?->toIso8601String(),
            'created_at' => $blog->created_at?->toIso8601String(),
        ];
    }
}
