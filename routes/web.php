<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\registrationController;
use App\Http\Controllers\resetPasswordController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\SheetSyncController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\recoveryController;
use App\Http\Controllers\UnitSaranaController;
use App\Http\Controllers\kondekturController;
use App\Http\Controllers\LostFoundController;
use App\Http\Controllers\KursiRodaController;
use App\Http\Controllers\kesehatanController;
use App\Http\Controllers\PICController;
use App\Http\Controllers\PengalihanPenumpangController;



use Illuminate\Support\Facades\Auth;


Route::get('/login', function () {
    return view('login.login');
})->name('login');

Route::get('/', function () {
    return redirect()->route('login');
});
Route::post('/login', [loginController::class, 'login'])
    ->name('login.process');
    
Route::get('/pending', function () {
    return view('login.pending');
})->name('pending');


Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('login'); // ⬅️ AMAN
})->name('logout');

Route::get('/register', [registrationController::class, 'index'])->name('register');
Route::post('/register', [registrationController::class, 'store'])->name('register.store');


Route::get('/reset-password', [resetPasswordController::class, 'index'])->name('reset.password');
Route::post('/send-otp', [resetPasswordController::class, 'sendOtp']);
Route::get('/otp', function () {
    return view('login.otp');
});
Route::get('/reset-password-form', function () {
    return view('login.reset-pw');
})->name('reset.password.form');
Route::post('/reset-password', [resetPasswordController::class, 'resetPassword']);

Route::get('/mfa', [OtpController::class, 'choose'])->name('mfa.choose');
Route::post('/mfa/set-method', [OtpController::class, 'setMethod'])->name('mfa.set');
// auth app
Route::get('/auth-login', [OtpController::class, 'authLogin'])->name('auth.login');
// otp email
Route::get('/otp-login', [OtpController::class, 'otpLogin'])->name('otp.login');
Route::post('/otp/send', [OtpController::class, 'sendEmailOtp'])->name('otp.send');
Route::post('/otp/verify', [OtpController::class, 'verifyEmailOtp'])->name('otp.verify');
Route::get('/otp-login', [OtpController::class, 'otpLogin'])->name('otp.login');



//dashboard
Route::middleware(['auth', 'log.activity'])->group(function () {

    // ===== DASHBOARD UMUM (SEMUA ROLE LOGIN) =====
    Route::get('/dashboard', [dashboardController::class, 'dashboard'])
        ->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])
        ->name('dashboard.data');

    Route::get('/dashboard/input', [dashboardController::class, 'inputData'])
        ->name('dashboard.input');
     Route::post('/dashboard/input/upload', [SheetSyncController::class, 'uploadExcel'])
        ->name('dashboard.input.upload');

    Route::get('/dashboard/profile', [dashboardController::class, 'profile'])
    ->name('dashboard.profile');
    Route::put('/dashboard/profile', [dashboardController::class, 'updateProfile'])
        ->name('dashboard.profile.update');
    Route::get('/dashboard/ganti-password', [dashboardController::class, 'changePassword'])
        ->name('dashboard.password');
    Route::post('/dashboard/ganti-password', [dashboardController::class, 'updatePassword'])
        ->name('dashboard.password.update');

    Route::get('/dashboard/recovery', [recoveryController::class, 'index'])
        ->name('dashboard.recovery');
    Route::get('/dashboard/recovery/data', [recoveryController::class, 'getRecoveryData'])
        ->name('dashboard.recovery.data');
    Route::post('/dashboard/recovery/sync', [recoveryController::class, 'sync']);

    Route::get('/dashboard/pengalihan-penumpang', 
        [PengalihanPenumpangController::class, 'index']
    )->name('pengalihan.index');
    Route::get('/dashboard/pengalihan-penumpang/data', 
        [PengalihanPenumpangController::class, 'data']
    )->name('pengalihan.data');

    Route::get('/dashboard/lost-and-found',[LostFoundController::class, 'index'])
        ->name('dashboard.lost-and-found');
    Route::get('/dashboard/lost-and-found/data',[LostFoundController::class, 'data'])
        ->name('dashboard.lost-and-found.data');

    Route::get('/dashboard/unit-sarana', [UnitSaranaController::class, 'index'])
        ->name('unit-sarana');
    Route::get('/dashboard/unit-sarana/data', [UnitSaranaController::class, 'data'])
        ->name('unit-sarana.data');

    Route::get('/dashboard/kondektur', [KondekturController::class, 'index'])
        ->name('dashboard.kondektur');
    Route::get('/dashboard/kondektur/data',[kondekturController::class, 'data'])
        ->name('dashboard.kondektur.data');

    Route::get('/dashboard/kursi-roda', [KursiRodaController::class, 'index'])
        ->name('dashboard.kursi-roda'); 
    Route::get('/dashboard/kursi-roda/data', [KursiRodaController::class, 'data'])
        ->name('dashboard.kursi-roda.data');  

    Route::get('/dashboard/kesehatan', [kesehatanController::class, 'index'])
        ->name('dashboard.kesehatan');
    Route::get('/dashboard/kesehatan/data', [kesehatanController::class, 'data'])
        ->name('dashboard.kesehatan.data');
        
    Route::get('/dashboard/pic', [PICController::class, 'index'])
        ->name('dashboard.pic');
    Route::get('/dashboard/pic/data', [PICController::class, 'data']);

    // ===== KHUSUS SUPERADMIN =====
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/dashboard/kpi', [dashboardController::class, 'kpi'])
        ->name('dashboard.kpi');

        Route::get('/dashboard/log-aktivitas', [dashboardController::class, 'logAktivitas'])
        ->name('dashboard.log-aktivitas');


        Route::get('/dashboard/user', [dashboardController::class, 'user'])
            ->name('dashboard.user');

        Route::put('/users/{id}', [dashboardController::class, 'updateUser'])
            ->name('users.update');

       


    });

});








Route::get('/sync-sheet', [SheetSyncController::class, 'sync']);
