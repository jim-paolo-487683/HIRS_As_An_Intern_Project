<?php

namespace App\Models;

use App\Enums\AssetStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;

class Asset extends Model
{
    use SoftDeletes;

    // We keep 'id' as the primary key for DB performance, 
    // but use 'uuid' for all public-facing logic.
    protected $primaryKey = 'id';

    protected $fillable = [
        'unit_id',
        'name',
        'brand',
        'model_no',
        'serial_no',
        'asset_tag',
        'category',
        'status',
        'condition',
        'quantity',
        'remarks',
    ];

    // protected $casts = [
    //     'status' => AssetStatus::class,
    //     'quantity' => 'integer',
    // ];

    /**
     * Use UUID for URLs and Route Model Binding.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Auto-generate UUID on creation.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            // No need for uuid in $fillable because we set it manually here
            $model->uuid = (string) Str::uuid();
        });
    }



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
     * The Unit this asset is physically or logically located in.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'unit_id', 'uuid');
    }

    /**
     * The Accountability History.
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'asset_assignments', 'asset_uuid', 'employee_uuid')
            ->withPivot([
                'uuid',
                'assigned_at',
                'returned_at',
                'condition_out',
                'condition_in',
                'remarks'
            ])
            ->withTimestamps();
    }
}
