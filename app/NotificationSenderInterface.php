<?php

namespace App;

interface NotificationSenderInterface
{
    public function createSMSNotification(): NotificationInterface;

    public function createEmailNotification(): NotificationInterface;

    public function createPushNotification(): NotificationInterface;


}
