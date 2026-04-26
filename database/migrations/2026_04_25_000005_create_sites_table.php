<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->unique()->index();

            // Hero Section
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_intro')->nullable();
            $table->string('avatar')->nullable();

            // About Section
            $table->text('about_text')->nullable();
            $table->text('about_text_2')->nullable();
            $table->string('about_image')->nullable();
            $table->json('skills')->nullable();

            // Contact Info
            $table->string('whatsapp_number')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->string('working_hours')->nullable();

            // Social Links
            $table->string('twitter_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('behance_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('favicon')->nullable();
            $table->string('logo')->nullable();
            $table->string('site_tagline')->nullable();

            // Theme & Custom Code
            $table->unsignedBigInteger('theme_id')->nullable()->index();
            $table->json('theme_settings')->nullable();
            $table->text('custom_css')->nullable();
            $table->text('custom_js')->nullable();

            // Google Analytics & Tracking
            $table->string('google_analytics_id')->nullable();

            // Publication status
            $table->boolean('is_published')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};
