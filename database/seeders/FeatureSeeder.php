<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{

    public function run()
    {
        //features

        $en_title = [
            'Modern Designs',
            'Quality Work',
            'Affordable Prices',
            'Future Support'
        ];

        $ar_title = [
            'التصاميم الحديثة',
            'عمل جيد',
            'أسعار معقولة',
            'الدعم المستقبلي'
        ];

        $en_description = [
            '<p>The key to an elegant, opulent, bespoke design is understanding the aspirations of the project, the relevance of location and through maximizing the potential of existing elements of the space.</p>',
            '<p>We take the time to understand how you want to feel in your outdoor space as much as how you want to use it. We want you to enjoy the process as much as we do so we make it fun, easy and stress-free</p>',
            '<p>Using our background in aesthetics, sketch designs every piece of furniture. Beautiful proportion, appropriate, comfortable and inspired are the hallmarks of our pieces.</p>',
            '<p>We help client deliver their ideal environments. Lamsa Touch has a great sense of finesse in choosing the correct style of furniture to suit each situation.</p>',
        ];


        $ar_description = [
            '<p>إن مفتاح التصميم الأنيق والفخم والمصمم حسب الطلب هو فهم تطلعات المشروع وأهمية الموقع من خلال تعظيم إمكانات العناصر الموجودة في المساحة.</p>',
            '<p>نحن نأخذ الوقت الكافي لفهم كيف تريد أن تشعر في مساحتك الخارجية بقدر ما تريد استخدامها. نريدك أن تستمتع بالعملية بقدر ما نستمتع بها، لذا نجعلها ممتعة وسهلة وخالية من التوتر</p>',
            '<p>باستخدام خبرتنا في مجال الجماليات، نقوم برسم تصاميم كل قطعة أثاث. إن التناسب الجميل والملاءمة والراحة والإلهام هي السمات المميزة لقطع الأثاث التي نصنعها.</p>',
            '<p>نساعد العملاء على توفير البيئة المثالية لهم. تتمتع شركة لمسة بحس عالٍ من الدقة في اختيار الطراز المناسب من الأثاث ليناسب كل موقف.</p>',
        ];

        $icon = [
            '01.',
            '02.',
            '03.',
            '04.'
        ];

        for ($f = 0; $f < count($ar_title); $f++) {
            $feature = Feature::create([
                'ar' => [
                    'title' => $ar_title[$f],
                    'description' => $ar_description[$f],

                ],
                'en' => [
                    'title' => $en_title[$f],
                    'description' => $en_description[$f],

                ],
                'status' => 1,
                'icon' => $icon[$f],

            ]);
        }
    }
}
