<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    ForgotPasswordController,
    UserController,
    SiswaController,
    GuruController,
    DudiController,
    MagangController,
    LogbookController,
    SchoolSettingController,
    DashboardController
};

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('login', [AuthController::class, 'login'])->name('login');

// Forgot / Reset password
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLink']); // kirim email reset (pakai token)
Route::post('reset-password', [ForgotPasswordController::class, 'resetPassword']); // reset pakai token
Route::post('reset-password-by-email', [ForgotPasswordController::class, 'resetByEmail']); // opsional: reset langsung by email

/*
|--------------------------------------------------------------------------
| Protected Routes (JWT Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:api'])->group(function () {
    // Authenticated User
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);

    /*
    |--------------------------------------------------------------------------
    | Admin Only
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('siswas', SiswaController::class);
        Route::apiResource('gurus', GuruController::class);
        Route::apiResource('dudis', DudiController::class);
        Route::apiResource('school-settings', SchoolSettingController::class);

        // Assign siswa ke magang
        Route::post('magang/assign', [MagangController::class, 'assign']);
    });

    /*
    |--------------------------------------------------------------------------
    | Guru Only
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:guru'])->prefix('guru')->group(function () {
        // Dudi
        Route::get('dudis', [DudiController::class, 'index']);

        // Magang
        Route::get('magangs', [MagangController::class, 'index']);
        Route::get('magangs/{id}', [MagangController::class, 'show']);
        Route::patch('magangs/{id}/verify', [MagangController::class, 'verify']);
        Route::patch('magangs/{id}/grade', [MagangController::class, 'grade']);

        // Logbook
        Route::get('logbooks', [LogbookController::class, 'index']);
        Route::get('logbooks/{id}', [LogbookController::class, 'show']);
        Route::patch('logbooks/{id}/verify', [LogbookController::class, 'verify']);
    });

    /*
    |--------------------------------------------------------------------------
    | Siswa Only
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:siswa'])->prefix('siswa')->group(function () {
        // Dudi
        Route::get('dudis', [DudiController::class, 'index']);
        Route::get('dudis/{id}', [DudiController::class, 'show']);

        // Magang
        Route::post('magangs/apply/{dudi_id}', [MagangController::class, 'apply']);
        Route::get('magangs/me', [MagangController::class, 'myMagang']);

        // Logbook
        Route::apiResource('logbooks', LogbookController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Global Stats
    |--------------------------------------------------------------------------
    */
    Route::prefix('stats')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'stats']);
        Route::get('dudis', [DudiController::class, 'stats']);
        Route::get('users', [UserController::class, 'stats']);
    });
});
