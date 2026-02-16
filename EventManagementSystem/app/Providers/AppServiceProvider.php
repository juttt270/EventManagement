<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Event;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        View::composer('Partial.Website.header', function ($view) {
            $view->with('eventCategories', Event::distinct()->pluck('category'));
        });
    }
}