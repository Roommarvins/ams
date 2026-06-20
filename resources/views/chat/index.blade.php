@extends('layouts.ams')

@section('title', 'Chat')

@section('content')
@php
    $viewer = auth()->user();
    $hasActive = isset($activeConversation) && $activeConversation;
@endphp

@include('partials.portal-page-header', [
    'title' => 'Chat',
    'subtitle' => $viewer->isAlumni()
        ? 'Mentorship, groups, and alumni conversations in one place.'
        : 'Mentorship and group conversations in one place.',
])

@if($pendingMentorGroups->isNotEmpty())
    <div class="chat-pending-banner mb-3">
        @foreach($pendingMentorGroups as $group)
            <div class="chat-pending-banner__item d-flex flex-wrap align-items-center justify-content-between gap-2 {{ ! $loop->last ? 'mb-2 pb-2 border-bottom' : '' }}">
                <div>
                    <strong>{{ $group->title }}</strong>
                    <span class="text-muted small d-block">You were invited as group mentor · {{ $group->field_of_interest }}</span>
                </div>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('alumni.mentorship-groups.accept', $group) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success">Accept</button>
                    </form>
                    <form method="POST" action="{{ route('alumni.mentorship-groups.decline', $group) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Decline</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

<div class="chat-hub {{ $hasActive ? 'chat-hub--active' : '' }}">
    <aside class="chat-hub__list admin-card">
        <div class="chat-hub__list-header px-3 py-3 border-bottom">
            <div class="btn-group btn-group-sm w-100 chat-hub__filters" role="group" aria-label="Filter conversations">
                <a href="{{ route('chat.index', ['filter' => 'all']) }}" class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
                <a href="{{ route('chat.index', ['filter' => 'mentorship']) }}" class="btn btn-sm {{ $filter === 'mentorship' ? 'btn-primary' : 'btn-outline-secondary' }}">Mentorship</a>
                <a href="{{ route('chat.index', ['filter' => 'mentorship_group']) }}" class="btn btn-sm {{ $filter === 'mentorship_group' ? 'btn-primary' : 'btn-outline-secondary' }}">Groups</a>
                @if($viewer->isAlumni())
                    <a href="{{ route('chat.index', ['filter' => 'alumni_peer']) }}" class="btn btn-sm {{ $filter === 'alumni_peer' ? 'btn-primary' : 'btn-outline-secondary' }}">Alumni</a>
                @endif
            </div>
            @if($viewer->isAlumni())
                <a href="{{ route('alumni.network.index') }}" class="btn btn-sm portal-btn-outline w-100 mt-2">Find alumni</a>
            @endif
        </div>
        <div class="chat-hub__list-body list-group list-group-flush">
            @forelse($conversations as $conversation)
                @include('conversations.partials.list-item', [
                    'conversation' => $conversation,
                    'active' => $hasActive && $activeConversation->id === $conversation->id,
                ])
            @empty
                <div class="p-4">
                    @include('partials.portal-empty-state', [
                        'illustration' => 'images/illustrations/empty-chat.svg',
                        'title' => 'No conversations yet',
                        'message' => $viewer->isAlumni()
                            ? 'Group chats, mentorship, and alumni messages appear here.'
                            : 'Once a mentorship or group is active, you can chat here.',
                        'actionHref' => $viewer->isAlumni() ? route('alumni.network.index') : route('student.mentorship.index'),
                        'actionLabel' => $viewer->isAlumni() ? 'Browse alumni network' : 'Request mentorship',
                    ])
                </div>
            @endforelse
        </div>
    </aside>

    <section class="chat-hub__thread admin-card">
        @if($hasActive)
            @include('chat.partials.thread', [
                'conversation' => $activeConversation,
                'canSend' => $canSend,
            ])
        @else
            <div class="chat-hub__empty d-none d-lg-flex flex-column align-items-center justify-content-center h-100 p-4 text-center text-muted">
                @include('partials.lucide-icon', ['name' => 'message-circle', 'size' => 48, 'class' => 'mb-3 opacity-50'])
                <p class="mb-0">Select a conversation to start chatting.</p>
            </div>
            <div class="chat-hub__empty-mobile d-lg-none p-4 text-center text-muted">
                <p class="mb-0">Select a conversation from the list above.</p>
            </div>
        @endif
    </section>
</div>
@endsection

