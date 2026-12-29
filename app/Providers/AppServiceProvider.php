<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Livewire::setUpdateRoute(function ($handle, $path) {
        //     return Route::post('/custom'.$path, $handle)
        //         ->middleware(['web', 'auth']);
        // });
    }
}
