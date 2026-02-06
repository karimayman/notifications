<?php

namespace App\Notifications;

use App\NotificationInterface;

class SMSNotification implements NotificationInterface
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
        return 'this is a SMS notification';
    }
}
