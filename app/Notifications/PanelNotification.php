<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PanelNotification extends Notification
{
    use Queueable;

    public const VISIT_REMINDERS = 'visit_reminders';

    public const TRACKING_UPDATES = 'tracking_updates';

    public function __construct(
        private string $key,
        private string $title,
        private string $message,
        private string $url,
        private string $category,
    ) {}

    public function via(object $notifiable): array
    {
        if (
            method_exists($notifiable, 'receivesNotification')
            && ! $notifiable->receivesNotification($this->category)
        ) {
            return [];
        }

        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'key' => $this->key,
            'title' => $this->title,
            'message' => $this->message,
            'url' => $this->url,
        ];
    }
}
