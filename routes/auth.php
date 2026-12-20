<?php

use App\Http\Controllers\Auth\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\DoctorController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\LaboratorieEmployeeController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\PatientController;
use App\Http\Controllers\Auth\RayEmployeeController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
// use App\Http\Controllers\Dashboard\LaboratorieEmployeeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'guest:patient'])->group(function () {
    Route::get('/login/patient', [PatientController::class, 'showLoginForm'])
        ->name('login.patient');

    Route::post('/login/patient', [PatientController::class, 'store'])
        ->name('login.patient.store');
});

Route::middleware(['web', 'guest'])->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);
    //  ###############################   Rout User  ##############################################
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])
    ->name('login.user');
    //  ###############################   Rout Admin  ##############################################

    // Admin Login Routes

    Route::get('/Admin/login', [AdminController::class, 'create'])
        ->name('login.admin');

    Route::post('/Admin/login', [AdminController::class, 'store'])
        ->name('admin.login.store');
    // Doctor Login Routes

    Route::get('/Doctor/login', [DoctorController::class, 'create'])
        ->name('login.doctor');

    Route::post('/Doctor/login', [DoctorController::class, 'store'])
        ->name('login.doctor.store');
    // RayEmployeeController
    Route::get('/RayEmployee/login', [RayEmployeeController::class, 'create'])
           ->name('login.RayEmployee');

    Route::post('/RayEmployee/login', [RayEmployeeController::class, 'store'])
        ->name('login.RayEmployee.store');
    // LaboratorieEmployeeController
    Route::get('/laboratorie_employee/login', [LaboratorieEmployeeController::class, 'create'])
           ->name('login.LaboratorieEmployee');

    Route::post('/laboratorie_employee/login', [LaboratorieEmployeeController::class, 'store'])
        ->name('login.laboratorie_employee');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('web')->group(function () {
    // logout admin
    Route::post('/Admin/logout', [AdminController::class, 'destroy'])
        ->middleware('auth:admin')
        ->name('logout.admin');
    // logout doctor
    Route::post('/Doctor/logout', [DoctorController::class, 'destroy'])
        ->middleware('auth:doctor')
        ->name('logout.doctor');
    // logout ray_employee
    Route::post('/RayEmployee/logout', [RayEmployeeController::class, 'destroy'])
        ->middleware('auth:ray_employee')
        ->name('logout.ray_employee');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth:web')
        ->name('logout');
    // logout laboratorie_employee
    Route::post('/laboratorie_employee/logout', [LaboratorieEmployeeController::class, 'destroy'])
        ->middleware('auth:laboratorie_employee')
        ->name('logout.laboratorie_employee');
    // logout patient
    Route::post('/patient/logout', [PatientController::class, 'destroy'])
        ->middleware('auth:patient')
        ->name('logout.patient');
});

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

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
});
