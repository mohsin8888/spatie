<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Product;
use App\Policies\ProductPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     */
    protected $policies = [
        Product::class => ProductPolicy::class, // Product model ke liye policy
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function register(): void
    {
        // Yaha kuch nahi likhna
    }

    /**
     * Bootstrap any authentication / authorization services.
     */
    public function boot(): void
    {
        // Policies ko register karo
        $this->registerPolicies();

        // Gates define kar sakte ho
        Gate::define('update-product', function ($user, Product $product) {
            return $user->id === $product->user_id;
        });

        Gate::define('delete-product', function ($user, Product $product) {
            return $user->id === $product->user_id;
        });
    }
}
