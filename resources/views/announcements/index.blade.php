@extends('layouts.ams')

@section('title', 'Announcements')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Announcements',
    'subtitle' => 'Stay up to date with campus news and alumni updates.',
])

@forelse($announcements as $announcement)
    @if($loop->first)
        @include('partials.portal-announcement-hero', ['announcement' => $announcement])
        @continue
    @endif

    @php
        $liked = $likedIds->contains($announcement->id);
        $knownLikerSummary = $knownLikerSummaries[$announcement->id] ?? null;
    @endphp
    <article class="admin-card portal-announcement-card mb-3">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3 mb-3">
                @if($announcement->coverImageUrl())
                    <a href="{{ route('announcements.show', $announcement) }}" class="flex-shrink-0">
                        <img src="{{ $announcement->coverImageUrl() }}" alt="" class="portal-announcement-cover portal-announcement-card__thumb">
                    </a>
                @endif
                @include('partials.avatar-initials', ['user' => $announcement->creator, 'size' => 'sm'])
                <div class="flex-grow-1 min-w-0">
                    <h2 class="h5 mb-1">
                        <a href="{{ route('announcements.show', $announcement) }}" class="text-decoration-none">{{ $announcement->title }}</a>
                    </h2>
                    <p class="text-muted small mb-0">
                        {{ $announcement->creator->name }}
                        · {{ $announcement->published_at->format('M d, Y') }}
                    </p>
                </div>
            </div>

            <p class="portal-announcement-card__body mb-3">{{ Str::limit($announcement->body, 240) }}</p>

            @if($knownLikerSummary)
                <p class="small portal-known-likers mb-3">
                    @include('partials.lucide-icon', ['name' => 'users', 'size' => 14, 'class' => 'me-1'])
                    {{ $knownLikerSummary }}
                </p>
            @endif

            <div class="portal-announcement-card__actions d-flex flex-wrap align-items-center gap-3 border-top pt-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <form method="POST" action="{{ route('announcements.like', $announcement) }}" class="d-inline announcement-like-form" data-announcement-id="{{ $announcement->id }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-link text-decoration-none announcement-like {{ $liked ? 'announcement-like--active' : '' }} p-0 d-inline-flex align-items-center gap-1">
                            @include('partials.lucide-icon', ['name' => 'heart', 'size' => 18])
                            <span class="announcement-like-count">{{ $announcement->likes_count }}</span>
                        </button>
                    </form>

                    <details class="portal-announcement-comments">
                        <summary class="announcement-like p-0 d-inline-flex align-items-center gap-1 small border-0 bg-transparent">
                            @include('partials.lucide-icon', ['name' => 'message-circle', 'size' => 18])
                            <span>{{ $announcement->comments_count }}</span>
                            <span class="visually-hidden">Toggle comment form</span>
                        </summary>
                        <form method="POST" action="{{ route('announcements.comments.store', $announcement) }}" class="portal-announcement-comments__form mt-3">
                            @csrf
                            <label for="comment-{{ $announcement->id }}" class="form-label small">Add a comment</label>
                            <textarea name="body" id="comment-{{ $announcement->id }}" rows="2" class="form-control form-control-sm @error('body') is-invalid @enderror" required maxlength="2000">{{ old('body') }}</textarea>
                            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <button type="submit" class="btn btn-sm portal-btn-primary mt-2">Post comment</button>
                        </form>
                    </details>
                </div>

                <a href="{{ route('announcements.show', $announcement) }}" class="small portal-link ms-auto">Read more &rarr;</a>
            </div>
        </div>
    </article>
@empty
    <div class="admin-card portal-card">
        <div class="card-body p-4">
            @include('partials.portal-empty-state', [
                'icon' => 'megaphone',
                'title' => 'No announcements yet',
                'message' => 'Check back soon for campus news and alumni updates.',
            ])
        </div>
    </div>
@endforelse

@if($announcements->hasPages())
    <div class="mt-3 ams-pagination">{{ $announcements->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    document.querySelectorAll('.announcement-like-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('.announcement-like');
            const countEl = form.querySelector('.announcement-like-count');
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });
                if (!response.ok) {
                    form.submit();
                    return;
                }
                const data = await response.json();
                button?.classList.toggle('announcement-like--active', data.liked);
                if (countEl && typeof data.count === 'number') {
                    countEl.textContent = String(data.count);
                }
            } catch (e) {
                form.submit();
            }
        });
    });
})();
</script>
@endpush
