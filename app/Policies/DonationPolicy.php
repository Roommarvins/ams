<?php

namespace App\Policies;

use App\Models\Donation;
use App\Models\User;

class DonationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAlumni();
    }

    public function view(User $user, Donation $donation): bool
    {
        return $user->isAdmin() || ($user->isAlumni() && $donation->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isAlumni();
    }

    public function update(User $user, Donation $donation): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Donation $donation): bool
    {
        return $user->isAdmin();
    }
}
