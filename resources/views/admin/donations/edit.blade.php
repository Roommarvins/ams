@extends('layouts.admin')

@section('title', 'Edit Donation')

@section('content')
@include('partials.page-back', ['url' => route('admin.donations.index'), 'label' => 'Back to Donations'])

<div class="mb-4">
    <h1 class="h3 mb-1">Edit Donation — {{ $donation->receipt_number }}</h1>
    <p class="mb-0 ams-page-subtitle">
        @if($readOnlyFinancials ?? false)
            Paystack donations: amount, donor, and payment method cannot be changed.
        @else
            Update offline donation details or payment information.
        @endif
    </p>
</div>

@if($donation->isVoided())
    <div class="alert alert-warning">This donation was voided on {{ $donation->voided_at->format('M d, Y') }}.</div>
@endif

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.donations.update', $donation) }}">
            @csrf
            @method('PUT')
            @include('admin.donations._form', [
                'showUser' => ! ($readOnlyFinancials ?? false),
                'readOnlyFinancials' => $readOnlyFinancials ?? false,
            ])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                @unless($donation->isVoided())
                    <button type="submit" class="btn btn-primary">Update Donation</button>
                @endunless
                <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
