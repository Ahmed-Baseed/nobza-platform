<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'name' => 'مجانية',
            'slug' => 'free',
            'description' => 'مثالية للمبتدئين',
            'price_monthly_sar' => 0,
            'price_yearly_sar' => 0,
            'price_monthly_usd' => 0,
            'price_yearly_usd' => 0,
            'features' => ['قالب أساسي واحد', '10 مشاريع', 'تواصل عبر الواتساب', 'توطين لغوي عربي'],
            'max_projects' => 10,
            'max_services' => 5,
            'allow_custom_domain' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Plan::create([
            'name' => 'احترافية',
            'slug' => 'pro',
            'description' => 'للمستقلين المحترفين',
            'price_monthly_sar' => 49,
            'price_yearly_sar' => 490,
            'price_monthly_usd' => 13,
            'price_yearly_usd' => 130,
            'features' => ['جميع القوالب', 'مشاريع غير محدودة', 'دومين مخصص', 'إحصائيات متقدمة', 'دعم فني'],
            'max_projects' => 999,
            'max_services' => 20,
            'allow_custom_domain' => true,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        Plan::create([
            'name' => 'أعمال',
            'slug' => 'business',
            'description' => 'للشركات والوكالات',
            'price_monthly_sar' => 149,
            'price_yearly_sar' => 1490,
            'price_monthly_usd' => 40,
            'price_yearly_usd' => 400,
            'features' => ['دعم الأولوية', 'إزالة شعار نُبذة', 'تحسينات SEO متقدمة', 'مدير حساب مخصص'],
            'max_projects' => 9999,
            'max_services' => 99,
            'allow_custom_domain' => true,
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
