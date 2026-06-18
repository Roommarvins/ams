<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\VerifiedGraduate;

class GraduateVerificationService
{
    /**
     * Attempt auto-approval when HTU index exists in verified_graduates and full name matches.
     *
     * @return array{approved: bool, graduate: ?VerifiedGraduate, reason: string}
     */
    public function verifyAndMaybeApprove(User $user, ?string $htuIndexNumber, string $registeredName): array
    {
        if (! $user->isAlumni()) {
            return ['approved' => false, 'graduate' => null, 'reason' => 'not_alumni'];
        }

        $index = $this->normalizeIndex($htuIndexNumber);
        if ($index === '') {
            return ['approved' => false, 'graduate' => null, 'reason' => 'missing_index'];
        }

        $graduate = VerifiedGraduate::query()
            ->where('student_id', $index)
            ->first();

        if (! $graduate) {
            return ['approved' => false, 'graduate' => null, 'reason' => 'index_not_found'];
        }

        if (! $this->namesMatch($registeredName, $graduate->full_name)) {
            return ['approved' => false, 'graduate' => $graduate, 'reason' => 'name_mismatch'];
        }

        $user->forceFill(['status' => 'approved'])->save();

        AuditLog::record('user.auto_approved_graduate', $user, null);

        return ['approved' => true, 'graduate' => $graduate, 'reason' => 'matched'];
    }

    public function normalizeIndex(?string $index): string
    {
        if ($index === null) {
            return '';
        }

        return preg_replace('/\D/', '', trim($index)) ?? '';
    }

    /**
     * Graduate records use "SURNAME, REST" (e.g. "SEGBE, EMMANUEL KWAME").
     * Registered name passes when normalized token sets are identical — order and commas do not matter.
     */
    public function namesMatch(string $registeredName, string $graduateName): bool
    {
        $registeredTokens = $this->nameTokens($registeredName);
        $graduateTokens = $this->nameTokens($graduateName);

        if ($registeredTokens === [] || $graduateTokens === []) {
            return false;
        }

        if (count($registeredTokens) !== count($graduateTokens)) {
            return false;
        }

        sort($registeredTokens);
        sort($graduateTokens);

        return $registeredTokens === $graduateTokens;
    }

    /**
     * @return list<string>
     */
    public function nameTokens(string $name): array
    {
        $normalized = strtoupper($name);
        $normalized = str_replace([',', '-', '.', "'", '"'], ' ', $normalized);
        $normalized = preg_replace('/\s+/', ' ', $normalized) ?? $normalized;
        $normalized = trim($normalized);

        if ($normalized === '') {
            return [];
        }

        $parts = explode(' ', $normalized);

        return array_values(array_unique(array_filter($parts)));
    }
}
