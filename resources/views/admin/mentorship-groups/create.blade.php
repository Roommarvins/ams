@extends('layouts.admin')

@section('title', 'New Mentorship Group')

@section('content')
@include('partials.page-back', ['url' => route('admin.mentorship-groups.index'), 'label' => 'Back to Groups'])

<div class="mb-4">
    <h1 class="h3 mb-1">Create Mentorship Group</h1>
    <p class="mb-0 ams-page-subtitle">Define a cohort and add students from the group detail page.</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.mentorship-groups.store') }}">
            @csrf
            @include('admin.mentorship-groups._form')
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Create Group</button>
                <a href="{{ route('admin.mentorship-groups.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
