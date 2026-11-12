<?php

/*
|--------------------------------------------------------------------------
| Web Routes – Notification Module
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::prefix('notifications')->name('notifications.')->group(function () {

        // Full notifications page
        Route::get('/', 'NotificationController@index')->name('index');

        // Mark a single notification as read and redirect
        Route::get('{id}/read', 'NotificationController@markRead')->name('read');

        // Mark all as read
        Route::post('mark-all-read', 'NotificationController@markAllRead')->name('markAllRead');

        // Delete a notification
        Route::delete('{id}', 'NotificationController@destroy')->name('destroy');

        // Unread count (JSON)
        Route::get('unread-count', 'NotificationController@unreadCount')->name('unreadCount');
    });
});
