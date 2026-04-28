<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Module;
use Inertia\Inertia;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $roles = Role::with(['permissions' => function ($q) {
            $q->select('permissions.uuid', 'permissions.code', 'permissions.name');
        }])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Important: preserves query parameters

        $modules = Module::select('uuid', 'code', 'name', 'description')->get();

        return Inertia::render('Roles', [
            'roles'   => $roles,
            'modules' => $modules,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }
}

