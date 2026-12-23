<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('call_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('call_sessions', 'transport')) {
                $table->string('transport', 16)->default('p2p')->index()->after('call_type');
            }
            if (!Schema::hasColumn('call_sessions', 'livekit_room')) {
                $table->string('livekit_room', 128)->nullable()->index()->after('transport');
            }
        });
    }

    public function down(): void
    {
        Schema::table('call_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('call_sessions', 'livekit_room')) {
                $table->dropIndex(['livekit_room']);
                $table->dropColumn('livekit_room');
            }
            if (Schema::hasColumn('call_sessions', 'transport')) {
                $table->dropIndex(['transport']);
                $table->dropColumn('transport');
            }
        });
    }
};
