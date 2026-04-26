<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'thumbnail',
        'folder_name',
        'preview_url',
        'settings_schema',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'settings_schema' => 'array',
        'is_default'      => 'boolean',
        'is_active'       => 'boolean',
    ];

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function sites()
    {
        return $this->hasMany(Site::class);
    }

    /**
     * Returns the Blade view path for this theme's main portfolio view.
     * e.g. themes.starter.portfolio
     */
    public function getViewPath(): string
    {
        return 'themes.' . $this->folder_name . '.portfolio';
    }

    /**
     * Returns the project detail view path.
     */
    public function getProjectViewPath(): string
    {
        return 'themes.' . $this->folder_name . '.project-detail';
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
