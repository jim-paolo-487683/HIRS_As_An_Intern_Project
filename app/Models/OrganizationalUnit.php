<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Traits\BelongsToOrganization; // Import
use App\Models\Position;
class OrganizationalUnit extends Model
{
    use BelongsToOrganization; // This connects the model to the session

    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'organization_id',
        'parent_id',
        'type',
        'name',
        'code',
        'description',

    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_role_unit',
            'unit_id',
            'user_id'
        )
            ->withPivot('role_id');
    }

    public function role()
    {
        return $this->belongsToMany(
            Role::class,
            'user_role_unit',
            'unit_id',
            'role_id'
        )
            ->withPivot('user_id');
    }

    /**
     * Boot method: Simplified for Normalization.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($unit) {
            // 1. Ensure UUID exists
            if (empty($unit->uuid)) {
                $unit->uuid = (string) Str::uuid();
            }

            // 2. Tenant Safety: If creating a child, ait MUST inherit parent's organization
            if (!empty($unit->parent_id)) {
                $parent = self::where('uuid', $unit->parent_id)->first();
                if ($parent) {
                    $unit->organization_id = $parent->organization_id;
                }
            }
        });

        static::saving(function ($unit) {
            if ($unit->uuid && $unit->parent_id === $unit->uuid) {
                throw new \Exception('A unit cannot be its own parent.');
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships (Dynamic Hierarchy)
    | Relationships (Dynamic Hierarchy)
    |--------------------------------------------------------------------------
    */

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'uuid');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'parent_id', 'uuid');
    }

    public function children(): HasMany
    {
        return $this->hasMany(OrganizationalUnit::class, 'parent_id', 'uuid');
    }

    
    // Recursive relationship for the "Tree" view
    public function allChildren(): HasMany
    {
        return $this->children()->with('allChildren');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class, 'unit_id', 'uuid');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'unit_id', 'uuid');
    }


    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeForOrganization($query, $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }
}
