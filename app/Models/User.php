<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'employee_id',
        'name',
        'email',
        'password',
    ];

    /*
    |--------------------------------------------------------------------------
    | UUID Configuration
    |--------------------------------------------------------------------------
    */

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->uuid)) {
                $user->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    /**
     * User → Employee (1:1)
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }

    /**
     * User → Roles (Many-to-Many via user_role_unit)
     * UUID-safe
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'user_role_unit',
            'user_id',   // pivot.user_id
            'role_id',   // pivot.role_id
            'uuid',      // users.uuid
            'uuid'       // roles.uuid
        )
            ->select([
                'roles.uuid',
                'roles.code',
                'roles.name',
            ])
            ->withPivot('unit_id')
            ->withTimestamps()
            ->distinct();
    }

    /**
     * User → Organizational Units (Many-to-Many via user_role_unit)
     */
    public function units(): BelongsToMany
    {
        return $this->belongsToMany(
            OrganizationalUnit::class,
            'user_role_unit',
            'user_id',   // pivot.user_id
            'unit_id',   // pivot.unit_id
            'uuid',      // users.uuid
            'uuid'       // organizational_units.uuid
        )->withPivot('role_id')
            ->withTimestamps();
    }

    /**
     * User → Organizations (derived through units)
     * NOT a true Eloquent relationship (computed)
     */
    public function organizations()
    {
        return Organization::whereIn('uuid', function ($query) {
            $query->select('organization_id')
                ->from('organizational_units')
                ->whereIn('uuid', function ($sub) {
                    $sub->select('unit_id')
                        ->from('user_role_unit')
                        ->where('user_id', $this->uuid);
                });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope users that belong to the active organization
     */
    public function scopeInActiveOrganization($query)
    {
        $orgId = session('active_organization_id');

        if (!$orgId) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('uuid', function ($sub) use ($orgId) {
            $sub->select('user_role_unit.user_id')
                ->from('user_role_unit')
                ->join(
                    'organizational_units',
                    'user_role_unit.unit_id',
                    '=',
                    'organizational_units.uuid'
                )
                ->where('organizational_units.organization_id', $orgId);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization Helpers
    |--------------------------------------------------------------------------
    */

    public function hasRole(string $roleCode): bool
    {
        return $this->roles()
            ->where('role_code', $roleCode)
            ->exists();
    }

    public function hasAnyRole(array $roleCodes): bool
    {
        return $this->roles()
            ->whereIn('role_code', $roleCodes)
            ->exists();
    }

    public function assignRole(string $roleUuid, string $unitUuid): void
    {
        $this->roles()->syncWithoutDetaching([
            $roleUuid => ['unit_id' => $unitUuid],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Hidden & Casts
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'      => 'datetime',
            'password'               => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}
