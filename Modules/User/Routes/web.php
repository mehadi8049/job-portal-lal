<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('login', 'Auth\LoginController@showLoginForm')->name('login');
Route::post('login', 'Auth\LoginController@login');
Route::get('logout', 'Auth\LoginController@logout')->name('logout');// Registration Routes...
Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
Route::post('register', 'Auth\RegisterController@register');// Password Reset Routes...
Route::get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
Route::post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
Route::get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
Route::post('password/reset', 'Auth\ResetPasswordController@reset')->name('password.update');

// Login with social accounts
Route::get('login/{provider}', 'Auth\LoginController@redirectToProvider')->name('login.social');
Route::get('login/{provider}/callback', 'Auth\LoginController@handleProviderCallback')->name('login.callback');

// Account deletion request (public, no auth required)
Route::get('account-deletion', 'AccountDeletionController@showForm')->name('account.deletion.form');
Route::post('account-deletion', 'AccountDeletionController@submitRequest')->name('account.deletion.submit');



Route::middleware('auth')->group(function () {
    // Mobile OTP verification
    Route::get('mobile/verify', 'Auth\MobileVerificationController@show')->name('mobile.verify.notice');
    Route::post('mobile/verify', 'Auth\MobileVerificationController@verify')->middleware('throttle:10,1')->name('mobile.verify.submit');
    Route::post('mobile/verify/resend', 'Auth\MobileVerificationController@resend')->middleware('throttle:6,1')->name('mobile.verify.resend');

    // Profile
    Route::get('accountsettings', 'UserController@accountSettings')->name('accountsettings.index');
    Route::put('accountsettings', 'UserController@accountSettingsUpdate')->name('accountsettings.update');
    Route::put('experience/{id}/update', 'UserController@experienceUpdate')->name('experience.update');
    Route::put('qualification/{id}/update', 'UserController@qualificationUpdate')->name('qualification.update');
    Route::put('skill/{id}/update', 'UserController@skillUpdate')->name('skill.update');
    Route::put('job-category/{id}/update', 'UserController@preferredJobCategoryUpdate')->name('job.category.update');
    Route::put('preferred-job-language/{id}/update', 'UserController@LanguageProficiencyUpdate')->name('job.language.update');
    Route::get('cv/{id}', 'GenerateCvPdfController@generateCv')->name('user.cv');

    Route::middleware('can:admin')->prefix('settings')->name('settings.')->group(function () {
        // Users
        Route::resource('users', 'UserController')->except('show');

    });

});