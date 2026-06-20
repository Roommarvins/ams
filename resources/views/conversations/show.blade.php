@extends('layouts.ams')

@section('title', $conversation->displayTitle(auth()->user()))

@section('content')
@php
    $viewer = auth()->user();
    $headerTitle = $conversation->displayTitle($viewer);
@endphp
<div class="mb-3">
    <a href="{{ route('conversations.index') }}" class="text-decoration-none small">&larr; Back to Messages</a>
</div>

<div class="card ams-chat-card">
    <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex justify-content-between align-items-center" style="border-color: rgba(106,103,206,0.1) !important;">
        <div>
            <h1 class="h5 mb-0">{{ $headerTitle }}</h1>
            <p class="small text-muted mb-0">{{ $conversation->subtitle() }}</p>
            @if($conversation->isMentorshipGroup())
                <span class="badge bg-primary mt-1">Group chat</span>
            @elseif($conversation->isAlumniPeer())
                <span class="badge bg-secondary mt-1">Alumni</span>
            @else
                <span class="badge bg-info mt-1">Mentorship</span>
            @endif
        </div>
        @if($conversation->isReadOnly())
            <span class="badge bg-info">Read-only</span>
        @endif
    </div>

    <div id="ams-chat-messages" class="ams-chat-messages px-4 py-3"
         data-poll-url="{{ route('conversations.messages.index', $conversation) }}"
         data-current-user-id="{{ auth()->id() }}"
         data-last-message-id="{{ $conversation->messages->last()?->id ?? 0 }}">
        @foreach($conversation->messages as $message)
            @include('conversations.partials.message-bubble', ['message' => $message])
        @endforeach
    </div>

    @if($canSend)
        <div class="card-footer border-top px-4 py-3">
            <form method="POST" action="{{ route('conversations.messages.store', $conversation) }}" id="ams-chat-form">
                @csrf
                <div class="mb-2">
                    <textarea name="body" id="ams-chat-body" rows="3"
                              class="form-control @error('body') is-invalid @enderror"
                              placeholder="Type your message..." required maxlength="2000">{{ old('body') }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Send</button>
            </form>
        </div>
    @else
        <div class="card-footer border-top px-4 py-3 text-muted small">
            @if($conversation->isMentorshipGroup())
                This group mentorship is completed. You can read past messages but cannot send new ones.
            @else
                This mentorship is completed. You can read past messages but cannot send new ones.
            @endif
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/ams-voice-player.js') }}"></script>
<script src="{{ asset('js/ams-chat.js') }}"></script>
@endpush
