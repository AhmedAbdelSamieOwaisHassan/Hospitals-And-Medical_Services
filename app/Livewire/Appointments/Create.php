<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Support\BookingOptions;
use App\Support\PatientIdentity;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Create extends Component
{
    public $governorates = [];
    public $hospitals;
    public $doctors;
    public $sections;
    public $timeSlots = [];
    public array $availableDates = [];
    public array $availableTimeSlots = [];
    public array $bookedTimeSlots = [];

    public $governorate = '';
    public $hospital = '';
    public $doctor;
    public $section;
    public $name;
    public $email;
    public $phone;
    public $notes;
    public $appointment_patient;
    public $appointment_time = '';
    public $messages2 = false;
    public $bookingSuccess = false;
    public ?array $lastBookedSummary = null;

    public string $activeTab = 'book';
    public string $lookupEmail = '';
    public string $lookupPhone = '';
    public bool $hasSearched = false;
    public bool $showManageTab = true;
    public ?int $editingId = null;
    public string $editDate = '';
    public string $editTime = '';
    public string $editNotes = '';
    public ?string $manageFeedback = null;

    public function mount(bool $showManageTab = true): void
    {
        $this->showManageTab = $showManageTab;
        $this->governorates = BookingOptions::activeHospitalGovernorates();
        $this->timeSlots = BookingOptions::timeSlots();
        $this->hospitals = collect();
        $this->sections = collect();
        $this->doctors = collect();

        $identity = PatientIdentity::resolve();
        if (!$identity['patient'] && $identity['user']) {
            $this->name = $identity['user']->name;
            $this->email = $identity['user']->email;
            $this->lookupEmail = $identity['user']->email;
        }
    }

    public function render()
    {
        return view('livewire.appointments.create', [
            'sections' => $this->sections ?: BookingOptions::sectionsForHospital($this->hospital ? (int) $this->hospital : null),
            'hospitals' => $this->hospitals ?: BookingOptions::hospitalsForGovernorate($this->governorate ?: null),
            'matchedAppointments' => $this->getMatchedAppointments(),
            'hasAuthenticatedPatient' => PatientIdentity::resolve()['patient'] !== null,
        ]);
    }

    public function switchTab(string $tab): void
    {
        if (!$this->showManageTab) {
            $this->activeTab = 'book';

            return;
        }

        $this->activeTab = in_array($tab, ['book', 'manage'], true) ? $tab : 'book';
        $this->manageFeedback = null;
        $this->editingId = null;
    }

    public function updatedGovernorate($value): void
    {
        $this->hospital = '';
        $this->section = null;
        $this->doctor = null;
        $this->doctors = collect();
        $this->availableDates = [];
        $this->availableTimeSlots = [];
        $this->bookedTimeSlots = [];
        $this->appointment_patient = null;
        $this->appointment_time = '';
        $this->messages2 = false;
        $this->hospitals = BookingOptions::hospitalsForGovernorate($value ?: null);
        $this->sections = collect();
        $this->resetErrorBag(['hospital', 'section', 'doctor', 'appointment_patient', 'appointment_time']);
    }

    public function updatedHospital($hospitalId): void
    {
        $this->section = null;
        $this->doctor = null;
        $this->doctors = collect();
        $this->availableDates = [];
        $this->availableTimeSlots = [];
        $this->bookedTimeSlots = [];
        $this->appointment_patient = null;
        $this->appointment_time = '';
        $this->messages2 = false;

        $hospital = $hospitalId
            ? $this->hospitals->firstWhere('id', (int) $hospitalId)
            : null;
        if (!$hospital) {
            $this->hospital = '';
            $this->sections = collect();

            return;
        }

        $this->sections = BookingOptions::sectionsForHospital((int) $hospitalId);
        $this->resetErrorBag(['section', 'doctor', 'appointment_patient', 'appointment_time']);
    }

    public function updatedSection($section_id): void
    {
        $this->doctor = null;
        $this->availableDates = [];
        $this->availableTimeSlots = [];
        $this->bookedTimeSlots = [];
        $this->appointment_patient = null;
        $this->appointment_time = '';
        $this->messages2 = false;
        $this->doctors = BookingOptions::doctorsForSelection(
            $this->hospital ? (int) $this->hospital : null,
            $section_id ? (int) $section_id : null
        );
        $this->resetErrorBag(['doctor', 'appointment_patient', 'appointment_time']);
    }

    public function updatedDoctor($doctorId): void
    {
        $this->appointment_patient = null;
        $this->appointment_time = '';
        $this->availableDates = [];
        $this->availableTimeSlots = [];
        $this->bookedTimeSlots = [];
        $this->messages2 = false;
        $doctor = $this->doctors->firstWhere('id', (int) $doctorId);
        if ($doctor) {
            $this->availableDates = BookingOptions::availableDatesForDoctor($doctor);
        }
        $this->resetErrorBag(['appointment_patient', 'appointment_time']);
    }

    public function updatedAppointmentPatient($date): void
    {
        $this->appointment_time = '';
        $this->availableTimeSlots = [];
        $this->bookedTimeSlots = [];
        $this->messages2 = false;

        $doctor = $this->doctors->firstWhere('id', (int) $this->doctor);
        if ($doctor && in_array($date, $this->availableDates, true)) {
            $slots = BookingOptions::availableTimeSlots($doctor, $date);
            $this->availableTimeSlots = $slots['available'];
            $this->bookedTimeSlots = $slots['booked'];
        }
        $this->resetErrorBag(['appointment_time']);
    }

    public function store(): void
    {
        $this->messages2 = false;
        $this->bookingSuccess = false;
        $this->lastBookedSummary = null;

        $maxDate = now()->addDays(13)->toDateString();
        $identity = PatientIdentity::resolve();
        $patient = $identity['patient'];
        $rules = [
            'governorate' => ['required', 'string', Rule::in($this->governorates)],
            'hospital' => ['required', 'integer', 'exists:hospitals,id'],
            'section' => 'required|exists:sections,id',
            'doctor' => 'required|exists:doctors,id',
            'appointment_patient' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.$maxDate],
            'appointment_time' => ['required', 'date_format:H:i'],
            'notes' => 'nullable|string|max:2000',
        ];
        if (!$patient) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255';
            $rules['phone'] = 'required|string|max:30';
        }

        $validated = $this->validate($rules, [
            'governorate.required' => 'يرجى اختيار المحافظة.',
            'governorate.in' => 'المحافظة المختارة غير متاحة للحجز.',
            'hospital.exists' => 'المستشفى المختارة غير صالحة.',
            'hospital.required' => 'يرجى اختيار المستشفى.',
            'section.required' => 'يرجى اختيار القسم.',
            'doctor.required' => 'يرجى اختيار الطبيب.',
            'name.required' => 'الاسم الكامل مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'appointment_patient.required' => 'تاريخ الموعد مطلوب.',
            'appointment_patient.after_or_equal' => 'يرجى اختيار تاريخ اليوم أو تاريخ لاحق.',
            'appointment_patient.before_or_equal' => 'المواعيد متاحة خلال الأربعة عشر يومًا القادمة فقط.',
            'appointment_time.required' => 'يرجى اختيار موعد متاح.',
            'appointment_time.date_format' => 'صيغة الوقت المختارة غير صالحة.',
        ]);
        $bookingName = $patient ? (string) $patient->name : $validated['name'];
        $bookingEmail = $patient ? $patient->email : $validated['email'];
        $bookingPhone = $patient ? $patient->Phone : $validated['phone'];

        $hospitalModel = BookingOptions::hospitalsForGovernorate($this->governorate)
            ->firstWhere('id', (int) $this->hospital);
        if (!$hospitalModel) {
            $this->addError('hospital', 'المستشفى لا تتبع المحافظة المختارة أو أنها غير متاحة.');

            return;
        }

        $sectionModel = BookingOptions::sectionsForHospital((int) $this->hospital)
            ->firstWhere('id', (int) $this->section);
        if (!$sectionModel) {
            $this->addError('section', 'القسم لا يتبع المستشفى المختار.');

            return;
        }

        $doctor_info = BookingOptions::doctorsForSelection((int) $this->hospital, (int) $this->section)
            ->firstWhere('id', (int) $this->doctor);
        if (!$doctor_info) {
            $this->addError('doctor', 'الطبيب لا يتبع المستشفى والقسم المختارين.');

            return;
        }

        $availableDates = BookingOptions::availableDatesForDoctor($doctor_info);
        if (!in_array($this->appointment_patient, $availableDates, true)) {
            $this->addError('appointment_patient', 'لا توجد مواعيد متاحة لهذا الطبيب في هذا اليوم.');

            return;
        }

        $appointment_count = Appointment::where('doctor_id', $this->doctor)
            ->whereIn('type', [Appointment::STATUS_UNCONFIRMED, Appointment::STATUS_CONFIRMED])
            ->where('appointment_patient', $this->appointment_patient)
            ->count();

        if ((int) $doctor_info->number_of_statements > 0 && $appointment_count >= (int) $doctor_info->number_of_statements) {
            $this->messages2 = true;

            return;
        }

        $slotAvailability = BookingOptions::availableTimeSlots($doctor_info, $this->appointment_patient);
        if (!array_key_exists($this->appointment_time, $slotAvailability['available'])) {
            $this->addError('appointment_time', 'هذا الموعد لم يعد متاحًا، يرجى اختيار موعد آخر.');

            return;
        }

        $patientId = $identity['patientId']
            ?? Patient::where('email', $bookingEmail)->orWhere('Phone', $bookingPhone)->value('id');

        $resolvedGovernorate = $hospitalModel->governorate;
        $resolvedHospitalId = $hospitalModel->id;
        DB::transaction(function () use ($patientId, $resolvedHospitalId, $resolvedGovernorate, $validated, $bookingName, $bookingEmail, $bookingPhone) {
            $doctor = Doctor::query()->lockForUpdate()->findOrFail((int) $this->doctor);
            $currentSlots = BookingOptions::availableTimeSlots($doctor, $validated['appointment_patient']);
            if (!array_key_exists($validated['appointment_time'], $currentSlots['available'])) {
                throw ValidationException::withMessages(['appointment_time' => 'هذا الموعد لم يعد متاحًا، يرجى اختيار موعد آخر.']);
            }

            $appointment = new Appointment();
            $appointment->doctor_id = $doctor->id;
            $appointment->section_id = (int) $this->section;
            $appointment->setBaseName($bookingName);
            $appointment->appointment_patient = $validated['appointment_patient'];
            $appointment->email = $bookingEmail;
            $appointment->phone = $bookingPhone;
            $appointment->notes = $validated['notes'] ?? null;
            $appointment->type = Appointment::STATUS_UNCONFIRMED;

            if (Schema::hasColumn('appointments', 'patient_id')) {
                $appointment->patient_id = $patientId;
            }
            if (Schema::hasColumn('appointments', 'hospital_id')) {
                $appointment->hospital_id = $resolvedHospitalId;
            }
            if (Schema::hasColumn('appointments', 'governorate')) {
                $appointment->governorate = $resolvedGovernorate;
            }
            if (Schema::hasColumn('appointments', 'appointment_time')) {
                $appointment->appointment_time = $validated['appointment_time'];
            }
            $appointment->save();
        });

        $this->lastBookedSummary = [
            'name' => $bookingName,
            'governorate' => $resolvedGovernorate ?: 'غير محددة',
            'hospital' => $hospitalModel?->name ?? 'غير محددة',
            'section' => $sectionModel?->name ?? 'غير محدد',
            'doctor' => $doctor_info->name,
            'date' => $this->appointment_patient,
            'time' => BookingOptions::formatTime($validated['appointment_time']),
            'status' => Appointment::STATUS_UNCONFIRMED,
        ];

        if (!$patient) {
            $this->lookupEmail = $bookingEmail;
            $this->lookupPhone = $bookingPhone;
        }

        $this->reset([
            'governorate',
            'hospital',
            'doctor',
            'section',
            'name',
            'email',
            'phone',
            'notes',
            'doctors',
            'appointment_patient',
            'appointment_time',
        ]);
        $this->hospitals = collect();
        $this->sections = collect();
        $this->doctors = collect();
        $this->availableDates = [];
        $this->availableTimeSlots = [];
        $this->bookedTimeSlots = [];
        $this->bookingSuccess = true;

        $this->dispatch('appointment-created');
    }

    public function searchAppointments(): void
    {
        $this->validate([
            'lookupEmail' => 'required|email',
            'lookupPhone' => 'required|string|max:30',
        ], [
            'lookupEmail.required' => 'يرجى إدخال البريد الإلكتروني.',
            'lookupEmail.email' => 'البريد الإلكتروني غير صحيح.',
            'lookupPhone.required' => 'يرجى إدخال رقم الهاتف.',
        ]);

        $this->hasSearched = true;
        $this->editingId = null;
        $this->manageFeedback = null;
    }

    public function startEdit(int $appointmentId): void
    {
        $appointment = $this->findOwnedAppointment($appointmentId);
        if (!$appointment || $appointment->type !== Appointment::STATUS_UNCONFIRMED) {
            return;
        }

        $this->editingId = $appointment->id;
        $this->editDate = (string) ($appointment->appointment_patient ?? '');
        $this->editTime = (string) ($appointment->appointment_time ?? '');
        $this->editNotes = (string) ($appointment->notes ?? '');
        $this->manageFeedback = null;
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->resetErrorBag(['editDate', 'editTime', 'editNotes']);
    }

    public function updateAppointment(): void
    {
        if (!$this->editingId) {
            return;
        }

        $this->validate([
            'editDate' => 'required|date',
            'editTime' => 'nullable|string|max:50',
            'editNotes' => 'nullable|string|max:2000',
        ], [
            'editDate.required' => 'تاريخ الموعد مطلوب.',
        ]);

        $appointment = $this->findOwnedAppointment($this->editingId);
        if (!$appointment || $appointment->type !== Appointment::STATUS_UNCONFIRMED) {
            $this->editingId = null;

            return;
        }

        $data = [
            'appointment_patient' => $this->editDate,
            'notes' => $this->editNotes ?: null,
        ];

        if (Schema::hasColumn('appointments', 'appointment_time')) {
            $data['appointment_time'] = $this->editTime ?: null;
        }

        $appointment->update($data);

        $this->editingId = null;
        $this->manageFeedback = 'تم تعديل طلب الموعد بنجاح.';
    }

    public function deleteAppointment(int $appointmentId): void
    {
        $appointment = $this->findOwnedAppointment($appointmentId);
        if (!$appointment || $appointment->type !== Appointment::STATUS_UNCONFIRMED) {
            return;
        }

        $appointment->delete();
        $this->editingId = null;
        $this->manageFeedback = 'تم إلغاء وحذف الموعد بنجاح.';
    }

    private function getMatchedAppointments(): Collection
    {
        if (!$this->hasSearched || !$this->lookupEmail || !$this->lookupPhone) {
            return collect();
        }

        $relations = ['doctor', 'section'];
        if (Schema::hasTable('hospitals') && Schema::hasColumn('appointments', 'hospital_id')) {
            $relations[] = 'hospital';
        }

        return Appointment::with($relations)
            ->where('email', $this->lookupEmail)
            ->where('phone', $this->lookupPhone)
            ->latest('id')
            ->get();
    }

    private function findOwnedAppointment(int $appointmentId): ?Appointment
    {
        if (!$this->lookupEmail || !$this->lookupPhone) {
            return null;
        }

        return Appointment::where('id', $appointmentId)
            ->where('email', $this->lookupEmail)
            ->where('phone', $this->lookupPhone)
            ->first();
    }
}
