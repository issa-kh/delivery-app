<?php

namespace App\Providers;

use App\Models\Restaurant;
use Illuminate\Contracts\View\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        view()->composer('layouts.app', function ($view) {
            $restaurant = Restaurant::first();
           
                
                $view->with([
                    'logo' => $restaurant ? $restaurant->logo : 'storage/logo.png',
                    'restaurantName' => $restaurant ? $restaurant->name : 'Delevery app'
                ]);
            
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
