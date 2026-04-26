<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Theme::create([
            'name' => 'البداية الذكية (Starter)',
            'slug' => 'starter',
            'thumbnail' => 'themes/starter/preview.jpg',
            'folder_name' => 'starter',
            'is_active' => true,
            'is_default' => true,
        ]);

        Theme::create([
            'name' => 'الحد الأدنى (Minimal)',
            'slug' => 'minimal',
            'thumbnail' => 'themes/minimal/preview.jpg',
            'folder_name' => 'minimal',
            'is_active' => true,
            'is_default' => false,
        ]);
    }
}
