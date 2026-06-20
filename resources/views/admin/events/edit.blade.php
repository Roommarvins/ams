@extends('layouts.admin')

@section('title', 'Edit Event')

@section('content')
@include('partials.page-back', ['url' => route('admin.events.index'), 'label' => 'Back to Events'])

<div class="mb-4">
    <h1 class="h3 mb-1">Edit Event</h1>
    <p class="mb-0 ams-page-subtitle">Update event details, venue, or capacity.</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.events._form', ['event' => $event])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
