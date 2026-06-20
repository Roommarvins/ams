<?php

namespace App\Policies;

use App\Models\JobPost;
use App\Models\User;

class JobPostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved();
    }

    public function view(User $user, JobPost $jobPost): bool
    {
        return $user->isApproved();
    }

    public function create(User $user): bool
    {
        return $user->isAlumni() || $user->isAdmin();
    }

    public function update(User $user, JobPost $jobPost): bool
    {
        return $user->isAdmin() || ($user->isAlumni() && $jobPost->user_id === $user->id);
    }

    public function delete(User $user, JobPost $jobPost): bool
    {
        return $user->isAdmin() || ($user->isAlumni() && $jobPost->user_id === $user->id);
    }
}
