<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AssetAssignment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 'uuid' is removed for security.
     */
    protected $fillable = [
        'asset_id',
        'employee_id',
        'position_id',
        'issuer_id',
        'assigned_at',
        'returned_at',
        'condition_out',
        'condition_in',
        'remarks',
    ];

    protected $casts = [
        'assigned_at' => 'date',
        'returned_at' => 'date',
    ];

    /**
     * Boot function to handle system-generated values.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Internal system generation only
            $model->uuid = (string) Str::uuid();
        });
    }

    // ========================
    // Relationships
    // ========================

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'uuid');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }
    
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'uuid');
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issuer_id', 'uuid');
    }
}