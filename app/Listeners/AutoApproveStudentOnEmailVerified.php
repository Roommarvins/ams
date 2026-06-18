<?php

namespace App\Listeners;

use App\Services\StudentVerificationService;
use Illuminate\Auth\Events\Verified;

class AutoApproveStudentOnEmailVerified
{
    public function __construct(
        private StudentVerificationService $studentVerificationService,
    ) {}

    public function handle(Verified $event): void
    {
        $this->studentVerificationService->verifyAndMaybeApproveOnEmailVerified($event->user);
    }
}
