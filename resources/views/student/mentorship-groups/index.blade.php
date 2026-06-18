@extends('layouts.ams')

@section('title', 'My Mentorship Groups')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'My Mentorship Groups',
    'subtitle' => 'Groups you have been enrolled in by an administrator.',
])

<div class="card portal-card">
    <div class="list-group list-group-flush">
        @forelse($groups as $group)
            <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h2 class="h6 mb-1">{{ $group->title }}</h2>
                    <p class="small text-muted mb-1">{{ $group->field_of_interest }}</p>
                    <p class="small mb-1">Mentor: {{ $group->mentor?->name ?? 'Pending assignment' }}</p>
                    <span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($group->status)) }}</span>
                </div>
                @if($group->conversation && in_array($group->status, ['active', 'completed']))
                    <a href="{{ route('conversations.show', $group->conversation) }}" class="btn btn-primary btn-sm">Open group chat</a>
                @endif
            </div>
        @empty
            @include('partials.portal-empty-state', [
                'icon' => 'users-round',
                'title' => 'No groups yet',
                'message' => 'When you are enrolled in a mentorship group, it will appear here.',
                'actionHref' => route('student.mentorship.index'),
                'actionLabel' => 'Request mentorship',
                'class' => 'py-5',
            ])
        @endforelse
    </div>
</div>

@if($groups->hasPages())
    <div class="mt-3 ams-pagination">{{ $groups->links() }}</div>
@endif
@endsection
