<?php

use App\Livewire\Appointments\Create as CreateAppointment;
use App\Mail\AppointmentConfirmation;
use App\Models\Admin;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

test('appointment booking stores the submitted name in the appointments table', function () {
    $section = new Section();
    $section->name = 'General Medicine';
    $section->save();

    $doctor = Doctor::factory()->create([
        'section_id' => $section->id,
    ]);

    Livewire::test(CreateAppointment::class)
        ->set('section', (string) $section->id)
        ->set('doctor', (string) $doctor->id)
        ->set('name', 'Ahmed Abdelaamie')
        ->set('email', 'ahmed@example.test')
        ->set('phone', '1341212412')
        ->set('appointment_patient', '2026-12-11')
        ->set('notes', 'Appointment details')
        ->call('store')
        ->assertHasNoErrors()
        ->assertDispatched('appointment-created')
        ->assertSeeHtml('id="appointment-success"');

    $appointment = Appointment::query()->latest('id')->firstOrFail();

    $this->assertDatabaseHas('appointments', [
        'id' => $appointment->id,
        'name' => 'Ahmed Abdelaamie',
        'appointment_patient' => '2026-12-11',
        'doctor_id' => $doctor->id,
        'section_id' => $section->id,
    ]);
    expect($appointment->name)->toBe('Ahmed Abdelaamie');
    expect($appointment->doctor->is($doctor))->toBeTrue();
});

test('admin can confirm an appointment and it appears in the confirmed appointments list', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'appointment-admin@example.test',
        'password' => Hash::make('admin-password'),
    ]);

    $section = new Section();
    $section->name = 'General Medicine';
    $section->save();

    $doctor = Doctor::factory()->create([
        'section_id' => $section->id,
    ]);

    $appointment = new Appointment();
    $appointment->doctor_id = $doctor->id;
    $appointment->section_id = $section->id;
    $appointment->setBaseName('Ahmed Abdelaamie');
    $appointment->email = 'ahmed@example.test';
    $appointment->phone = '1341212412';
    $appointment->save();

    config([
        'services.mocean.token' => 'test-token',
        'services.mocean.sms_from' => 'TestClinic',
    ]);
    Mail::fake();
    Http::fake([
        'https://rest.moceanapi.com/rest/2/sms' => Http::response([
            'messages' => [
                ['status' => 0, 'msgid' => 'test-message-id'],
            ],
        ], 202),
    ]);

    $this->actingAs($admin, 'admin')
        ->put(route('appointments.approval', $appointment->id), [
            'appointment' => '2026-12-10 14:30',
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('add', 'تم تأكيد الموعد وإرسال الإيميل بنجاح');

    $this->assertDatabaseHas('appointments', [
        'id' => $appointment->id,
        'type' => 'مؤكد',
        'appointment' => '2026-12-10 14:30',
    ]);
    Http::assertSent(function (\Illuminate\Http\Client\Request $request) use ($appointment) {
        return $request->url() === 'https://rest.moceanapi.com/rest/2/sms'
            && $request->hasHeader('Authorization', 'Bearer test-token')
            && $request->data()['mocean-from'] === 'TestClinic'
            && $request->data()['mocean-to'] === $appointment->phone
            && $request->data()['mocean-text'] === 'تم تأكيد حجز موعدك في المستشفى بنجاح.'
            && $request->data()['mocean-resp-format'] === 'json';
    });
    Mail::assertSent(AppointmentConfirmation::class, function (AppointmentConfirmation $mail) use ($appointment, $doctor, $section) {
        $html = $mail->render();

        return $mail->appointment->is($appointment)
            && str_contains($html, $doctor->name)
            && str_contains($html, $section->name);
    });

    $this->actingAs($admin, 'admin')
        ->get(route('appointments.index2'))
        ->assertOk()
        ->assertSee('Ahmed Abdelaamie');
});

test('admin can delete an appointment from the appointments list', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'appointment-admin@example.test',
        'password' => Hash::make('admin-password'),
    ]);

    $section = new Section();
    $section->name = 'General Medicine';
    $section->save();

    $doctor = Doctor::factory()->create([
        'section_id' => $section->id,
    ]);

    $appointment = new Appointment();
    $appointment->doctor_id = $doctor->id;
    $appointment->section_id = $section->id;
    $appointment->setBaseName('Ahmed Abdelaamie');
    $appointment->email = 'ahmed@example.test';
    $appointment->phone = '1341212412';
    $appointment->save();

    $this->actingAs($admin, 'admin')
        ->get(route('appointments.index'))
        ->assertOk()
        ->assertSee('id="deleted'.$appointment->id.'"', false)
        ->assertSee(route('appointments.destroy', $appointment->id), false);

    $this->actingAs($admin, 'admin')
        ->delete(route('appointments.destroy', $appointment->id))
        ->assertRedirect()
        ->assertSessionHas('success', 'تم حذف الموعد بنجاح');

    $this->assertDatabaseMissing('appointments', [
        'id' => $appointment->id,
    ]);
});

test('admin dashboard displays recent appointment details', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'dashboard-admin@example.test',
        'password' => Hash::make('admin-password'),
    ]);

    $section = new Section();
    $section->name = 'General Medicine';
    $section->save();

    $doctor = Doctor::factory()->create([
        'section_id' => $section->id,
    ]);

    $appointment = new Appointment();
    $appointment->doctor_id = $doctor->id;
    $appointment->section_id = $section->id;
    $appointment->setBaseName('Ahmed Abdelaamie');
    $appointment->email = 'ahmed@example.test';
    $appointment->phone = '1341212412';
    $appointment->appointment_patient = '2026-12-11';
    $appointment->appointment = '2026-12-12 14:30:00';
    $appointment->type = 'مؤكد';
    $appointment->notes = 'Follow-up visit';
    $appointment->save();

    $this->actingAs($admin, 'admin')
        ->get(route('dashboard.admin'))
        ->assertOk()
        ->assertSee('Ahmed Abdelaamie')
        ->assertSee($doctor->name)
        ->assertSee('General Medicine')
        ->assertSee('11/12/2026')
        ->assertSee('12/12/2026 02:30 PM')
        ->assertSee('Follow-up visit');
});
