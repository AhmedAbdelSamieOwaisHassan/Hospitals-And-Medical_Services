<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;

test('public doctor directory shows active doctors and their profile links', function () {
    $section = new Section();
    $section->name = 'Cardiology';
    $section->save();

    $doctor = Doctor::factory()->create([
        'section_id' => $section->id,
        'status' => 1,
    ]);

    foreach ([
        'ar' => ['name' => 'د. سلمى', 'bio' => 'خبرة في أمراض القلب'],
        'en' => ['name' => 'Dr Salma', 'bio' => 'Cardiology specialist'],
    ] as $locale => $attributes) {
        $translation = $doctor->translateOrNew($locale);
        $translation->name = $attributes['name'];
        $translation->bio = $attributes['bio'];
    }
    $doctor->save();

    $inactiveDoctor = Doctor::factory()->create([
        'section_id' => $section->id,
        'status' => 0,
    ]);

    $this->get(route('website.doctors'))
        ->assertOk()
        ->assertSee('ما نقوم به فعلاً؟')
        ->assertSee('د. سلمى')
        ->assertSee('Cardiology')
        ->assertSee('خبرة في أمراض القلب')
        ->assertSee(route('website.doctors.show', $doctor), false)
        ->assertDontSee($inactiveDoctor->name);
});

test('doctor directory uses the website pagination style', function () {
    $section = new Section();
    $section->name = 'General Medicine';
    $section->save();

    Doctor::factory()->count(13)->create([
        'section_id' => $section->id,
        'status' => 1,
    ]);

    $this->get(route('website.doctors'))
        ->assertOk()
        ->assertSee('class="pagination"', false)
        ->assertSee('page=2', false);
});

test('doctor details show work schedule and upcoming bookings without patient information', function () {
    $section = new Section();
    $section->name = 'Cardiology';
    $section->save();

    $doctor = Doctor::factory()->create([
        'section_id' => $section->id,
        'status' => 1,
    ]);

    foreach ([
        'ar' => ['name' => 'د. سلمى', 'bio' => 'نبذة عربية', 'availability' => 'من السبت إلى الأربعاء، 9 صباحًا إلى 5 مساءً'],
        'en' => ['name' => 'Dr Salma', 'bio' => 'English profile', 'availability' => 'Saturday to Wednesday, 9 AM to 5 PM'],
    ] as $locale => $attributes) {
        $translation = $doctor->translateOrNew($locale);
        $translation->name = $attributes['name'];
        $translation->bio = $attributes['bio'];
        $translation->availability = $attributes['availability'];
    }
    $doctor->save();

    $availability = new Appointment();
    $availability->doctor_id = $doctor->id;
    $availability->section_id = $section->id;
    $availability->email = 'availability@example.test';
    $availability->phone = '0000000000';
    $availability->type = 'غير مؤكد';
    $availability->setBaseName('Saturday');
    $availability->translateOrNew('ar')->name = 'السبت';
    $availability->translateOrNew('en')->name = 'Saturday';
    $availability->save();
    $doctor->doctorappointments()->attach($availability->id);

    $booking = new Appointment();
    $booking->doctor_id = $doctor->id;
    $booking->section_id = $section->id;
    $booking->email = 'patient-private@example.test';
    $booking->phone = '1111111111';
    $booking->type = 'مؤكد';
    $booking->appointment = now()->addDay()->setTime(14, 30)->toDateTimeString();
    $booking->setBaseName('Confidential Patient');
    $booking->save();

    $this->get(route('website.doctors.show', $doctor))
        ->assertOk()
        ->assertSee('د. سلمى')
        ->assertSee('نبذة عربية')
        ->assertSee('من السبت إلى الأربعاء، 9 صباحًا إلى 5 مساءً')
        ->assertSee('السبت')
        ->assertSee(now()->addDay()->setTime(14, 30)->format('Y-m-d h:i A'))
        ->assertDontSee('Confidential Patient')
        ->assertDontSee('patient-private@example.test')
        ->assertDontSee('1111111111');
});
