<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
            // Admin Gates
        Gate::define('manage-users', function ($user) {
            return $user->hasPermission('manage-users');
            // Sirf super_admin → manage users
        });

        Gate::define('manage-vendors', function ($user) {
            return $user->hasPermission('manage-vendors');
            // Sirf super_admin → approve/ban vendors
        });

        // Vendor Gates
        Gate::define('manage-products', function ($user) {
            return $user->hasPermission('manage-products');
            // Vendor → apne products manage kare
        });

        Gate::define('manage-orders', function ($user) {
            return $user->hasPermission('manage-orders');
            // Vendor → apne orders manage kare
        });

        // Customer Gates
        Gate::define('place-order', function ($user) {
            return $user->hasPermission('place-order');
            // Customer → order place kare
        });

        Gate::define('write-review', function ($user) {
            return $user->hasPermission('write-review');
            // Customer → review likhe
        });

        // Delivery Gates
        Gate::define('update-delivery', function ($user) {
            return $user->hasPermission('update-delivery');
            // Delivery boy → status update kare
        });
    }
}
