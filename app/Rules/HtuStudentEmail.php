<?php

namespace App\Rules;

use App\Services\StudentVerificationService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class HtuStudentEmail implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('The :attribute must be a valid HTU student email (e.g. 0325060001@htu.edu.gh).');

            return;
        }

        $service = app(StudentVerificationService::class);

        if (! $service->isValidHtuStudentEmail($value)) {
            $fail('The :attribute must be a valid HTU student email (e.g. 0325060001@htu.edu.gh).');

            return;
        }

        if (config('htu.student_email_strict')) {
            $index = $service->extractIndexFromEmail($value);

            if ($service->isIndexInGraduationList($index)) {
                $fail('This HTU index is on the graduation list. Please register as Alumni instead.');
            }
        }
    }
}
