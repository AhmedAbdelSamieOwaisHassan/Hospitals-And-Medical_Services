<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::query()->delete();

        $services = [
            [
                'ar' => ['name' => 'كشف'],
                'en' => ['name' => 'Checkup'],
            ],
        ];

        foreach ($services as $translations) {
            $service = Service::create([
                'price' => 500,
                'status' => 1,
            ]);

            foreach ($translations as $locale => $translation) {
                $service->translateOrNew($locale)->name = $translation['name'];
            }

            $service->save();
        }
    }
}
