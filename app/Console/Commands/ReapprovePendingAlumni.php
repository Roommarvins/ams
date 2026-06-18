<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\GraduateVerificationService;
use Illuminate\Console\Command;

class ReapprovePendingAlumni extends Command
{
    protected $signature = 'htu:reapprove-pending-alumni {--email= : Re-run verification for a specific pending alumni email}';

    protected $description = 'Re-run graduate verification for pending alumni with an HTU index (one-time fix after matching rule changes)';

    public function handle(GraduateVerificationService $verificationService): int
    {
        $query = User::query()
            ->where('role', 'alumni')
            ->where('status', 'pending')
            ->whereNotNull('htu_index_number')
            ->where('htu_index_number', '!=', '');

        if ($email = $this->option('email')) {
            $query->where('email', $email);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            $this->info('No pending alumni with an HTU index need re-verification.');

            return self::SUCCESS;
        }

        $approved = 0;
        $skipped = 0;

        foreach ($users as $user) {
            $result = $verificationService->verifyAndMaybeApprove(
                $user,
                $user->htu_index_number,
                $user->name
            );

            if ($result['approved']) {
                $approved++;
                $this->line("Approved: {$user->email} ({$user->name})");
            } else {
                $skipped++;
                $this->line("Skipped: {$user->email} — {$result['reason']}");
            }
        }

        $total = $users->count();
        $this->info("Done. Auto-approved {$approved}, skipped {$skipped} of {$total} pending alumni.");

        return self::SUCCESS;
    }
}
