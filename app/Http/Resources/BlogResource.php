<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Blog */
class BlogResource extends JsonResource
{
    /**
     * Transform the resource into an array (full detail payload).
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
            'subtitle' => $this->subtitle,
            'content' => $this->when(array_key_exists('content', $attributes), fn () => $this->content),
            'author' => $this->author,
            'type' => $this->type,
            'blog_image' => $this->blog_image,
            'blog_image_url' => $this->blog_image_url,
            'image' => $this->blog_image_url,
            'blog_tags' => $this->blog_tags ?? [],
            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->when(array_key_exists('updated_at', $attributes), fn () => $this->updated_at?->toIso8601String()),
        ];
    }

    /**
     * Consistent lightweight summary array for lists, search, and caching.
     *
     * @return array<string, mixed>
     */
    public static function summary($blog): array
    {
        return [
            'id' => $blog->id,
            'language_id' => $blog->language_id,
            'title' => $blog->title,
            'subtitle' => $blog->subtitle,
            'author' => $blog->author,
            'type' => $blog->type,
            'blog_image' => $blog->blog_image,
            'blog_image_url' => $blog->blog_image_url,
            'image' => $blog->blog_image_url,
            'blog_tags' => $blog->blog_tags ?? [],
            'is_active' => (bool) $blog->is_active,
            'created_at' => $blog->created_at?->toIso8601String(),
        ];
    }
}
