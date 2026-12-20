<?php

use App\Http\Controllers\Dashboard_Doctor\DiagnosticController;
use App\Http\Controllers\Dashboard_Doctor\LaboratorieController;
use App\Http\Controllers\Dashboard_Doctor\PatientDetailsController;
use App\Http\Controllers\Dashboard_Doctor\RayController;
use App\Http\Controllers\doctor\InvoiceController;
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
    // ################################ dashboard doctor ########################################

    // Dashboard Doctor
    Route::view('/Dashboard_Doctor', 'Dashboard.doctor.dashboard')
        ->middleware('auth:doctor')
        ->name('dashboard.doctor');
    // ################################ end dashboard doctor #####################################

    // ---------------------------------------------------------------------------------------------------------------

    Route::middleware(['auth:doctor'])->group(function () {
        Route::prefix('doctor')->group(function () {
            // ############################# completed_invoices route ##########################################
            Route::get('completed_invoices', [InvoiceController::class, 'completedInvoices'])->name('completedInvoices');
            // ############################# end invoices route ################################################

            // ############################# review_invoices route ##########################################
            Route::get('review_invoices', [InvoiceController::class, 'reviewInvoices'])->name('reviewInvoices');
            // ############################# end invoices route #############################################

            // ############################# invoices route ##########################################
            Route::resource('invoices', InvoiceController::class);
            // ############################# end invoices route ######################################

            // ############################# review_invoices route ##########################################
            Route::post('add_review', [DiagnosticController::class, 'addReview'])->name('add_review');
            // ############################# end invoices route #############################################

            // ############################# Diagnostics route ##########################################

            Route::resource('Diagnostics', DiagnosticController::class);

            // ############################# end Diagnostics route ######################################

            // ############################# rays route ##########################################

            Route::resource('rays', RayController::class);

            // ############################# end rays route ######################################

            // ############################# Laboratories route ##########################################

            Route::resource('Laboratories', LaboratorieController::class);
            Route::get('show_laboratorie/{id}', [InvoiceController::class, 'showLaboratorie'])->name('show.laboratorie');

            // ############################# end Laboratories route ######################################

            // ############################# rays route ##########################################

            Route::get('patient_details/{id}', [PatientDetailsController::class, 'index'])->name('patient_details');

            // ############################# end rays route ######################################

            // ############################# Chat route ##########################################
            Route::get('list/patients', Createchat::class)->name('list.patients');
            Route::view('chat/patients', 'livewire.chat.main')->name('chat.patients');
            // ############################# end Chat route ######################################
        });

        Route::get('/404', function () {
            return view('Dashboard.errors.404');
        })->name('404');
    });
    require __DIR__.'/auth.php';
});
