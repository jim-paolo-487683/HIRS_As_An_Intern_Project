<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\Builder;

use App\Models\Employee;

class Position extends Model
{
    use SoftDeletes;

    // Use default 'id' as primary key for internal DB logic
    // but keep UUID as the unique public identifier.

    protected $fillable = [
   
        'unit_id',         
        'name',
        'slots',   
        'is_fs'        
    ];

    protected $casts = [
        'slots' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Boot logic: Auto-generate UUID.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($position) {
            if (empty($position->uuid)) {
                $position->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Use UUID for URLs and Route Model Binding.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


    //GLOBAL FILTER POSITION
  

    protected static function booted()
    {
        static::addGlobalScope('organization', function (Builder $builder) {
            $orgId = session('active_organization_id');

            if (!$orgId) {
                // NEVER return unfiltered data
                $builder->whereRaw('1 = 0');
                return;
            }

            $builder->whereHas('unit', function ($query) use ($orgId) {
                $query->where('organization_id', $orgId);
            });
        });
    }

    /**
     * The Specific Unit (Dept) this position is located in.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'unit_id', 'uuid');
    }

    /**
     * Employees currently holding this position.
     */
    // Inside Position.php
    public function employees()
    {
        return $this->belongsToMany(
            Employee::class,
            'employee_positions', // Same pivot table
            'position_id',        // Foreign key for Position (this model)
            'employee_id',        // Related key for Employee
            'uuid',               // Local key on Positions table
            'uuid'                // Local key on Employees table
        )
            ->withPivot('is_primary', 'employment_status') // Only include what you need for this side
            ->withTimestamps();
    }
}
