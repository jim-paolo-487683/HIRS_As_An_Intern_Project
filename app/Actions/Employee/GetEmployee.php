<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class GetEmployee
{
    public function handle($id): Employee
    {
        return Employee::findOr($id);
    }
}
