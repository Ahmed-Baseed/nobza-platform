<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'مواقع ويب',        'slug' => 'web',        'sort_order' => 1],
            ['name' => 'تطبيقات',           'slug' => 'app',        'sort_order' => 2],
            ['name' => 'متاجر إلكترونية',   'slug' => 'ecommerce',  'sort_order' => 3],
            ['name' => 'تصميم UI/UX',       'slug' => 'design',     'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, ['is_active' => true]));
        }
    }
}
