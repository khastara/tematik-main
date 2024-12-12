<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Auth;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $permissions = \App\Models\Permission::pluck('title')->toArray();
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user(),
                'can' => $request->user()?->loadMissing('roles.permissions')
                ->roles->flatMap(function ($role) {
                    return $role->permissions;
                })->map(function ($permission) {
                    return [$permission['title'] => Auth::user()->can($permission['title'])];
                })->collapse()->all(),
                'permissions' => $permissions,
            ],
            'appName' => env('APP_NAME', 'Default App Name'),
            'year' => now()->year,
            'location' => $request->url(),
            'query' => $request->query()
        ]);
    }
}
