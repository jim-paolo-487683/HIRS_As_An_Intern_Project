<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MyInfoController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load([
           
            'employee.position',
            'employee.shift'
        ]);

        return Inertia::render('MyInfo', [
            'user' => $user,
        ]);
    } 
}

// this is the current index of MyRequestController since normal employees also a user - so to get their uuid it needss to the employee 