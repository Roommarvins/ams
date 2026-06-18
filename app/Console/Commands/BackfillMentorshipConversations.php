<?php

namespace App\Console\Commands;

use App\Models\MentorshipRequest;
use App\Services\ConversationService;
use Illuminate\Console\Command;

class BackfillMentorshipConversations extends Command
{
    protected $signature = 'mentorship:backfill-conversations';

    protected $description = 'Create conversations for existing accepted mentorship requests';

    public function handle(ConversationService $conversationService): int
    {
        $requests = MentorshipRequest::query()
            ->where('status', 'accepted')
            ->whereNotNull('alumni_id')
            ->whereDoesntHave('conversation')
            ->get();

        if ($requests->isEmpty()) {
            $this->info('No accepted mentorship requests need a conversation.');

            return self::SUCCESS;
        }

        $created = 0;

        foreach ($requests as $request) {
            $conversationService->createForMentorship($request);
            $created++;
            $this->line("Created conversation for mentorship request #{$request->id}");
        }

        $this->info("Done. Created {$created} conversation(s).");

        return self::SUCCESS;
    }
}
