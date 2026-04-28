<?php

namespace App\Actions\Role;

use App\Models\Role;

class GetAllRoles
{
    public function handle()
    {
        return Role::all();
    }
}
