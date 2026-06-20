@php
    $barCount = 48;
    $bars = [];

    if (! empty($waveform) && is_array($waveform)) {
        $bars = array_slice($waveform, 0, $barCount);
        $bars = array_map(static fn ($value) => max(0.05, min(1, (float) $value)), $bars);
    }

    if ($bars === []) {
        $hash = crc32((string) ($messageId ?? 0));
        for ($i = 0; $i < $barCount; $i++) {
            $hash = crc32($hash.$i);
            $bars[] = round(0.15 + (abs($hash) % 850) / 1000, 3);
        }
    }

    $durationSeconds = (float) ($duration ?? 0);
    $mineClass = ! empty($isMine) ? ' ams-voice-player--mine' : ' ams-voice-player--theirs';
@endphp

<div class="ams-voice-player{{ $mineClass }}"
     data-message-id="{{ $messageId }}"
     data-duration="{{ $durationSeconds }}">
    <button type="button" class="ams-voice-player__speed" aria-label="Playback speed">1x</button>
    <button type="button" class="ams-voice-player__play" aria-label="Play voice message">
        <span class="ams-voice-player__icon ams-voice-player__icon--play" aria-hidden="true"></span>
        <span class="ams-voice-player__icon ams-voice-player__icon--pause d-none" aria-hidden="true"></span>
    </button>
    <div class="ams-voice-player__wave"
         role="slider"
         aria-label="Voice message progress"
         aria-valuemin="0"
         aria-valuemax="{{ (int) $durationSeconds }}"
         aria-valuenow="0"
         tabindex="0">
        @foreach($bars as $peak)
            <span class="ams-voice-player__bar" style="--peak: {{ $peak }}" data-peak="{{ $peak }}"></span>
        @endforeach
        <span class="ams-voice-player__scrubber"></span>
    </div>
    <span class="ams-voice-player__time">0:00</span>
    <audio class="ams-voice-player__audio" preload="none">
        <source src="{{ $url }}" type="{{ $mime ?? 'audio/webm' }}">
    </audio>
</div>
