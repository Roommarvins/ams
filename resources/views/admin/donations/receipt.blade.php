<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt — {{ $donation->receipt_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/ams-design.css') }}" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
        body {
            background: #f8f9fa;
        }
    </style>
</head>
<body class="py-4">
    <div class="container" style="max-width: 640px;">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">{{ config('app.name') }}</h1>
                <p class="text-muted mb-4">Donation Receipt</p>

                <div class="row mb-2">
                    <div class="col-6 text-muted">Receipt Number</div>
                    <div class="col-6 fw-semibold text-end">{{ $donation->receipt_number }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Date</div>
                    <div class="col-6 text-end">{{ $donation->donated_at->format('F d, Y') }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Donor</div>
                    <div class="col-6 text-end">{{ $donation->user->name }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Email</div>
                    <div class="col-6 text-end">{{ $donation->user->email }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Purpose</div>
                    <div class="col-6 text-end">{{ $donation->purpose }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Payment Method</div>
                    <div class="col-6 text-end">{{ str_replace('_', ' ', ucfirst($donation->payment_method)) }}</div>
                </div>
                @if($donation->reference)
                    <div class="row mb-2">
                        <div class="col-6 text-muted">Reference</div>
                        <div class="col-6 text-end">{{ $donation->reference }}</div>
                    </div>
                @endif

                <hr>

                <div class="row">
                    <div class="col-6 fs-5 fw-semibold">Amount</div>
                    <div class="col-6 fs-5 fw-semibold text-end">GHS {{ number_format($donation->amount, 2) }}</div>
                </div>

                <p class="text-muted small mt-4 mb-0 text-center">Thank you for your support.</p>
            </div>
        </div>

        <div class="text-center mt-3 no-print d-flex flex-wrap justify-content-center align-items-center gap-2">
            <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
            <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Back to Donations</a>
            @include('partials.logout-form')
        </div>
    </div>
</body>
</html>
