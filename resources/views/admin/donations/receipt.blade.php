<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt — {{ $donation->receipt_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/ams-design.css') }}" rel="stylesheet">
</head>
<body class="donation-receipt-page">
    @php
        $backUrl = auth()->user()->isAdmin()
            ? route('admin.donations.index')
            : route('alumni.donations.index');
        $backLabel = auth()->user()->isAdmin() ? 'Back to Donations' : 'Back to My Donations';
        $reference = $donation->paystack_reference ?? $donation->payer_reference ?? $donation->reference;
    @endphp

    <div class="donation-receipt">
        <header class="donation-receipt__header">
            <div class="donation-receipt__brand">
                @if(file_exists(public_path('images/htu/logo.png')))
                    <img
                        src="{{ asset('images/htu/logo.png') }}"
                        alt="Ho Technical University"
                        class="donation-receipt__logo"
                        width="48"
                        height="48"
                    >
                @else
                    <span class="donation-receipt__emblem" aria-hidden="true">HTU</span>
                @endif
                <div>
                    <p class="donation-receipt__org mb-0">{{ config('app.name', 'HTU AMS') }}</p>
                    <p class="donation-receipt__doc-type mb-0">Official Donation Receipt</p>
                </div>
            </div>
        </header>

        <div class="donation-receipt__body">
            <div class="donation-receipt__amount-block">
                <p class="donation-receipt__amount-label mb-1">Amount received</p>
                <p class="donation-receipt__amount mb-0">GHS {{ number_format($donation->amount, 2) }}</p>
            </div>

            <dl class="donation-receipt__details">
                <div class="donation-receipt__row">
                    <dt>Receipt number</dt>
                    <dd>{{ $donation->receipt_number }}</dd>
                </div>
                <div class="donation-receipt__row">
                    <dt>Date</dt>
                    <dd>{{ $donation->donated_at->format('F d, Y') }}</dd>
                </div>
                <div class="donation-receipt__row">
                    <dt>Donor</dt>
                    <dd>{{ $donation->user->name }}</dd>
                </div>
                <div class="donation-receipt__row">
                    <dt>Email</dt>
                    <dd>{{ $donation->user->email }}</dd>
                </div>
                <div class="donation-receipt__row">
                    <dt>Purpose</dt>
                    <dd>{{ $donation->purpose }}</dd>
                </div>
                @if($donation->collection_channel)
                    <div class="donation-receipt__row">
                        <dt>Collection channel</dt>
                        <dd>{{ $donation->collectionChannelLabel() }}</dd>
                    </div>
                @endif
                @if($donation->payment_method)
                    <div class="donation-receipt__row">
                        <dt>Payment method</dt>
                        <dd>{{ $donation->paymentMethodLabel() }}</dd>
                    </div>
                @endif
                @if($donation->paymentGatewayLabel())
                    <div class="donation-receipt__row">
                        <dt>Payment gateway</dt>
                        <dd>{{ $donation->paymentGatewayLabel() }}</dd>
                    </div>
                @endif
                @if($reference)
                    <div class="donation-receipt__row">
                        <dt>Reference</dt>
                        <dd class="donation-receipt__mono">{{ $reference }}</dd>
                    </div>
                @endif
                <div class="donation-receipt__row">
                    <dt>Status</dt>
                    <dd>{{ $donation->paymentStatusLabel() }}</dd>
                </div>
            </dl>
        </div>

        <footer class="donation-receipt__footer">
            <p class="mb-0">Thank you for your generous support of {{ config('app.name', 'HTU AMS') }}.</p>
            <p class="donation-receipt__fine-print mb-0">This receipt was generated on {{ now()->format('F d, Y \a\t H:i') }}.</p>
        </footer>
    </div>

    <div class="donation-receipt__actions no-print">
        <button type="button" onclick="window.print()" class="btn btn-primary">Print Receipt</button>
        <a href="{{ $backUrl }}" class="btn btn-secondary">{{ $backLabel }}</a>
    </div>
</body>
</html>
