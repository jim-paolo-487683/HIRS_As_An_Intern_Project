<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\Organization;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        [$message, $author] = str(Inspiring::quotes()->random())->explode('-');

        $user = $request->user();

        if ($user) {
            // Eager load roles + features + permissions
            $user->load([
                'roles.app_features',
                'roles.app_permissions',
            ]);

            // Build user_features
            $userFeatures = $user->roles
                ->flatMap(function ($role) {
                    return $role->app_features->map(function ($feature) use ($role) {
                        $permissions = $role->app_permissions
                            ->where('pivot.feature_id', $feature->uuid)
                            ->pluck('tag')
                            ->unique()
                            ->values();

                        return [
                            'uuid'        => $feature->uuid,
                            'tag'         => $feature->tag,
                            'name'        => $feature->name,
                            'permissions' => $permissions,
                        ];
                    });
                })
                ->groupBy('uuid')
                ->map(function ($grouped) {
                    return [
                        'id'          => $grouped->first()['uuid'],
                        'tag'         => $grouped->first()['tag'],
                        'name'        => $grouped->first()['name'],
                        'permissions' => $grouped
                            ->pluck('permissions')
                            ->flatten()
                            ->unique()
                            ->values(),
                    ];
                })
                ->values();
        } else {
            $userFeatures = collect();
        }

        // dd($userFeatures);

        // Organizations
        $organizations = Organization::select(
            'uuid',
            'name',
            'code',
            'is_active'
        )->get();

        $hasEmployeeInActiveOrg = false;

        if ($user && session()->has('active_organization_id')) {

            $activeOrg = session('active_organization_id');

            $hasEmployeeInActiveOrg = \App\Models\Employee::withoutGlobalScopes()
                ->where('uuid', $user->employee_id)
                ->where(function ($query) use ($activeOrg) {

                    $query->whereHas('shift', function ($q) use ($activeOrg) {
                        $q->where('organization_id', $activeOrg);
                    })
                        ->orWhereHas('positions.unit', function ($q) use ($activeOrg) {
                            $q->where('organization_id', $activeOrg);
                        });
                })
                ->exists();
        }

        return [
            ...parent::share($request),

            'name' => config('app.name'),

            'quote' => [
                'message' => trim($message),
                'author'  => trim($author),
            ],

            'auth' => [
                'user' => $user
                    ? [
                        ...$user->toArray(),
                        'user_features' => $userFeatures,
                    ]
                    : null,

                'active_organization_id' => $request->session()->get('active_organization_id'),

                'has_employee_in_active_org' => $hasEmployeeInActiveOrg,

                // Optional: flattened permissions if needed
                'permissions' => $userFeatures->flatMap(function ($feature) {
                    return collect($feature['permissions'])->map(function ($perm) use ($feature) {
                        return [
                            'feature' => $feature['tag'],
                            'action'  => $perm,
                        ];
                    });
                })->values(),
            ],

            'organizations' => $organizations,

            'sidebarOpen' => ! $request->hasCookie('sidebar_state')
                || $request->cookie('sidebar_state') === 'true',

            'flash' => [
                'message' => fn() => $request->session()->get('message'),
            ],
        ];
    }
}
