<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verified_graduates', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->string('full_name');
            $table->string('programme');
            $table->string('qualification_level');
            $table->unsignedSmallInteger('graduation_year');
            $table->string('graduating_class')->nullable();
            $table->timestamps();

            $table->index('full_name');
            $table->index('graduation_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verified_graduates');
    }
};
