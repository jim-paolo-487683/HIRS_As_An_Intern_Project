<?php

namespace App\Services;

use App\Models\User;
use App\Models\OrganizationalUnit;
use App\Models\Role;

class UserService
{
    public function __construct()
    {
        //
    }

    public function assignToAllUnits() 
    {
        $units = OrganizationalUnit::all();
    }
}
