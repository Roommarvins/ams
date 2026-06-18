@extends('layouts.admin')

@section('title', 'Edit Group')

@section('content')
@include('partials.page-back', ['url' => route('admin.mentorship-groups.show', $group), 'label' => 'Back to Group'])

<div class="mb-4">
    <h1 class="h3 mb-1">Edit Mentorship Group</h1>
    <p class="mb-0 ams-page-subtitle">{{ $group->title }}</p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.mentorship-groups.update', $group) }}">
            @csrf
            @method('PUT')
            @include('admin.mentorship-groups._form', ['group' => $group])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('admin.mentorship-groups.show', $group) }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
