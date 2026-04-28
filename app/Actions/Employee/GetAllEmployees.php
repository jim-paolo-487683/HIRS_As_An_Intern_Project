<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class GetAllEmployees
{
    public function handle()
    {
        return Employee::all();
    }
}
