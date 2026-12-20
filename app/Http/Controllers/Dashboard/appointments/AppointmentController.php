<?php

namespace App\Http\Controllers\Dashboard\appointments;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentConfirmation;
use App\Models\Appointment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

// use App\Models\Appointment;

class AppointmentController extends Controller
{
    // public $appointments;

    public function index()
    {
        // return 'ds';
        $appointments = Appointment::where('type', 'غير مؤكد')->get();

        // $appointments=App
        // return $appointments;
        return view('Dashboard.appointments.index', compact('appointments'));
    }

    public function index2()
    {
        $appointments = Appointment::where('type', 'مؤكد')->get();

        return view('Dashboard.appointments.index2', compact('appointments'));
    }

    public function index3()
    {
        $appointments = Appointment::where('type', 'منتهي')->get();

        return view('Dashboard.appointments.index3', compact('appointments'));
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
            'type' => 'مؤكد',
            'appointment' => $request->appointment,
        ]);
        // send message to the patient by email
        try {
            Mail::to($appointment->email)
                ->send(new AppointmentConfirmation($appointment));

            session()->flash('add', 'تم تأكيد الموعد وإرسال الإيميل بنجاح');
        } catch (\Throwable $e) {
            Log::error('Appointment email failed: '.$e->getMessage());

            session()->flash('add', 'تم تأكيد الموعد، لكن فشل إرسال الإيميل');
        }
        $moceanToken = config('services.mocean.token');
        $moceanSender = config('services.mocean.sms_from');

        if (!$moceanToken || !$moceanSender) {
            Log::error('Mocean SMS configuration is missing', [
                'appointment_id' => $appointment->id,
            ]);
        } elseif (!$appointment->phone) {
            Log::error('Appointment SMS has no recipient phone number', [
                'appointment_id' => $appointment->id,
            ]);
        } else {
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

        return back();
    }
}
