<?php

namespace App\Policies;

use App\Models\MentorshipRequest;
use App\Models\User;

class MentorshipRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStudent() || $user->isAlumni();
    }

    public function view(User $user, MentorshipRequest $mentorshipRequest): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStudent()) {
            return $mentorshipRequest->student_id === $user->id;
        }

        if ($user->isAlumni()) {
            return $mentorshipRequest->alumni_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isStudent();
    }

    public function update(User $user, MentorshipRequest $mentorshipRequest): bool
    {
        return $user->isAdmin();
    }

    public function respond(User $user, MentorshipRequest $mentorshipRequest): bool
    {
        return $user->isAlumni()
            && $mentorshipRequest->alumni_id === $user->id
            && $mentorshipRequest->isPending();
    }

    public function delete(User $user, MentorshipRequest $mentorshipRequest): bool
    {
        return $user->isAdmin();
    }
}
