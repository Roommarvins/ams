(function () {
    const container = document.getElementById('ams-chat-messages');
    if (!container) {
        return;
    }

    const thread = container.closest('.chat-thread');
    const pollUrl = container.dataset.pollUrl;
    const sendUrl = container.dataset.sendUrl;
    const updateUrlTemplate = container.dataset.updateUrl;
    const deleteUrlTemplate = container.dataset.deleteUrl;
    const voteUrlTemplate = container.dataset.voteUrl;
    const reactionUrlTemplate = container.dataset.reactionUrl;
    const ajaxSend = container.dataset.ajaxSend === '1';
    const currentUserId = parseInt(container.dataset.currentUserId, 10);
    let lastMessageId = parseInt(container.dataset.lastMessageId, 10) || 0;
    let lastPollTime = new Date().toISOString();
    const pollInterval = parseInt(thread?.dataset.pollInterval || '2000', 10);
    const maxVoiceSeconds = parseInt(thread?.dataset.maxVoiceSeconds || '120', 10);
    const isGroup = thread?.dataset.isGroup === '1';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const form = document.getElementById('ams-chat-form');
    const bodyInput = document.getElementById('ams-chat-body');
    const replyStrip = document.getElementById('ams-chat-reply-strip');
    const replyToInput = document.getElementById('ams-chat-reply-to-id');
    const uploadProgress = document.getElementById('ams-chat-upload-progress');

    let replyTarget = null;
    let mediaRecorder = null;
    let voiceChunks = [];
    let voiceStartTime = null;
    let voiceTimer = null;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function urlFor(template, messageId) {
        return template.replace('__ID__', String(messageId));
    }

    function formatTime(isoString) {
        const date = new Date(isoString);
        return date.toLocaleString(undefined, {
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
        });
    }

    function scrollToLatest() {
        container.scrollTop = container.scrollHeight;
        const lastChild = container.lastElementChild;
        if (lastChild) {
            lastChild.scrollIntoView({ block: 'end', behavior: 'auto' });
        }
    }

    function renderReplyQuote(reply) {
        if (!reply) {
            return '';
        }
        return `
            <div class="ams-chat-reply-quote">
                <span class="ams-chat-reply-quote__author">${escapeHtml(reply.user_name)}</span>
                <span class="ams-chat-reply-quote__body">${escapeHtml(reply.body)}</span>
            </div>
        `;
    }

    function renderBody(message) {
        if (message.is_deleted) {
            return '<em class="text-muted">Message deleted</em>';
        }

        const meta = message.metadata || {};

        if (message.type === 'image' && meta.url) {
            const caption = message.raw_body && message.raw_body !== 'Photo'
                ? `<div class="mt-1">${escapeHtml(message.raw_body)}</div>`
                : '';
            return `<a href="${escapeHtml(meta.url)}" target="_blank" rel="noopener"><img src="${escapeHtml(meta.url)}" alt="Shared image" class="ams-chat-image" loading="lazy"></a>${caption}`;
        }

        if (message.type === 'file' && meta.url) {
            const name = escapeHtml(meta.original_name || message.body);
            return `<a href="${escapeHtml(meta.url)}" class="ams-chat-file-link" download>${name}</a>`;
        }

        if (message.type === 'voice' && meta.url) {
            if (window.AmsVoicePlayer?.renderHtml) {
                return window.AmsVoicePlayer.renderHtml({
                    url: meta.url,
                    mime: meta.mime || 'audio/webm',
                    duration: meta.duration || 0,
                    waveform: meta.waveform || null,
                    messageId: message.id,
                    isMine: message.is_mine,
                });
            }

            const mime = escapeHtml(meta.mime || 'audio/webm');
            return `<audio controls preload="none" class="ams-chat-audio"><source src="${escapeHtml(meta.url)}" type="${mime}"></audio>`;
        }

        if (message.type === 'poll' && message.poll) {
            const total = Math.max(1, message.poll.total_votes || 0);
            const options = (message.poll.options || []).map((option, index) => {
                const count = message.poll.vote_counts?.[index] || 0;
                const pct = Math.round((count / total) * 100);
                const voted = message.poll.my_vote === index ? ' ams-chat-poll__option--voted' : '';
                return `
                    <button type="button" class="ams-chat-poll__option${voted}" data-poll-option="${index}" data-message-id="${message.id}">
                        <span class="ams-chat-poll__option-label">${escapeHtml(option)}</span>
                        <span class="ams-chat-poll__option-bar" style="width: ${pct}%"></span>
                        <span class="ams-chat-poll__option-count">${count}</span>
                    </button>
                `;
            }).join('');
            return `
                <div class="ams-chat-poll">
                    <div class="ams-chat-poll__question fw-semibold mb-2">${escapeHtml(message.poll.question)}</div>
                    ${options}
                </div>
            `;
        }

        return escapeHtml(message.body);
    }

    function renderReactions(reactions) {
        if (!reactions || !reactions.length) {
            return '';
        }
        const items = reactions.map((reaction) => {
            const mine = reaction.reacted_by_me ? ' ams-chat-reaction--mine' : '';
            return `<button type="button" class="ams-chat-reaction${mine}" data-action="react" data-emoji="${escapeHtml(reaction.emoji)}">${escapeHtml(reaction.emoji)} ${reaction.count}</button>`;
        }).join('');
        return `<div class="ams-chat-reactions">${items}</div>`;
    }

    function renderToolbar(message) {
        if (message.is_deleted) {
            return '';
        }
        const isMine = message.is_mine;
        const editDelete = isMine && message.type === 'text'
            ? `<button type="button" class="ams-chat-action-btn ams-chat-edit-btn" data-action="edit" title="Edit" aria-label="Edit message">Edit</button>
               <button type="button" class="ams-chat-action-btn ams-chat-delete-btn" data-action="delete" title="Delete" aria-label="Delete message">Delete</button>`
            : '';
        return `
            <div class="ams-chat-bubble-toolbar">
                <button type="button" class="ams-chat-action-btn ams-chat-reply-btn" data-action="reply" title="Reply" aria-label="Reply">Reply</button>
                <button type="button" class="ams-chat-action-btn ams-chat-react-btn" data-action="react" data-emoji="👍" title="React" aria-label="React with thumbs up">👍</button>
                ${editDelete}
            </div>
        `;
    }

    function buildBubbleHtml(message) {
        const isMine = message.is_mine;
        const deletedClass = message.is_deleted ? ' ams-chat-bubble--deleted' : '';
        const edited = message.edited_at ? '<span class="ams-chat-edited-label">(edited)</span>' : '';

        return `
            <div class="ams-chat-bubble ${isMine ? 'ams-chat-bubble--mine' : 'ams-chat-bubble--theirs'}${deletedClass}"
                 data-message-id="${message.id}"
                 data-message-type="${escapeHtml(message.type)}"
                 data-is-mine="${isMine ? '1' : '0'}">
                ${renderToolbar(message)}
                <div class="ams-chat-bubble-meta small text-muted mb-1">
                    ${isMine ? 'You' : escapeHtml(message.user_name)}
                    <span class="mx-1">&middot;</span>
                    <time datetime="${message.created_at}">${formatTime(message.created_at)}</time>
                    ${edited}
                </div>
                ${renderReplyQuote(message.reply_to)}
                <div class="ams-chat-bubble-body">${renderBody(message)}</div>
                ${renderReactions(message.reactions)}
            </div>
        `;
    }

    function getBubble(messageId) {
        return container.querySelector(`[data-message-id="${messageId}"]`);
    }

    function upsertMessage(message) {
        const existing = getBubble(message.id);
        const html = buildBubbleHtml(message);

        if (existing) {
            const temp = document.createElement('div');
            temp.innerHTML = html.trim();
            existing.replaceWith(temp.firstElementChild);
            const bubble = getBubble(message.id);
            bindBubbleActions(bubble);
            window.AmsVoicePlayer?.init(bubble);
            return;
        }

        const temp = document.createElement('div');
        temp.innerHTML = html.trim();
        container.appendChild(temp.firstElementChild);
        const bubble = getBubble(message.id);
        bindBubbleActions(bubble);
        window.AmsVoicePlayer?.init(bubble);
        scrollToLatest();
        lastMessageId = Math.max(lastMessageId, message.id);
    }

    function appendMessage(message) {
        if (getBubble(message.id)) {
            return;
        }
        upsertMessage(message);
    }

    function setReplyTarget(message) {
        replyTarget = message;
        if (!replyStrip || !replyToInput) {
            return;
        }
        replyStrip.classList.remove('d-none');
        replyStrip.querySelector('.ams-chat-composer-reply__author').textContent = message.is_mine ? 'You' : message.user_name;
        replyStrip.querySelector('.ams-chat-composer-reply__preview').textContent = message.is_deleted ? 'Message deleted' : (message.raw_body || message.body || '');
        replyToInput.value = String(message.id);
        bodyInput?.focus();
    }

    function clearReplyTarget() {
        replyTarget = null;
        if (replyStrip) {
            replyStrip.classList.add('d-none');
        }
        if (replyToInput) {
            replyToInput.value = '';
        }
    }

    async function apiRequest(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
                ...(options.headers || {}),
            },
            ...options,
        });

        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            throw new Error(data.message || 'Request failed');
        }

        return response.json();
    }

    async function pollMessages() {
        try {
            const url = new URL(pollUrl, window.location.origin);
            if (lastMessageId > 0) {
                url.searchParams.set('after_id', String(lastMessageId));
            }
            url.searchParams.set('updated_since', lastPollTime);

            const data = await apiRequest(url.toString(), { method: 'GET' });
            (data.messages || []).forEach(appendMessage);
            (data.updates || []).forEach(upsertMessage);
            if (data.server_time) {
                lastPollTime = data.server_time;
            }
        } catch (e) {
            // Silently ignore poll errors
        }
    }

    function showUploadProgress(show) {
        if (!uploadProgress) {
            return;
        }
        uploadProgress.classList.toggle('d-none', !show);
    }

    async function sendPayload(payload, isFormData = false) {
        showUploadProgress(true);
        try {
            const options = {
                method: 'POST',
                body: isFormData ? payload : JSON.stringify(payload),
            };

            if (!isFormData) {
                options.headers = { 'Content-Type': 'application/json' };
            }

            const data = await apiRequest(sendUrl, options);
            if (data.message) {
                appendMessage(data.message);
            }
            return data;
        } finally {
            showUploadProgress(false);
        }
    }

    async function sendTextMessage(body) {
        const payload = { body };
        if (replyToInput?.value) {
            payload.reply_to_id = parseInt(replyToInput.value, 10);
        }
        await sendPayload(payload);
        bodyInput.value = '';
        clearReplyTarget();
    }

    async function sendAttachment(file, type, extra = {}) {
        const formData = new FormData();
        formData.append('type', type);
        formData.append('attachment', file);
        if (replyToInput?.value) {
            formData.append('reply_to_id', replyToInput.value);
        }
        Object.entries(extra).forEach(([key, value]) => formData.append(key, value));
        await sendPayload(formData, true);
        clearReplyTarget();
    }

    async function sendPoll(question, options) {
        await sendPayload({
            type: 'poll',
            poll_question: question,
            poll_options: options,
        });
    }

    async function updateMessage(messageId, body) {
        const data = await apiRequest(urlFor(updateUrlTemplate, messageId), {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ body }),
        });
        if (data.message) {
            upsertMessage(data.message);
        }
    }

    async function deleteMessage(messageId) {
        const data = await apiRequest(urlFor(deleteUrlTemplate, messageId), {
            method: 'DELETE',
        });
        if (data.message) {
            upsertMessage(data.message);
        }
    }

    async function votePoll(messageId, optionIndex) {
        const data = await apiRequest(urlFor(voteUrlTemplate, messageId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ option_index: optionIndex }),
        });
        if (data.message) {
            upsertMessage(data.message);
        }
    }

    async function toggleReaction(messageId, emoji) {
        const data = await apiRequest(urlFor(reactionUrlTemplate, messageId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ emoji }),
        });
        if (data.message) {
            upsertMessage(data.message);
        }
    }

    function bindBubbleActions(bubble) {
        if (!bubble) {
            return;
        }

        bubble.querySelectorAll('[data-action="reply"]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const messageId = parseInt(bubble.dataset.messageId, 10);
                setReplyTarget({
                    id: messageId,
                    is_mine: bubble.dataset.isMine === '1',
                    user_name: bubble.querySelector('.ams-chat-bubble-meta')?.textContent?.split('·')[0]?.trim() || 'User',
                    body: bubble.querySelector('.ams-chat-bubble-body')?.textContent?.trim() || '',
                    raw_body: bubble.querySelector('.ams-chat-bubble-body')?.textContent?.trim() || '',
                    is_deleted: bubble.classList.contains('ams-chat-bubble--deleted'),
                });
            });
        });

        bubble.querySelectorAll('[data-action="edit"]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const messageId = parseInt(bubble.dataset.messageId, 10);
                const current = bubble.querySelector('.ams-chat-bubble-body')?.textContent?.trim() || '';
                const next = window.prompt('Edit message', current);
                if (next === null || next.trim() === '' || next.trim() === current) {
                    return;
                }
                try {
                    await updateMessage(messageId, next.trim());
                } catch (e) {
                    window.alert(e.message || 'Could not edit message.');
                }
            });
        });

        bubble.querySelectorAll('[data-action="delete"]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                if (!window.confirm('Delete this message?')) {
                    return;
                }
                const messageId = parseInt(bubble.dataset.messageId, 10);
                try {
                    await deleteMessage(messageId);
                } catch (e) {
                    window.alert(e.message || 'Could not delete message.');
                }
            });
        });

        bubble.querySelectorAll('[data-action="react"]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const messageId = parseInt(bubble.dataset.messageId, 10);
                const emoji = btn.dataset.emoji || '👍';
                try {
                    await toggleReaction(messageId, emoji);
                } catch (e) {
                    // ignore
                }
            });
        });

        bubble.querySelectorAll('[data-poll-option]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const messageId = parseInt(btn.dataset.messageId, 10);
                const optionIndex = parseInt(btn.dataset.pollOption, 10);
                try {
                    await votePoll(messageId, optionIndex);
                } catch (e) {
                    window.alert(e.message || 'Could not vote.');
                }
            });
        });
    }

    container.querySelectorAll('.ams-chat-bubble').forEach(bindBubbleActions);
    window.AmsVoicePlayer?.init(container);

    if (replyStrip) {
        replyStrip.querySelector('.ams-chat-composer-reply__cancel')?.addEventListener('click', clearReplyTarget);
    }

    if (form && bodyInput && ajaxSend && sendUrl) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const body = bodyInput.value.trim();
            if (!body) {
                return;
            }

            const submitBtn = form.querySelector('[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
            }

            try {
                await sendTextMessage(body);
                bodyInput.focus();
            } catch (e) {
                form.submit();
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            }
        });

        bodyInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                form.requestSubmit();
            }
        });
    }

    const fileInput = document.getElementById('ams-chat-file-input');
    const imageInput = document.getElementById('ams-chat-image-input');

    document.getElementById('ams-chat-attach-file')?.addEventListener('click', () => fileInput?.click());
    document.getElementById('ams-chat-attach-image')?.addEventListener('click', () => imageInput?.click());

    fileInput?.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) {
            return;
        }
        try {
            await sendAttachment(file, 'file');
        } catch (e) {
            window.alert(e.message || 'Upload failed.');
        }
        fileInput.value = '';
    });

    imageInput?.addEventListener('change', async () => {
        const file = imageInput.files?.[0];
        if (!file) {
            return;
        }
        try {
            await sendAttachment(file, 'image');
        } catch (e) {
            window.alert(e.message || 'Upload failed.');
        }
        imageInput.value = '';
    });

    const voiceBtn = document.getElementById('ams-chat-voice-btn');

    async function stopVoiceRecording(send = true) {
        if (voiceTimer) {
            clearInterval(voiceTimer);
            voiceTimer = null;
        }
        voiceBtn?.classList.remove('ams-chat-voice-recording');

        if (!mediaRecorder) {
            return;
        }

        const recorder = mediaRecorder;
        mediaRecorder = null;

        await new Promise((resolve) => {
            recorder.onstop = resolve;
            recorder.stop();
            recorder.stream.getTracks().forEach((track) => track.stop());
        });

        if (!send || !voiceChunks.length) {
            voiceChunks = [];
            return;
        }

        const duration = voiceStartTime ? (Date.now() - voiceStartTime) / 1000 : 0;
        const blob = new Blob(voiceChunks, { type: recorder.mimeType || 'audio/webm' });
        voiceChunks = [];
        const file = new File([blob], `voice-${Date.now()}.webm`, { type: blob.type });

        try {
            const extra = { voice_duration: String(duration) };
            let waveform = null;

            if (window.AmsVoicePlayer?.extractWaveform) {
                waveform = await window.AmsVoicePlayer.extractWaveform(blob);
            }

            if (waveform?.length) {
                extra.waveform = JSON.stringify(waveform);
            } else if (window.AmsVoicePlayer?.fallbackWaveform) {
                extra.waveform = JSON.stringify(window.AmsVoicePlayer.fallbackWaveform(Date.now()));
            }

            await sendAttachment(file, 'voice', extra);
        } catch (e) {
            window.alert(e.message || 'Voice upload failed.');
        }
    }

    voiceBtn?.addEventListener('click', async () => {
        if (mediaRecorder) {
            await stopVoiceRecording(true);
            return;
        }

        if (!navigator.mediaDevices?.getUserMedia) {
            window.alert('Voice recording is not supported in this browser.');
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            voiceChunks = [];
            mediaRecorder = new MediaRecorder(stream);
            voiceStartTime = Date.now();

            mediaRecorder.ondataavailable = (event) => {
                if (event.data.size > 0) {
                    voiceChunks.push(event.data);
                }
            };

            mediaRecorder.start();
            voiceBtn.classList.add('ams-chat-voice-recording');

            voiceTimer = setInterval(async () => {
                const elapsed = (Date.now() - voiceStartTime) / 1000;
                if (elapsed >= maxVoiceSeconds) {
                    await stopVoiceRecording(true);
                }
            }, 500);
        } catch (e) {
            window.alert('Microphone access was denied.');
        }
    });

    const pollModal = document.getElementById('ams-chat-poll-modal');
    const pollSubmit = document.getElementById('ams-chat-poll-submit');
    const pollAddOption = document.getElementById('ams-chat-poll-add-option');

    pollAddOption?.addEventListener('click', () => {
        const wrapper = document.getElementById('ams-chat-poll-options');
        const count = wrapper?.querySelectorAll('.ams-chat-poll-option').length || 0;
        if (count >= 6 || !wrapper) {
            return;
        }
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control mb-2 ams-chat-poll-option';
        input.maxLength = 200;
        input.placeholder = `Option ${count + 1}`;
        wrapper.appendChild(input);
    });

    pollSubmit?.addEventListener('click', async () => {
        const question = document.getElementById('ams-chat-poll-question')?.value?.trim();
        const options = Array.from(document.querySelectorAll('.ams-chat-poll-option'))
            .map((input) => input.value.trim())
            .filter(Boolean);

        if (!question || options.length < 2) {
            window.alert('Enter a question and at least two options.');
            return;
        }

        try {
            await sendPoll(question, options);
            document.getElementById('ams-chat-poll-question').value = '';
            document.querySelectorAll('.ams-chat-poll-option').forEach((input, index) => {
                input.value = '';
                if (index > 1) {
                    input.remove();
                }
            });
            bootstrap.Modal.getInstance(pollModal)?.hide();
        } catch (e) {
            window.alert(e.message || 'Could not create poll.');
        }
    });

    scrollToLatest();
    requestAnimationFrame(scrollToLatest);
    window.addEventListener('load', scrollToLatest);
    if (document.fonts?.ready) {
        document.fonts.ready.then(scrollToLatest);
    }

    setInterval(pollMessages, pollInterval);
})();
