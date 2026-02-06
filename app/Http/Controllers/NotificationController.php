<?php

namespace App\Http\Controllers;

use App\Notifications\NotificationSender;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    private notificationSender $notificationSender;
    public function __construct(NotificationSender $NotificationSender){
        $this->notificationSender = $NotificationSender;
    }
    public function createPushNotification(Request $request) {
        $notification = $this->notificationSender->createPushNotification();
        return $notification->renderNotification();
    }


    public function createSMSNotification(Request $request) {
        $notification = $this->notificationSender->createSMSNotification();
        return $notification->renderNotification();
    }


    public function createEmailNotification(Request $request) {
        $notification = $this->notificationSender->createEmailNotification();
        return $notification->renderNotification();
    }
}
