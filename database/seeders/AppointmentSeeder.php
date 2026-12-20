<?php

namespace Database\Seeders;

use App\Models\Appointment;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        Appointment::query()->delete();

        $appointments = [
            [
                'ar' => ['name' => 'السبت'],
                'en' => ['name' => 'Saturday'],
            ],
            [
                'ar' => ['name' => 'الأحد'],
                'en' => ['name' => 'Sunday'],
            ],
            [
                'ar' => ['name' => 'الإثنين'],
                'en' => ['name' => 'Monday'],
            ],
            [
                'ar' => ['name' => 'الثلاثاء'],
                'en' => ['name' => 'Tuesday'],
            ],
            [
                'ar' => ['name' => 'الأربعاء'],
                'en' => ['name' => 'Wednesday'],
            ],
            [
                'ar' => ['name' => 'الخميس'],
                'en' => ['name' => 'Thursday'],
            ],
            [
                'ar' => ['name' => 'الجمعة'],
                'en' => ['name' => 'Friday'],
            ],
        ];

        foreach ($appointments as $appointment) {
            $appointmentModel = Appointment::create();

            foreach ($appointment as $locale => $translation) {
                $appointmentModel->translateOrNew($locale)->name = $translation['name'];
            }

            $appointmentModel->save();
        }
    }
}
