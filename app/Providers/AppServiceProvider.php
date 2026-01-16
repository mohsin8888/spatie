<?php

namespace App\Providers;
use Illuminate\Support\Facades\Gate;
use App\Models\Product;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Observers\UserObserver;
use App\Policies\ProductPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
      protected $policies = [
        Product::class => ProductPolicy::class, // ✅ correct place
    ];
    public function register(): void
    {
       
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
               
     User::observe(UserObserver::class);
     
    }
}
