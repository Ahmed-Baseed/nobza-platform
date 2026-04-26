<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_title', 'value' => 'أحمد باسعيد | مطور ومصمم إبداعي', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'مطور ويب | مصمم UI/UX | خبير تقني', 'group' => 'general'],
            ['key' => 'hero_title', 'value' => 'أحمد باسعيد', 'group' => 'general'],
            ['key' => 'hero_subtitle', 'value' => 'مطور ويب · مصمم UI/UX · خبير تقني', 'group' => 'general'],
            ['key' => 'hero_intro', 'value' => 'أبني تجارب رقمية استثنائية تجمع بين الجمال البصري والأداء المتميز. شغفي هو تحويل الأفكار إلى واقع رقمي يُبهر ويُؤثر.', 'group' => 'general'],
            ['key' => 'about_text', 'value' => 'أنا أحمد باسعيد، مطور ومصمم ويب متخصص في بناء تطبيقات وأنظمة رقمية عالية الجودة. أمتلك خبرة تتجاوز 5 سنوات في تطوير المشاريع التقنية المتنوعة، من المواقع الإلكترونية إلى تطبيقات الويب المتكاملة.', 'group' => 'general'],
            ['key' => 'about_text_2', 'value' => 'أؤمن بأن التقنية الجيدة تجمع بين الوظيفة والجمال، وهذا ما أسعى إلى تحقيقه في كل مشروع أعمل عليه. التفاصيل الدقيقة وتجربة المستخدم هما ما يميز العمل الاستثنائي عن المقبول.', 'group' => 'general'],

            // Contact
            ['key' => 'whatsapp_number', 'value' => '966500000000', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'ahmed@example.com', 'group' => 'contact'],
            ['key' => 'location', 'value' => 'المملكة العربية السعودية، الرياض', 'group' => 'contact'],
            ['key' => 'working_hours', 'value' => 'السبت – الخميس، 9ص – 10م', 'group' => 'contact'],

            // Social
            ['key' => 'twitter_url', 'value' => '', 'group' => 'social'],
            ['key' => 'linkedin_url', 'value' => '', 'group' => 'social'],
            ['key' => 'github_url', 'value' => '', 'group' => 'social'],
            ['key' => 'behance_url', 'value' => '', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => '', 'group' => 'social'],

            // SEO
            ['key' => 'meta_title', 'value' => 'أحمد العمري | مطور ومصمم إبداعي', 'group' => 'seo'],
            ['key' => 'meta_description', 'value' => 'محفظة أعمال احترافية - مطور ومصمم إبداعي متخصص في بناء تجارب رقمية استثنائية باستخدام Laravel و Vue.js', 'group' => 'seo'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], ['value' => $s['value'], 'group' => $s['group']]);
        }
    }
}
