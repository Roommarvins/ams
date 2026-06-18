@php
    $isMine = $message->user_id === auth()->id();
@endphp
<div class="ams-chat-bubble {{ $isMine ? 'ams-chat-bubble--mine' : 'ams-chat-bubble--theirs' }}" data-message-id="{{ $message->id }}">
    <div class="ams-chat-bubble-meta small text-muted mb-1">
        {{ $isMine ? 'You' : $message->user->name }}
        <span class="mx-1">&middot;</span>
        <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('M d, g:i A') }}</time>
    </div>
    <div class="ams-chat-bubble-body">{{ $message->body }}</div>
</div>
