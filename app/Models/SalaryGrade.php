<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Traits\BelongsToOrganization;

class SalaryGrade extends Model

{

    use BelongsToOrganization; // This triggers the automatic WHERE clause
    
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'name',
        'min_salary',
        'mid_salary',
        'max_salary',
        'currency'
    ];

    // protected $casts = [
    //     'uuid' => 'string',
    //     'amount' => 'decimal:2',
    // ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    // Relationships
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(User::class, 'salary_grade_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForOrganization($query, int $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    // Helper Methods
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
