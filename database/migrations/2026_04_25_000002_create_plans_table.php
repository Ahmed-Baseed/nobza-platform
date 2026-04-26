<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price_monthly_sar', 10, 2)->default(0);
            $table->decimal('price_yearly_sar', 10, 2)->default(0);
            $table->decimal('price_monthly_usd', 10, 2)->default(0);
            $table->decimal('price_yearly_usd', 10, 2)->default(0);
            $table->integer('max_projects')->default(10);
            $table->integer('max_services')->default(5);
            $table->integer('max_storage_mb')->default(500);
            $table->boolean('allow_custom_domain')->default(false);
            $table->boolean('allow_custom_css')->default(false);
            $table->boolean('remove_branding')->default(false);
            $table->json('features')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
