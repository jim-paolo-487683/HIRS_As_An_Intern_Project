<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\RequestApproval;
use App\Models\RequestRejections;
use App\Models\TypeOfLeave;
use App\Models\ApprovalChain;
use App\Models\Position;

class LeaveRequest extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [

        'employee_id',
        'approval_chain_id',
        'type_of_leave_id',
        'position_id',
        'purpose_of_leave',
        'start_date',
        'end_date',
        'date_filed'
        
    ];

    protected $casts = [
        'date_from' => 'date',
        'date_to' => 'date',
        'submitted_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'uuid');
    }

    public function approvals()
    {
        return $this->morphMany(RequestApproval::class, 'approvable');
    }

    public function rejection()
    {
        return $this->morphOne(RequestRejections::class, 'rejectable');
    }

    public function type_of_leave()
    {
        return $this->belongsTo(TypeOfLeave::class, 'type_of_leave_id', 'uuid');
    }

    public function approval_chain()
    {
        return $this->belongsTo(ApprovalChain::class, 'approval_chain_id', 'uuid');
    }

    /**
     * CORE LOGIC: Determine the next required step.
     * Returns: ApprovalStep object OR string 'completed' OR string 'rejected'
     */

    public function getNextStepAttribute()
    {
        if ($this->rejection) {

            $steps = $this->approval_chain->steps;
            $approved_count = $this->approvals->count();

            $index = max($approved_count, 0);

            return [
                'status' => 'rejected',
                'rejector_role_name' => $steps[$index]];
        }

        // Get all steps sorted by level (1, 2, 3...)
        // Use the relationship to fetch steps
        $steps = $this->approval_chain->steps;

        // Count how many approvals we already have
        $approved_count = $this->approvals->count();
        
        // If we have fewer approvals than steps, the next step is the one at index $approvedCount
        // (e.g., if 0 approvals, we want index 0. If 1 approval, we want index 1.)
        if ($approved_count < $steps->count()) {
            return $steps[$approved_count];
        }

        return 'completed';
    }

    // Applies cascade on delete on the approvals
    protected static function booted()
    {
        static::deleting(function ($leaveRequest) {
            $leaveRequest->approvals()->delete();
            $leaveRequest->rejection()->delete();
        });
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($leave_request) {
            // Generate only if not set manually
            if (empty($leave_request->uuid)) {
                $leave_request->uuid = (string) Str::uuid();
            }
        });
    }
    
    public function getRouteKeyName()
    {
        return 'uuid';
    }



}
