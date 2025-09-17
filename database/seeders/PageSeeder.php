<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run()
    {
        //feature_page Homepage
        $feature_page = Page::create([
            "identifier" => "feature_page",
            "has_title" => 1,
            "has_sub_title" => 1,
            "has_description" => 0,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 0,
            "ar" => [
                "title" => "مميزات شركة الأنظمة الماسية",
                "sub_title" => "تعتبر شركة الأنظمة الماسية رواد فى تقديم الخدمات ذات جودة أعلى فى مجال الأنظمة الأمني",
            ],
        ]);

        //first_separator Homepage
        $first_separator = Page::create([
            "identifier" => "first_separator",
            "has_title" => 1,
            "has_sub_title" => 1,
            "has_description" => 0,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 1,
            "ar" => [
                "title" => "إجعل منزلك أكثر أماناً",
                "sub_title" => "نوفر لك أحث التقنيات لجعل منزلك زكي وآمن",
            ],
        ]);

        $first_separator->file()->create([
            "path" => "seeders/pages/first_separator.webp",
            "type" => "image",
        ]);

        //counter Homepage
        $counter = Page::create([
            "identifier" => "counter_page",
            "has_title" => 1,
            "has_sub_title" => 0,
            "has_description" => 0,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 0,
            "en" => [
                "title" => "We show you our professional achievements in numbers, which show the acquired skills and trust of many clients.",
                // "sub_title" => "شركة الأنظمة الماسية تعتبر من أفضل الشركات فى المملكة العربية السعودية فى توفير الأنظمة الأمنية",
            ],
            "ar" => [
                "title" => "نعرض لكم إنجازاتنا المهنية بالأرقام، والتي توضح المهارات المكتسبة وثقة العديد من العملاء.",
                // "sub_title" => ""
            ],
        ]);
        $counter->file()->create([
            "path" => "seeders/pages/counter.jpg",
            "type" => "image",
        ]);

        //second_separator Homepage
        $second_separator = Page::create([
            "identifier" => "second_separator",
            "has_title" => 1,
            "has_sub_title" => 1,
            "has_description" => 0,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 1,
            "ar" => [
                "title" => "!لنبدء ببناء مطبخك",
                "sub_title" => "احصل على عرض أسعار",
            ],
            "en" => [
                "title" => "Let us build your kitchen!",
                "sub_title" => "Get A Quote",
            ],
        ]);

        $second_separator->file()->create([
            "path" => "seeders/pages/background.png",
            "type" => "image",
        ]);

        //about AboutPage
        $about = Page::create([
            "identifier" => "about",
            "has_title" => 1,
            "has_sub_title" => 0,
            "has_description" => 1,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 1,
            "ar" => [
                "title" => "عن المؤسسة",
                "description" => "<p>شركة رائدة متخصصة في مجال التخطيط الحضري والتصميم المعماري والتصميم الداخلي وصناعة الأثاث، وقد تم بناء الشركة على أساس ثقة العملاء والتي تعد حجر الأساس في كل ما نقوم به، ونضع في اعتبارنا أن كل مشروع يوكل إلينا هو جزء من شركتنا وجزء من نجاحنا وتقدمنا ​​نحو الأفضل.</p>",
            ],
            "en" => [
                "title" => "Lamsa For Design",
                "description" => "<p>A leading company specialized in the field of urban planning, architectural design, interior design, and the furniture
                industry. The company was built on the basis of customer trust, which is the cornerstone of everything we do, and we
                bear in mind that every project entrusted to us is part of our company and part of our success and progress for the
                better.</p>",
            ],
        ]);

        $about->file()->create([
            "path" => "seeders/pages/about.png",
            "type" => "image",
        ]);

        //our vision AboutPage
        $our_vision = Page::create([
            "identifier" => "our_vision",
            "has_title" => 1,
            "has_sub_title" => 0,
            "has_description" => 1,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 1,
            "ar" => [
                "title" => "رؤيتنا",
                "description" => "<p>أن نصبح المطور الأكثر إثارة للإعجاب والجوائز لمساحات الوجهة المفضلة من خلال قيادة التحول من الوجهات التي تركز على المعاملات إلى الوجهات التي تركز على المشاركة في المملكة العربية السعودية.</p>",
            ],
            "en" => [
                "title" => "Our Vision",
                "description" => "<p>To become the most admired and awarded developer of preferred destination spaces by leading the transformation from transactional to engagement-focused destinations in the Kingdom of Saudi Arabia.<p>",
            ],
        ]);

        $our_vision->file()->create([
            "path" => "seeders/pages/vision.jpg",
            "type" => "image",
        ]);

        //our mission AboutPage
        $our_mission = Page::create([
            "identifier" => "our_mission",
            "has_title" => 1,
            "has_sub_title" => 0,
            "has_description" => 1,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 1,
            "ar" => [
                "title" => "مهمتنا",
                "description" => "<p>تطوير وتشغيل وجهات فريدة ومميزة تتميز بإشراك الضيوف والعملاء والمجتمعات من خلال تجارب تعزز الولاء وتكرار الزيارات والقيمة مدى الحياة والتي تؤدي في النهاية إلى نمو لا مثيل له.</p>",
            ],
            "en" => [
                "title" => "Our Mission",
                "description" => "<p>To develop and operate unique and compelling destinations differentiated by engaging guests, customers and communities through experiences that foster loyalty, frequency of visits and lifetime value which ultimately drive and sustain unparalleled growth.</p>",
            ],
        ]);

        $our_mission->file()->create([
            "path" => "seeders/pages/mission.jpg",
            "type" => "image",
        ]);


        //Contact Us Page
        $contact_us = Page::create([
            "identifier" => "contact_us",
            "has_title" => 1,
            "has_sub_title" => 0,
            "has_description" => 1,
            "has_link" => 0,
            "has_video" => 0,
            "has_image" => 0,
            "ar" => [
                'title' => 'اتصل بنا',
                'description' => '<p>دع شركة لمسة للتخطيط الحضري والتصميم المعماري والتصميم الداخلي وصناعة الأثاث تكون بوابتك لدخول السوق والنمو بنجاح في المملكة العربية السعودية. اشترك معنا اليوم لإطلاق العنان للإمكانات الكاملة لعلامتك التجارية في هذه السوق الجديدة الواعدة.</p>'
            ],
            "en" => [
                'title' => 'Contact us',
                'description' => '<p>Let Lamsa Touch for Urban Planning, Architectural Design, Interior Design, And The Furniture Industry.to be your gateway to successful market entry and growth in Saudi Arabia. Partner with us today to unlock the full potential of your brand in this promising new market.</p>'
            ],
        ]);

    }
}
