<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UserSeeder::class,
            AdminTableSeeder::class,
            // AppointmentSeeder::class,
            SectionTableSeeder::class,
            DoctorTableSeeder::class,
            IamgeTableSeeder::class,
            PatientTableSeeder::class,
            ServiceTableSeeder::class,
            RayEmployeeTableSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
