<?php

namespace App\Services;

use App\Models\Donation;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaystackService
{
    public function generateReference(): string
    {
        return 'AMS-'.Str::upper(Str::random(16));
    }

    public function initializeTransaction(string $email, float $amountGhs, string $reference, array $metadata = []): array
    {
        $response = $this->request('POST', '/transaction/initialize', [
            'email' => $email,
            'amount' => $this->amountToPesewas($amountGhs),
            'reference' => $reference,
            'callback_url' => route('alumni.donations.paystack.callback'),
            'metadata' => $metadata,
            'currency' => 'GHS',
        ]);

        if (! $response->successful() || ! ($response->json('status') ?? false)) {
            throw new \RuntimeException($response->json('message') ?? 'Unable to initialize Paystack transaction.');
        }

        return $response->json('data');
    }

    public function verifyTransaction(string $reference): array
    {
        $response = $this->request('GET', '/transaction/verify/'.urlencode($reference));

        if (! $response->successful() || ! ($response->json('status') ?? false)) {
            throw new \RuntimeException($response->json('message') ?? 'Unable to verify Paystack transaction.');
        }

        return $response->json('data');
    }

    public function verifyWebhookSignature(string $payload, ?string $signature): bool
    {
        if (! $signature) {
            return false;
        }

        $secret = config('services.paystack.secret_key');

        if (! $secret) {
            return false;
        }

        $computed = hash_hmac('sha512', $payload, $secret);

        return hash_equals($computed, $signature);
    }

    public function assertVerifiedTransaction(Donation $donation, array $verification): void
    {
        if (($verification['status'] ?? '') !== 'success') {
            throw new \RuntimeException('Transaction was not successful.');
        }

        if (($verification['reference'] ?? '') !== $donation->paystack_reference) {
            throw new \RuntimeException('Transaction reference does not match this donation.');
        }

        $expected = $this->amountToPesewas((float) $donation->amount);
        $actual = (int) ($verification['amount'] ?? 0);

        if ($actual !== $expected) {
            throw new \RuntimeException('Payment amount does not match the donation amount.');
        }
    }

    public function extractGatewayReference(array $verification): ?string
    {
        if (isset($verification['id'])) {
            return (string) $verification['id'];
        }

        return $verification['reference'] ?? null;
    }

    public function amountToPesewas(float $amountGhs): int
    {
        return (int) round($amountGhs * 100);
    }

    private function request(string $method, string $path, array $data = []): Response
    {
        $secret = config('services.paystack.secret_key');

        if (! $secret) {
            throw new \RuntimeException('Paystack secret key is not configured.');
        }

        $url = rtrim(config('services.paystack.payment_url'), '/').$path;

        return Http::withToken($secret)
            ->acceptJson()
            ->{$method === 'GET' ? 'get' : 'post'}($url, $data);
    }
}
