<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admins')->delete();

        DB::table('admins')->insert([
            'name' => 'احمد عبد السميع',
            'email' => 'Ahmed_Admin@gmail.com',
            'password' => Hash::make('ahmed123456789'),
        ]);
    }
}
