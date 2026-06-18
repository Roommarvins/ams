<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'purpose',
        'payment_method',
        'payment_status',
        'reference',
        'paystack_reference',
        'gateway_reference',
        'donated_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'donated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateReceiptNumber(): string
    {
        return DB::transaction(function () {
            $year = now()->format('Y');
            $last = static::where('receipt_number', 'like', "DON-{$year}-%")
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('receipt_number');

            $sequence = 1;
            if ($last && preg_match('/DON-\d{4}-(\d+)/', $last, $matches)) {
                $sequence = (int) $matches[1] + 1;
            }

            return sprintf('DON-%s-%04d', $year, $sequence);
        });
    }
}
