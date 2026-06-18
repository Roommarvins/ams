<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->text('requirements')->nullable()->after('description');
            $table->string('application_email')->nullable()->after('requirements');
            $table->string('application_url', 500)->nullable()->after('application_email');
            $table->text('application_instructions')->nullable()->after('application_url');
            $table->string('contact_name')->nullable()->after('application_instructions');
            $table->string('contact_phone')->nullable()->after('contact_name');
        });
    }

    public function down(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->dropColumn([
                'requirements',
                'application_email',
                'application_url',
                'application_instructions',
                'contact_name',
                'contact_phone',
            ]);
        });
    }
};
