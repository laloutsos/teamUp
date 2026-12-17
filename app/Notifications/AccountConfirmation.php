<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountConfirmation extends Notification
{
    public function __construct(private string $url, private bool $newAddress) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->newAddress ? __('Confirm your new TeamUp email') : __('Confirm your TeamUp account'))
            ->line($this->newAddress
                ? __('Confirm this address to use it for your TeamUp account.')
                : __('Confirm access to this email to unlock sensitive changes in TeamUp.'))
            ->action(__('Review confirmation'), $this->url)
            ->line(__('Open the link in the browser where you requested it within 15 minutes. If you did not request it, you can ignore this email.'));
    }
}
