<?php

namespace App\Actions\Role;

use App\Models\Role;

class GetRole
{
    public function handle(Role $role)
    {
        return $role;
    }
}
