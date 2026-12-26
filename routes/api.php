<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public auth routes
Route::post('/auth/register', 'Api\AuthController@register');
Route::post('/auth/login', 'Api\AuthController@login');
Route::post('/auth/forgot-password', 'Api\AuthController@forgotPassword');
Route::post('/auth/reset-password', 'Api\AuthController@resetPassword');

// Authenticated auth routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', 'Api\AuthController@logout');
    Route::get('/auth/me', 'Api\AuthController@me');
    Route::post('/auth/mobile/verify', 'Api\AuthController@verifyMobile')->middleware('throttle:10,1');
    Route::post('/auth/mobile/resend', 'Api\AuthController@resendMobileOtp')->middleware('throttle:6,1');
});
