@extends('layouts.ams')

@section('title', $announcement->title)

@section('content')
<div class="mb-3">
    <a href="{{ route('announcements.index') }}" class="text-decoration-none small">&larr; All announcements</a>
</div>

<article class="admin-card portal-announcement-show mb-4 overflow-hidden">
    @if($announcement->coverImageUrl())
        <div class="portal-announcement-show__hero">
            <img src="{{ $announcement->coverImageUrl() }}" alt="" class="portal-announcement-cover portal-announcement-show__cover w-100">
        </div>
    @endif
    <div class="card-body p-4">
        <h1 class="h3 mb-2">{{ $announcement->title }}</h1>
        <p class="text-muted small mb-4">
            Published {{ $announcement->published_at->format('M d, Y') }}
            by {{ $announcement->creator->name }}
        </p>
        <div class="portal-announcement-show__body mb-4">{!! nl2br(e($announcement->body)) !!}</div>

        <div class="d-flex flex-wrap align-items-center gap-3 border-top pt-3">
            <form method="POST" action="{{ route('announcements.like', $announcement) }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-link text-decoration-none announcement-like {{ $liked ? 'announcement-like--active' : '' }} p-0 d-inline-flex align-items-center gap-1">
                    @include('partials.lucide-icon', ['name' => 'heart', 'size' => 18])
                    <span>{{ $announcement->likes_count }}</span>
                </button>
            </form>
            <span class="d-inline-flex align-items-center gap-1 small text-muted">
                @include('partials.lucide-icon', ['name' => 'message-circle', 'size' => 16])
                {{ $announcement->comments_count }}
            </span>
        </div>
    </div>
</article>

<div class="card">
    <div class="card-header bg-white"><h2 class="h5 mb-0">Comments</h2></div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('announcements.comments.store', $announcement) }}" class="mb-4">
            @csrf
            <label for="body" class="form-label">Add a comment</label>
            <textarea name="body" id="body" rows="3" class="form-control @error('body') is-invalid @enderror" required maxlength="2000">{{ old('body') }}</textarea>
            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <button type="submit" class="btn btn-primary btn-sm mt-2 d-inline-flex align-items-center gap-1">
                @include('partials.lucide-icon', ['name' => 'send', 'size' => 16])
                Post comment
            </button>
        </form>

        @forelse($announcement->comments as $comment)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="d-flex gap-2">
                        @include('partials.avatar-initials', ['user' => $comment->user, 'size' => 'sm'])
                        <div>
                            <strong>{{ $comment->user->name }}</strong>
                            <span class="small text-muted ms-2">{{ $comment->created_at->diffForHumans() }}</span>
                            <p class="mb-0 mt-1">{{ $comment->body }}</p>
                        </div>
                    </div>
                    @can('delete', $comment)
                        <form method="POST" action="{{ route('announcements.comments.destroy', [$announcement, $comment]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <p class="text-muted mb-0">No comments yet. Be the first to comment.</p>
        @endforelse
    </div>
</div>
@endsection
