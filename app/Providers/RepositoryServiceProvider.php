<?php

namespace App\Providers;

use App\Interfaces\Ambulances\AmbulanceRepositoryInterface;
use App\Interfaces\Dashboard_Laboratorie_Employee\InvoicesRepositoryInterface as LaboratorieEmployeeInvoicesRepositoryInterface;
use App\Interfaces\Dashboard_Ray_Employee\InvoicesRepositoryInterface as RayEmployeeInvoicesRepositoryInterface;
use App\Interfaces\doctor_dashboard\DiagnosisRepositoryInterface;
use App\Interfaces\doctor_dashboard\InvoicesRepositoryInterface;
use App\Interfaces\doctor_dashboard\LaboratoriesRepositoryInterface;
use App\Interfaces\doctor_dashboard\RaysRepositoryInterface;
use App\Interfaces\Doctors\DoctorRepositoryInterface;
use App\Interfaces\Finance\PaymentRepositoryInterface;
use App\Interfaces\Finance\ReceiptRepositoryInterface;
use App\Interfaces\insurances\insuranceRepositoryInterface;
use App\Interfaces\LaboratorieEmployee\LaboratorieEmployeeRepositoryInterface;
use App\Interfaces\Patients\PatientRepositoryInterface;
use App\Interfaces\RayEmployee\RayEmployeeRepositoryInterface;
use App\Interfaces\Sections\SectionRepositoryInterface;
use App\Interfaces\Services\SingleServiceRepositoryInterface;
use App\Repository\Ambulances\AmbulanceRepository;
use App\Repository\Dashboard_Laboratorie_Employee\InvoicesRepository as LaboratorieEmployeeInvoicesRepository;
use App\Repository\Dashboard_Ray_Employee\InvoicesRepository as RayEmployeeInvoicesRepository;
use App\Repository\doctor_dashboard\DiagnosisRepository;
use App\Repository\doctor_dashboard\InvoicesRepository;
use App\Repository\doctor_dashboard\LaboratoriesRepository;
use App\Repository\doctor_dashboard\RaysRepository;
use App\Repository\Doctors\DoctorRepository;
use App\Repository\Finance\PaymentRepository;
use App\Repository\Finance\ReceiptRepository;
use App\Repository\insurances\insuranceRepository;
use App\Repository\LaboratorieEmployee\LaboratorieEmployeeRepository;
use App\Repository\Patients\PatientRepository;
use App\Repository\RayEmployee\RayEmployeeRepository;
use App\Repository\Sections\SectionRepository;
use App\Repository\Services\SingleServiceRepository;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Symfony\Component\Routing\Annotation\Route;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // admin
        // $this->app->bind(SectionRepositoryInterface::class, SectionRepository::class);
        $this->app->bind(
            SectionRepositoryInterface::class,
            SectionRepository::class
        );

        $this->app->bind(
            DoctorRepositoryInterface::class,
            DoctorRepository::class
        );
        $this->app->bind(
            SingleServiceRepositoryInterface::class,
            SingleServiceRepository::class
        );
        $this->app->bind(
            insuranceRepositoryInterface::class,
            insuranceRepository::class
        );
        $this->app->bind(
            AmbulanceRepositoryInterface::class,
            AmbulanceRepository::class
        );
        $this->app->bind(
            PatientRepositoryInterface::class,
            PatientRepository::class
        );
        $this->app->bind(
            LaboratorieEmployeeRepositoryInterface::class,
            LaboratorieEmployeeRepository::class
        );

        $this->app->bind(
            PaymentRepositoryInterface::class,
            PaymentRepository::class
        );
        $this->app->bind(
            ReceiptRepositoryInterface::class,
            ReceiptRepository::class
        );

        // $this->app->bind(
        //     InvoicesRepositoryInterface::class,
        //     InvoicesRepository::class
        // );
        // Dashboard doctor
        $this->app->bind(
            InvoicesRepositoryInterface::class,
            InvoicesRepository::class
        );
        $this->app->bind(
            LaboratoriesRepositoryInterface::class,
            LaboratoriesRepository::class
        );
        $this->app->bind(
            DiagnosisRepositoryInterface::class,
            DiagnosisRepository::class
        );
        $this->app->bind(
            RaysRepositoryInterface::class,
            RaysRepository::class
        );
        $this->app->bind(
            RayEmployeeRepositoryInterface::class,
            RayEmployeeRepository::class
        );
        // Dashboard Ray Employee
        $this->app->bind(
            RayEmployeeInvoicesRepositoryInterface::class,
            RayEmployeeInvoicesRepository::class
        );
        $this->app->bind(
            LaboratorieEmployeeInvoicesRepositoryInterface::class,
            LaboratorieEmployeeInvoicesRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //  Livewire::setUpdateRoute(function ($handle, $path) {
        //     return Route::post('/custom' . $path, $handle);
        // });
    }
}
