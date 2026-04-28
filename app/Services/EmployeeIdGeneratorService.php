<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Facades\Session;
use App\Models\Organization;
use App\Models\Shift;

/**
 * Class EmployeeIdGeneratorService.
 */
class EmployeeIdGeneratorService
{
    public function __construct()
    {
        //
    }

    public function generateEmployeeId($shift_id): string
    {
        $year = now()->format('Y');
       
        // Get the shift
        $shift = Shift::withoutGlobalScopes()->find($shift_id);
        
        // Get Organization code and id by shift
        $org_code = $shift->organization->code;
        
        // $org_id = $shift->organization->uuid;
        
        // Find the last employee in this organization with this prefix
        $last_employee_in_this_org = Employee::withoutGlobalScopes()
            // ->whereHas('positions.unit', function ($q) use ($org_id){
            //     $q->where('organization_id', $org_id);
            // })
            ->where('employee_id', 'like', "{$org_code}-{$year}-%")
            ->orderBy('employee_id', 'desc')
            ->first();
        // dd($last_employee_in_this_org);
        if ($last_employee_in_this_org) {
            $parts = explode('-', $last_employee_in_this_org->employee_id);
            $last_number = (int) end($parts);
            $next_number = $last_number + 1;
        } else {
            $next_number = 1;
        }

        // dd(sprintf('%s-%s-%05d', $orgCode, $year, $next_number));
        // Employee ID final format: BRIDGE-2026-00001
        return sprintf('%s-%s-%05d', $org_code, $year, $next_number);
    }

}
