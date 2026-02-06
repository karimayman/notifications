<?php

namespace App\Notifications;

use App\NotificationInterface;

class PushNotification implements NotificationInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function renderNotification(): string
    {
        return 'this is a Push notification';
    }
}
