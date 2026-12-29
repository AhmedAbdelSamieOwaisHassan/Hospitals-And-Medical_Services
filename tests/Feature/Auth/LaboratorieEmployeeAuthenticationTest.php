<?php

use App\Models\LaboratorieEmployee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

test('laboratorie employees can authenticate with valid credentials', function () {
    $employee = LaboratorieEmployee::create([
        'name' => 'Laboratorie Employee',
        'email' => 'laboratorie.employee@example.test',
        'password' => Hash::make('secure-password'),
    ]);

    $response = $this->post(route('login.laboratorie_employee', absolute: false), [
        'email' => $employee->email,
        'password' => 'secure-password',
    ]);

    $this->assertAuthenticatedAs($employee, 'laboratorie_employee');
    $response->assertRedirect(route('dashboard.laboratorie_employee', absolute: false));
});

test('laboratorie employees with invalid credentials receive a validation error', function () {
    $employee = LaboratorieEmployee::create([
        'name' => 'Laboratorie Employee',
        'email' => 'laboratorie.employee@example.test',
        'password' => Hash::make('secure-password'),
    ]);

    $this->post(route('login.laboratorie_employee', absolute: false), [
        'email' => $employee->email,
        'password' => 'incorrect-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest('laboratorie_employee');
});

test('laboratorie employee invoice links have registered routes', function () {
    expect(Route::has('invoices_laboratorie_employee.index'))->toBeTrue()
        ->and(Route::has('completed_invoices_laboratorie_employee'))->toBeTrue();
});
