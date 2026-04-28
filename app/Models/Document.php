<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
      
        'employee_id',
        'category',
        'name',
        'size',
        'type',
        'path',
    ];

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($document) {
            // Generate only if not set manually
            if (empty($document->uuid)) {
                $document->uuid = (string) Str::uuid();
            }
        });
    }
   

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    // This makes 'public_url' appear when you send the model to Inertia
    protected $appends = ['public_url','data'];
   

/**
 * Automatically generate the full URL for the frontend.
 */
    public function getPublicUrlAttribute(): string
    {
        if (!$this->path) {
            return '';
        }

        return Storage::url($this->path);
    }

    public function getDataAttribute(): string
    {
        if (!$this->path) {
            return '';
        }

        return 'dataaaaaaaaaa';
    }

    /*
     * Automatically generate the private full URL for the frontend.
     */
    // public function getPrivateUrlAttribute(): string
    // {
    //     if (!$this->path) {
    //         return '';
    //     }

    //     // Use the 'private' disk defined in config/filesystems.php
    //     return Storage::disk('private')->url($this->path);
    // }


    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }
}
