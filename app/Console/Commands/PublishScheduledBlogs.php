<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Services\BlogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class PublishScheduledBlogs extends Command
{
    protected $signature = 'blogs:publish-scheduled';

    protected $description = 'Publish draft blogs whose scheduled published_at time has arrived';

    public function handle(BlogService $blogService): int
    {
        $dueBlogs = Blog::where('is_active', false)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get();

        if ($dueBlogs->isEmpty()) {
            $this->info('No scheduled blogs due for publishing.');
            return self::SUCCESS;
        }

        foreach ($dueBlogs as $blog) {
            $blog->update(['is_active' => true]);
            $blogService->clearCache($blog->id, (int) $blog->language_id);
            Log::info('Scheduled blog published automatically', [
                'blog_id' => $blog->id,
                'title' => $blog->title,
                'published_at' => optional($blog->published_at)->toDateTimeString(),
            ]);
            $this->info("Published blog #{$blog->id}: {$blog->title}");
        }

        return self::SUCCESS;
    }
}
