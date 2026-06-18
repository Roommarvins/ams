(function () {
    const container = document.getElementById('ams-chat-messages');
    if (!container) {
        return;
    }

    const pollUrl = container.dataset.pollUrl;
    const currentUserId = parseInt(container.dataset.currentUserId, 10);
    let lastMessageId = parseInt(container.dataset.lastMessageId, 10) || 0;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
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

    function appendMessage(message) {
        if (document.querySelector(`[data-message-id="${message.id}"]`)) {
            return;
        }

        const isMine = message.user_id === currentUserId;
        const wrapper = document.createElement('div');
        wrapper.className = `ams-chat-bubble ${isMine ? 'ams-chat-bubble--mine' : 'ams-chat-bubble--theirs'}`;
        wrapper.dataset.messageId = message.id;
        wrapper.innerHTML = `
            <div class="ams-chat-bubble-meta small text-muted mb-1">
                ${isMine ? 'You' : escapeHtml(message.user_name)}
                <span class="mx-1">&middot;</span>
                <time datetime="${message.created_at}">${formatTime(message.created_at)}</time>
            </div>
            <div class="ams-chat-bubble-body">${escapeHtml(message.body)}</div>
        `;
        container.appendChild(wrapper);
        container.scrollTop = container.scrollHeight;
        lastMessageId = Math.max(lastMessageId, message.id);
    }

    async function pollMessages() {
        try {
            const url = new URL(pollUrl, window.location.origin);
            if (lastMessageId > 0) {
                url.searchParams.set('after_id', String(lastMessageId));
            }

            const response = await fetch(url.toString(), {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            (data.messages || []).forEach(appendMessage);
        } catch (e) {
            // Silently ignore poll errors
        }
    }

    container.scrollTop = container.scrollHeight;
    setInterval(pollMessages, 4000);
})();
