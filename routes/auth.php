<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('two.factor')->group(function () {

    Route::get('2fa/method', [TwoFactorController::class, 'showMethodSelect'])
        ->name('2fa.method');
    Route::post('2fa/method', [TwoFactorController::class, 'selectMethod'])
        ->name('2fa.method.select');

    Route::get('2fa/google/setup', [TwoFactorController::class, 'showGoogleSetup'])
        ->name('2fa.google.setup');
    Route::post('2fa/google/setup', [TwoFactorController::class, 'confirmGoogleSetup'])
        ->name('2fa.google.confirm');

    Route::get('2fa/verify', [TwoFactorController::class, 'showVerify'])
        ->name('2fa.verify');
    Route::post('2fa/verify', [TwoFactorController::class, 'verify'])
        ->name('2fa.verify.submit');

    Route::post('2fa/resend', [TwoFactorController::class, 'resendOtp'])
        ->name('2fa.resend');
});
Route::middleware('auth')->group(function () {

    Route::post('/profile/google2fa/confirm', [ProfileController::class, 'confirmGoogle2FA'])
         ->name('profile.google2fa.confirm');

    Route::delete('/profile/google2fa/disable', [ProfileController::class, 'disableGoogle2FA'])
         ->name('profile.google2fa.disable');


    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
