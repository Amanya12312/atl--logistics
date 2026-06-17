<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share featured categories with all views
        View::composer('*', function ($view) {
            $featuredCategories = Category::whereNull('parent_id')
                ->whereIn('name', [
                    'Электроника',
                    'Одежда и обувь',
                    'Дом и сад',
                    'Бытовая техника',
                    'Красота и здоровье'
                ])
                ->get();
            
            $view->with('featuredCategories', $featuredCategories);
        });
    }
}
