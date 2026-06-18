<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStudent() || $user->isAlumni();
    }

    public function view(User $user, Conversation $conversation): bool
    {
        return $this->isParticipant($user, $conversation)
            && $this->hasChatAccess($conversation);
    }

    public function sendMessage(User $user, Conversation $conversation): bool
    {
        if (! $this->isParticipant($user, $conversation)) {
            return false;
        }

        if ($conversation->isAlumniPeer()) {
            return true;
        }

        if ($conversation->isMentorshipGroup()) {
            return $conversation->mentorshipGroup?->isActive() ?? false;
        }

        return $conversation->mentorshipRequest?->status === 'accepted';
    }

    private function isParticipant(User $user, Conversation $conversation): bool
    {
        if ($conversation->isAlumniPeer() || $conversation->isMentorshipGroup()) {
            return $conversation->participants()
                ->where('user_id', $user->id)
                ->exists();
        }

        $request = $conversation->mentorshipRequest;

        if (! $request) {
            return false;
        }

        return $request->student_id === $user->id
            || $request->alumni_id === $user->id;
    }

    private function hasChatAccess(Conversation $conversation): bool
    {
        if ($conversation->isAlumniPeer()) {
            return true;
        }

        if ($conversation->isMentorshipGroup()) {
            return in_array($conversation->mentorshipGroup?->status, ['active', 'completed'], true);
        }

        return in_array($conversation->mentorshipRequest?->status, ['accepted', 'completed'], true);
    }
}
