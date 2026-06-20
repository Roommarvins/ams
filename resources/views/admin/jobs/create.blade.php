@extends('layouts.admin')

@section('title', 'Post Job')

@section('content')
@include('partials.page-back', ['url' => route('admin.jobs.index'), 'label' => 'Back to Jobs'])

<div class="mb-4">
    <h1 class="h3 mb-1">Post Job</h1>
    <p class="mb-0 ams-page-subtitle">Publish a job or internship listing for the HTU community.</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.jobs.store') }}" enctype="multipart/form-data">
            @csrf
            @include('alumni.jobs._form')
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Post Job</button>
                <a href="{{ route('admin.jobs.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
