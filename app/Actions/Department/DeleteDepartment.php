<?php

namespace App\Actions\Department;

use App\Models\Department;

class DeleteDepartment
{
    public function handle(Department $department)
    {
        return $department->delete();
    }
}
