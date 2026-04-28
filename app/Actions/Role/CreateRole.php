<?php

namespace App\Actions\Role;

use App\Models\Role;

class CreateRole
{
    public function handle(array $data): Role
    {
        return Role::create($data);
    }
}
