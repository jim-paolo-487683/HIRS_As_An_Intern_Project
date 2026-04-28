<?php

namespace App\Actions\Department;

use App\Models\Department;

class GetDepartment
{
    public function handle(Department $department)
    {
        return $department;
    }
}
