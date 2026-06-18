<?php

namespace App\Services;

use App\Models\AlumniProfile;
use App\Models\User;
use App\Models\VerifiedGraduate;

class AlumniProfileService
{
    public function __construct(
        private GraduateVerificationService $graduateVerificationService
    ) {}

    public function fillProgrammeIfEmpty(User $user, AlumniProfile $profile): void
    {
        if ($profile->programme || ! $user->htu_index_number) {
            return;
        }

        $index = $this->graduateVerificationService->normalizeIndex($user->htu_index_number);

        if ($index === '') {
            return;
        }

        $graduate = VerifiedGraduate::query()
            ->where('student_id', $index)
            ->first();

        if ($graduate?->programme) {
            $profile->programme = $graduate->programme;
            $profile->save();
        }
    }
}
