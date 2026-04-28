<?php

namespace App\Actions\Department;

use App\Models\Department;

class UpdateDepartment
{
    public function handle(Department $department, array $data)
    {
        return $department->update($data);
    }
}
