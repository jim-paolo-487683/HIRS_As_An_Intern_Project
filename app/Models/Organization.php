<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Organization extends Model
{
    use SoftDeletes;

    // Let Laravel use the default 'id' as primary key
    // protected $primaryKey = 'id'; // This is the default, no need to specify

    protected $fillable = [
        'name',
        'code',
        'status',
    ];

    protected $casts = [
        'uuid' => 'string',
    ];

    /**
     * Relationships use 'id' for foreign keys (fast integer joins)
     */
    public function units(): HasMany
    {
        /**
         * hasMany(RelatedModel, foreignKey, localKey)
         * 1. foreignKey: 'organization_id' in the organizational_units table
         * 2. localKey: 'uuid' in the organizations table
         */
        return $this->hasMany(OrganizationalUnit::class, 'organization_id', 'uuid');
    }

    public function salaryGrades(): HasMany
    {
        return $this->hasMany(SalaryGrade::class, 'organization_id', 'uuid');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class, 'organization_id', 'uuid');
    }

    /**
     * Auto-generate UUID on creation
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($organization) {
            if (empty($organization->uuid)) {
                $organization->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Use UUID for route model binding (public-facing URLs)
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Helper to find by UUID
     */
    public static function findByUuid(string $uuid): ?self
    {
        return static::where('uuid', $uuid)->first();
    }
}
