<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/sms_notification', [\App\Http\Controllers\NotificationController::class,'createSMSNotification']); ;

Route::get('/push_notification', [\App\Http\Controllers\NotificationController::class,'createPushNotification']); ;

Route::get('/email_notification', [\App\Http\Controllers\NotificationController::class,'createEmailNotification']); ;

