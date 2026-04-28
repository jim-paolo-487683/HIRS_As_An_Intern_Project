<?php

namespace App\Observers;

use App\Models\Employee;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class EmployeeObserver
{


    /**
     * Handle the Employee "creating" event.
     * This fires BEFORE the record is saved to the database.
     */
    public function creating(Employee $employee): void
    {
        if (!$employee->employee_id) {
            $year = now()->format('Y');
            $orgId = Session::get('active_organization_id');

            // 1. Fetch the organization to get its code
            // We use find() because the session usually stores the primary key (uuid)
            $org = Organization::where('uuid', $orgId)->first();

            // Fallback to 'EMP' if no code is found, but normally this should be $org->code
            $prefix = $org->code ?? 'EMP';

            // 2. Find the last employee in THIS organization with THIS prefix
            // We look specifically for IDs starting with "CODE-YYYY-"
            $lastInOrg = Employee::withoutGlobalScopes()
                ->whereHas('positions.unit', function ($q) use ($orgId) {
                    $q->where('organization_id', $orgId);
                })
                ->where('employee_id', 'like', "{$prefix}-{$year}-%")
                ->orderBy('employee_id', 'desc')
                ->first();

            // 3. Extract the sequence number
            // If the ID is "BRIDGE-2026-00042", we grab the "00042" part
            if ($lastInOrg) {
                $parts = explode('-', $lastInOrg->employee_id);
                $lastNumber = (int) end($parts);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            // 4. Final Format: BRIDGE-2026-00001
            $employee->employee_id = sprintf('%s-%s-%05d', $prefix, $year, $nextNumber);
        }
    }

    /**
     * Generate a unique, sequential Employee ID
     * Format: EMP-2026-00001
     */
    protected function generateEmployeeId(): string
    {
        return DB::transaction(function () {
            $year = Carbon::now()->format('Y');
            $prefix = 'EMP';

            // We look for the highest ID currently in the system to determine the next sequence
            // lockForUpdate prevents other processes from generating the same ID simultaneously
            $lastEmployee = Employee::where('employee_id', 'like', "{$prefix}-{$year}-%")
                ->lockForUpdate()
                ->orderBy('employee_id', 'desc')
                ->first();

            if (!$lastEmployee) {
                $nextNumber = 1;
            } else {
                // Extract the number from the end of the string (e.g., "00042" -> 42)
                $parts = explode('-', $lastEmployee->employee_id);
                $lastNumber = (int) end($parts);
                $nextNumber = $lastNumber + 1;
            }

            // Return formatted string: EMP-2026-00001
            return sprintf('%s-%s-%05d', $prefix, $year, $nextNumber);
        });
    }




    /**
     * Handle the Employee "created" event.
     */
    public function created(Employee $employee): void
    {
        //
    }

    /**
     * Handle the Employee "updated" event.
     */
    public function updated(Employee $employee): void
    {
        //
    }

    /**
     * Handle the Employee "deleted" event.
     */
    public function deleted(Employee $employee): void
    {
        //
    }

    /**
     * Handle the Employee "restored" event.
     */
    public function restored(Employee $employee): void
    {
        //
    }

    /**
     * Handle the Employee "force deleted" event.
     */
    public function forceDeleted(Employee $employee): void
    {
        //
    }
}
