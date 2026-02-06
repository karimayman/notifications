<?php

namespace App\Notifications;

use App\NotificationInterface;

class EmailNotification implements NotificationInterface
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
        return 'this is an Email notification';
    }
}
