<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\resetPasswordController;
use App\Http\Controllers\MFAController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\dashboardController;

Route::post('login', [loginController::class, 'login']);

Route::middleware('api')->group(function () {
    Route::post('/send-otp', [resetPasswordController::class, 'sendOtp']);
});
Route::post('/verify-otp', [resetPasswordController::class, 'verifyOtp']);
Route::post('/reset-password', [resetPasswordController::class, 'resetPassword']);

Route::post('/mfa/set-method', [OtpController::class, 'setMethod'])->name('api.mfa.set');
Route::post('/otp/send', [OtpController::class, 'sendEmailOtp'])->name('api.otp.send');
Route::post('/otp/verify', [OtpController::class, 'verifyEmailOtp'])->name('api.otp.verify');
Route::get('/tt', [dashboardController::class, 'getTroubleTickets']);

// Route::post('/verify-wa-otp', [otpController::class, 'verifyWhatsAppOtp']);
// Route::post('/send-wa-otp', [otpController::class, 'sendOtpWhatsapp']);


