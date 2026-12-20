<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use Livewire\Component;

class Create extends Component
{
    public $doctors;
    public $sections;
    public $doctor;
    public $section;
    public $name;
    public $email;
    public $phone;
    public $notes;
    public $appointment_patient;
    public $messages2 = false;

    public function mount()
    {
        $this->sections = Section::get();
        // $this->doctors = [];
        $this->doctors = collect();
    }

    public function render()
    {
        return view('livewire.appointments.create',
            [
                'sections' => Section::get(),
            ]);
    }

    public function updatedSection($section_id)
    {
        // dd($section_id);
        $this->doctor = null;
        $this->doctors = Doctor::where('section_id', $section_id)->get();
    }

    public function store()
    {
        $appointment_count = Appointment::where('doctor_id', $this->doctor)
        ->where('type', 'غير مؤكد')
        ->where('appointment_patient', $this->appointment_patient)
        ->count();
        // dd($appointment_count);
        $doctor_info = Doctor::find($this->doctor);

        if ($appointment_count == $doctor_info->number_of_statements) {
            $this->messages2 = true;

            return back();
        }
        // .....
        $this->validate([
            'doctor' => 'required|exists:doctors,id',
            'section' => 'required|exists:sections,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'appointment_patient' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        $appointments = new Appointment();
        $appointments->doctor_id = $this->doctor;
        $appointments->section_id = $this->section;
        $appointments->setBaseName($this->name);
        $appointments->appointment_patient = $this->appointment_patient;
        $appointments->email = $this->email;
        $appointments->phone = $this->phone;
        $appointments->notes = $this->notes;
        $appointments->save();
        $this->reset([
            'doctor',
            'section',
            'name',
            'email',
            'phone',
            'notes',
            'doctors',
            'appointment_patient',
        ]);
        $this->doctors = collect();

        $this->dispatch('appointment-created');
    }
}
