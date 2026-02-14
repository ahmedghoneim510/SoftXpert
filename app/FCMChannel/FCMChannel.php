<?php

namespace App\FCMChannel;

use App\Services\SendFCMV2;
use Illuminate\Notifications\Notification;

class FCMChannel
{
    public function send($notifiable, Notification $notification)
    {
        $notificationData = $notification->toArray($notifiable);
        (new SendFCMV2())
            ->sendNotification(
                notifiable: $notifiable,
                title: $notificationData['title'],
                body: $notificationData['body']
            );
    }
}
