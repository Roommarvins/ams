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

            Schema::create('donations_new', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->decimal('amount', 12, 2);
                $table->string('purpose');
                $table->enum('payment_method', ['cash', 'bank', 'mobile_money', 'paystack']);
                $table->string('payment_status')->default('completed');
                $table->string('reference')->nullable();
                $table->string('paystack_reference')->nullable();
                $table->string('gateway_reference')->nullable();
                $table->string('receipt_number')->unique();
                $table->timestamp('donated_at');
                $table->timestamps();
            });

            DB::statement('INSERT INTO donations_new (id, user_id, amount, purpose, payment_method, payment_status, reference, paystack_reference, gateway_reference, receipt_number, donated_at, created_at, updated_at)
                SELECT id, user_id, amount, purpose, payment_method, \'completed\', reference, NULL, NULL, receipt_number, donated_at, created_at, updated_at FROM donations');

            Schema::drop('donations');
            Schema::rename('donations_new', 'donations');

            Schema::table('donations', function (Blueprint $table) {
                $table->index('payment_method');
                $table->index('payment_status');
                $table->index('paystack_reference');
                $table->index('gateway_reference');
            });

            Schema::enableForeignKeyConstraints();

            return;
        }

        Schema::table('donations', function (Blueprint $table) {
            $table->string('payment_status')->default('completed')->after('payment_method');
            $table->string('paystack_reference')->nullable()->after('reference');
            $table->string('gateway_reference')->nullable()->after('paystack_reference');
            $table->index('payment_status');
            $table->index('paystack_reference');
            $table->index('gateway_reference');
        });

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY payment_method ENUM('cash', 'bank', 'mobile_money', 'paystack') NOT NULL");
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            Schema::disableForeignKeyConstraints();

            Schema::create('donations_old', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->decimal('amount', 12, 2);
                $table->string('purpose');
                $table->enum('payment_method', ['cash', 'bank', 'mobile_money']);
                $table->string('reference')->nullable();
                $table->string('receipt_number')->unique();
                $table->timestamp('donated_at');
                $table->timestamps();
            });

            DB::statement('INSERT INTO donations_old (id, user_id, amount, purpose, payment_method, reference, receipt_number, donated_at, created_at, updated_at)
                SELECT id, user_id, amount, purpose, payment_method, reference, receipt_number, donated_at, created_at, updated_at
                FROM donations
                WHERE payment_method != \'paystack\'');

            Schema::drop('donations');
            Schema::rename('donations_old', 'donations');

            Schema::table('donations', function (Blueprint $table) {
                $table->index('payment_method');
            });

            Schema::enableForeignKeyConstraints();

            return;
        }

        Schema::table('donations', function (Blueprint $table) {
            $table->dropIndex(['payment_status']);
            $table->dropIndex(['paystack_reference']);
            $table->dropColumn(['payment_status', 'paystack_reference', 'gateway_reference']);
        });

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY payment_method ENUM('cash', 'bank', 'mobile_money') NOT NULL");
        }
    }
};
