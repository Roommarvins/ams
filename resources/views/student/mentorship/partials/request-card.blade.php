@props(['request'])

<div class="mentorship-request-card">
    <div class="mentorship-request-card__header">
        <div>
            <div class="mentorship-request-card__field">{{ $request->field_of_interest }}</div>
            <div class="mentorship-request-card__mentor">
                Mentor: {{ $request->alumni?->name ?? '—' }}
            </div>
        </div>
        <span class="badge badge-status badge-status--{{ $request->status }}">{{ ucfirst($request->status) }}</span>
    </div>
    <div class="mentorship-request-card__footer">
        <span class="mentorship-request-card__date">{{ $request->created_at->format('M d, Y') }}</span>
        @if(in_array($request->status, ['accepted', 'completed']) && $request->conversation)
            <a href="{{ route('chat.show', $request->conversation) }}" class="btn btn-primary btn-sm">Open Chat</a>
        @endif
    </div>
</div>
