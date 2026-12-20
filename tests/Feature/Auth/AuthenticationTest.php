<?php

use App\Models\Admin;
use App\Models\Doctor;
use App\Models\User;
use Database\Seeders\PatientTableSeeder;
use Database\Seeders\SectionTableSeeder;
use Illuminate\Support\Facades\Hash;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

// test('authenticated users can view the dashboard', function () {
//     $user = User::factory()->create();

//     $this->actingAs($user)
//         ->get('/dashboard')
//         ->assertOk()
//         ->assertSee("You're logged in!");
// });
test('authenticated users can view the user dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user, 'web')
        ->get(route('dashboard.user', absolute: false))
        ->assertOk();
});

test('authenticated users can view the user dashboard navigation', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard/user')
        ->assertOk()
        ->assertSee('Dashboard');
});

test('web users see the patient sidebar', function () {
    $user = User::factory()->create();
    app()->setLocale('ar');

    $this->actingAs($user)
        ->view('Dashboard.layouts.main-sidebar')
        ->assertSee('خدمات المريض');
});

// test('guests are redirected to login when visiting the dashboard', function () {
//     $this->get('/dashboard')
//         ->assertRedirect('/login');
// });
test('guests are redirected to login when visiting the user dashboard', function () {
    $this->get(route('dashboard.user', absolute: false))
        ->assertRedirect('/login');
});

test('guests are redirected to the admin login when visiting the admin dashboard', function () {
    $this->get(route('dashboard.admin', absolute: false))
        ->assertRedirect(route('login.admin', absolute: false));
});
// test('guests are redirected to login when visiting the admin dashboard', function () {
//     $this->get('/Dashboard_Admin')
//         ->assertRedirect('/login');
// });

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard.user', absolute: false));
});

test('patient seed credentials can authenticate through the user login', function () {
    $this->seed(PatientTableSeeder::class);

    $response = $this->post('/login', [
        'email' => 'patient@yahoo.com',
        'password' => '12345678',
    ]);

    $this->assertAuthenticatedAs(User::where('email', 'patient@yahoo.com')->first(), 'web');
    $response->assertRedirect(route('dashboard.user', absolute: false));
});

test('admins can authenticate using the admin login form', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => Hash::make('admin-password'),
    ]);

    $response = $this->post(route('admin.login.store', absolute: false), [
        'email' => $admin->email,
        'password' => 'admin-password',
    ]);

    $this->assertAuthenticatedAs($admin, 'admin');
    $response->assertRedirect(route('dashboard.admin', absolute: false));
});
// test('admins can see the sections link in the sidebar', function () {
//     $admin = Admin::create([
//         'name' => 'Admin User',
//         'email' => 'admin@example.com',
//         'password' => Hash::make('admin-password'),
//     ]);

//     app()->setLocale('ar');

//     $this->actingAs($admin, 'admin')
//         ->view('Dashboard.layouts.main-sidebar.admin-sidebar-main')
//         ->assertSee(route('sections.index', absolute: false))
//         ->assertSee(__('main-sidebar_trans.view_all'));
// });

test('admins can view the doctors list', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'doctors-list-admin@example.com',
        'password' => Hash::make('admin-password'),
    ]);

    $this->withoutMiddleware([
        LocaleSessionRedirect::class,
        LaravelLocalizationRedirectFilter::class,
        LaravelLocalizationViewPath::class,
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('Doctors.index', absolute: false))
        ->assertOk()
        ->assertViewIs('Dashboard.Doctors.index');
});

test('guests are redirected to the admin login from the doctors list', function () {
    $this->withoutMiddleware([
        LocaleSessionRedirect::class,
        LaravelLocalizationRedirectFilter::class,
        LaravelLocalizationViewPath::class,
    ])->get(route('Doctors.index', absolute: false))
        ->assertRedirect(route('login.admin', absolute: false));
});

// test('admins can see the sections link in the sidebar', function () {
//     $admin = Admin::create([
//         'name' => 'Admin User',
//         'email' => 'admin@example.com',
//         'password' => Hash::make('admin-password'),
//     ]);

//     $this->actingAs($admin, 'admin')
//         ->view('Dashboard.layouts.main-sidebar.admin-sidebar-main')
//         ->assertSee(route('sections.index', absolute: false))
//         ->assertSee(__('main-sidebar_trans.view_all'));
// });
test('admins can see the sections link in the sidebar', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => Hash::make('admin-password'),
    ]);

    app()->setLocale('ar');

    $this->actingAs($admin, 'admin')
        ->view('Dashboard.layouts.main-sidebar.admin-sidebar-main')
        ->assertSee(route('Sections.index', absolute: false))
        ->assertSee(__('main-sidebar_trans.view_all'));
});
test('doctor list renders its password and status forms', function () {
    $admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'doctor-list-admin@example.com',
        'password' => Hash::make('admin-password'),
    ]);

    $this->seed(SectionTableSeeder::class);
    $doctor = Doctor::factory()->create();

    $this->withViewErrors([])
        ->actingAs($admin, 'admin')
        ->view('Dashboard.Doctors.index', ['doctors' => collect([$doctor])])
        ->assertSee(route('update_password', absolute: false))
        ->assertSee(route('update_status', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
