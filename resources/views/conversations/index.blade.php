@extends('layouts.ams')

@section('title', 'Messages')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Messages',
    'subtitle' => auth()->user()->isAlumni()
        ? 'Chat with mentorship partners, group cohorts, and fellow alumni.'
        : 'Chat with your mentorship partners and group cohorts.',
])

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $filter === 'all' ? 'active' : '' }}" href="{{ route('conversations.index', ['filter' => 'all']) }}">All</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $filter === 'mentorship_group' ? 'active' : '' }}" href="{{ route('conversations.index', ['filter' => 'mentorship_group']) }}">Groups</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $filter === 'mentorship' ? 'active' : '' }}" href="{{ route('conversations.index', ['filter' => 'mentorship']) }}">Mentorship</a>
    </li>
    @if(auth()->user()->isAlumni())
        <li class="nav-item">
            <a class="nav-link {{ $filter === 'alumni_peer' ? 'active' : '' }}" href="{{ route('conversations.index', ['filter' => 'alumni_peer']) }}">Alumni</a>
        </li>
    @endif
</ul>

<div class="card portal-card">
    <div class="card-header portal-card-header px-4 py-3 d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Conversations</h2>
        @if(auth()->user()->isAlumni())
            <a href="{{ route('alumni.network.index') }}" class="btn btn-sm portal-btn-outline">Find alumni</a>
        @endif
    </div>
    <div class="list-group list-group-flush">
        @forelse($conversations as $conversation)
            @include('conversations.partials.list-item', ['conversation' => $conversation])
        @empty
            @include('partials.portal-empty-state', [
                'icon' => 'message-circle',
                'title' => 'No conversations yet',
                'message' => auth()->user()->isAlumni()
                    ? 'Group chats, mentorship, and alumni messages appear here.'
                    : 'Once a mentorship or group is active, you can chat here.',
                'actionHref' => auth()->user()->isAlumni() ? route('alumni.network.index') : route('student.mentorship.index'),
                'actionLabel' => auth()->user()->isAlumni() ? 'Browse alumni network' : 'Request mentorship',
                'class' => 'py-5',
            ])
        @endforelse
    </div>
</div>
@endsection
