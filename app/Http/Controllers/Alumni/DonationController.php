<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Alumni\InitializePaystackDonationRequest;
use App\Models\Donation;
use App\Services\DonationPaymentService;
use App\Services\PaystackService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function create(): View
    {
        $this->authorize('create', Donation::class);

        return view('alumni.donations.create');
    }

    public function initializePaystack(
        InitializePaystackDonationRequest $request,
        PaystackService $paystack,
    ): RedirectResponse {
        $this->authorize('create', Donation::class);

        $validated = $request->validated();
        $reference = $paystack->generateReference();

        $donation = new Donation;
        $donation->forceFill([
            'user_id' => $request->user()->id,
            'amount' => $validated['amount'],
            'purpose' => $validated['purpose'],
            'payment_method' => 'paystack',
            'payment_status' => 'pending',
            'paystack_reference' => $reference,
            'receipt_number' => Donation::generateReceiptNumber(),
            'donated_at' => now(),
        ])->save();

        try {
            $transaction = $paystack->initializeTransaction(
                $request->user()->email,
                (float) $validated['amount'],
                $reference,
                [
                    'donation_id' => $donation->id,
                    'purpose' => $validated['purpose'],
                ],
            );
        } catch (\Throwable $exception) {
            $donation->forceFill(['payment_status' => 'failed'])->save();

            return back()
                ->withInput()
                ->withErrors(['paystack' => $exception->getMessage()]);
        }

        $authorizationUrl = $transaction['authorization_url'] ?? null;

        if (! $authorizationUrl) {
            $donation->forceFill(['payment_status' => 'failed'])->save();

            return back()
                ->withInput()
                ->withErrors(['paystack' => 'Paystack did not return a checkout URL. Please try again.']);
        }

        return redirect()->away($authorizationUrl);
    }

    public function paystackCallback(
        Request $request,
        PaystackService $paystack,
        DonationPaymentService $donationPayment,
    ): RedirectResponse {
        $reference = $request->query('reference');

        if (! $reference) {
            return redirect()->route('alumni.donations.create')
                ->withErrors(['paystack' => 'Payment reference was not provided by Paystack.']);
        }

        $donation = Donation::query()
            ->where('paystack_reference', $reference)
            ->where('payment_method', 'paystack')
            ->where('user_id', auth()->id())
            ->first();

        if (! $donation) {
            return redirect()->route('alumni.donations.create')
                ->withErrors(['paystack' => 'We could not find a matching donation for this payment.']);
        }

        if ($donation->payment_status === 'completed') {
            return redirect()->route('alumni.dashboard')
                ->with('success', 'Payment already confirmed. Receipt '.$donation->receipt_number.' was sent to your email.');
        }

        try {
            $verification = $paystack->verifyTransaction($reference);
        } catch (\Throwable $exception) {
            return redirect()->route('alumni.donations.create')
                ->withErrors(['paystack' => $exception->getMessage()]);
        }

        if (($verification['status'] ?? '') !== 'success') {
            $donationPayment->failPaystackDonation($donation);

            return redirect()->route('alumni.donations.create')
                ->withErrors(['paystack' => 'Payment was not successful. Please try again.']);
        }

        try {
            $donationPayment->completePaystackDonation($donation, $verification);
        } catch (\Throwable $exception) {
            return redirect()->route('alumni.donations.create')
                ->withErrors(['paystack' => $exception->getMessage()]);
        }

        return redirect()->route('alumni.dashboard')
            ->with('success', 'Payment successful! Receipt '.$donation->receipt_number.' has been queued to your email.');
    }
}
