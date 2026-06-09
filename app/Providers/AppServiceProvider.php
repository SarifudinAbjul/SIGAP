<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        // User
        Gate::define('manage_users', function ($user) {
            return $user->hasAnyPermission(['show-users', 'create-users', 'update-users', 'detail-users', 'delete-users']);
        });

        // Role
        Gate::define('manage_roles', function ($user) {
            return $user->hasAnyPermission(['show-roles', 'create-roles', 'update-roles', 'detail-roles', 'delete-roles']);
        });
    }
}
