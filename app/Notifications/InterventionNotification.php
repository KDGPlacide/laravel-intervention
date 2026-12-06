<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InterventionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $message,
        public int $interventionId,
        public string $reference,
        public string $action
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'intervention_id' => $this->interventionId,
            'reference' => $this->reference,
            'action' => $this->action,
        ];
    }
}
