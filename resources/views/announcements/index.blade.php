@extends('layouts.ams')

@section('title', 'Announcements')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Announcements',
    'subtitle' => 'Stay up to date with campus news and alumni updates.',
])

@forelse($announcements as $announcement)
    <div class="ams-list-card ">
        <div class="card-body p-4">
            <h2 class="h5 mb-1">
                <a href="{{ route('announcements.show', $announcement) }}" class="text-decoration-none">{{ $announcement->title }}</a>
            </h2>
            <p class="text-muted small mb-3">
                Published {{ $announcement->published_at->format('M d, Y') }}
                by {{ $announcement->creator->name }}
            </p>
            <p class="mb-3">{{ Str::limit($announcement->body, 240) }}</p>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="d-inline-flex align-items-center gap-1 small text-muted">
                    @include('partials.lucide-icon', ['name' => 'heart', 'size' => 16])
                    {{ $announcement->likes_count }}
                </span>
                <span class="d-inline-flex align-items-center gap-1 small text-muted">
                    @include('partials.lucide-icon', ['name' => 'message-circle', 'size' => 16])
                    {{ $announcement->comments_count }}
                </span>
                <a href="{{ route('announcements.show', $announcement) }}" class="small">Read more</a>
            </div>
        </div>
    </div>
@empty
    <div class="card portal-card">
        @include('partials.portal-empty-state', [
            'icon' => 'megaphone',
            'title' => 'No announcements yet',
            'message' => 'Check back soon for campus news and alumni updates.',
        ])
    </div>
@endforelse

@if($announcements->hasPages())
    <div class="mt-3 ams-pagination">{{ $announcements->links() }}</div>
@endif
@endsection
