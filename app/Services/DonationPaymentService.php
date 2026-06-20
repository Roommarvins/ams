<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Donation;
use App\Notifications\DonationSubmitted;
use Illuminate\Support\Facades\DB;

class DonationPaymentService
{
    public function __construct(private PaystackService $paystack)
    {
    }

    public function completePaystackDonation(Donation $donation, array $verification): void
    {
        DB::transaction(function () use ($donation, $verification) {
            $locked = Donation::query()->lockForUpdate()->find($donation->id);

            if (! $locked || $locked->payment_status === 'completed') {
                return;
            }

            $this->paystack->assertVerifiedTransaction($locked, $verification);

            $locked->forceFill([
                'payment_status' => 'completed',
                'payment_method' => $this->paystack->mapChannelToPaymentMethod($verification),
                'gateway_reference' => $this->paystack->extractGatewayReference($verification),
                'donated_at' => now(),
            ])->save();

            AuditLog::record('donation.submitted', $locked);

            $locked->user->notify(new DonationSubmitted($locked));
        });
    }

    public function failPaystackDonation(Donation $donation): void
    {
        DB::transaction(function () use ($donation) {
            $locked = Donation::query()->lockForUpdate()->find($donation->id);

            if (! $locked || $locked->payment_status === 'completed') {
                return;
            }

            $locked->forceFill([
                'payment_status' => 'failed',
            ])->save();
        });
    }
}
