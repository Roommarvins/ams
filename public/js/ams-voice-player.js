(function () {
    'use strict';

    const BAR_COUNT = 48;
    const SPEEDS = [1, 1.5, 2];

    function fallbackWaveform(seed, count = BAR_COUNT) {
        let hash = 0;
        const str = String(seed ?? Date.now());
        for (let i = 0; i < str.length; i++) {
            hash = ((hash << 5) - hash) + str.charCodeAt(i);
            hash |= 0;
        }

        const bars = [];
        for (let i = 0; i < count; i++) {
            hash = ((hash << 5) - hash) + i;
            hash |= 0;
            bars.push(Math.round((0.15 + (Math.abs(hash) % 850) / 1000) * 1000) / 1000);
        }

        return bars;
    }

    function normalizeWaveform(waveform, messageId) {
        if (Array.isArray(waveform) && waveform.length > 0) {
            return waveform.slice(0, BAR_COUNT).map((value) => {
                const num = Number(value);
                if (Number.isNaN(num)) {
                    return 0.3;
                }

                return Math.max(0.05, Math.min(1, num));
            });
        }

        return fallbackWaveform(messageId);
    }

    function formatTime(seconds) {
        const total = Math.max(0, Math.floor(Number(seconds) || 0));
        const minutes = Math.floor(total / 60);
        const remainder = total % 60;

        return `${minutes}:${String(remainder).padStart(2, '0')}`;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    async function extractWaveform(blob) {
        if (!blob || (typeof window.AudioContext === 'undefined' && typeof window.webkitAudioContext === 'undefined')) {
            return null;
        }

        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            const audioContext = new AudioCtx();
            const arrayBuffer = await blob.arrayBuffer();
            const audioBuffer = await audioContext.decodeAudioData(arrayBuffer.slice(0));
            await audioContext.close();

            const channelData = audioBuffer.getChannelData(0);
            const samplesPerBar = Math.max(1, Math.floor(channelData.length / BAR_COUNT));
            const peaks = [];

            for (let i = 0; i < BAR_COUNT; i++) {
                let peak = 0;
                const start = i * samplesPerBar;
                const end = Math.min(start + samplesPerBar, channelData.length);

                for (let j = start; j < end; j++) {
                    peak = Math.max(peak, Math.abs(channelData[j]));
                }

                peaks.push(peak);
            }

            const max = Math.max(...peaks, 0.001);

            return peaks.map((peak) => Math.round((peak / max) * 1000) / 1000);
        } catch (e) {
            return null;
        }
    }

    function renderHtml({ url, mime, duration, waveform, messageId, isMine }) {
        const bars = normalizeWaveform(waveform, messageId);
        const barHtml = bars.map((peak) => (
            `<span class="ams-voice-player__bar" style="--peak:${peak}" data-peak="${peak}"></span>`
        )).join('');
        const mineClass = isMine ? ' ams-voice-player--mine' : ' ams-voice-player--theirs';
        const safeUrl = escapeHtml(url);
        const safeMime = escapeHtml(mime || 'audio/webm');
        const safeDuration = Number(duration) || 0;

        return `
            <div class="ams-voice-player${mineClass}" data-message-id="${messageId}" data-duration="${safeDuration}">
                <button type="button" class="ams-voice-player__speed" aria-label="Playback speed">1x</button>
                <button type="button" class="ams-voice-player__play" aria-label="Play voice message">
                    <span class="ams-voice-player__icon ams-voice-player__icon--play" aria-hidden="true"></span>
                    <span class="ams-voice-player__icon ams-voice-player__icon--pause d-none" aria-hidden="true"></span>
                </button>
                <div class="ams-voice-player__wave" role="slider" aria-label="Voice message progress" aria-valuemin="0" aria-valuemax="${safeDuration}" aria-valuenow="0" tabindex="0">
                    ${barHtml}
                    <span class="ams-voice-player__scrubber"></span>
                </div>
                <span class="ams-voice-player__time">0:00</span>
                <audio class="ams-voice-player__audio" preload="none">
                    <source src="${safeUrl}" type="${safeMime}">
                </audio>
            </div>
        `;
    }

    function getAudio(player) {
        return player.querySelector('.ams-voice-player__audio');
    }

    function getDuration(player, audio) {
        const stored = parseFloat(player.dataset.duration || '0');
        if (stored > 0) {
            return stored;
        }

        if (audio.duration && Number.isFinite(audio.duration)) {
            return audio.duration;
        }

        return 0;
    }

    function setPlayingUi(player, playing) {
        player.dataset.playing = playing ? '1' : '0';
        const playIcon = player.querySelector('.ams-voice-player__icon--play');
        const pauseIcon = player.querySelector('.ams-voice-player__icon--pause');

        playIcon?.classList.toggle('d-none', playing);
        pauseIcon?.classList.toggle('d-none', !playing);
        player.querySelector('.ams-voice-player__play')?.setAttribute('aria-label', playing ? 'Pause voice message' : 'Play voice message');
    }

    function pausePlayer(player) {
        const audio = getAudio(player);
        if (!audio) {
            return;
        }

        audio.pause();
        setPlayingUi(player, false);
    }

    function pauseOthers(current) {
        document.querySelectorAll('.ams-voice-player[data-playing="1"]').forEach((player) => {
            if (player !== current) {
                pausePlayer(player);
            }
        });
    }

    function updateProgress(player, audio) {
        const duration = getDuration(player, audio);
        const current = audio.currentTime || 0;
        const ratio = duration > 0 ? Math.min(1, current / duration) : 0;
        const bars = player.querySelectorAll('.ams-voice-player__bar');
        const playedCount = Math.floor(ratio * bars.length);

        bars.forEach((bar, index) => {
            bar.classList.toggle('ams-voice-player__bar--played', index < playedCount);
        });

        const scrubber = player.querySelector('.ams-voice-player__scrubber');
        if (scrubber) {
            scrubber.style.left = `${ratio * 100}%`;
        }

        const wave = player.querySelector('.ams-voice-player__wave');
        if (wave) {
            wave.setAttribute('aria-valuenow', String(Math.floor(current)));
        }

        const timeEl = player.querySelector('.ams-voice-player__time');
        if (timeEl) {
            timeEl.textContent = formatTime(current);
        }
    }

    function resetProgress(player, audio) {
        const duration = getDuration(player, audio);
        player.querySelectorAll('.ams-voice-player__bar').forEach((bar) => {
            bar.classList.remove('ams-voice-player__bar--played');
        });

        const scrubber = player.querySelector('.ams-voice-player__scrubber');
        if (scrubber) {
            scrubber.style.left = '0%';
        }

        const wave = player.querySelector('.ams-voice-player__wave');
        if (wave) {
            wave.setAttribute('aria-valuenow', '0');
        }

        const timeEl = player.querySelector('.ams-voice-player__time');
        if (timeEl) {
            timeEl.textContent = formatTime(audio.currentTime || 0);
        }
    }

    function bindPlayer(player) {
        if (player.dataset.voiceInit === '1') {
            return;
        }

        player.dataset.voiceInit = '1';

        const audio = getAudio(player);
        const playBtn = player.querySelector('.ams-voice-player__play');
        const speedBtn = player.querySelector('.ams-voice-player__speed');
        const wave = player.querySelector('.ams-voice-player__wave');

        if (!audio || !playBtn) {
            return;
        }

        let speedIndex = 0;

        resetProgress(player, audio);

        playBtn.addEventListener('click', async () => {
            if (audio.paused) {
                pauseOthers(player);
                try {
                    await audio.play();
                    setPlayingUi(player, true);
                } catch (e) {
                    setPlayingUi(player, false);
                }
            } else {
                audio.pause();
                setPlayingUi(player, false);
            }
        });

        speedBtn?.addEventListener('click', () => {
            speedIndex = (speedIndex + 1) % SPEEDS.length;
            const rate = SPEEDS[speedIndex];
            audio.playbackRate = rate;
            speedBtn.textContent = `${rate}x`;
        });

        audio.addEventListener('timeupdate', () => updateProgress(player, audio));

        audio.addEventListener('ended', () => {
            setPlayingUi(player, false);
            audio.currentTime = 0;
            resetProgress(player, audio);
        });

        audio.addEventListener('pause', () => {
            if (audio.currentTime >= getDuration(player, audio) - 0.05) {
                return;
            }
            setPlayingUi(player, false);
        });

        audio.addEventListener('loadedmetadata', () => {
            if (!player.dataset.duration || player.dataset.duration === '0') {
                player.dataset.duration = String(audio.duration || 0);
            }
            resetProgress(player, audio);
        });

        const seek = (clientX) => {
            if (!wave) {
                return;
            }

            const duration = getDuration(player, audio);
            if (duration <= 0) {
                return;
            }

            const rect = wave.getBoundingClientRect();
            const ratio = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
            audio.currentTime = ratio * duration;
            updateProgress(player, audio);
        };

        wave?.addEventListener('click', (event) => {
            seek(event.clientX);
        });

        wave?.addEventListener('keydown', (event) => {
            const duration = getDuration(player, audio);
            if (duration <= 0) {
                return;
            }

            const step = Math.max(1, duration * 0.05);
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                audio.currentTime = Math.min(duration, audio.currentTime + step);
                updateProgress(player, audio);
            } else if (event.key === 'ArrowLeft') {
                event.preventDefault();
                audio.currentTime = Math.max(0, audio.currentTime - step);
                updateProgress(player, audio);
            }
        });
    }

    function initVoicePlayers(container) {
        const root = container || document;
        root.querySelectorAll('.ams-voice-player').forEach(bindPlayer);
    }

    window.AmsVoicePlayer = {
        init: initVoicePlayers,
        renderHtml,
        extractWaveform,
        fallbackWaveform,
        formatTime,
    };
})();
