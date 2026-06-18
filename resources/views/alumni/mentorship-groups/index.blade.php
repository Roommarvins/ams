@extends('layouts.ams')

@section('title', 'My Mentorship Groups')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'My Mentorship Groups',
    'subtitle' => 'Groups where you are assigned as mentor.',
])

<div class="card portal-card">
    <div class="list-group list-group-flush">
        @forelse($groups as $group)
            <div class="list-group-item px-4 py-3">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h2 class="h6 mb-1">{{ $group->title }}</h2>
                        <p class="small text-muted mb-1">{{ $group->field_of_interest }} · {{ $group->members_count }} students</p>
                        <span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($group->status)) }}</span>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        @if($group->isPendingMentor())
                            <form method="POST" action="{{ route('alumni.mentorship-groups.accept', $group) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Accept mentor role</button>
                            </form>
                            <form method="POST" action="{{ route('alumni.mentorship-groups.decline', $group) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Decline</button>
                            </form>
                        @elseif($group->conversation)
                            <a href="{{ route('conversations.show', $group->conversation) }}" class="btn btn-primary btn-sm">Open group chat</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            @include('partials.portal-empty-state', [
                'icon' => 'users-round',
                'title' => 'No group assignments yet',
                'message' => 'When administrators assign you as a group mentor, they will appear here.',
                'class' => 'py-5',
            ])
        @endforelse
    </div>
</div>

@if($groups->hasPages())
    <div class="mt-3 ams-pagination">{{ $groups->links() }}</div>
@endif
@endsection
