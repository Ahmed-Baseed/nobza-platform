<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plan;
use App\Models\Project;
use App\Models\Service;
use App\Models\Site;
use App\Models\Tenant;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoTenantSeeder extends Seeder
{
    public function run(): void
    {
        $plan = Plan::first();
        $theme = Theme::first();

        // 1. Create Tenant
        $tenant = Tenant::create([
            'name' => 'Finance Trade',
            'slug' => 'finance-trade',
            'plan_id' => $plan->id,
            'is_active' => true,
        ]);

        // 2. Create User
        $user = User::create([
            'name' => 'Finance Admin',
            'email' => 'finance@test.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'tenant_id' => $tenant->id,
        ]);

        // 3. Create Site
        $site = Site::create([
            'tenant_id' => $tenant->id,
            'theme_id' => $theme->id,
            'hero_title' => 'Finance & Trade Solutions',
            'hero_subtitle' => 'Expert Consulting · Market Analysis · Trade Strategy',
            'hero_intro' => 'We provide world-class financial advice and trade execution strategies for modern businesses.',
            'about_text' => 'We are a leading consultancy firm specialized in global trade and finance operations.',
            'email' => 'contact@finance-trade.com',
            'whatsapp_number' => '966500000000',
            'location' => 'Riyadh, Saudi Arabia',
            'is_published' => true,
        ]);

        // 4. Create Categories
        $cat = Category::create([
            'tenant_id' => $tenant->id,
            'name' => 'Finance',
            'slug' => 'finance',
            'is_active' => true,
        ]);

        // 5. Create Services
        Service::create([
            'tenant_id' => $tenant->id,
            'title' => 'Wealth Management',
            'description' => 'Personalized strategies to grow your wealth.',
            'icon' => 'heroicon-o-chart-bar',
            'is_active' => true,
        ]);

        // 6. Create Projects
        Project::create([
            'tenant_id' => $tenant->id,
            'category_id' => $cat->id,
            'title' => 'Global Expansion 2026',
            'slug' => 'global-expansion',
            'short_description' => 'A trade strategy for European markets.',
            'status' => 'published',
        ]);
    }
}
