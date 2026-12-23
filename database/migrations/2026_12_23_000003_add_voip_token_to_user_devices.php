<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_devices', function (Blueprint $table) {
            if (!Schema::hasColumn('user_devices', 'voip_token')) {
                $table->text('voip_token')->nullable()->after('fcm_token');
            }
            if (!Schema::hasColumn('user_devices', 'apns_env')) {
                $table->string('apns_env', 16)->default('production')->after('voip_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_devices', function (Blueprint $table) {
            if (Schema::hasColumn('user_devices', 'apns_env')) {
                $table->dropColumn('apns_env');
            }
            if (Schema::hasColumn('user_devices', 'voip_token')) {
                $table->dropColumn('voip_token');
            }
        });
    }
};
