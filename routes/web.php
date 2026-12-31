<?php

use App\Http\Controllers\Website\DoctorController as WebsiteDoctorController;
use App\Http\Controllers\Website\HospitalController as WebsiteHospitalController;
use App\Http\Controllers\Website\SectionController;
use App\Http\Controllers\Website\ServiceController;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Section;
use App\Models\Service;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Public Website Routes
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath',
    ],
], function () {
    // Home Page
    Route::get('/', function () {
        return view('welcome', [
            'patientCount' => Patient::count(),
            'sectionCount' => Section::count(),
            'doctorCount' => Doctor::count(),
            'serviceCount' => Service::count(),
            'doctors' => Doctor::with(['section', 'image'])
                ->where('status', 1)
                ->latest('id')
                ->take(4)
                ->get(),
        ]);
        // $name = auth()->user()->name;
        // return view('welcome', compact('name'));
    })->name('website.home');

    // About Page
    Route::view('/about', 'website.pages.about')
        ->name('website.about');

    // Contact
    Route::view('/contact', 'website.pages.contact')
        ->name('website.contact');
    // Doctors
    Route::get('/doctors', [WebsiteDoctorController::class, 'index'])
        ->name('website.doctors');
    Route::get('/doctors/{doctor}', [WebsiteDoctorController::class, 'show'])
        ->name('website.doctors.show');
    // Hospitals
    Route::get('/hospitals', [WebsiteHospitalController::class, 'index'])
        ->name('website.hospitals');

    Route::get('/hospitals/{hospital}', [WebsiteHospitalController::class, 'show'])
        ->whereNumber('hospital')
        ->name('website.hospitals.show');
    // Website Sections
    Route::get('/medical-sections', [SectionController::class, 'index'])
        ->name('website.sections');

    Route::get('/medical-sections/{section}', [SectionController::class, 'show'])
        ->whereNumber('section')
        ->name('website.sections.show');
    // Website Services
    Route::get('/services', [ServiceController::class, 'index'])
        ->name('website.services');
});
require __DIR__.'/Backend.php';
require __DIR__.'/doctor.php';
require __DIR__.'/patient.php';
require __DIR__.'/ray_employee.php';
require __DIR__.'/laboratorie_employee.php';
