<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;

class MessagePolicy
{
    public function update(User $user, Message $message, Conversation $conversation): bool
    {
        if ($message->conversation_id !== $conversation->id) {
            return false;
        }

        if ($message->user_id !== $user->id) {
            return false;
        }

        if ($message->trashed() || $message->type !== Message::TYPE_TEXT) {
            return false;
        }

        $windowMinutes = (int) config('ams.chat.edit_window_minutes', 15);

        return $message->created_at->diffInMinutes(now()) <= $windowMinutes;
    }

    public function delete(User $user, Message $message, Conversation $conversation): bool
    {
        if ($message->conversation_id !== $conversation->id) {
            return false;
        }

        return $message->user_id === $user->id && ! $message->trashed();
    }

    public function vote(User $user, Message $message, Conversation $conversation): bool
    {
        if ($message->conversation_id !== $conversation->id) {
            return false;
        }

        if ($message->type !== Message::TYPE_POLL || $message->trashed()) {
            return false;
        }

        return $user->can('sendMessage', $conversation);
    }

    public function react(User $user, Message $message, Conversation $conversation): bool
    {
        if ($message->conversation_id !== $conversation->id) {
            return false;
        }

        if ($message->trashed()) {
            return false;
        }

        return $user->can('view', $conversation);
    }
}
