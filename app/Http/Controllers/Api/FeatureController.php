<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Feature;

class FeatureController
{
    public function index()
    {
        return response()->json(Feature::all());
    }

    public function show($uuid)
    {
        
    }
}
