<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_monthly_sar',
        'price_yearly_sar',
        'price_monthly_usd',
        'price_yearly_usd',
        'max_projects',
        'max_services',
        'max_storage_mb',
        'allow_custom_domain',
        'allow_custom_css',
        'remove_branding',
        'features',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'features'             => 'array',
        'is_featured'          => 'boolean',
        'is_active'            => 'boolean',
        'allow_custom_domain'  => 'boolean',
        'allow_custom_css'     => 'boolean',
        'remove_branding'      => 'boolean',
        'price_monthly_sar'    => 'decimal:2',
        'price_yearly_sar'     => 'decimal:2',
        'price_monthly_usd'    => 'decimal:2',
        'price_yearly_usd'     => 'decimal:2',
    ];

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function isFreePlan(): bool
    {
        return $this->price_monthly_sar == 0 && $this->price_yearly_sar == 0;
    }

    public function getFormattedPriceSar(string $cycle = 'monthly'): string
    {
        $price = $cycle === 'yearly' ? $this->price_yearly_sar : $this->price_monthly_sar;
        return $price == 0 ? 'مجاني' : number_format($price, 0) . ' ر.س';
    }

    public function getFormattedPriceUsd(string $cycle = 'monthly'): string
    {
        $price = $cycle === 'yearly' ? $this->price_yearly_usd : $this->price_monthly_usd;
        return $price == 0 ? 'Free' : '$' . number_format($price, 0);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
