<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Blog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $title = trim((string) $this->input('title', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $slug = Str::slug($rawSlug !== '' ? $rawSlug : $title);

        $tags = $this->normalizeChips($this->input('blog_tags', []));
        $metaKeywords = $this->normalizeChips($this->input('meta_keywords', []));

        $rawFaqs = $this->input('faqs', []);
        $faqs = [];
        if (is_array($rawFaqs)) {
            foreach ($rawFaqs as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $q = trim((string) ($row['question'] ?? ''));
                $a = trim((string) ($row['answer'] ?? ''));
                if ($q !== '' && $a !== '') {
                    $faqs[] = ['question' => $q, 'answer' => $a];
                }
            }
        }

        $robots = trim((string) $this->input('robots', 'index,follow'));
        if (!array_key_exists($robots, Blog::ROBOTS_OPTIONS)) {
            $robots = 'index,follow';
        }

        $this->merge([
            'slug' => $slug !== '' ? substr($slug, 0, 190) : null,
            'blog_tags' => $tags,
            'meta_keywords' => $metaKeywords,
            'faqs' => $faqs,
            'robots' => $robots,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return list<string>
     */
    private function normalizeChips(mixed $value): array
    {
        if (is_string($value)) {
            $items = explode(',', $value);
        } elseif (is_array($value)) {
            $items = $value;
        } else {
            return [];
        }

        $clean = [];
        $seen = [];
        foreach ($items as $item) {
            foreach (explode(',', (string) $item) as $part) {
                $trimmed = trim($part);
                $lower = mb_strtolower($trimmed);
                if ($trimmed !== '' && !isset($seen[$lower])) {
                    $seen[$lower] = true;
                    $clean[] = mb_substr($trimmed, 0, 50);
                }
            }
        }

        return $clean;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'tldr' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'author' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_unique(array_merge(array_keys(Blog::types()), array_column(Blog::categories(), 'slug'))))],
            'blog_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'blog_tags' => ['nullable', 'array'],
            'blog_tags.*' => ['string', 'max:50'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'primary_keyword' => ['nullable', 'string', 'max:120'],
            'meta_keywords' => ['nullable', 'array'],
            'meta_keywords.*' => ['string', 'max:50'],
            'robots' => ['nullable', Rule::in(array_keys(Blog::ROBOTS_OPTIONS))],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'faqs' => ['nullable', 'array', 'max:20'],
            'faqs.*.question' => ['required_with:faqs', 'string', 'max:255'],
            'faqs.*.answer' => ['required_with:faqs', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'language_id' => ['required', 'exists:languages,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a blog title.',
            'type.required' => 'Please select a blog type.',
            'type.in' => 'Selected blog type is invalid.',
            'language_id.required' => 'Please select a language.',
            'language_id.exists' => 'Selected language does not exist.',
            'blog_image.image' => 'Featured image must be a valid image file.',
            'blog_image.mimes' => 'Featured image must be JPG, PNG, or WebP.',
            'blog_image.max' => 'Featured image size must not exceed 10 MB.',
            'meta_title.max' => 'Meta title should stay under 70 characters.',
            'meta_description.max' => 'Meta description should stay under 170 characters.',
            'canonical_url.url' => 'Canonical URL must be a valid URL (https://...).',
        ];
    }
}
