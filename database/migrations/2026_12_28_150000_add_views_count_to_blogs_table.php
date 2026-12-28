<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'views_count')) {
                $table->unsignedBigInteger('views_count')->default(0)->after('reading_time_minutes');
                $table->index('views_count', 'blogs_views_count_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'views_count')) {
                $table->dropIndex('blogs_views_count_idx');
                $table->dropColumn('views_count');
            }
        });
    }
};
