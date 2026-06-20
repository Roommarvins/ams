@extends('layouts.ams')

@section('title', 'Post an Opportunity')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Post an Opportunity</h1>
    <p class="mb-0 ams-page-subtitle">Share jobs and internships with the HTU community.</p>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('alumni.jobs.store') }}" enctype="multipart/form-data">
            @csrf
            @include('alumni.jobs._form')
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Post Job</button>
                <a href="{{ route('alumni.jobs.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
