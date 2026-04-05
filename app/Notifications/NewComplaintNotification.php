<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class NewComplaintNotification extends Notification
{
    protected $complaint;

    public function __construct($complaint)
    {
        $this->complaint = $complaint;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
       return [
    'message' => '⚠️ Nouvelle réclamation client',
    'type' => 'complaint',
    'complaint_id' => $this->complaint->id,
];
    }
}