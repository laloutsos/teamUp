<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TeamNotification extends Notification
{
    use Queueable;

    protected array $notificationData;

    public function __construct(array $data)
    {
        $this->notificationData = $data;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase(object $notifiable): array
    {
        return $this->notificationData;
    }

    public function toBroadcast(object $notifiable): array
    {
        return self::localized($this->notificationData, $notifiable->locale);
    }

    public static function localized(array $data, ?string $locale = null): array
    {
        foreach (['title', 'message'] as $field) {
            if (isset($data[$field])) {
                $data[$field] = __($data[$field], $data['parameters'] ?? [], $locale);
            }
        }

        return $data;
    }
}
