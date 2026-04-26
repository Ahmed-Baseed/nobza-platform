<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'featured_image',
        'technologies',
        'gallery',
        'external_url',
        'is_featured',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
        'published_at',
    ];

    protected $casts = [
        'technologies' => 'array',
        'gallery'      => 'array',
        'is_featured'  => 'boolean',
        'published_at' => 'datetime',
        'sort_order'   => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });

        static::updating(function (Project $project) {
            if ($project->isDirty('title') && ! $project->isDirty('slug')) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    /* ---- Relationships ---- */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->ordered();
    }

    /* ---- Scopes ---- */

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('published_at');
    }

    /* ---- Helpers ---- */

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset('storage/' . $this->featured_image) : null;
    }

    public function getGalleryUrlsAttribute(): array
    {
        if (! $this->gallery) {
            return [];
        }
        return array_map(fn ($path) => asset('storage/' . $path), $this->gallery);
    }
}
