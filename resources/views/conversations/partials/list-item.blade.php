@php
    $viewer = auth()->user();
    $title = $conversation->displayTitle($viewer);
    $latest = $conversation->messages->first();
    $unread = $conversation->unread_count ?? 0;
    $typeBadge = match(true) {
        $conversation->isMentorshipGroup() => ['Group', 'primary'],
        $conversation->isAlumniPeer() => ['Alumni', 'secondary'],
        default => ['Mentorship', 'info'],
    };
    $isActive = $active ?? false;
@endphp
<a href="{{ route('chat.show', array_filter(['conversation' => $conversation, 'filter' => request('filter') !== 'all' ? request('filter') : null])) }}"
   class="list-group-item list-group-item-action ams-chat-list-item px-3 py-3 {{ $unread > 0 ? 'ams-chat-list-item--unread' : '' }} {{ $isActive ? 'ams-chat-list-item--active' : '' }}">
    <div class="d-flex justify-content-between align-items-start gap-2">
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex align-items-center gap-2 mb-1">
                <strong class="text-truncate small">{{ $title }}</strong>
                <span class="badge bg-{{ $typeBadge[1] }}">{{ $typeBadge[0] }}</span>
                @if($unread > 0)
                    <span class="badge bg-danger rounded-pill">{{ $unread }}</span>
                @endif
            </div>
            <div class="small text-muted text-truncate">{{ $conversation->subtitle() }}</div>
            @if($latest)
                <div class="small text-muted text-truncate mt-1">{{ Str::limit($latest->body, 60) }}</div>
            @endif
        </div>
        @if($latest)
            <span class="small text-muted text-nowrap">{{ $latest->created_at->diffForHumans(null, true) }}</span>
        @endif
    </div>
</a>
