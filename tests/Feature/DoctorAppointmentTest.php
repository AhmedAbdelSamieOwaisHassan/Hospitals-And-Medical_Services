<?php

use App\Models\Appointment;
use App\Models\Admin;
use App\Models\Doctor;
use App\Models\Section;
use App\Repository\Doctors\DoctorRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

test('doctor creation stores selected appointments in the pivot table', function () {
    $section = new Section();
    $section->name = 'General Medicine';
    $section->save();

    $existingDoctor = Doctor::factory()->create([
        'section_id' => $section->id,
    ]);

    $appointment = new Appointment();
    $appointment->doctor_id = $existingDoctor->id;
    $appointment->section_id = $section->id;
    $appointment->email = 'availability@example.test';
    $appointment->phone = '123456789';
    $appointment->setBaseName('Saturday');
    $appointment->save();

    $request = Request::create('/Doctors', 'POST', [
        'name' => 'Dr Example',
        'email' => 'doctor@example.test',
        'password' => 'secure-password',
        'phone' => '123456789',
        'number_of_statements' => 5,
        'section_id' => $section->id,
        'appointments' => [$appointment->id],
        'bio_ar' => 'نبذة عن الطبيب',
        'bio_en' => 'Doctor biography',
        'availability_ar' => 'السبت من 9 صباحًا إلى 5 مساءً',
        'availability_en' => 'Saturday, 9 AM to 5 PM',
    ]);

    $response = app(DoctorRepository::class)->store($request);
    expect($response->getSession()->get('errors'))->toBeNull();

    $doctor = Doctor::where('email', 'doctor@example.test')->firstOrFail();

    expect($doctor->doctorappointments()->whereKey($appointment->id)->exists())->toBeTrue();
    $this->assertDatabaseHas('doctor_translations', [
        'doctor_id' => $doctor->id,
        'name' => 'Dr Example',
        'bio' => 'نبذة عن الطبيب',
        'availability' => 'السبت من 9 صباحًا إلى 5 مساءً',
    ]);
    $this->assertDatabaseHas('doctor_translations', [
        'doctor_id' => $doctor->id,
        'locale' => 'en',
        'bio' => 'Doctor biography',
        'availability' => 'Saturday, 9 AM to 5 PM',
    ]);
});

test('admin can update a doctor password without sending doctor profile fields', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'password-admin@example.test',
        'password' => Hash::make('admin-password'),
    ]);

    $section = Section::create(['name' => 'General Medicine']);
    $doctor = Doctor::factory()->create([
        'section_id' => $section->id,
    ]);

    $this->actingAs($admin, 'admin')
        ->post(route('update_password'), [
            'id' => $doctor->id,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect(Hash::check('new-secure-password', $doctor->fresh()->password))->toBeTrue();
});
