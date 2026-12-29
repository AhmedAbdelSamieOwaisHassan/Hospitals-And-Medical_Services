<?php

use App\Http\Controllers\Dashboard_Patient\PatientController;
use App\Livewire\Chat\Createchat;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath',
    ],
], function () {
    // ################################ dashboard patient ########################################
    Route::get('/dashboard/patient', [PatientController::class, 'dashboard'])
        ->middleware(['auth:web,patient'])
        ->name('dashboard.patient');
    // ################################ end dashboard patient #####################################

    Route::middleware(['auth:web,patient'])->group(function () {
        // ############################# patients route ##########################################
        Route::get('patient/profile', [PatientController::class, 'profile'])->name('patient.profile');
        Route::put('patient/profile', [PatientController::class, 'updateProfile'])->name('patient.profile.update');
        Route::get('patient/appointments', [PatientController::class, 'appointments'])->name('patient.appointments.index');
        Route::post('patient/appointments', [PatientController::class, 'storeAppointment'])->name('patient.appointments.store');
        Route::put('patient/appointments/{id}', [PatientController::class, 'updateAppointment'])->name('patient.appointments.update');
        Route::delete('patient/appointments/{id}', [PatientController::class, 'destroyAppointment'])->name('patient.appointments.destroy');
        Route::get('patient/diagnostics', [PatientController::class, 'diagnostics'])->name('patient.diagnostics');

        Route::get('invoices', [PatientController::class, 'invoices'])->name('invoices.patient');
        Route::get('laboratories', [PatientController::class, 'laboratories'])->name('laboratories.patient');
        Route::get('patient/view_laboratories/{id}', [PatientController::class, 'viewLaboratories'])->name('laboratories.view');
        Route::get('rays', [PatientController::class, 'rays'])->name('rays.patient');
        Route::get('patient/view_rays/{id}', [PatientController::class, 'viewRays'])->name('rays.view');
        Route::get('payments', [PatientController::class, 'payments'])->name('payments.patient');
        // ############################# end patients route ######################################

        // ############################# Chat route Livewire ##########################################
        Route::get('list/doctors', Createchat::class)->name('list.doctors');
        Route::view('chat/doctors', 'livewire.chat.main')->name('chat.doctors');
        // ############################# end Chat route Livewire ######################################
    });
    Route::get('/404', function () {
        return view('Dashboard.errors.404');
    })->name('404');
    require __DIR__.'/auth.php';
});
