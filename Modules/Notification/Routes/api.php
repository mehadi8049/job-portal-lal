<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes – Notification Module
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->prefix('notifications')->group(function () {
    Route::get('/', 'Api\NotificationController@index');
    Route::get('/unread-count', 'Api\NotificationController@unreadCount');
    Route::post('/mark-all-read', 'Api\NotificationController@markAllRead');
    Route::delete('/', 'Api\NotificationController@destroyAll');
    Route::get('/{id}', 'Api\NotificationController@show');
    Route::post('/{id}/read', 'Api\NotificationController@markRead');
    Route::delete('/{id}', 'Api\NotificationController@destroy');
});
