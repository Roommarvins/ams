@extends('layouts.admin')

@section('title', 'Create User')

@section('content')
@include('partials.page-back', ['url' => route('admin.users.index'), 'label' => 'Back to Users'])

@include('partials.admin.page-header', [
    'title' => 'Create User',
    'subtitle' => 'Add a new student, alumni, or admin account.',
])

<div class="admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.users._form')
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Create user</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
