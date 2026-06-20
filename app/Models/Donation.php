<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Donation extends Model
{
    use HasFactory;

    public const COLLECTION_CHANNELS = ['online', 'manual', 'in_person'];

    public const PAYMENT_METHODS = ['cash', 'bank', 'mobile_money', 'card'];

    public const PAYMENT_GATEWAYS = ['paystack'];

    protected $fillable = [
        'user_id',
        'amount',
        'purpose',
        'payment_method',
        'collection_channel',
        'payment_gateway',
        'payment_status',
        'reference',
        'payer_reference',
        'paystack_reference',
        'gateway_reference',
        'receipt_number',
        'donated_at',
        'voided_at',
        'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'donated_at' => 'datetime',
            'voided_at' => 'datetime',
        ];
    }

    public function isOnline(): bool
    {
        return $this->collection_channel === 'online';
    }

    /** @deprecated Use isOnline() */
    public function isPaystack(): bool
    {
        return $this->isOnline();
    }

    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isVoided(): bool
    {
        return $this->voided_at !== null;
    }

    public function collectionChannelLabel(): string
    {
        return match ($this->collection_channel) {
            'online' => 'Online',
            'manual' => 'Manual transfer',
            'in_person' => 'In person',
            default => ucfirst(str_replace('_', ' ', (string) $this->collection_channel)),
        };
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'mobile_money' => 'Mobile Money',
            'card' => 'Card',
            default => ucfirst(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }

    public function paymentGatewayLabel(): ?string
    {
        if (! $this->payment_gateway) {
            return null;
        }

        return match ($this->payment_gateway) {
            'paystack' => 'Paystack',
            default => ucfirst($this->payment_gateway),
        };
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'pending' => 'Pending confirmation',
            'completed' => 'Completed',
            'failed' => 'Failed',
            default => ucfirst((string) $this->payment_status),
        };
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
