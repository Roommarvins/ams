<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentorship_groups', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('field_of_interest');
            $table->foreignId('alumni_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['draft', 'pending_mentor', 'active', 'completed', 'cancelled'])->default('draft');
            $table->unsignedInteger('max_students')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('alumni_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentorship_groups');
    }
};
