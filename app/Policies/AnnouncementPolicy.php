<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved();
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $user->isApproved() && $announcement->isPublished();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin();
    }

    public function like(User $user, Announcement $announcement): bool
    {
        return $user->isApproved() && $announcement->isPublished();
    }

    public function comment(User $user, Announcement $announcement): bool
    {
        return $user->isApproved() && $announcement->isPublished();
    }
}
