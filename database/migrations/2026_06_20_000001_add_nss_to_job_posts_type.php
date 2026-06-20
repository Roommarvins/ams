<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            Schema::disableForeignKeyConstraints();

            Schema::create('job_posts_new', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->string('company');
                $table->enum('type', ['job', 'internship', 'volunteer', 'nss'])->default('job');
                $table->text('description');
                $table->text('requirements')->nullable();
                $table->string('application_email')->nullable();
                $table->string('application_url')->nullable();
                $table->text('application_instructions')->nullable();
                $table->string('contact_name')->nullable();
                $table->string('contact_phone')->nullable();
                $table->string('location')->nullable();
                $table->string('target_department')->nullable();
                $table->string('target_program')->nullable();
                $table->date('deadline')->nullable();
                $table->enum('status', ['active', 'closed'])->default('active');
                $table->timestamps();
            });

            $columns = Schema::getColumnListing('job_posts');
            $select = collect([
                'id', 'user_id', 'title', 'company', 'type', 'description',
            ])->merge(collect($columns)->diff(['id', 'user_id', 'title', 'company', 'type', 'description']))
                ->unique()
                ->filter(fn ($col) => in_array($col, $columns, true))
                ->values();

            $existingCols = $select->implode(', ');
            DB::statement("INSERT INTO job_posts_new ({$existingCols}) SELECT {$existingCols} FROM job_posts");

            Schema::drop('job_posts');
            Schema::rename('job_posts_new', 'job_posts');
            Schema::enableForeignKeyConstraints();

            return;
        }

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE job_posts MODIFY type ENUM('job', 'internship', 'volunteer', 'nss') NOT NULL DEFAULT 'job'");
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            return;
        }

        if ($driver === 'mysql') {
            DB::statement("UPDATE job_posts SET type = 'job' WHERE type = 'nss'");
            DB::statement("ALTER TABLE job_posts MODIFY type ENUM('job', 'internship', 'volunteer') NOT NULL DEFAULT 'job'");
        }
    }
};
