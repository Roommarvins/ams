@php
    $viewer = auth()->user();
    $headerTitle = $conversation->displayTitle($viewer);
    $isGroup = $conversation->isMentorshipGroup();
    $pollInterval = config('ams.chat.poll_interval_ms', 2000);
    $maxVoiceSeconds = config('ams.chat.max_voice_seconds', 120);
@endphp

<div class="chat-thread"
     data-is-group="{{ $isGroup ? '1' : '0' }}"
     data-poll-interval="{{ $pollInterval }}"
     data-max-voice-seconds="{{ $maxVoiceSeconds }}">
    <div class="chat-thread__header px-3 py-3 border-bottom d-flex align-items-center gap-2">
        <a href="{{ route('chat.index', request()->only('filter')) }}" class="btn btn-sm btn-link text-decoration-none d-lg-none chat-thread__back">&larr;</a>
        <div class="flex-grow-1 min-w-0">
            <h2 class="h6 mb-0 text-truncate">{{ $headerTitle }}</h2>
            <p class="small text-muted mb-0 text-truncate">{{ $conversation->subtitle() }}</p>
        </div>
        @if($conversation->isMentorshipGroup())
            <span class="badge bg-primary">Group</span>
        @elseif($conversation->isAlumniPeer())
            <span class="badge bg-secondary">Alumni</span>
        @else
            <span class="badge bg-info">Mentorship</span>
        @endif
        @if($conversation->isReadOnly())
            <span class="badge bg-info">Read-only</span>
        @endif
    </div>

    <div id="ams-chat-messages" class="ams-chat-messages chat-thread__messages px-3 py-3"
         data-poll-url="{{ route('chat.messages.index', $conversation) }}"
         data-send-url="{{ route('chat.messages.store', $conversation) }}"
         data-update-url="{{ url('/chat/'.$conversation->id.'/messages/__ID__') }}"
         data-delete-url="{{ url('/chat/'.$conversation->id.'/messages/__ID__') }}"
         data-vote-url="{{ url('/chat/'.$conversation->id.'/messages/__ID__/vote') }}"
         data-reaction-url="{{ url('/chat/'.$conversation->id.'/messages/__ID__/reactions') }}"
         data-current-user-id="{{ auth()->id() }}"
         data-last-message-id="{{ $conversation->messages->last()?->id ?? 0 }}"
         data-ajax-send="{{ $canSend ? '1' : '0' }}">
        @foreach($conversation->messages as $message)
            @include('conversations.partials.message-bubble', ['message' => $message])
        @endforeach
    </div>

    @if($canSend)
        <div class="chat-thread__composer border-top px-3 py-2">
            <div id="ams-chat-reply-strip" class="ams-chat-composer-reply d-none" aria-live="polite">
                <div class="ams-chat-composer-reply__content">
                    <span class="ams-chat-composer-reply__label">Replying to <strong class="ams-chat-composer-reply__author"></strong></span>
                    <span class="ams-chat-composer-reply__preview text-muted"></span>
                </div>
                <button type="button" class="btn btn-sm btn-link ams-chat-composer-reply__cancel" aria-label="Cancel reply">&times;</button>
            </div>
            <div id="ams-chat-upload-progress" class="ams-chat-upload-progress d-none" role="status">
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 100%"></div>
                </div>
            </div>
            <form method="POST" action="{{ route('chat.messages.store', $conversation) }}" id="ams-chat-form" class="ams-chat-composer-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="reply_to_id" id="ams-chat-reply-to-id" value="">
                <input type="file" id="ams-chat-file-input" name="attachment" class="d-none" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt">
                <input type="file" id="ams-chat-image-input" name="attachment" class="d-none" accept="image/jpeg,image/png,image/gif,image/webp">
                <div class="d-flex gap-2 align-items-end">
                    <div class="ams-chat-composer-toolbar d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-outline-secondary ams-chat-tool-btn" id="ams-chat-attach-file" title="Attach file" aria-label="Attach file">
                            @include('partials.lucide-icon', ['name' => 'paperclip', 'size' => 16])
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary ams-chat-tool-btn" id="ams-chat-attach-image" title="Attach image" aria-label="Attach image">
                            @include('partials.lucide-icon', ['name' => 'image', 'size' => 16])
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary ams-chat-tool-btn" id="ams-chat-voice-btn" title="Record voice note" aria-label="Record voice note">
                            @include('partials.lucide-icon', ['name' => 'mic', 'size' => 16])
                        </button>
                        @if($isGroup)
                            <button type="button" class="btn btn-sm btn-outline-secondary ams-chat-tool-btn" id="ams-chat-poll-btn" title="Create poll" aria-label="Create poll" data-bs-toggle="modal" data-bs-target="#ams-chat-poll-modal">
                                @include('partials.lucide-icon', ['name' => 'bar-chart-2', 'size' => 16])
                            </button>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <label for="ams-chat-body" class="visually-hidden">Message</label>
                        <textarea name="body" id="ams-chat-body" rows="1"
                                  class="form-control form-control-sm @error('body') is-invalid @enderror"
                                  placeholder="Type a message..." maxlength="2000">{{ old('body') }}</textarea>
                        @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-sm portal-btn-primary chat-thread__send" aria-label="Send message">
                        @include('partials.lucide-icon', ['name' => 'send', 'size' => 16])
                    </button>
                </div>
            </form>
        </div>

        @if($isGroup)
            <div class="modal fade" id="ams-chat-poll-modal" tabindex="-1" aria-labelledby="ams-chat-poll-modal-label" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="ams-chat-poll-modal-label">Create poll</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="ams-chat-poll-question" class="form-label">Question</label>
                                <input type="text" id="ams-chat-poll-question" class="form-control" maxlength="500" placeholder="Ask a question...">
                            </div>
                            <div id="ams-chat-poll-options">
                                <label class="form-label">Options</label>
                                <input type="text" class="form-control mb-2 ams-chat-poll-option" maxlength="200" placeholder="Option 1">
                                <input type="text" class="form-control mb-2 ams-chat-poll-option" maxlength="200" placeholder="Option 2">
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="ams-chat-poll-add-option">Add option</button>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn portal-btn-primary" id="ams-chat-poll-submit">Create poll</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @else
        <div class="chat-thread__composer border-top px-3 py-2 text-muted small">
            @if($conversation->isMentorshipGroup())
                This group mentorship is completed. You can read past messages but cannot send new ones.
            @else
                This mentorship is completed. You can read past messages but cannot send new ones.
            @endif
        </div>
    @endif
</div>

@push('scripts')
<script src="{{ asset('js/ams-voice-player.js') }}"></script>
<script src="{{ asset('js/ams-chat.js') }}"></script>
@endpush
