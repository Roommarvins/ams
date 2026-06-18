<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->foreignId('mentorship_group_id')
                ->nullable()
                ->after('peer_user_high_id')
                ->constrained('mentorship_groups')
                ->cascadeOnDelete();

            $table->unique('mentorship_group_id');
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['mentorship_group_id']);
            $table->dropUnique(['mentorship_group_id']);
            $table->dropColumn('mentorship_group_id');
        });
    }
};
