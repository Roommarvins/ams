@extends('layouts.admin')

@section('title', 'New Event')

@section('content')
@include('partials.page-back', ['url' => route('admin.events.index'), 'label' => 'Back to Events'])

<div class="mb-4">
    <h1 class="h3 mb-1">Create Event</h1>
    <p class="mb-0 ams-page-subtitle">Schedule a new campus event or reunion.</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.events._form')
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
