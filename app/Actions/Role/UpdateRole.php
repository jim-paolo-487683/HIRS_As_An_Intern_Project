<?php

namespace App\Actions\Role;

use App\Models\Role;

class UpdateRole
{
    public function handle(Role $role, array $data)
    {
        return $role->update($data);
    }
}
