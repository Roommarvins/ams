@extends('layouts.ams')

@section('title', 'Edit Opportunity')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Opportunity</h1>
    <p class="mb-0 ams-page-subtitle">Update your job or internship listing.</p>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('alumni.jobs.update', $job) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('alumni.jobs._form', ['job' => $job])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('alumni.jobs.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
