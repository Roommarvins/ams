<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserRegistrationApproved extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Account approved',
            'body' => 'Your HTU AMS registration has been approved. You can now sign in.',
            'url' => route('login'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your HTU AMS Account Has Been Approved')
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Your registration for the HTU Alumni Management System has been approved by an administrator.')
            ->action('Log In', route('login'))
            ->line('You can now sign in and access your dashboard.');
    }
}
