@extends('layouts.admin')

@section('title', 'Edit Announcement')

@section('content')
@include('partials.page-back', ['url' => route('admin.announcements.index'), 'label' => 'Back to Announcements'])

<div class="mb-4">
    <h1 class="h3 mb-1">Edit Announcement</h1>
    <p class="mb-0 ams-page-subtitle">Update announcement content or publish status.</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.announcements._form', ['announcement' => $announcement])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
