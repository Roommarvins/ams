<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeRegistration extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to the HTU Alumni Management System')
            ->greeting('Thank you for registering, '.$notifiable->name.'!')
            ->line('Your account has been created on the HTU Alumni Management System.')
            ->line('If your registration requires administrator approval, you will receive another email once your account is reviewed.')
            ->line('We are glad to have you as part of the HTU alumni community.');
    }
}
