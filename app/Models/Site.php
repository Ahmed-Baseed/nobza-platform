<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'theme_id',
        // Hero
        'hero_title',
        'hero_subtitle',
        'hero_intro',
        'avatar',
        // About
        'about_text',
        'about_text_2',
        'about_image',
        'skills',
        // Contact
        'whatsapp_number',
        'email',
        'phone',
        'location',
        'working_hours',
        // Social
        'twitter_url',
        'linkedin_url',
        'github_url',
        'behance_url',
        'instagram_url',
        'youtube_url',
        // SEO
        'meta_title',
        'meta_description',
        'meta_keywords',
        'favicon',
        'logo',
        'site_tagline',
        // Theme & Code
        'theme_settings',
        'custom_css',
        'custom_js',
        'google_analytics_id',
        // Status
        'is_published',
    ];

    protected $casts = [
        'skills'          => 'array',
        'theme_settings'  => 'array',
        'is_published'    => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }

    public function getPortfolioUrl(): string
    {
        return route('portfolio.index', ['tenant' => $this->tenant->slug]);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function getFaviconUrlAttribute(): ?string
    {
        return $this->favicon ? asset('storage/' . $this->favicon) : null;
    }

    /**
     * Get the active theme view path for this site, falling back to starter.
     */
    public function getThemeViewPath(): string
    {
        $theme = $this->theme;
        if ($theme) {
            return $theme->getViewPath();
        }
        return 'themes.starter.portfolio';
    }
}
