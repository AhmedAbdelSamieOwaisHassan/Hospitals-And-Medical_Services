<?php

namespace App\Http\Controllers\Dashboard\appointments;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentConfirmation;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Patient;
use App\Models\Section;
use App\Support\BookingOptions;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class AppointmentController extends Controller
{
    public function index()
    {
        return $this->renderStatusView(Appointment::STATUS_UNCONFIRMED, 'Dashboard.appointments.index');
    }

    public function index2()
    {
        return $this->renderStatusView(Appointment::STATUS_CONFIRMED, 'Dashboard.appointments.index2');
    }

    public function index3()
    {
        return $this->renderStatusView(Appointment::STATUS_FINISHED, 'Dashboard.appointments.index3');
    }

    public function store(Request $request)
    {
        $validated = $this->validateAppointment($request);

        $doctor = Doctor::where('id', $validated['doctor_id'])
            ->where('section_id', $validated['section_id'])
            ->first();

        if (!$doctor) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['doctor_id' => 'الطبيب المختار لا ينتمي إلى القسم المحدد.']);
        }

        if ($this->hasReachedDailyLimit($doctor, $validated['appointment_patient'], $validated['type'])) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['appointment_patient' => 'اكتمل عدد الحجوزات المتاحة لهذا الطبيب في هذا التاريخ.']);
        }

        $appointment = new Appointment();
        $this->fillAppointment($appointment, $validated, $doctor);
        $appointment->save();

        session()->flash('add');

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $validated = $this->validateAppointment($request);

        $doctor = Doctor::where('id', $validated['doctor_id'])
            ->where('section_id', $validated['section_id'])
            ->first();

        if (!$doctor) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['doctor_id' => 'الطبيب المختار لا ينتمي إلى القسم المحدد.']);
        }

        if ($this->hasReachedDailyLimit($doctor, $validated['appointment_patient'], $validated['type'], $appointment->id)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['appointment_patient' => 'اكتمل عدد الحجوزات المتاحة لهذا الطبيب في هذا التاريخ.']);
        }

        $this->fillAppointment($appointment, $validated, $doctor);
        $appointment->save();

        session()->flash('edit');

        return redirect()->back();
    }

    public function finish($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update([
            'type' => Appointment::STATUS_FINISHED,
        ]);

        session()->flash('edit');

        return redirect()->back();
    }

    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'تم حذف الموعد بنجاح');
    }

    public function approval(Request $request, $id)
    {
        $request->validate([
            'appointment' => 'required|date',
        ]);

        $appointment = Appointment::findOrFail($id);

        $appointment->update([
            'type' => Appointment::STATUS_CONFIRMED,
            'appointment' => $request->appointment,
        ]);

        try {
            Mail::to($appointment->email)
                ->send(new AppointmentConfirmation($appointment));

            session()->flash('add', 'تم تأكيد الموعد وإرسال الإيميل بنجاح');
        } catch (\Throwable $e) {
            Log::error('Appointment email failed: '.$e->getMessage());

            session()->flash('add', 'تم تأكيد الموعد، لكن فشل إرسال الإيميل');
        }

        $this->sendMoceanConfirmationSms($appointment);

        return back();
    }

    private function renderStatusView(string $status, string $view)
    {
        $relations = ['doctor', 'section'];
        if (Schema::hasTable('hospitals') && Schema::hasColumn('appointments', 'hospital_id')) {
            $relations[] = 'hospital';
        }

        $appointments = Appointment::with($relations)
            ->where('type', $status)
            ->latest('id')
            ->get();

        $governorates = BookingOptions::governorates();
        $hospitals = BookingOptions::activeHospitals();
        $timeSlots = BookingOptions::timeSlots();
        $sections = Section::with(['translations', 'doctors.translations'])->get();
        $patients = Patient::with('translations')->latest('id')->get();

        return view($view, compact('appointments', 'governorates', 'hospitals', 'timeSlots', 'sections', 'patients'));
    }

    private function validateAppointment(Request $request): array
    {
        return $request->validate([
            'governorate' => ['nullable', 'string', 'max:100'],
            'hospital_id' => Schema::hasTable('hospitals') ? ['nullable', 'exists:hospitals,id'] : ['nullable'],
            'section_id' => ['required', 'exists:sections,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'appointment_patient' => ['required', 'date'],
            'appointment_time' => ['nullable', 'string', 'max:50'],
            'type' => ['required', 'in:غير مؤكد,مؤكد,منتهي'],
            'appointment' => ['nullable', 'date', 'required_if:type,مؤكد'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'hospital_id.exists' => 'المستشفى المختارة غير صالحة.',
            'section_id.required' => 'يرجى اختيار القسم.',
            'doctor_id.required' => 'يرجى اختيار الطبيب.',
            'name.required' => 'اسم المريض مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'appointment_patient.required' => 'تاريخ الموعد مطلوب.',
            'appointment.required_if' => 'يرجى تحديد تاريخ ووقت الزيارة عند تأكيد الموعد.',
        ]);
    }

    private function fillAppointment(Appointment $appointment, array $validated, Doctor $doctor): void
    {
        $hospitalModel = (!empty($validated['hospital_id']) && Schema::hasTable('hospitals'))
            ? Hospital::find($validated['hospital_id'])
            : null;
        $resolvedGovernorate = $validated['governorate'] ?? ($hospitalModel?->governorate ?: null);
        $patientId = Patient::where('email', $validated['email'])
            ->orWhere('Phone', $validated['phone'])
            ->value('id');

        $appointment->doctor_id = $validated['doctor_id'];
        $appointment->section_id = $validated['section_id'];
        $appointment->setBaseName($validated['name']);
        $appointment->email = $validated['email'];
        $appointment->phone = $validated['phone'];
        $appointment->appointment_patient = $validated['appointment_patient'];
        $appointment->type = $validated['type'];
        $appointment->appointment = $validated['appointment'] ?? null;
        $appointment->notes = $validated['notes'] ?? null;

        if (Schema::hasColumn('appointments', 'patient_id')) {
            $appointment->patient_id = $patientId;
        }
        if (Schema::hasColumn('appointments', 'hospital_id')) {
            $appointment->hospital_id = $hospitalModel?->id ?? ($doctor->hospital_id ?? null);
        }
        if (Schema::hasColumn('appointments', 'governorate')) {
            $appointment->governorate = $resolvedGovernorate;
        }
        if (Schema::hasColumn('appointments', 'appointment_time')) {
            $appointment->appointment_time = $validated['appointment_time'] ?? null;
        }
    }

    private function hasReachedDailyLimit(Doctor $doctor, string $date, string $type, ?int $ignoreId = null): bool
    {
        if ($type === Appointment::STATUS_FINISHED || (int) $doctor->number_of_statements <= 0) {
            return false;
        }

        $query = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->where('appointment_patient', $date)
            ->whereIn('type', [Appointment::STATUS_UNCONFIRMED, Appointment::STATUS_CONFIRMED]);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->count() >= (int) $doctor->number_of_statements;
    }

    private function sendMoceanConfirmationSms(Appointment $appointment): void
    {
        $moceanToken = config('services.mocean.token');
        $moceanSender = config('services.mocean.sms_from');

        if (!$moceanToken || !$moceanSender) {
            Log::error('Mocean SMS configuration is missing', [
                'appointment_id' => $appointment->id,
            ]);

            return;
        }

        if (!$appointment->phone) {
            Log::error('Appointment SMS has no recipient phone number', [
                'appointment_id' => $appointment->id,
            ]);

            return;
        }

        $message = 'تم تأكيد حجز موعدك في المستشفى بنجاح.';

        try {
            $response = Http::withToken($moceanToken)
                ->asForm()
                ->timeout(15)
                ->post('https://rest.moceanapi.com/rest/2/sms', [
                    'mocean-from' => $moceanSender,
                    'mocean-to' => $appointment->phone,
                    'mocean-text' => $message,
                    'mocean-resp-format' => 'json',
                ]);

            $providerStatus = $response->json('messages.0.status');

            if ($response->accepted() && (string) $providerStatus === '0') {
                Log::info('Appointment SMS accepted by Mocean', [
                    'appointment_id' => $appointment->id,
                ]);
            } else {
                Log::error('Appointment SMS rejected by Mocean', [
                    'appointment_id' => $appointment->id,
                    'http_status' => $response->status(),
                    'provider_status' => $providerStatus,
                ]);
            }
        } catch (ConnectionException $e) {
            Log::error('Mocean SMS connection failed', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
