@php
    $liked = $likedIds->contains($announcement->id);
    $knownLikerSummary = $knownLikerSummaries[$announcement->id] ?? null;
@endphp

<article class="admin-card portal-announcement-hero mb-4">
    <div class="card-body p-4 p-lg-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex align-items-start gap-3 mb-3">
                    @include('partials.avatar-initials', ['user' => $announcement->creator, 'size' => 'sm'])
                    <div class="flex-grow-1 min-w-0">
                        <p class="portal-section-label mb-1">Featured</p>
                        <h2 class="h4 mb-1">
                            <a href="{{ route('announcements.show', $announcement) }}" class="text-decoration-none">{{ $announcement->title }}</a>
                        </h2>
                        <p class="text-muted small mb-0">
                            {{ $announcement->creator->name }}
                            · {{ $announcement->published_at->format('M d, Y') }}
                        </p>
                    </div>
                </div>

                <p class="portal-announcement-card__body mb-3">{{ Str::limit($announcement->body, 320) }}</p>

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
                                <label for="comment-hero-{{ $announcement->id }}" class="form-label small">Add a comment</label>
                                <textarea name="body" id="comment-hero-{{ $announcement->id }}" rows="2" class="form-control form-control-sm @error('body') is-invalid @enderror" required maxlength="2000">{{ old('body') }}</textarea>
                                @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <button type="submit" class="btn btn-sm portal-btn-primary mt-2">Post comment</button>
                            </form>
                        </details>
                    </div>

                    <a href="{{ route('announcements.show', $announcement) }}" class="small portal-link ms-auto">Read more &rarr;</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center align-items-center">
                @if($announcement->coverImageUrl())
                    <img src="{{ $announcement->coverImageUrl() }}" alt="" class="portal-announcement-cover portal-announcement-hero__cover">
                @else
                    <img src="{{ asset('images/illustrations/hero-community.svg') }}" alt="" class="portal-announcement-hero__art" width="200" height="160">
                @endif
            </div>
        </div>
    </div>
</article>
