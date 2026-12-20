<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorTableSeeder extends Seeder
{
    public function run(): void
    {
        Doctor::factory()->count(20)->create();
        // $Appointments = Appointment::all();
        // Doctor::all()->each(function ($doctor) use ($Appointments) {
        //     $doctor->doctorappointments()->attach(
        //         $Appointments->random(rand(1, 7))->pluck('id')->toArray()
        //     );
        // });
        // foreach ($doctors as $doctor) {
        //     $Appointments = Appointment::all()->random()->id;
        //     $doctor->doctorappointments()->attach($Appointments);
        // }

        // $Appointments = Appointment::all()->random()->id;
        // // $doctor->doctorappointments()->attach($Appointments->id);
    }
}
