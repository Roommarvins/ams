<?php

namespace App\Policies;

use App\Models\MentorshipGroup;
use App\Models\User;

class MentorshipGroupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAlumni() || $user->isStudent();
    }

    public function view(User $user, MentorshipGroup $group): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAlumni()) {
            return $group->alumni_id === $user->id;
        }

        if ($user->isStudent()) {
            return $group->members()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, MentorshipGroup $group): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, MentorshipGroup $group): bool
    {
        return $user->isAdmin();
    }

    public function assignMentor(User $user, MentorshipGroup $group): bool
    {
        return $user->isAdmin();
    }

    public function manageStudents(User $user, MentorshipGroup $group): bool
    {
        return $user->isAdmin();
    }

    public function respondAsMentor(User $user, MentorshipGroup $group): bool
    {
        return $user->isAlumni()
            && $group->alumni_id === $user->id
            && $group->isPendingMentor();
    }

    public function manageStatus(User $user, MentorshipGroup $group): bool
    {
        return $user->isAdmin();
    }
}
