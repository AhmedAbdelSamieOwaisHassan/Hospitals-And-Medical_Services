<?php

namespace Database\Seeders;

use App\Models\RayEmployee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RayEmployeeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RayEmployee::query()->delete();

        $employees = [
            [
                'name' => 'محمد السيد',
                'email' => 'm@yahoo.com',
                'password' => '12345678',
            ],
        ];

        foreach ($employees as $employeeData) {
            $employee = new RayEmployee();
            $employee->name = $employeeData['name'];
            $employee->email = $employeeData['email'];
            $employee->password = Hash::make($employeeData['password']);
            $employee->save();
        }
    }
}
