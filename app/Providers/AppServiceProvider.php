<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    protected function registerUserAccessToGates()
    {
        try {
            foreach (\App\Models\Permission::pluck('title') as $permission) {
                Gate::define($permission, function ($user) use ($permission) {
                    return $user->roles()->whereHas('permissions', function ($q) use ($permission) {
                        $q->where('title', $permission);
                    })->count() > 0;
                });
            }
        } catch (\Exception $e) {
            info('registerUserAccessToGates: Database not found or not yet migrated. Ignoring user permissions while booting app.');
        }
    }

    protected function redirectTo($request)
    {
        if ($request->expectsJson()) {
            return null; // Return a 401 response for JSON requests
        }
    
        if ($request->inertia()) {
            return route('dashboard'); // Handle Inertia redirect
        }
    
        return route('login');
    }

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
        $this->registerUserAccessToGates();
    }
}
