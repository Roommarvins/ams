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
            $this->migrateSqlite();

            return;
        }

        if (! Schema::hasColumn('donations', 'collection_channel')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->string('collection_channel')->default('manual')->after('payment_method');
                $table->string('payment_gateway')->nullable()->after('collection_channel');
                $table->string('payer_reference')->nullable()->after('reference');
            });
        }

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY payment_method ENUM('cash', 'bank', 'mobile_money', 'paystack', 'card') NOT NULL");
        }

        DB::table('donations')->where('payment_method', 'paystack')->update([
            'collection_channel' => 'online',
            'payment_gateway' => 'paystack',
            'payment_method' => 'card',
        ]);

        DB::table('donations')
            ->where('payment_status', 'pending')
            ->update(['collection_channel' => 'manual']);

        DB::table('donations')
            ->where('payment_status', 'completed')
            ->where('collection_channel', 'manual')
            ->update(['collection_channel' => 'in_person']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY payment_method ENUM('cash', 'bank', 'mobile_money', 'card') NOT NULL");
        }
    }

    private function migrateSqlite(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('donations_new', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('purpose');
            $table->enum('payment_method', ['cash', 'bank', 'mobile_money', 'card']);
            $table->string('collection_channel')->default('manual');
            $table->string('payment_gateway')->nullable();
            $table->string('payment_status')->default('completed');
            $table->string('reference')->nullable();
            $table->string('payer_reference')->nullable();
            $table->string('paystack_reference')->nullable();
            $table->string('gateway_reference')->nullable();
            $table->string('receipt_number')->unique();
            $table->timestamp('donated_at');
            $table->timestamp('voided_at')->nullable();
            $table->text('void_reason')->nullable();
            $table->timestamps();
        });

        $rows = DB::table('donations')->get();

        foreach ($rows as $row) {
            $method = $row->payment_method;
            $channel = 'in_person';
            $gateway = null;

            if ($method === 'paystack') {
                $method = 'card';
                $channel = 'online';
                $gateway = 'paystack';
            }

            DB::table('donations_new')->insert([
                'id' => $row->id,
                'user_id' => $row->user_id,
                'amount' => $row->amount,
                'purpose' => $row->purpose,
                'payment_method' => $method,
                'collection_channel' => $channel,
                'payment_gateway' => $gateway,
                'payment_status' => $row->payment_status ?? 'completed',
                'reference' => $row->reference,
                'payer_reference' => null,
                'paystack_reference' => $row->paystack_reference ?? null,
                'gateway_reference' => $row->gateway_reference ?? null,
                'receipt_number' => $row->receipt_number,
                'donated_at' => $row->donated_at,
                'voided_at' => $row->voided_at ?? null,
                'void_reason' => $row->void_reason ?? null,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }

        Schema::drop('donations');
        Schema::rename('donations_new', 'donations');

        Schema::table('donations', function (Blueprint $table) {
            $table->index('collection_channel');
            $table->index('payment_status');
            $table->index('paystack_reference');
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            return;
        }

        DB::table('donations')->where('payment_gateway', 'paystack')->update([
            'payment_method' => 'paystack',
        ]);

        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['collection_channel', 'payment_gateway', 'payer_reference']);
        });

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY payment_method ENUM('cash', 'bank', 'mobile_money', 'paystack') NOT NULL");
        }
    }
};
