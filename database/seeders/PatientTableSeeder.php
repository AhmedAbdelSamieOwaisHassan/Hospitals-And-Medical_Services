<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PatientTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = [
            [
                'translations' => [
                    'ar' => ['name' => 'محمد السيد', 'Address' => 'القاهرة'],
                    'en' => ['name' => 'Mohamed Elsayed', 'Address' => 'Cairo'],
                ],
                'email' => 'patient@yahoo.com',
                'password' => Hash::make('12345678'),
                'Date_Birth' => '1988-12-01',
                'Phone' => '123456789',
                'Gender' => 1,
                'Blood_Group' => 'A+',
            ],
        ];

        foreach ($patients as $patientData) {
            User::query()->updateOrCreate(
                ['email' => $patientData['email']],
                [
                    'name' => $patientData['translations']['ar']['name'],
                    'password' => $patientData['password'],
                ],
            );

            $patient = Patient::query()->firstOrNew([
                'email' => $patientData['email'],
            ]);
            $patient->email = $patientData['email'];
            $patient->password = $patientData['password'];
            $patient->Date_Birth = $patientData['Date_Birth'];
            $patient->Phone = $patientData['Phone'];
            $patient->Gender = $patientData['Gender'];
            $patient->Blood_Group = $patientData['Blood_Group'];

            foreach ($patientData['translations'] as $locale => $translation) {
                $patient->translateOrNew($locale)->name = $translation['name'];
                $patient->translateOrNew($locale)->Address = $translation['Address'];
            }

            $patient->save();
        }
    }
}
