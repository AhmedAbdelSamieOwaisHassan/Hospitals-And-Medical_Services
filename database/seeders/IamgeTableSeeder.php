<?php

namespace Database\Seeders;

use App\Models\Image;
use Illuminate\Database\Seeder;

class IamgeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Image::factory()->count(20)->create();
    }
}
