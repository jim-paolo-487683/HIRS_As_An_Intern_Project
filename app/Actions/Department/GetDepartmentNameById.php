<?php

namespace App\Actions\Department;

use App\Models\Department;

class GetDepartmentNameById
{
    public function handle($id)
    {
        $department = Department::findOrFail($id);
        return $department->department_name;
    }
}
