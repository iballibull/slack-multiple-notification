<?php

namespace App\Broadcasting;

use App\Models\User;
use Illuminate\Notifications\Notification;

class SlackApiChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toSlackApi')) {
            return;
        }

        return $notification->toSlackApi($notifiable);
    }
}
