<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('flyer_path')->nullable()->after('description');
            $table->boolean('is_paid')->default(false)->after('capacity');
            $table->decimal('ticket_price', 10, 2)->nullable()->after('is_paid');
            $table->string('currency', 3)->default('GHS')->after('ticket_price');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['flyer_path', 'is_paid', 'ticket_price', 'currency']);
        });
    }
};
