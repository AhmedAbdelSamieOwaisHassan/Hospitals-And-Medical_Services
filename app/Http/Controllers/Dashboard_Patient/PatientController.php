<?php

namespace App\Http\Controllers\Dashboard_Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Diagnostic;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Invoice;
use App\Models\Laboratorie;
use App\Models\PatientAccount;
use App\Models\Ray;
use App\Models\ReceiptAccount;
use App\Models\Section;
use App\Support\BookingOptions;
use App\Support\PatientIdentity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PatientController extends Controller
{
    public function dashboard()
    {
        $identity = $this->resolveIdentity();
        $patientId = $identity['patientId'];

        $appointmentsQuery = $this->appointmentsQuery($identity);
        $appointmentsCount = (clone $appointmentsQuery)->count();
        $confirmedAppointmentsCount = (clone $appointmentsQuery)
            ->where('type', Appointment::STATUS_CONFIRMED)
            ->count();
        $appointmentRelations = ['doctor', 'section'];
        if (Schema::hasTable('hospitals') && Schema::hasColumn('appointments', 'hospital_id')) {
            $appointmentRelations[] = 'hospital';
        }

        $latestAppointments = (clone $appointmentsQuery)
            ->with($appointmentRelations)
            ->latest('id')
            ->take(5)
            ->get();

        $invoicesCount = $patientId
            ? Invoice::where('patient_id', $patientId)->count()
            : 0;
        $latestInvoices = $patientId
            ? Invoice::with(['Patient', 'Doctor', 'Service', 'Group'])
                ->where('patient_id', $patientId)
                ->latest('id')
                ->take(5)
                ->get()
            : collect();

        $paymentsTotal = $patientId
            ? (float) PatientAccount::where('patient_id', $patientId)->sum('credit')
            : 0.0;
        $debitTotal = $patientId
            ? (float) PatientAccount::where('patient_id', $patientId)->sum('Debit')
            : 0.0;
        $accountBalance = $debitTotal - $paymentsTotal;

        $raysCount = $patientId
            ? Ray::where('patient_id', $patientId)->count()
            : 0;
        $laboratoriesCount = $patientId
            ? Laboratorie::where('patient_id', $patientId)->count()
            : 0;
        $diagnosticsCount = $patientId
            ? Diagnostic::where('patient_id', $patientId)->count()
            : 0;

        $patient = $identity['patient'];
        $user = $identity['user'];

        return view('Dashboard.dashboard_patient.dashboard', compact(
            'patient',
            'user',
            'appointmentsCount',
            'confirmedAppointmentsCount',
            'latestAppointments',
            'invoicesCount',
            'latestInvoices',
            'paymentsTotal',
            'accountBalance',
            'raysCount',
            'laboratoriesCount',
            'diagnosticsCount'
        ));
    }

    public function profile()
    {
        $identity = $this->resolveIdentity();
        $patient = $identity['patient'];
        $user = $identity['user'];
        $patientId = $identity['patientId'];

        $debit = $patientId ? (float) PatientAccount::where('patient_id', $patientId)->sum('Debit') : 0.0;
        $credit = $patientId ? (float) PatientAccount::where('patient_id', $patientId)->sum('credit') : 0.0;
        $balance = $debit - $credit;

        return view('Dashboard.dashboard_patient.profile', compact('patient', 'user', 'debit', 'credit', 'balance'));
    }

    public function updateProfile(Request $request)
    {
        $identity = $this->resolveIdentity();
        $patient = $identity['patient'];
        $user = $identity['user'];

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ];

        if ($patient) {
            $rules['Phone'] = ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/', 'unique:patients,Phone,'.$patient->id];
            $rules['Address'] = ['required', 'string', 'max:500'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'الاسم مطلوب.',
            'Phone.required' => 'رقم الهاتف مطلوب.',
            'Phone.regex' => 'رقم الهاتف غير صالح.',
            'Phone.unique' => 'رقم الهاتف مستخدم لحساب آخر.',
            'Address.required' => 'العنوان مطلوب.',
            'password.min' => 'كلمة المرور يجب أن لا تقل عن 6 أحرف.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        if ($patient) {
            $patient->Phone = $validated['Phone'];
            if (!empty($validated['password'])) {
                $patient->password = Hash::make($validated['password']);
            }
            $translation = $patient->translateOrNew(app()->getLocale());
            $translation->name = $validated['name'];
            $translation->Address = $validated['Address'];
            $patient->save();
        } else {
            $user->name = $validated['name'];
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            $user->save();
        }

        session()->flash('edit');

        return redirect()->route('patient.profile');
    }

    public function appointments()
    {
        $identity = $this->resolveIdentity();
        $relations = ['doctor', 'section'];
        if (Schema::hasTable('hospitals') && Schema::hasColumn('appointments', 'hospital_id')) {
            $relations[] = 'hospital';
        }

        $appointments = $this->appointmentsQuery($identity)
            ->with($relations)
            ->latest('id')
            ->get();
        $sections = Section::with(['translations', 'doctors.translations'])->get();
        $governorates = BookingOptions::governorates();
        $hospitals = BookingOptions::activeHospitals();
        $timeSlots = BookingOptions::timeSlots();
        $patient = $identity['patient'];
        $user = $identity['user'];

        return view('Dashboard.dashboard_patient.appointments', compact(
            'appointments',
            'sections',
            'governorates',
            'hospitals',
            'timeSlots',
            'patient',
            'user'
        ));
    }

    public function storeAppointment(Request $request)
    {
        $identity = $this->resolveIdentity();
        $patient = $identity['patient'];
        $user = $identity['user'];

        $maxDate = now()->addDays(13)->toDateString();
        $validated = $request->validate([
            'governorate' => ['required', 'string', Rule::in(BookingOptions::activeHospitalGovernorates())],
            'hospital_id' => ['required', 'integer', 'exists:hospitals,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_patient' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.$maxDate],
            'appointment_time' => ['required', 'date_format:H:i'],
            'phone' => [$identity['phone'] ? 'nullable' : 'required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'governorate.required' => 'يرجى اختيار المحافظة.',
            'governorate.in' => 'المحافظة المختارة غير متاحة للحجز.',
            'hospital_id.required' => 'يرجى اختيار المستشفى.',
            'hospital_id.exists' => 'المستشفى المختارة غير صالحة.',
            'section_id.required' => 'يرجى اختيار القسم.',
            'doctor_id.required' => 'يرجى اختيار الطبيب.',
            'appointment_patient.required' => 'تاريخ الموعد مطلوب.',
            'appointment_patient.after_or_equal' => 'يرجى اختيار تاريخ اليوم أو تاريخ لاحق.',
            'appointment_patient.before_or_equal' => 'المواعيد متاحة خلال الأربعة عشر يومًا القادمة فقط.',
            'appointment_time.required' => 'يرجى اختيار موعد متاح.',
            'appointment_time.date_format' => 'صيغة الوقت المختارة غير صالحة.',
            'phone.required' => 'رقم الهاتف مطلوب.',
        ]);

        $hospitalModel = BookingOptions::hospitalsForGovernorate($validated['governorate'])
            ->firstWhere('id', (int) $validated['hospital_id']);
        if (!$hospitalModel) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['hospital_id' => 'المستشفى لا تتبع المحافظة المختارة أو أنها غير متاحة.']);
        }

        $section = BookingOptions::sectionsForHospital((int) $hospitalModel->id)
            ->firstWhere('id', (int) $validated['section_id']);
        if (!$section) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['section_id' => 'القسم لا يتبع المستشفى المختار.']);
        }

        $doctor = BookingOptions::doctorsForSelection((int) $hospitalModel->id, (int) $section->id)
            ->firstWhere('id', (int) $validated['doctor_id']);
        if (!$doctor) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['doctor_id' => 'الطبيب لا يتبع المستشفى والقسم المختارين.']);
        }

        $dailyCount = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_patient', $validated['appointment_patient'])
            ->whereIn('type', [Appointment::STATUS_UNCONFIRMED, Appointment::STATUS_CONFIRMED])
            ->count();

        if ((int) $doctor->number_of_statements > 0 && $dailyCount >= (int) $doctor->number_of_statements) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['appointment_patient' => 'لا توجد مواعيد متاحة لهذا الطبيب في هذا اليوم، يرجى اختيار يوم آخر.']);
        }

        $availableDates = BookingOptions::availableDatesForDoctor($doctor);
        if (!in_array($validated['appointment_patient'], $availableDates, true)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['appointment_patient' => 'لا توجد مواعيد متاحة لهذا الطبيب في هذا اليوم.']);
        }

        $availableSlots = BookingOptions::availableTimeSlots($doctor, $validated['appointment_patient']);
        if (!array_key_exists($validated['appointment_time'], $availableSlots['available'])) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['appointment_time' => 'هذا الموعد لم يعد متاحًا، يرجى اختيار موعد آخر.']);
        }

        DB::transaction(function () use ($validated, $identity, $patient, $user, $hospitalModel) {
            $doctor = Doctor::query()->lockForUpdate()->findOrFail((int) $validated['doctor_id']);
            $slots = BookingOptions::availableTimeSlots($doctor, $validated['appointment_patient']);
            if (!array_key_exists($validated['appointment_time'], $slots['available'])) {
                throw ValidationException::withMessages(['appointment_time' => 'هذا الموعد لم يعد متاحًا، يرجى اختيار موعد آخر.']);
            }

            $appointment = new Appointment();
            $appointment->section_id = (int) $validated['section_id'];
            $appointment->doctor_id = $doctor->id;
            $appointment->setBaseName($patient?->name ?? $user->name);
            $appointment->email = $identity['email'];
            $appointment->phone = !empty($validated['phone']) ? $validated['phone'] : $identity['phone'];
            $appointment->appointment_patient = $validated['appointment_patient'];
            $appointment->notes = $validated['notes'] ?? null;
            $appointment->type = Appointment::STATUS_UNCONFIRMED;

            if (Schema::hasColumn('appointments', 'patient_id')) {
                $appointment->patient_id = $identity['patientId'];
            }
            if (Schema::hasColumn('appointments', 'hospital_id')) {
                $appointment->hospital_id = $hospitalModel->id;
            }
            if (Schema::hasColumn('appointments', 'governorate')) {
                $appointment->governorate = $hospitalModel->governorate;
            }
            if (Schema::hasColumn('appointments', 'appointment_time')) {
                $appointment->appointment_time = $validated['appointment_time'];
            }
            $appointment->save();
        });

        session()->flash('add');

        return redirect()->route('patient.appointments.index');
    }

    public function updateAppointment(Request $request, $id)
    {
        $identity = $this->resolveIdentity();
        $appointment = $this->appointmentsQuery($identity)->findOrFail($id);

        if ($appointment->type !== Appointment::STATUS_UNCONFIRMED) {
            return redirect()->back()->with('error', 'لا يمكن تعديل موعد تم تأكيده أو إنهاؤه بالفعل.');
        }

        $validated = $request->validate([
            'governorate' => ['nullable', 'string', 'max:100'],
            'hospital_id' => Schema::hasTable('hospitals') ? ['nullable', 'exists:hospitals,id'] : ['nullable'],
            'section_id' => ['required', 'exists:sections,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_patient' => ['required', 'date'],
            'appointment_time' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'hospital_id.exists' => 'المستشفى المختارة غير صالحة.',
            'section_id.required' => 'يرجى اختيار القسم.',
            'doctor_id.required' => 'يرجى اختيار الطبيب.',
            'appointment_patient.required' => 'تاريخ الموعد مطلوب.',
        ]);

        $doctor = Doctor::where('id', $validated['doctor_id'])
            ->where('section_id', $validated['section_id'])
            ->first();

        if (!$doctor) {
            return redirect()->back()->withErrors(['doctor_id' => 'الطبيب المختار لا ينتمي إلى القسم المحدد.']);
        }

        $dailyCount = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_patient', $validated['appointment_patient'])
            ->whereIn('type', [Appointment::STATUS_UNCONFIRMED, Appointment::STATUS_CONFIRMED])
            ->where('id', '!=', $appointment->id)
            ->count();

        if ((int) $doctor->number_of_statements > 0 && $dailyCount >= (int) $doctor->number_of_statements) {
            return redirect()->back()->withErrors(['appointment_patient' => 'لا توجد مواعيد متاحة لهذا الطبيب في هذا اليوم.']);
        }

        $hospitalModel = (!empty($validated['hospital_id']) && Schema::hasTable('hospitals'))
            ? Hospital::find($validated['hospital_id'])
            : null;
        $resolvedGovernorate = $validated['governorate'] ?? ($hospitalModel?->governorate ?: null);

        $data = [
            'section_id' => $validated['section_id'],
            'doctor_id' => $validated['doctor_id'],
            'appointment_patient' => $validated['appointment_patient'],
            'notes' => $validated['notes'] ?? null,
        ];

        if (Schema::hasColumn('appointments', 'hospital_id')) {
            $data['hospital_id'] = $hospitalModel?->id ?? ($doctor->hospital_id ?? null);
        }
        if (Schema::hasColumn('appointments', 'governorate')) {
            $data['governorate'] = $resolvedGovernorate;
        }
        if (Schema::hasColumn('appointments', 'appointment_time')) {
            $data['appointment_time'] = $validated['appointment_time'] ?? null;
        }

        $appointment->update($data);

        session()->flash('edit');

        return redirect()->route('patient.appointments.index');
    }

    public function destroyAppointment($id)
    {
        $identity = $this->resolveIdentity();
        $appointment = $this->appointmentsQuery($identity)->findOrFail($id);

        if ($appointment->type !== Appointment::STATUS_UNCONFIRMED) {
            return redirect()->back()->with('error', 'لا يمكن إلغاء موعد تم تأكيده أو إنهاؤه بالفعل.');
        }

        $appointment->delete();
        session()->flash('delete');

        return redirect()->route('patient.appointments.index');
    }

    public function invoices()
    {
        $patientId = $this->resolveIdentity()['patientId'];
        $invoices = $patientId
            ? Invoice::with(['Doctor', 'Service', 'Group'])
                ->where('patient_id', $patientId)
                ->latest('id')
                ->get()
            : collect();

        return view('Dashboard.dashboard_patient.invoices', compact('invoices'));
    }

    public function laboratories()
    {
        $patientId = $this->resolveIdentity()['patientId'];
        $laboratories = $patientId
            ? Laboratorie::with(['doctor', 'employee'])
                ->where('patient_id', $patientId)
                ->latest('id')
                ->get()
            : collect();

        return view('Dashboard.dashboard_patient.laboratories', compact('laboratories'));
    }

    public function viewLaboratories($id)
    {
        $patientId = $this->resolveIdentity()['patientId'];
        $laboratorie = Laboratorie::with(['Patient', 'images'])->findOrFail($id);
        if (!$patientId || (int) $laboratorie->patient_id !== (int) $patientId) {
            return redirect()->route('404');
        }

        return view('Dashboard.dashboard_LaboratorieEmployee.invoices.patient_details', compact('laboratorie'));
    }

    public function rays()
    {
        $patientId = $this->resolveIdentity()['patientId'];
        $rays = $patientId
            ? Ray::with(['doctor', 'employee'])
                ->where('patient_id', $patientId)
                ->latest('id')
                ->get()
            : collect();

        return view('Dashboard.dashboard_patient.rays', compact('rays'));
    }

    public function viewRays($id)
    {
        $patientId = $this->resolveIdentity()['patientId'];
        $rays = Ray::with(['Patient', 'images'])->findOrFail($id);
        if (!$patientId || (int) $rays->patient_id !== (int) $patientId) {
            return redirect()->route('404');
        }

        return view('Dashboard.dashboard_RayEmployee.invoices.patient_details', compact('rays'));
    }

    public function payments()
    {
        $patientId = $this->resolveIdentity()['patientId'];
        $payments = $patientId
            ? ReceiptAccount::where('patient_id', $patientId)->latest('id')->get()
            : collect();
        $patientAccounts = $patientId
            ? PatientAccount::with(['invoice.Service', 'invoice.Group', 'ReceiptAccount', 'PaymentAccount'])
                ->where('patient_id', $patientId)
                ->latest('id')
                ->get()
            : collect();

        return view('Dashboard.dashboard_patient.payments', compact('payments', 'patientAccounts'));
    }

    public function diagnostics()
    {
        $patientId = $this->resolveIdentity()['patientId'];
        $diagnostics = $patientId
            ? Diagnostic::with('Doctor')
                ->where('patient_id', $patientId)
                ->latest('date')
                ->get()
            : collect();

        return view('Dashboard.dashboard_patient.diagnostics', compact('diagnostics'));
    }

    private function resolveIdentity(): array
    {
        return PatientIdentity::resolve();
    }

    private function appointmentsQuery(array $identity)
    {
        $patientId = $identity['patientId'];
        $email = $identity['email'];
        $phone = $identity['phone'];
        $hasPatientId = Schema::hasColumn('appointments', 'patient_id');

        if (!($hasPatientId && $patientId) && !$email && !$phone) {
            return Appointment::query()->whereRaw('1 = 0');
        }

        return Appointment::query()->where(function ($query) use ($hasPatientId, $patientId, $email, $phone) {
            $hasCondition = false;

            if ($hasPatientId && $patientId) {
                $query->where('patient_id', $patientId);
                $hasCondition = true;
            }
            if ($email) {
                $hasCondition ? $query->orWhere('email', $email) : $query->where('email', $email);
                $hasCondition = true;
            }
            if ($phone) {
                $hasCondition ? $query->orWhere('phone', $phone) : $query->where('phone', $phone);
            }
        });
    }
}
