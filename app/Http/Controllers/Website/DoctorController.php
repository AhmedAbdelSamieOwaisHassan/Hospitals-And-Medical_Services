<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Contracts\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = Doctor::query()
            ->with(['section', 'image'])
            ->where('status', 1)
            ->latest('id')
            ->paginate(12);

        return view('WebSite.pages.doctors', compact('doctors'));
    }

    public function show(Doctor $doctor): View
    {
        abort_unless($doctor->status, 404);

        $doctor->load(['section', 'image', 'doctorappointments']);
        $bookedAppointments = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->where('type', 'مؤكد')
            ->whereNotNull('appointment')
            ->where('appointment', '>=', now())
            ->orderBy('appointment')
            ->limit(10)
            ->get(['id', 'appointment']);

        return view('WebSite.pages.doctor-details', compact('doctor', 'bookedAppointments'));
    }
}
