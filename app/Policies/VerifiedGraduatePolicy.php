<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VerifiedGraduate;

class VerifiedGraduatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function import(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, VerifiedGraduate $verifiedGraduate): bool
    {
        return $user->isAdmin();
    }
}
