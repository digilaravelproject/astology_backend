<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blogs') || !Schema::hasColumn('blogs', 'type')) {
            return;
        }

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            // Convert legacy 5-value ENUM to VARCHAR(50) so all 14 editorial categories + legacy types work cleanly
            DB::statement("ALTER TABLE `blogs` MODIFY COLUMN `type` VARCHAR(50) NOT NULL DEFAULT 'article'");
        }
    }

    public function down(): void
    {
        // Keep VARCHAR(50) on rollback to avoid truncating blogs assigned to the 14 editorial categories.
    }
};
