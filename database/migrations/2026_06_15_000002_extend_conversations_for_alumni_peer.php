<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['mentorship_request_id']);
            $table->dropUnique(['mentorship_request_id']);
        });

        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE conversations MODIFY mentorship_request_id BIGINT UNSIGNED NULL');
        }

        Schema::table('conversations', function (Blueprint $table) {
            $table->string('type')->default('mentorship')->after('id');
            $table->foreignId('peer_user_low_id')->nullable()->after('mentorship_request_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('peer_user_high_id')->nullable()->after('peer_user_low_id')->constrained('users')->cascadeOnDelete();
            $table->foreign('mentorship_request_id')->references('id')->on('mentorship_requests')->cascadeOnDelete();
            $table->unique(['mentorship_request_id']);
            $table->unique(['peer_user_low_id', 'peer_user_high_id']);
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique(['peer_user_low_id', 'peer_user_high_id']);
            $table->dropUnique(['mentorship_request_id']);
            $table->dropForeign(['peer_user_low_id']);
            $table->dropForeign(['peer_user_high_id']);
            $table->dropForeign(['mentorship_request_id']);
            $table->dropColumn(['type', 'peer_user_low_id', 'peer_user_high_id']);
        });

        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE conversations MODIFY mentorship_request_id BIGINT UNSIGNED NOT NULL');
        }

        Schema::table('conversations', function (Blueprint $table) {
            $table->foreign('mentorship_request_id')->references('id')->on('mentorship_requests')->cascadeOnDelete();
            $table->unique(['mentorship_request_id']);
        });
    }
};
