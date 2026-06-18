@extends('layouts.admin')

@section('title', 'Record Donation')

@section('content')
@include('partials.page-back', ['url' => route('admin.donations.index'), 'label' => 'Back to Donations'])

<div class="mb-4">
    <h1 class="h3 mb-1">Record Donation</h1>
    <p class="mb-0 ams-page-subtitle">Record a donation on behalf of an alumni donor.</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.donations.store') }}">
            @csrf
            @include('admin.donations._form', ['showUser' => true, 'donation' => null])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Save Donation</button>
                <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
