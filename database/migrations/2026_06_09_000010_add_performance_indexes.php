<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('status');
            $table->index(['role', 'status']);
        });

        Schema::table('mentorship_requests', function (Blueprint $table) {
            $table->index('status');
            $table->index('student_id');
            $table->index('alumni_id');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->index('donated_at');
            $table->index('payment_method');
        });

        Schema::table('job_posts', function (Blueprint $table) {
            $table->index('status');
            $table->index('type');
        });

        Schema::table('alumni_profiles', function (Blueprint $table) {
            $table->index('department');
            $table->index('graduation_year');
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->index('published_at');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index('event_date');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['status']);
            $table->dropIndex(['role', 'status']);
        });

        Schema::table('mentorship_requests', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['student_id']);
            $table->dropIndex(['alumni_id']);
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropIndex(['donated_at']);
            $table->dropIndex(['payment_method']);
        });

        Schema::table('job_posts', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['type']);
        });

        Schema::table('alumni_profiles', function (Blueprint $table) {
            $table->dropIndex(['department']);
            $table->dropIndex(['graduation_year']);
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropIndex(['published_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['event_date']);
        });
    }
};
