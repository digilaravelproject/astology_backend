<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class BlogController extends Controller
{
    public function __construct(
        private readonly BlogService $blogService
    ) {}

    /**
     * Build a CDN/ETag-enabled JSON response (returns 304 when client cache is still fresh).
     */
    private function cachedJson(Request $request, array $payload, int $maxAge = 60, int $sMaxAge = 300): Response
    {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $etag = '"' . md5((string) $json) . '"';

        $headers = [
            'ETag' => $etag,
            'Cache-Control' => "public, max-age={$maxAge}, s-maxage={$sMaxAge}",
            'Content-Type' => 'application/json',
        ];

        $ifNoneMatch = trim((string) $request->header('If-None-Match', ''));
        if ($ifNoneMatch !== '' && $ifNoneMatch === $etag) {
            return response('', 304, $headers);
        }

        return response($json, 200, $headers);
    }

    /**
     * List active blogs with cursor pagination (infinite-scroll friendly).
     */
    public function index(Request $request): Response
    {
        try {
            $langKey = $request->query('language') ?? $request->header('Accept-Language');
            $perPage = (int) $request->query('per_page', 12);
            $cursor = $request->query('cursor');

            $result = $this->blogService->getActiveBlogsCursor(
                langKey: $langKey,
                perPage: $perPage,
                cursor: is_string($cursor) ? $cursor : null,
            );

            return $this->cachedJson($request, [
                'status' => 'success',
                'data' => [
                    'blogs' => $result['blogs'],
                    'pagination' => $result['pagination'],
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Blog index error', [
                'per_page' => $request->query('per_page'),
                'cursor' => $request->query('cursor'),
                'error' => $e->getMessage(),
            ]);
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch blogs.'], 500);
        }
    }

    /**
     * Get a single active blog strictly by slug (no numeric ID enumeration).
     */
    public function show(Request $request, string $slug): Response
    {
        try {
            $blog = $this->blogService->getActiveBlogBySlugStrict($slug);

            if (!$blog) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Blog not found.',
                ], 404);
            }

            $this->blogService->recordView($blog, $request->ip());
            $blog->views_count = $this->blogService->getLiveViewsCount($blog);

            $payload = [
                'status' => 'success',
                'data' => [
                    'blog' => (new BlogResource($blog))->resolve($request),
                ],
            ];

            return $this->cachedJson($request, $payload);
        } catch (\Throwable $e) {
            Log::error('Blog show error', [
                'slug' => $slug,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch blog details.'], 500);
        }
    }

    /**
     * Fast FULLTEXT + tags search with cursor pagination (infinite-scroll friendly).
     */
    public function search(Request $request): Response
    {
        $validator = Validator::make($request->all(), [
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'max:60'],
            'tags' => ['nullable'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'cursor' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid search parameters.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $langKey = $request->query('language') ?? $request->header('Accept-Language');
            $perPage = (int) $request->query('per_page', 12);
            $cursor = $request->query('cursor');

            $result = $this->blogService->searchActiveBlogsCursor(
                langKey: $langKey,
                search: $request->query('q'),
                type: $request->query('type'),
                tags: $request->query('tags'),
                perPage: $perPage,
                cursor: is_string($cursor) ? $cursor : null,
            );

            return $this->cachedJson($request, [
                'status' => 'success',
                'data' => [
                    'blogs' => $result['blogs'],
                    'pagination' => $result['pagination'],
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Blog search error', [
                'q' => $request->query('q'),
                'type' => $request->query('type'),
                'tags' => $request->query('tags'),
                'error' => $e->getMessage(),
            ]);
            return response()->json(['status' => 'error', 'message' => 'Failed to search blogs.'], 500);
        }
    }
}
