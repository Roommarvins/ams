<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserRegistrationRejected extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Registration not approved',
            'body' => 'Your HTU AMS registration was not approved.',
            'url' => route('login'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('HTU AMS Registration Update')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('We are unable to approve your registration for the HTU Alumni Management System at this time.')
            ->line('If you believe this was a mistake, please contact the HTU AMS administrator.');
    }
}
