# Chat Realtime — AMS

## Current approach: enhanced polling (Sprint 8)

Laravel Reverb was **not** added to this project. The app runs on Laravel 12 with no broadcasting stack configured (`BROADCAST_CONNECTION=log` in `.env.example`). Adding Reverb would require:

- `composer require laravel/reverb`
- Redis or compatible websocket backend
- A persistent `php artisan reverb:start` process (or managed websocket host)
- Frontend Echo + Pusher-js wiring in `ams-chat.js`
- TLS/proxy configuration for production

That is more infrastructure than this deployment target currently supports (XAMPP / shared hosting / Vercel PHP).

## What ships instead

`public/js/ams-chat.js` polls every **2 seconds** (configurable via `AMS_CHAT_POLL_INTERVAL_MS`):

| Parameter | Purpose |
|-----------|---------|
| `after_id` | Fetch **new** messages since the last ID |
| `updated_since` | Fetch **updates** to existing messages (edits, soft deletes, reactions, poll votes) |

The server returns `{ messages, updates, server_time }` from `GET /chat/{conversation}/messages`.

## Future Reverb upgrade path

1. Install Reverb and publish config.
2. Create `App\Events\MessageSent` implementing `ShouldBroadcast` on channel `conversation.{id}`.
3. Dispatch the event from `MessageController@store` (and optionally on edit/delete/reaction).
4. Replace `setInterval(pollMessages, …)` with Laravel Echo listener that calls `appendMessage` / `upsertMessage`.
5. Keep polling as a fallback when the websocket disconnects.

## Manual verification

- Open a chat in two browsers; send a message — appears within ~2s on the other side.
- Edit a message — other side shows "(edited)" within ~2s.
- Add a reaction — count updates on both sides within ~2s.
