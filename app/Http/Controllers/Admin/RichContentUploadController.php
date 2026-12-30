<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RichContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RichContentUploadController extends Controller
{
    public function __construct(
        protected RichContentService $richContentService
    ) {}

    /**
     * Shared AJAX endpoint for uploading inline SEO-named images from any <x-rich-editor> instance.
     */
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'seo_name' => ['nullable', 'string', 'max:120'],
            'alt' => ['nullable', 'string', 'max:200'],
            'folder' => ['nullable', 'string', Rule::in(array_keys(RichContentService::ALLOWED_FOLDERS))],
        ]);

        $folder = (string) ($request->input('folder') ?: 'general');
        $seoName = trim((string) ($request->input('seo_name') ?: $request->input('alt') ?: "surya-path-{$folder}"));
        $uploaded = $this->richContentService->storeInlineImage($request->file('image'), $seoName, $folder);

        return response()->json([
            'status' => 'success',
            'url' => $uploaded['url'],
            'filename' => $uploaded['filename'],
            'alt' => trim((string) ($request->input('alt') ?: $seoName)),
        ]);
    }
}
