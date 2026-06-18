<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\VerifiedGraduate;

class StudentVerificationService
{
    public function __construct(
        private GraduateVerificationService $graduateVerificationService,
    ) {}

    public function extractIndexFromEmail(string $email): string
    {
        $localPart = strstr(strtolower(trim($email)), '@', true);

        if ($localPart === false) {
            return '';
        }

        return $this->graduateVerificationService->normalizeIndex($localPart);
    }

    public function isValidHtuStudentEmail(string $email): bool
    {
        $email = strtolower(trim($email));
        $domain = '@'.config('htu.student_email_domain');

        if (! str_ends_with($email, $domain)) {
            return false;
        }

        $localPart = substr($email, 0, -strlen($domain));

        return (bool) preg_match(config('htu.student_index_pattern'), $localPart);
    }

    public function emailProvesIdentity(User $user): bool
    {
        if (! $user->isStudent()) {
            return false;
        }

        if (! $this->isValidHtuStudentEmail($user->email)) {
            return false;
        }

        $emailIndex = $this->extractIndexFromEmail($user->email);
        $storedIndex = $this->graduateVerificationService->normalizeIndex($user->htu_index_number);

        return $emailIndex !== '' && $emailIndex === $storedIndex;
    }

    public function isIndexInGraduationList(string $index): bool
    {
        $index = $this->graduateVerificationService->normalizeIndex($index);

        if ($index === '') {
            return false;
        }

        return VerifiedGraduate::query()
            ->where('student_id', $index)
            ->exists();
    }

    /**
     * @return array{approved: bool, reason: string}
     */
    public function verifyAndMaybeApproveOnEmailVerified(User $user): array
    {
        if (! $user->isStudent()) {
            return ['approved' => false, 'reason' => 'not_student'];
        }

        if ($user->isApproved()) {
            return ['approved' => false, 'reason' => 'already_approved'];
        }

        if (! $this->emailProvesIdentity($user)) {
            return ['approved' => false, 'reason' => 'identity_mismatch'];
        }

        if ($this->isIndexInGraduationList($this->extractIndexFromEmail($user->email))) {
            return ['approved' => false, 'reason' => 'graduated'];
        }

        $user->forceFill(['status' => 'approved'])->save();

        if (! $user->studentProfile) {
            $user->studentProfile()->create([]);
        }

        AuditLog::record('user.auto_approved_student', $user, $user->id);

        return ['approved' => true, 'reason' => 'verified'];
    }
}
