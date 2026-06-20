<?php

namespace App\Services;

use App\Models\EventRegistration;
use App\Notifications\EventRsvpConfirmed;
use Illuminate\Support\Facades\DB;

class EventPaymentService
{
    public function __construct(private PaystackService $paystack)
    {
    }

    public function completePaystackRegistration(EventRegistration $registration, array $verification): void
    {
        DB::transaction(function () use ($registration, $verification) {
            $locked = EventRegistration::query()->lockForUpdate()->find($registration->id);

            if (! $locked || $locked->payment_status === 'completed') {
                return;
            }

            $this->paystack->assertVerifiedEventTransaction($locked, $verification);

            $locked->forceFill([
                'status' => 'registered',
                'payment_status' => 'completed',
            ])->save();

            $locked->user->notify(new EventRsvpConfirmed($locked->event));
        });
    }

    public function failPaystackRegistration(EventRegistration $registration): void
    {
        DB::transaction(function () use ($registration) {
            $locked = EventRegistration::query()->lockForUpdate()->find($registration->id);

            if (! $locked || $locked->payment_status === 'completed') {
                return;
            }

            $locked->forceFill([
                'payment_status' => 'failed',
                'status' => 'cancelled',
            ])->save();
        });
    }
}
