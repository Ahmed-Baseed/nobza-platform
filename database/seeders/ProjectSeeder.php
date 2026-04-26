<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $cats = Category::pluck('id', 'slug');

        $projects = [
            [
                'title'             => 'منصة SaaS متعددة المستأجرين',
                'slug'              => 'saas-platform',
                'short_description' => 'منصة لإدارة الأعمال تدعم تعددية المستأجرين مع لوحة تحكم متكاملة',
                'description'       => 'منصة SaaS متكاملة تدعم تعددية المستأجرين مع لوحة تحكم إدارية شاملة وتقارير تفصيلية وواجهة احترافية. تم بناؤها باستخدام Laravel Tenancy وVue.js.',
                'technologies'      => ['Laravel', 'Vue.js', 'MySQL', 'Redis'],
                'category_slug'     => 'app',
                'is_featured'       => true,
                'sort_order'        => 1,
            ],
            [
                'title'             => 'متجر عطور راقية',
                'slug'              => 'perfume-store',
                'short_description' => 'متجر إلكتروني فاخر لبيع العطور مع نظام دفع آمن',
                'description'       => 'متجر إلكتروني فاخر لبيع العطور مع نظام دفع آمن وواجهة تسوق سلسة ومميزات فلترة متقدمة. يدعم بوابات دفع متعددة وإدارة مخزون متطورة.',
                'technologies'      => ['Laravel', 'Stripe', 'Alpine.js', 'MySQL'],
                'category_slug'     => 'ecommerce',
                'is_featured'       => true,
                'sort_order'        => 2,
            ],
            [
                'title'             => 'نظام إدارة الجلسات',
                'slug'              => 'sessions-management',
                'short_description' => 'نظام متكامل لإدارة جلسات الألعاب والحجوزات',
                'description'       => 'نظام متكامل لإدارة جلسات الألعاب والحجوزات مع تقارير فورية ومتابعة لحظية للإيرادات. يستخدم AJAX للتحديثات الفورية.',
                'technologies'      => ['PHP', 'Chart.js', 'AJAX', 'SQLite'],
                'category_slug'     => 'app',
                'sort_order'        => 3,
            ],
            [
                'title'             => 'تصميم تطبيق موبايل',
                'slug'              => 'mobile-app-design',
                'short_description' => 'تصميم تجربة مستخدم متكاملة لتطبيق لياقة بدنية',
                'description'       => 'تصميم تجربة مستخدم متكاملة لتطبيق لياقة بدنية مع نماذج تفاعلية وتدفق مستخدم محكم. أكثر من 40 شاشة مصممة.',
                'technologies'      => ['Figma', 'UI/UX', 'Prototype'],
                'category_slug'     => 'design',
                'sort_order'        => 4,
            ],
            [
                'title'             => 'موقع شركة احترافي',
                'slug'              => 'corporate-website',
                'short_description' => 'موقع تعريفي متعدد اللغات لشركة استشارات',
                'description'       => 'موقع تعريفي متعدد اللغات لشركة استشارات مع تحسين محركات البحث وتجربة مستخدم متميزة. يدعم ثلاث لغات.',
                'technologies'      => ['HTML/CSS', 'JavaScript', 'SEO'],
                'category_slug'     => 'web',
                'sort_order'        => 5,
            ],
            [
                'title'             => 'نظام حجز مواعيد ذكي',
                'slug'              => 'booking-system',
                'short_description' => 'منظومة حجوزات متطورة للعيادات والمراكز',
                'description'       => 'منظومة حجوزات متطورة للعيادات والمراكز مع إشعارات تلقائية وتقارير شاملة وإدارة كاملة للمواعيد.',
                'technologies'      => ['Laravel', 'Livewire', 'Filament'],
                'category_slug'     => 'app',
                'sort_order'        => 6,
            ],
        ];

        foreach ($projects as $p) {
            $categorySlug = $p['category_slug'];
            unset($p['category_slug']);

            Project::updateOrCreate(
                ['slug' => $p['slug']],
                array_merge($p, [
                    'status'       => 'published',
                    'published_at' => now(),
                    'category_id'  => $cats[$categorySlug] ?? null,
                    'user_id'      => $admin?->id,
                ])
            );
        }
    }
}
