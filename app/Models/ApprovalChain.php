<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Str;

use App\Models\LeaveRequest;

class ApprovalChain extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'uuid',
        'feature_id',
        'unit_id',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'integer',
    ];

    public function feature()
    {
        return $this->belongsTo(Feature::class, 'feature_id', 'uuid');
    }

    public function unit()
    {
        return $this->belongsTo(OrganizationalUnit::class, 'unit_id', 'uuid')
            // ->withoutGlobalScopes()
        ;
    }

    // protected static function booted()
    // {
    //     // --- 1. Multitenancy Scope ---
    //     static::addGlobalScope('tenant_access', function (Builder $builder) {

    //         if (app()->runningInConsole()) {
    //             return;
    //         }

    //         if (Auth::check() && Session::has('active_organization_id')) {
    //             $activeOrgId = Session::get('active_organization_id');

    //             $builder->where(function ($query) use ($activeOrgId) {
    //                 // 1. Check if the shift belongs to the org
    //                 $query->whereHas('unit', function ($q) use ($activeOrgId) {
    //                     $q->where('organization_id', $activeOrgId);
    //                 })
    //                     // 2. OR check if any of their positions belong to the org 
    //                     ->orWhereHas('positions.unit', function ($q) use ($activeOrgId) {
    //                         $q->where('organization_id', $activeOrgId);
    //                     }); // Properly closed the chain here
    //             });
    //         }
    //     });

    //     // --- 2. Archive Filter Scope ---
    //     // This hides archived employees by default throughout the app
    //     static::addGlobalScope('exclude_archived', function (Builder $builder) {
    //         $builder->where('status', '!=', 'archived');
    //     });
    // }

    public function steps()
    {
        return $this->hasMany(ApprovalStep::class, 'approval_chain_id', 'uuid');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'uuid');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'uuid');
    }

    public function leave_requests()
    {
        return $this->hasMany(LeaveRequest::class, 'approval_chain_id', 'uuid');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($approval_chain) {
            // Generate only if not set manually
            if (empty($approval_chain->uuid)) {
                $approval_chain->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
