<?php

namespace App\Traits;

use App\Scopes\TenantScope;

trait BelongsToTenant
{
    /**
     * Boot the trait — register the global scope and auto-set tenant_id on create.
     */
    public static function bootBelongsToTenant(): void
    {
        // Auto-apply tenant scope on every query
        static::addGlobalScope(new TenantScope());

        // Auto-set tenant_id when creating a new record
        static::creating(function ($model) {
            if (empty($model->tenant_id)) {
                $tenantId = app('current_tenant_id');
                if ($tenantId) {
                    $model->tenant_id = $tenantId;
                }
            }
        });
    }

    /**
     * Relationship: belongs to Tenant.
     */
    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }
}
