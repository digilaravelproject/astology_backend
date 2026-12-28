<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Blog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize incoming fields before validation.
     */
    protected function prepareForValidation(): void
    {
        $tags = $this->input('blog_tags', []);
        if (is_string($tags)) {
            $tags = array_filter(array_map('trim', explode(',', $tags)));
        } elseif (is_array($tags)) {
            $tags = array_values(array_filter(array_map(fn ($t) => trim((string) $t), $tags)));
        } else {
            $tags = [];
        }

        $this->merge([
            'blog_tags' => $tags,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'author' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Blog::types()))],
            'blog_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'blog_tags' => ['nullable', 'array'],
            'blog_tags.*' => ['string', 'max:50'],
            'is_active' => ['sometimes', 'boolean'],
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
        ];
    }
}
