@extends('layouts.ams')

@section('title', 'Submit Announcement')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Submit an Announcement</h1>
    <p class="mb-0 ams-page-subtitle">Your submission will be reviewed by an administrator. You cannot publish directly.</p>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('alumni.announcement-submissions.store') }}">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required maxlength="255">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="body" class="form-label">Body</label>
                <textarea name="body" id="body" rows="8" class="form-control @error('body') is-invalid @enderror" required maxlength="10000">{{ old('body') }}</textarea>
                @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Submit for review</button>
                <a href="{{ route('alumni.announcement-submissions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
