<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(function (Request $request) {
            $route = $request->route();
            $middlewareNames = $route ? $route->gatherMiddleware() : [];

            if (in_array('auth:doctor', $middlewareNames, true)) {
                return route('login.doctor');
            }

            if (in_array('auth:admin', $middlewareNames, true)) {
                return route('login.admin');
            }
            if (in_array('auth:patient', $middlewareNames, true)) {
                return route('login.patient');
            }
            if (in_array('auth:ray_employee', $middlewareNames, true)) {
                return route('login.RayEmployee');
            }
            if (in_array('auth:laboratorie_employee', $middlewareNames, true)) {
                return route('login.LaboratorieEmployee');
            }

            return route('login');
        });

        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->user('admin')) {
                return route('dashboard.admin');
            }

            if ($request->user('doctor')) {
                return route('dashboard.doctor');
            }
            if ($request->user('patient')) {
                return route('dashboard.patient');
            }
            if ($request->user('ray_employee')) {
                return route('dashboard.ray_employee');
            }
            if ($request->user('laboratorie_employee')) {
                return route('dashboard.laboratorie_employee');
            }
            if ($request->user('web')) {
                return route('dashboard.user');
            }

            return route('dashboard.user');
        });

        $middleware->alias([
            'localize' => Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect' => Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect' => Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath' => Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
    })->create();
