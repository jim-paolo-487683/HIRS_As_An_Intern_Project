<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
      
    }

    public function show($role) 
    {
        $roles_feature_permissions = Role::findOrFail($role);

        return response()->json($roles_feature_permissions);
    }
}

