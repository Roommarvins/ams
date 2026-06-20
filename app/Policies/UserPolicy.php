<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $target): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $target): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $target): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        if ($user->id === $target->id) {
            return false;
        }

        if ($target->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return false;
        }

        return true;
    }

    public function viewDirectory(User $user): bool
    {
        return $user->isAdmin();
    }

    public function viewReports(User $user): bool
    {
        return $user->isAdmin();
    }

    public function approve(User $user, User $target): bool
    {
        return $user->isAdmin()
            && $target->status === 'pending'
            && in_array($target->role, ['alumni', 'student'], true);
    }

    public function reject(User $user, User $target): bool
    {
        return $user->isAdmin()
            && $target->status === 'pending'
            && in_array($target->role, ['alumni', 'student'], true);
    }

    public function messageAsAlumniPeer(User $viewer, User $target): bool
    {
        if (! $viewer->isAlumni() || ! $viewer->isApproved()) {
            return false;
        }

        if ($viewer->id === $target->id) {
            return false;
        }

        return $target->isAlumni() && $target->isApproved();
    }
}
