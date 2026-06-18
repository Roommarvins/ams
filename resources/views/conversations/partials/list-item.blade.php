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
@endphp
<a href="{{ route('conversations.show', $conversation) }}"
   class="list-group-item list-group-item-action ams-chat-list-item px-4 py-3 {{ $unread > 0 ? 'ams-chat-list-item--unread' : '' }}">
    <div class="d-flex justify-content-between align-items-start gap-3">
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex align-items-center gap-2 mb-1">
                <strong class="text-truncate">{{ $title }}</strong>
                <span class="badge bg-{{ $typeBadge[1] }}">{{ $typeBadge[0] }}</span>
                @if($unread > 0)
                    <span class="badge bg-primary rounded-pill">{{ $unread }}</span>
                @endif
            </div>
            <div class="small text-muted text-truncate">{{ $conversation->subtitle() }}</div>
            @if($latest)
                <div class="small text-muted text-truncate mt-1">{{ Str::limit($latest->body, 80) }}</div>
            @endif
        </div>
        @if($latest)
            <span class="small text-muted text-nowrap">{{ $latest->created_at->diffForHumans() }}</span>
        @endif
    </div>
</a>
