<?php

use App\Events\MyEvent;
use App\Http\Controllers\Dashboard\AmbulanceController;
use App\Http\Controllers\Dashboard\appointments\AppointmentController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\DoctorController;
use App\Http\Controllers\Dashboard\HospitalsController;
use App\Http\Controllers\Dashboard\InsuranceController;
use App\Http\Controllers\Dashboard\LaboratorieEmployeeController;
use App\Http\Controllers\Dashboard\PatientController;
use App\Http\Controllers\Dashboard\PaymentAccountController;
use App\Http\Controllers\Dashboard\RayEmployeeController;
use App\Http\Controllers\Dashboard\ReceiptAccountController;
use App\Http\Controllers\Dashboard\SectionController;
use App\Http\Controllers\Dashboard\SingleServiceController;
use App\Http\Controllers\Dashboard_Laboratorie_Employee\InvoiceController as LaboratorieEmployeeInvoiceController;
use App\Http\Controllers\Dashboard_Ray_Employee\InvoiceController as RayEmployeeInvoiceController;
use App\Models\Service;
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
    Route::middleware('auth:ray_employee')->group(function () {
        Route::view('/Dashboard_RayEmployee', 'Dashboard.dashboard_RayEmployee.dashboard')
            ->name('dashboard.ray_employee');
        Route::resource('invoices_ray_employee', RayEmployeeInvoiceController::class)
            ->only(['index', 'edit', 'update']);
        Route::get('completed_invoices_ray_employee', [RayEmployeeInvoiceController::class, 'completed_invoices'])
            ->name('completed_invoices');
        Route::get('view_rays/{id}', [RayEmployeeInvoiceController::class, 'viewRays'])
            ->name('view_rays');
    });
    Route::middleware('auth:laboratorie_employee')->group(function () {
        Route::view('/Dashboard_LaboratorieEmployee', 'Dashboard.dashboard_LaboratorieEmployee.dashboard')
            ->name('dashboard.laboratorie_employee');
        Route::resource('invoices_laboratorie_employee', LaboratorieEmployeeInvoiceController::class)
            ->only(['index', 'edit', 'update']);
        Route::get('completed_invoices_laboratorie_employee', [LaboratorieEmployeeInvoiceController::class, 'completed_invoices'])
            ->name('completed_invoices_laboratorie_employee');
        Route::get('view_laboratories/{id}', [LaboratorieEmployeeInvoiceController::class, 'view_laboratories'])
            ->name('view_laboratories');
    });

    // ################### Dashboard Admin #############################
    Route::get('/Dashboard_Admin', [DashboardController::class, 'index'])
        ->middleware('auth:admin')
        ->name('dashboard.admin');
    // #################### End Dashboard Admin #############################

    // Dashboard User
    Route::view('/dashboard/user', 'Dashboard.dashboard_patient.dashboard')
        ->middleware(['auth', 'verified'])
        ->name('dashboard.user');

    // #################### End Dashboard User #############################

    // _______________________________________________________________________________________
    // هيكون جوة ال جروب دة لازمن يكون عامل تسجيل دخول من الادمن Route اي

    Route::middleware(['auth:admin'])->group(function () {
        // $data['ser'] = Service::count();
        Route::prefix('doctor')->group(function () {
            // #################### Doctors Routs #############################
            Route::resource('Doctors', DoctorController::class);
            Route::post('Doctors/update_password', [DoctorController::class, 'update_password'])
                ->name('update_password');
            // علي حسب بقا انا شغال علي اية Controller الي موجود في ال  fun انا بحدد فيها اسم ال   [DoctorController::class, 'update_status'] الجزئية دي   Routs عمومن في كل ال
            Route::post('Doctors/update-status', [DoctorController::class, 'update_status'])
                ->name('update_status');
            // #################### End Doctors Routs #######
        });

        // #################### Sections Routs #############################
        Route::resource('Sections', SectionController::class);
        // #################### End Sections Routs #############################

        // ############################# sections route ##########################################

        Route::resource('Service', SingleServiceController::class);
        // ->name('Service');

        // ############################# end sections route ######################################

        // ############################# GroupServices route ##########################################

        Route::view('Add_GroupServices', 'livewire.GroupServices.include_create')->name('Add_GroupServices');

        // Route::view('Add_GroupServices', 'Dashboard.livewire.GroupServices.include_create')->name('Add_GroupServices');
        // // Route::livewire('Add_GroupServices', 'pages::Dashboard.livewire.GroupServices.include_create');

        // ############################# end GroupServices route ######################################

        // ############################# insurance route ##########################################

        // Route::resource('insurance', InsuranceController::class);

        Route::resource('insurance', InsuranceController::class)->except(['show']);

        // ############################# end insurance route ######################################

        // ############################# Ambulance route ##########################################

        Route::resource('Ambulance', AmbulanceController::class);

        // ############################# end Ambulance route ######################################
        // ############################# Patients route ##########################################

        Route::resource('Patients', PatientController::class);

        // ############################# end Patients route ######################################

        // ############################# single_invoices route ##########################################

        Route::view('single_invoices', 'livewire.single_invoices.index')->name('single_invoices');

        Route::view('Print_single_invoices', 'livewire.single_invoices.print')->name('Print_single_invoices');

        // ############################# end single_invoices route ######################################

        // ############################# Receipt route ##########################################

        Route::resource('Receipt', ReceiptAccountController::class);

        // ############################# end Receipt route ######################################
        // ############################# Payment route ##########################################

        Route::resource('Payment', PaymentAccountController::class);

        // ############################# end Payment route ######################################
        // ############################# RayEmployee route ##########################################

        Route::resource('ray_employee', RayEmployeeController::class);

        // ############################# end RayEmployee route ######################################
        // ############################# laboratorie_employee route ##########################################

        Route::resource('laboratorie_employee', LaboratorieEmployeeController::class);

        // ############################# end laboratorie_employee route ######################################
        // ############################# hospitals route ##########################################

        // Route::resource('hospitals', HospitalsController::class);
        Route::prefix('Dashboard_Admin')->group(function () {
            Route::resource('hospitals', HospitalsController::class)
                ->except(['show']);
        });

        // ############################# end hospitals route ######################################
        // ############################# single_invoices route ##########################################

        Route::view('group_invoices', 'livewire.Group_invoices.index')->name('group_invoices');

        Route::view('group_Print_single_invoices', 'livewire.Group_invoices.print')->name('group_Print_single_invoices');

        // ############################# end single_invoices route ######################################
        Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::put('appointments/approval/{id}', [AppointmentController::class, 'approval'])->name('appointments.approval');
        Route::get('appointments/approval', [AppointmentController::class, 'index2'])->name('appointments.index2');
        Route::get('appointments/Finale', [AppointmentController::class, 'index3'])->name('appointments.index3');
        Route::delete('appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
        // Route::get('Hospitals/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    });
    // Route::view('/doctors', 'Dashboard.User.doctors')
    //     ->middleware(['auth', 'verified'])
    //     ->name('list.doctors');
    // Authentication Routes (Breeze)
    Route::get('/test-event', function () {
        event(new MyEvent('hello world', auth('admin')->user()->name));

        return 'Event dispatched';
    })->middleware('auth:admin');
    Route::get('/404', function () {
        return view('Dashboard.errors.404');
    })->name('404');
    require __DIR__.'/auth.php';
});
