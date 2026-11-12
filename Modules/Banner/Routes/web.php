<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group.
|
*/

Route::get('banners/click/{banner}', 'BannerController@click')->name('banners.click');

Route::middleware('auth')->group(function () {
    Route::middleware('can:admin')->prefix('settings')->name('settings.')->group(function () {
        Route::resource('banners', 'BannerController')->except('show');
    });
});
