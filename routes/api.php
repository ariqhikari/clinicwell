<?php

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\Master\OfficerController;
use App\Http\Controllers\Api\Master\PatientController;
use App\Http\Controllers\Api\Master\TreatmentController;
use App\Http\Controllers\Api\Master\MedicineController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\Transaction\MedicalCheckupController;
use App\Http\Controllers\Api\Transaction\PaymentController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\ForgotPasswordController;


Route::post('forget-password', ForgotPasswordController::class)->name('forget.password.post');
Route::post('reset-password/{token}', ResetPasswordController::class)->name('password.reset');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/dashboard', DashboardController::class);

    Route::prefix('master')->group(function () {
        Route::put('/officers/schedule/{officer}', [OfficerController::class, 'updateSchedule']);
        Route::apiResource('/officers', OfficerController::class);

        Route::apiResource('/patients', PatientController::class);
        Route::apiResource('/treatments', TreatmentController::class);
        Route::apiResource('/medicines', MedicineController::class);
    });

    Route::prefix('transaction')->group(function () {
        Route::apiResource('/medical-checkups', MedicalCheckupController::class);
        Route::apiResource('/payments', PaymentController::class);
    });

    Route::get('/reports', [ReportController::class, 'index']);

    Route::get('/user', [ProfileController::class, 'user']);
    Route::put('/user', [ProfileController::class, 'update']);
});
