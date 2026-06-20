@php
    $isMine = $message->user_id === auth()->id();
    $chat = $message->toChatArray(auth()->user());
@endphp
<div class="ams-chat-bubble {{ $isMine ? 'ams-chat-bubble--mine' : 'ams-chat-bubble--theirs' }} {{ $message->trashed() ? 'ams-chat-bubble--deleted' : '' }}"
     data-message-id="{{ $message->id }}"
     data-message-type="{{ $message->type }}"
     data-is-mine="{{ $isMine ? '1' : '0' }}">
    <div class="ams-chat-bubble-toolbar">
        @if(! $message->trashed())
            <button type="button" class="ams-chat-action-btn ams-chat-reply-btn" data-action="reply" title="Reply" aria-label="Reply">
                Reply
            </button>
            <button type="button" class="ams-chat-action-btn ams-chat-react-btn" data-action="react" data-emoji="👍" title="React" aria-label="React with thumbs up">
                👍
            </button>
            @if($isMine && $message->type === \App\Models\Message::TYPE_TEXT)
                <button type="button" class="ams-chat-action-btn ams-chat-edit-btn" data-action="edit" title="Edit" aria-label="Edit message">
                    Edit
                </button>
                <button type="button" class="ams-chat-action-btn ams-chat-delete-btn" data-action="delete" title="Delete" aria-label="Delete message">
                    Delete
                </button>
            @endif
        @endif
    </div>
    <div class="ams-chat-bubble-meta small text-muted mb-1">
        {{ $isMine ? 'You' : $message->user->name }}
        <span class="mx-1">&middot;</span>
        <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('M d, g:i A') }}</time>
        @if($message->edited_at)
            <span class="ams-chat-edited-label">(edited)</span>
        @endif
    </div>

    @if($chat['reply_to'])
        <div class="ams-chat-reply-quote">
            <span class="ams-chat-reply-quote__author">{{ $chat['reply_to']['user_name'] }}</span>
            <span class="ams-chat-reply-quote__body">{{ $chat['reply_to']['body'] }}</span>
        </div>
    @endif

    <div class="ams-chat-bubble-body">
        @if($message->trashed())
            <em class="text-muted">Message deleted</em>
        @elseif($message->type === \App\Models\Message::TYPE_IMAGE && ! empty($chat['metadata']['url']))
            <a href="{{ $chat['metadata']['url'] }}" target="_blank" rel="noopener">
                <img src="{{ $chat['metadata']['url'] }}" alt="Shared image" class="ams-chat-image" loading="lazy">
            </a>
            @if($message->body && $message->body !== 'Photo')
                <div class="mt-1">{{ $message->body }}</div>
            @endif
        @elseif($message->type === \App\Models\Message::TYPE_FILE && ! empty($chat['metadata']['url']))
            <a href="{{ $chat['metadata']['url'] }}" class="ams-chat-file-link" download>
                @include('partials.lucide-icon', ['name' => 'paperclip', 'size' => 14])
                {{ $chat['metadata']['original_name'] ?? $message->body }}
            </a>
        @elseif($message->type === \App\Models\Message::TYPE_VOICE && ! empty($chat['metadata']['url']))
            @include('conversations.partials.voice-player', [
                'url' => $chat['metadata']['url'],
                'mime' => $chat['metadata']['mime'] ?? 'audio/webm',
                'duration' => $chat['metadata']['duration'] ?? 0,
                'waveform' => $chat['metadata']['waveform'] ?? null,
                'messageId' => $message->id,
                'isMine' => $isMine,
            ])
        @elseif($message->type === \App\Models\Message::TYPE_POLL && $chat['poll'])
            <div class="ams-chat-poll">
                <div class="ams-chat-poll__question fw-semibold mb-2">{{ $chat['poll']['question'] }}</div>
                @foreach($chat['poll']['options'] as $index => $option)
                    @php
                        $count = $chat['poll']['vote_counts'][$index] ?? 0;
                        $total = max(1, $chat['poll']['total_votes']);
                        $pct = round(($count / $total) * 100);
                        $isMyVote = $chat['poll']['my_vote'] === $index;
                    @endphp
                    <button type="button"
                            class="ams-chat-poll__option {{ $isMyVote ? 'ams-chat-poll__option--voted' : '' }}"
                            data-poll-option="{{ $index }}"
                            data-message-id="{{ $message->id }}">
                        <span class="ams-chat-poll__option-label">{{ $option }}</span>
                        <span class="ams-chat-poll__option-bar" style="width: {{ $pct }}%"></span>
                        <span class="ams-chat-poll__option-count">{{ $count }}</span>
                    </button>
                @endforeach
            </div>
        @else
            {{ $message->body }}
        @endif
    </div>

    @if(! empty($chat['reactions']))
        <div class="ams-chat-reactions">
            @foreach($chat['reactions'] as $reaction)
                <button type="button"
                        class="ams-chat-reaction {{ $reaction['reacted_by_me'] ? 'ams-chat-reaction--mine' : '' }}"
                        data-action="react"
                        data-emoji="{{ $reaction['emoji'] }}">
                    {{ $reaction['emoji'] }} {{ $reaction['count'] }}
                </button>
            @endforeach
        </div>
    @endif
</div>
