<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'content')) {
                $table->longText('content')->nullable()->change();
            }

            if (!Schema::hasColumn('blogs', 'slug')) {
                $table->string('slug', 200)->nullable()->after('title');
            }
            if (!Schema::hasColumn('blogs', 'tldr')) {
                $table->text('tldr')->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('blogs', 'image_alt')) {
                $table->string('image_alt', 200)->nullable()->after('blog_image');
            }
            if (!Schema::hasColumn('blogs', 'meta_title')) {
                $table->string('meta_title', 70)->nullable()->after('blog_tags');
            }
            if (!Schema::hasColumn('blogs', 'meta_description')) {
                $table->string('meta_description', 170)->nullable()->after('meta_title');
            }
            if (!Schema::hasColumn('blogs', 'primary_keyword')) {
                $table->string('primary_keyword', 120)->nullable()->after('meta_description');
            }
            if (!Schema::hasColumn('blogs', 'meta_keywords')) {
                $table->json('meta_keywords')->nullable()->after('primary_keyword');
            }
            if (!Schema::hasColumn('blogs', 'robots')) {
                $table->string('robots', 40)->default('index,follow')->after('meta_keywords');
            }
            if (!Schema::hasColumn('blogs', 'canonical_url')) {
                $table->string('canonical_url', 255)->nullable()->after('robots');
            }
            if (!Schema::hasColumn('blogs', 'faqs')) {
                $table->json('faqs')->nullable()->after('canonical_url');
            }
            if (!Schema::hasColumn('blogs', 'reading_time_minutes')) {
                $table->unsignedSmallInteger('reading_time_minutes')->default(1)->after('faqs');
            }
            if (!Schema::hasColumn('blogs', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_active');
            }
        });

        // Add search & listing indexes safely
        Schema::table('blogs', function (Blueprint $table) {
            $table->unique(['language_id', 'slug'], 'blogs_lang_slug_unique');
            $table->index(['is_active', 'language_id', 'published_at'], 'blogs_listing_idx');
            $table->index('type', 'blogs_type_idx');
            $table->index('primary_keyword', 'blogs_primary_kw_idx');
            $table->index('published_at', 'blogs_published_at_idx');
        });

        // Add MySQL FULLTEXT index for fast content search (skip on SQLite)
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            try {
                DB::statement('ALTER TABLE blogs ADD FULLTEXT blogs_search_ft (title, subtitle, content)');
            } catch (\Throwable) {
                // Safe no-op if index already exists or engine doesn't support fulltext
            }
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            try {
                DB::statement('ALTER TABLE blogs DROP INDEX blogs_search_ft');
            } catch (\Throwable) {
            }
        }

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropUnique('blogs_lang_slug_unique');
            $table->dropIndex('blogs_listing_idx');
            $table->dropIndex('blogs_type_idx');
            $table->dropIndex('blogs_primary_kw_idx');
            $table->dropIndex('blogs_published_at_idx');

            $cols = array_filter([
                'slug', 'tldr', 'image_alt', 'meta_title', 'meta_description',
                'primary_keyword', 'meta_keywords', 'robots', 'canonical_url',
                'faqs', 'reading_time_minutes', 'published_at',
            ], fn (string $c) => Schema::hasColumn('blogs', $c));

            if (!empty($cols)) {
                $table->dropColumn(array_values($cols));
            }
        });
    }
};
