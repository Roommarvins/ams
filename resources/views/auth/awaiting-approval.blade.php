@extends('layouts.ams')

@section('title', 'Awaiting Approval')

@section('content')
<div class="card ams-status-card ams-status-card-warning  mx-auto">
    <div class="card-body text-center py-5 px-4">
        <div class="status-icon">
            </div>
        <h1 class="h3 mb-3">Account Pending Approval</h1>
        <p class="text-muted mb-4">
            Thank you for registering with the HTU Alumni Management System.
            Your email is verified and your account is awaiting administrator approval.
            You will receive an email once your registration has been reviewed.
        </p>
        <p class="small text-muted">Registered as: <strong>{{ auth()->user()->role }}</strong></p>
        <div class="mt-4">
            @include('partials.logout-form')
        </div>
    </div>
</div>
@endsection
