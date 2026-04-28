<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Session;

trait BelongsToOrganization
{
    /**
     * This method is called automatically by Laravel when the model boots.
     */
    protected static function bootBelongsToOrganization(): void
    {                                                                 
        // 1. FILTERING: Automatically restrict all queries to the active organization
        static::addGlobalScope('organization_filter', function (Builder $builder) {
            $activeOrgUuid = Session::get('active_organization_id');

            if ($activeOrgUuid) {
                // This ensures the query looks like: WHERE organization_id = 'uuid-string'
                $builder->where('organization_id', $activeOrgUuid);
            } else {
                // If no org is in session, we return no results for safety
                $builder->whereRaw('1 = 0');
            }
        });

        // 2. ASSIGNING: Automatically set the organization_id when creating a new record
        static::creating(function ($model) {
            // dd($model);
            if (!$model->organization_id && Session::has('active_organization_id')) {
                $model->organization_id = Session::get('active_organization_id');
            }
        });
    }
}
