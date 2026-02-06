<?php

namespace App\Notifications;

use App\NotificationInterface;
use App\NotificationSenderInterface;

class NotificationSender implements NotificationSenderInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createSMSNotification(): NotificationInterface {
        return new SMSNotification();
    }

    public function createEmailNotification(): NotificationInterface {
        return new EmailNotification();
    }

    public function createPushNotification(): NotificationInterface {
        return new PushNotification();
    }
}
