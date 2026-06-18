@extends('layouts.ams')

@section('title', 'Make a Donation')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Make a Donation</h1>
    <p class="mb-0 ams-page-subtitle">Pay securely online with Paystack. A receipt email is sent after successful payment.</p>
</div>

@if($errors->has('paystack'))
    <div class="alert alert-danger">{{ $errors->first('paystack') }}</div>
@endif

<div class="card">
    <div class="card-body p-4">
        <p class="text-muted mb-4">You will be redirected to Paystack to complete your payment securely.</p>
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
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Proceed to Paystack</button>
                <a href="{{ route('alumni.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
