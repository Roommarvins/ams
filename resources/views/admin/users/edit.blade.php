@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
@include('partials.page-back', ['url' => route('admin.users.index'), 'label' => 'Back to Users'])

@include('partials.admin.page-header', [
    'title' => 'Edit User',
    'subtitle' => 'Update account details for ' . $user->name . '.',
])

<div class="admin-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
