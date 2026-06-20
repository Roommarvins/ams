<?php

namespace App\Notifications;

use App\Models\MentorshipRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MentorshipRequestReceived extends Notification
{
    use Queueable;

    public function __construct(
        public MentorshipRequest $mentorshipRequest,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $studentName = $this->mentorshipRequest->student?->name ?? 'A student';

        return [
            'title' => 'New mentorship request',
            'body' => "{$studentName} requested mentorship in {$this->mentorshipRequest->field_of_interest}.",
            'url' => route('alumni.mentorship.index'),
        ];
    }
}
