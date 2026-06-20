@extends('layouts.admin')

@section('title', 'Edit Job Post')

@section('content')
@include('partials.page-back', ['url' => route('admin.jobs.index'), 'label' => 'Back to Jobs'])

<div class="mb-4">
    <h1 class="h3 mb-1">Edit Job Post</h1>
    <p class="mb-0 ams-page-subtitle">Moderate job listing details and status.</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.jobs.update', $job) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('alumni.jobs._form', ['job' => $job])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.jobs.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
