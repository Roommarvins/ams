@extends('layouts.ams')

@section('title', 'Account Rejected')

@section('content')
<div class="card ams-status-card ams-status-card-danger  mx-auto">
    <div class="card-body text-center py-5 px-4">
        <div class="status-icon">
            </div>
        <h1 class="h3 mb-3 text-danger">Account Not Approved</h1>
        <p class="text-muted mb-4">
            Your registration request was reviewed and not approved.
            If you believe this is an error, please contact the HTU AMS administrator.
        </p>
        <div class="mt-4">
            @include('partials.logout-form')
        </div>
    </div>
</div>
@endsection
