<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function __construct(
        private readonly BlogService $blogService
    ) {}

    /**
     * List all active blogs.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $langKey = $request->query('language') ?? $request->header('Accept-Language');
            $blogs = $this->blogService->getActiveBlogs($langKey);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'blogs' => $blogs,
                ],
            ], 200);
        } catch (\Exception $e) {
            Log::error('Blog index error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch blogs.'], 500);
        }
    }

    /**
     * Get a single blog by ID.
     */
    public function show($id): JsonResponse
    {
        try {
            $blog = $this->blogService->getActiveBlogById($id);

            if (!$blog) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Blog not found.',
                ], 404);
            }

            $this->blogService->recordView($blog, request()->ip());

            return response()->json([
                'status' => 'success',
                'data' => [
                    'blog' => new BlogResource($blog),
                ],
            ], 200);
        } catch (\Exception $e) {
            Log::error('Blog show error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch blog details.'], 500);
        }
    }

    /**
     * Search blogs (by query, type, tags).
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $langKey = $request->query('language') ?? $request->header('Accept-Language');
            $blogs = $this->blogService->searchActiveBlogs(
                langKey: $langKey,
                search: $request->query('q'),
                type: $request->query('type'),
                tags: $request->query('tags'),
            );

            return response()->json([
                'status' => 'success',
                'data' => [
                    'blogs' => $blogs,
                ],
            ], 200);
        } catch (\Exception $e) {
            Log::error('Blog search error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to search blogs.'], 500);
        }
    }
}
