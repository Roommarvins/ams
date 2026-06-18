<?php

namespace App\Policies;

use App\Models\AnnouncementComment;
use App\Models\User;

class AnnouncementCommentPolicy
{
    public function delete(User $user, AnnouncementComment $comment): bool
    {
        return $user->isAdmin() || $comment->user_id === $user->id;
    }
}
