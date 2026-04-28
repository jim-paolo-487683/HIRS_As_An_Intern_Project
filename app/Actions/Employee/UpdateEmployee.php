<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class UpdateEmployee
{
    public function handle($id, array $data): Employee
    {
        $employee = Employee::findOr($id);
        $employee->update($data);
        return $employee;
    }
}
