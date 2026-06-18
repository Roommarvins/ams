@extends('layouts.ams')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h1 class="h4 mb-2">Dashboard</h1>
        <p class="text-muted mb-0">{{ __("You're logged in!") }}</p>
    </div>
</div>
@endsection
