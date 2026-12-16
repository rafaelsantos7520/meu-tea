<?php

use App\Http\Controllers\Api\V1\AppointmentController;
use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ChildController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\DiaryEntryController;
use App\Http\Controllers\Api\V1\GrowthRecordController;
use App\Http\Controllers\Api\V1\InternalReminderController;
use App\Http\Controllers\Api\V1\MedicalRecordController;
use App\Http\Controllers\Api\V1\MedicationController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OAuthController;
use App\Http\Controllers\Api\V1\PasswordResetController;
use App\Http\Controllers\Api\V1\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/internal/dispatch-reminders', [InternalReminderController::class, 'dispatch']);

    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/oauth/{provider}', [OAuthController::class, 'authenticate'])
            ->whereIn('provider', ['google', 'apple']);
        Route::post('/forgot-password', [PasswordResetController::class, 'forgotPassword']);
        Route::post('/reset-password', [PasswordResetController::class, 'resetPassword']);
    });

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Guardian profile & devices
        Route::get('/me', [ProfileController::class, 'show']);
        Route::put('/me', [ProfileController::class, 'update']);
        Route::put('/me/password', [ProfileController::class, 'updatePassword']);
        Route::post('/me/devices', [ProfileController::class, 'storeDevice']);
        Route::delete('/me/devices/{token}', [ProfileController::class, 'destroyDevice']);

        // Children profiles
        Route::get('/children', [ChildController::class, 'index']);
        Route::post('/children', [ChildController::class, 'store']);
        Route::get('/children/{child}', [ChildController::class, 'show']);
        Route::put('/children/{child}', [ChildController::class, 'update']);
        Route::delete('/children/{child}', [ChildController::class, 'destroy']);
        Route::post('/children/{child}/photo', [ChildController::class, 'uploadPhoto']);
        Route::put('/children/{child}/allergies', [ChildController::class, 'updateAllergies']);

        // Daily Hub (Início)
        Route::get('/children/{child}/dashboard', [DashboardController::class, 'show']);

        // Appointments (Agenda)
        Route::get('/children/{child}/appointments', [AppointmentController::class, 'index']);
        Route::post('/children/{child}/appointments', [AppointmentController::class, 'store']);
        Route::put('/appointments/{appointment}', [AppointmentController::class, 'update']);
        Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);

        // Medications & daily doses
        Route::get('/children/{child}/medications', [MedicationController::class, 'index']);
        Route::post('/children/{child}/medications', [MedicationController::class, 'store']);
        Route::put('/medications/{medication}', [MedicationController::class, 'update']);
        Route::delete('/medications/{medication}', [MedicationController::class, 'destroy']);
        Route::post('/medications/{medication}/doses/toggle', [MedicationController::class, 'toggleDose']);

        // Medical records (Exams & Prescriptions)
        Route::get('/children/{child}/medical-records', [MedicalRecordController::class, 'index']);
        Route::post('/children/{child}/medical-records', [MedicalRecordController::class, 'store']);
        Route::get('/medical-records/{medicalRecord}/file', [MedicalRecordController::class, 'downloadFile']);
        Route::delete('/medical-records/{medicalRecord}', [MedicalRecordController::class, 'destroy']);

        // Growth & Diary
        Route::get('/children/{child}/growth', [GrowthRecordController::class, 'index']);
        Route::post('/children/{child}/growth', [GrowthRecordController::class, 'store']);
        Route::get('/children/{child}/diary-entries', [DiaryEntryController::class, 'index']);
        Route::post('/children/{child}/diary-entries', [DiaryEntryController::class, 'store']);
        Route::put('/diary-entries/{diaryEntry}', [DiaryEntryController::class, 'update']);
        Route::delete('/diary-entries/{diaryEntry}', [DiaryEntryController::class, 'destroy']);

        // TEA Blog / Articles
        Route::get('/articles', [ArticleController::class, 'index']);
        Route::get('/articles/{article}', [ArticleController::class, 'show']);
        Route::post('/articles/{article}/bookmark', [ArticleController::class, 'bookmark']);
        Route::delete('/articles/{article}/bookmark', [ArticleController::class, 'unbookmark']);

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead']);
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead']);
    });
});
