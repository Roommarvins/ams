@extends('layouts.ams')

@section('title', 'Make a Donation')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Make a Donation',
    'subtitle' => 'Support HTU through Paystack, Mobile Money, or bank transfer.',
])

@if($errors->has('paystack'))
    <div class="alert alert-danger">{{ $errors->first('paystack') }}</div>
@endif

<ul class="nav nav-tabs portal-donation-tabs mb-4" id="donationTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pay-online-tab" data-bs-toggle="tab" data-bs-target="#pay-online" type="button" role="tab">Pay online</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="momo-tab" data-bs-toggle="tab" data-bs-target="#momo-direct" type="button" role="tab">Mobile Money direct</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="bank-tab" data-bs-toggle="tab" data-bs-target="#bank-direct" type="button" role="tab">Bank direct</button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="pay-online" role="tabpanel">
        <div class="admin-card">
            <div class="card-body p-4">
                <p class="text-muted mb-4">Pay securely with Paystack. A receipt email is sent after successful payment.</p>
                <form method="POST" action="{{ route('alumni.donations.paystack.initialize') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="paystack_amount" class="form-label">Amount (GHS)</label>
                        <input type="number" name="amount" id="paystack_amount" step="0.01" min="0.01"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount') }}" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="paystack_purpose" class="form-label">Purpose</label>
                        <input type="text" name="purpose" id="paystack_purpose"
                               class="form-control @error('purpose') is-invalid @enderror"
                               value="{{ old('purpose') }}" required>
                        @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn portal-btn-primary">Proceed to Paystack</button>
                </form>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="momo-direct" role="tabpanel">
        <div class="admin-card mb-3">
            <div class="card-body p-4">
                <h2 class="h6 text-uppercase text-muted mb-3">Send to HTU MoMo</h2>
                <dl class="row mb-0 portal-donation-details">
                    <dt class="col-sm-4">Provider</dt>
                    <dd class="col-sm-8">{{ $momo['provider'] }}</dd>
                    <dt class="col-sm-4">Number</dt>
                    <dd class="col-sm-8 font-monospace">{{ $momo['number'] }}</dd>
                    <dt class="col-sm-4">Account name</dt>
                    <dd class="col-sm-8">{{ $momo['name'] }}</dd>
                </dl>
            </div>
        </div>
        <div class="admin-card">
            <div class="card-body p-4">
                <p class="text-muted">After sending payment, submit the details below. An administrator will confirm your donation.</p>
                <form method="POST" action="{{ route('alumni.donations.store-manual') }}">
                    @csrf
                    <input type="hidden" name="payment_method" value="mobile_money">
                    <div class="mb-3">
                        <label for="momo_amount" class="form-label">Amount sent (GHS)</label>
                        <input type="number" name="amount" id="momo_amount" step="0.01" min="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="momo_purpose" class="form-label">Purpose</label>
                        <input type="text" name="purpose" id="momo_purpose" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="momo_reference" class="form-label">Transaction reference (optional)</label>
                        <input type="text" name="payer_reference" id="momo_reference" class="form-control" maxlength="255">
                    </div>
                    <button type="submit" class="btn portal-btn-primary">Submit for confirmation</button>
                </form>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="bank-direct" role="tabpanel">
        <div class="admin-card mb-3">
            <div class="card-body p-4">
                <h2 class="h6 text-uppercase text-muted mb-3">Bank transfer details</h2>
                <dl class="row mb-0 portal-donation-details">
                    <dt class="col-sm-4">Bank</dt>
                    <dd class="col-sm-8">{{ $bank['bank_name'] }}</dd>
                    <dt class="col-sm-4">Account name</dt>
                    <dd class="col-sm-8">{{ $bank['account_name'] }}</dd>
                    <dt class="col-sm-4">Account number</dt>
                    <dd class="col-sm-8 font-monospace">{{ $bank['account_number'] }}</dd>
                    <dt class="col-sm-4">Branch</dt>
                    <dd class="col-sm-8">{{ $bank['branch'] }}</dd>
                </dl>
            </div>
        </div>
        <div class="admin-card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('alumni.donations.store-manual') }}">
                    @csrf
                    <input type="hidden" name="payment_method" value="bank">
                    <div class="mb-3">
                        <label for="bank_amount" class="form-label">Amount transferred (GHS)</label>
                        <input type="number" name="amount" id="bank_amount" step="0.01" min="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="bank_purpose" class="form-label">Purpose</label>
                        <input type="text" name="purpose" id="bank_purpose" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="bank_reference" class="form-label">Transfer reference (optional)</label>
                        <input type="text" name="payer_reference" id="bank_reference" class="form-control" maxlength="255">
                    </div>
                    <button type="submit" class="btn portal-btn-primary">Submit for confirmation</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('alumni.donations.index') }}" class="btn btn-secondary btn-sm">View my donations</a>
    <a href="{{ route('alumni.dashboard') }}" class="btn btn-link btn-sm">Back to dashboard</a>
</div>
@endsection
