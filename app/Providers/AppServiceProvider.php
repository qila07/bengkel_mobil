<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Carousel;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('be.layout', function ($view) {
            $carousel = Carousel::all();
            $view->with('carousel', $carousel);
    });

    }
}
