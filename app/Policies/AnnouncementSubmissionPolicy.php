<?php

namespace App\Policies;

use App\Models\AnnouncementSubmission;
use App\Models\User;

class AnnouncementSubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAlumni();
    }

    public function view(User $user, AnnouncementSubmission $submission): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isAlumni() && $submission->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAlumni() && $user->isApproved();
    }

    public function review(User $user, AnnouncementSubmission $submission): bool
    {
        return $user->isAdmin() && $submission->isPending();
    }
}
