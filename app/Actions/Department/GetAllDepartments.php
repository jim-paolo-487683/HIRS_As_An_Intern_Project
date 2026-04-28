<?php

namespace App\Actions\Department;

use App\Models\Department;

class GetAllDepartments
{
    public function handle()
    {
        return Department::all();
    }
}
