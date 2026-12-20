<?php

use App\Models\RayEmployee;
use Illuminate\Support\Facades\Hash;

test('ray employees can authenticate with valid credentials', function () {
    $employee = RayEmployee::create([
        'name' => 'Ray Employee',
        'email' => 'ray.employee@example.test',
        'password' => Hash::make('secure-password'),
    ]);

    $response = $this->withSession([
        'url.intended' => route('login.RayEmployee', absolute: false),
    ])->post(route('login.RayEmployee.store', absolute: false), [
        'email' => $employee->email,
        'password' => 'secure-password',
    ]);

    $this->assertAuthenticatedAs($employee, 'ray_employee');
    $response->assertRedirect(route('dashboard.ray_employee', absolute: false));
});

test('ray employees with invalid credentials receive a validation error', function () {
    $employee = RayEmployee::create([
        'name' => 'Ray Employee',
        'email' => 'ray.employee@example.test',
        'password' => Hash::make('secure-password'),
    ]);

    $this->post(route('login.RayEmployee.store', absolute: false), [
        'email' => $employee->email,
        'password' => 'incorrect-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest('ray_employee');
});

test('ray employees can log out', function () {
    $employee = RayEmployee::create([
        'name' => 'Ray Employee',
        'email' => 'ray.employee@example.test',
        'password' => Hash::make('secure-password'),
    ]);

    $this->actingAs($employee, 'ray_employee')
        ->post(route('logout.ray_employee', absolute: false))
        ->assertRedirect('/');

    $this->assertGuest('ray_employee');
});
