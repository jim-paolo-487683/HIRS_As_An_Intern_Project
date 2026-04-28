<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use App\Models\Shift;
use App\Models\Leave;
use App\Models\Asset;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;
use App\Models\LeaveRequest;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Document;

class Employee extends Model
{
    use SoftDeletes, HasUuids;
    use HasFactory;
    use SoftDeletes;
    
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [

        // Personal Information
        
        'first_name',
        'nick_name',
        'middle_name',
        'last_name',
        'suffix',
        'date_of_birth',
        'civil_status',
        'blood_type',
        'height',
        'weight',
        'gender',
        'email',
        'religion',
        'contact_number',
        'address',

   
        'shift_id', 
        'hire_date',
        'status',

        // Emergency Contact Information
        'emergency_name',
        'emergency_relation',
        'emergency_contact',
        'emergency_contact',
        'emergency_address',

        // Background Information
        'father_name',
        'father_contact',
        'father_address',
        'mother_name',
        'mother_contact',
        'mother_address', 
        'spouse_name',
        'spouse_contact',
        'spouse_address',

    ];

    // Modifies the query builder to filter and achieve multi tenancy
    protected static function booted()
    {
        // --- 1. Multitenancy Scope ---
        static::addGlobalScope('tenant_access', function (Builder $builder) {

            if (app()->runningInConsole()) {
                return;
            }

            if (Auth::check() && Session::has('active_organization_id')) {
                $activeOrgId = Session::get('active_organization_id');

                $builder->where(function ($query) use ($activeOrgId) {
                    // 1. Check if the shift belongs to the org
                    $query->whereHas('shift', function ($q) use ($activeOrgId) {
                        $q->where('organization_id', $activeOrgId);
                    })
                        // 2. OR check if any of their positions belong to the org 
                        ->orWhereHas('positions.unit', function ($q) use ($activeOrgId) {
                            $q->where('organization_id', $activeOrgId);
                        }); // Properly closed the chain here
                });
            }
        });

        // --- 2. Archive Filter Scope ---
        // This hides archived employees by default throughout the app
        static::addGlobalScope('exclude_archived', function (Builder $builder) {
            $builder->where('status', '!=', 'archived');
        });
    }
    

    public function user()
    {
        return $this->hasOne(User::class, 'employee_id', 'uuid');
    }

    public function leave_requests()
    {
        return $this->hasMany(LeaveRequest::class, 'employee_id', 'uuid');
    }
    public function positions()
    {
        return $this->belongsToMany(Position::class, 'employee_positions', 'employee_id', 'position_id', 'uuid', 'uuid')
            ->using(EmployeePosition::class) // This links the Pivot Model
            ->withPivot('uuid', 'salary_grade_id', 'salary',  'salary_mode', 'employment_status', 'hazard_pay', 'transpo_allowance', 'is_primary', 'start_date', 'end_date')
            ->withTimestamps();
    }
    // Use the SalaryGrade class here, and link to salary_grade_id
    public function salary_grades(): BelongsToMany
    {
        return $this->belongsToMany(SalaryGrade::class, 'employee_positions', 'employee_id', 'salary_grade_id', 'uuid', 'uuid')
            ->using(EmployeePosition::class)
            ->withPivot('uuid', 'salary', 'employment_status', 'is_primary', 'start_date', 'end_date')
            ->withTimestamps();
    }


    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id', 'uuid');
    }


    public function statutory_info(): HasOne
    {
        return $this->hasOne(StatutoryInfo::class, 'employee_id', 'uuid');
    }


    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'employee_id', 'uuid');
    }

    public function asset_assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class, 'employee_id', 'uuid');
    }

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['tenure'];
    /**
     * The tenure attribute logic we discussed.
     */
    protected function tenure(): Attribute
    {
        return Attribute::get(
            fn() =>
            $this->hire_date
                ? Carbon::parse($this->hire_date)->diffForHumans(['syntax' => Carbon::DIFF_ABSOLUTE, 'parts' => 2])
                : 'N/A'
        );
    }


    // public function assets()
    // {
    //     return $this->belongsToMany(
    //         Asset::class,
    //         table: 'asset_employee',
    //         foreignPivotKey: 'employee_uuid',
    //         relatedPivotKey: 'asset_uuid'
    //     )
    //         ->withPivot('assigned_at', 'returned_at', 'status', 'remarks')
    //         ->withTimestamps();
    // }

   
    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($employee) {
            // Generate only if not set manually
            if (empty($employee->uuid)) {
                $employee->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    // Accessor for frontend check
    public function getHasOnboardingFilesAttribute(): bool
    {
        // Check if related onboarding record exists and has any uploaded file
        $onboarding = $this->onboarding;

        if (! $onboarding) {
            return false;
        }

        // List of fields that might have files
        $fileFields = [
            'sss_id',
            'philhealth_id',
            'pagibig_id',
            'nbi_clearance',
            'birth_certificate',
            'medical',
            'signed_contract',
        ];

        foreach ($fileFields as $field) {
            if (! empty($onboarding->$field)) {
                return true;
            }
        }

        return false;
    }
}
