<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\EventRegistration;
use App\Services\DonationPaymentService;
use App\Services\EventPaymentService;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    public function handle(
        Request $request,
        PaystackService $paystack,
        DonationPaymentService $donationPayment,
        EventPaymentService $eventPayment,
    ): Response {
        $payload = $request->getContent();
        $signature = $request->header('x-paystack-signature');

        if (! $paystack->verifyWebhookSignature($payload, $signature)) {
            return response('Invalid signature', 400);
        }

        $event = $request->input('event');
        $data = $request->input('data', []);

        if ($event !== 'charge.success') {
            return response('Ignored', 200);
        }

        $reference = $data['reference'] ?? null;

        if (! $reference) {
            return response('Missing reference', 400);
        }

        try {
            $this->processSuccessfulPayment($reference, $paystack, $donationPayment, $eventPayment);
        } catch (\Throwable $exception) {
            Log::error('Paystack webhook processing failed', [
                'reference' => $reference,
                'message' => $exception->getMessage(),
            ]);

            return response('Processing failed', 500);
        }

        return response('OK', 200);
    }

    private function processSuccessfulPayment(
        string $paystackReference,
        PaystackService $paystack,
        DonationPaymentService $donationPayment,
        EventPaymentService $eventPayment,
    ): void {
        $registration = EventRegistration::query()
            ->with('event')
            ->where('payment_reference', $paystackReference)
            ->where('payment_status', 'pending')
            ->first();

        if ($registration) {
            if ($registration->payment_status === 'completed') {
                return;
            }

            $verification = $paystack->verifyTransaction($paystackReference);

            if (($verification['status'] ?? '') !== 'success') {
                $eventPayment->failPaystackRegistration($registration);

                return;
            }

            $eventPayment->completePaystackRegistration($registration, $verification);

            return;
        }

        $donation = Donation::query()
            ->where('paystack_reference', $paystackReference)
            ->where('collection_channel', 'online')
            ->first();

        if (! $donation) {
            return;
        }

        if ($donation->payment_status === 'completed') {
            return;
        }

        $verification = $paystack->verifyTransaction($paystackReference);

        if (($verification['status'] ?? '') !== 'success') {
            $donationPayment->failPaystackDonation($donation);

            return;
        }

        $donationPayment->completePaystackDonation($donation, $verification);
    }
}
