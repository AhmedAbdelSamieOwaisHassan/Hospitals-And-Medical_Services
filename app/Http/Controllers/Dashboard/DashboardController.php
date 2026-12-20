<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Group;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Section;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $data['ser'] = Service::count();
        $data['group'] = Group::count();
        $data['doctor'] = Doctor::count();
        $data['patient'] = Patient::count();
        $data['Section'] = Section::count();
        $data['invoice'] = Invoice::count();
        // $data['Service'] = Service::count();
        $appointments = Appointment::with(['doctor', 'section'])
            ->latest()
            ->take(10)
            ->get();

        return view('Dashboard.Admin.dashboard', compact('data', 'appointments'));
    }
}
