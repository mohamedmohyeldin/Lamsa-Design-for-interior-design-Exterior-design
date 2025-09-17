<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
class ServicesSeeder extends Seeder
{

    public function run()
    {
        $images = ['01.jpg', '02.jpg', '03.jpg', '04.jpg', '05.jpg', '06.jpg'];
        $en_titles = ['Executing Internal And External Finishes', 'Characterization Table', 'Design Executive Plans', 'Commercial Design (cafes And Restaurants)', 'External Design', 'Interior Design For All Spaces'];
        $ar_titles = ['تنفيذ التشطيبات الداخلية والخارجية', 'جدول التوصيف', 'تصميم الخطط التنفيذية', 'التصميم التجاري (المقاهي والمطاعم)', 'التصميم الخارجي', 'التصميم الداخلي لجميع المساحات'];
        $en_description = [
            '<p>In the world of home decor and interior design, visuals are everything. So, it’s no surprise that lookbooks have been so commonly used by home decor brands through the years.In simple terms, a lookbook is a collection of beautiful images designed to tell a story and showcase what your brand has to offer. They’re similar to product catalogues, but focused less on individual products and more on aesthetics or, in other words, the “look.” <br><br>
                 *Furniture Layout and Space planning.<br>*Furniture, Fabric and Accessories Selections.<br>*Interior Detailing.<br>*Color and Paint Selection.<br>*Designing for Special Needs.<br>*Kitchen and Bathroom Design.<br>*Outdoor Living.</p>',
            '<p>Even with the experiences listed above, it can be hard for shoppers to know exactly what they want. Because, with home decor projects, it’s not just about the look or features of individual products. It’s about how all those products come together to create a living space that people can picture in their homes. So, that’s where you need to focus your efforts. <br><br>
                *Furniture Layout and Space planning.<br>*Furniture, Fabric and Accessories Selections.<br>*Interior Detailing.<br>*Color and Paint Selection.<br>*Designing for Special Needs.<br>*Kitchen and Bathroom Design.<br>*Outdoor Living.</p>',
            '<p>Unfortunately, with a lot of home decor and improvement products, it’s not as simple as clicking “buy now.” Whether it’s flooring, tile, or paint, you’re going to need to help shoppers determine how much product they need to order.<br><br>
               *Furniture Layout and Space planning.<br>*Furniture, Fabric and Accessories Selections.<br>*Interior Detailing.<br>*Color and Paint Selection.<br>*Designing for Special Needs.<br>*Kitchen and Bathroom Design.<br>*Outdoor Living.</p>',
            '<p>Every project is crucial to us – no matter how big or small or whether residential or industrial. [Lamsa Design] will work as your partner to ensure it is completed on time with exact precision. Right from understanding your requirements, planning, design, product sourcing, fabrication, manpower and finishing – everything will be managed by our professional team.<br><br>
                *Furniture Layout and Space planning.<br>*Furniture, Fabric and Accessories Selections.<br>*Interior Detailing.<br>*Color and Paint Selection.<br>*Designing for Special Needs.<br>*Kitchen and Bathroom Design.<br>*Outdoor Living.</p>',
            '<p>The main aspect that we focus on always is the quality of the products we use. When superior quality products are used it will avoid frequent maintenance and repair. At [Lamsa Design], we make sure the quality of the products used in your project is at par with leading industry standards. We only source products from reputed manufacturers, suppliers, and distributors across the world.<br>
               *Furniture Layout and Space planning.<br>*Furniture, Fabric and Accessories Selections.<br>*Interior Detailing.<br>*Color and Paint Selection.<br>*Designing for Special Needs.<br>*Kitchen and Bathroom Design.<br>*Outdoor Living.</p>',
            '<p>We guide you throughout the entire process, from the creative to the visualisation stages, including managing suppliers, carriers, and installation, taking care of every detail. Customised customer care with exclusive visits to our showrooms and privileged access to our artisan’s workshops.<br><br>
            *Furniture Layout and Space planning.<br>*Furniture, Fabric and Accessories Selections.<br>*Interior Detailing.<br>*Color and Paint Selection.<br>*Designing for Special Needs.<br>*Kitchen and Bathroom Design.<br>*Outdoor Living.</p>'];
        $ar_description = [
            '<p>في عالم الديكور المنزلي والتصميم الداخلي، تعد العناصر المرئية هي كل شيء. لذا، فليس من المستغرب أن تستخدم العلامات التجارية للديكور المنزلي كتيبات الصور على نطاق واسع على مر السنين. وبعبارات بسيطة، فإن كتيب الصور عبارة عن مجموعة من الصور الجميلة المصممة لسرد قصة وعرض ما تقدمه علامتك التجارية. وهي تشبه كتالوجات المنتجات، ولكنها تركز بشكل أقل على المنتجات الفردية وأكثر على الجماليات أو بعبارة أخرى، "المظهر".<br><br>
            *تخطيط الأثاث وتخطيط المساحه.<br>*اختيار ومواصفات الأثاث والأقمشة والإكسسوارات.<br>*التفاصيل الداخلية.<br>*اختيار الألوان والطلاء.<br>*التصميم للاحتياجات الخاصة.<br>*تصميم المطبخ والحمام.<br>*المعيشة في الهواء الطلق.</p>',
            '<p>حتى مع التجارب المذكورة أعلاه، قد يكون من الصعب على المتسوقين معرفة ما يريدونه بالضبط. لأن الأمر لا يتعلق فقط بمظهر أو ميزات المنتجات الفردية في مشاريع الديكور المنزلي. بل يتعلق بكيفية تجميع كل هذه المنتجات معًا لإنشاء مساحة معيشة يمكن للناس تخيلها في منازلهم. لذا، هذا هو المكان الذي تحتاج إلى تركيز جهودك فيه.<br><br>
            *تخطيط الأثاث وتخطيط المساحه.<br>*اختيار ومواصفات الأثاث والأقمشة والإكسسوارات.<br>*التفاصيل الداخلية.<br>*اختيار الألوان والطلاء.<br>*التصميم للاحتياجات الخاصة.<br>*تصميم المطبخ والحمام.<br>*المعيشة في الهواء الطلق.</p>',
            '<p>لسوء الحظ، مع وجود الكثير من منتجات الديكور والتحسين المنزلي، فإن الأمر ليس بهذه البساطة، حيث يمكنك النقر فوق "اشتر الآن". سواء كان الأمر يتعلق بالأرضيات أو البلاط أو الطلاء، فسوف تحتاج إلى مساعدة المتسوقين في تحديد كمية المنتج الذي يحتاجون إلى طلبه.<br><br>
            *تخطيط الأثاث وتخطيط المساحه.<br>*اختيار ومواصفات الأثاث والأقمشة والإكسسوارات.<br>*التفاصيل الداخلية.<br>*اختيار الألوان والطلاء.<br>*التصميم للاحتياجات الخاصة.<br>*تصميم المطبخ والحمام.<br>*المعيشة في الهواء الطلق.</p>',
            '<p>كل مشروع مهم بالنسبة لنا - بغض النظر عن حجمه أو صغره أو كونه سكنيًا أو صناعيًا. [لمسة ديزاين] ستعمل كشريك لك لضمان إكماله في الوقت المحدد بدقة متناهية. بدءًا من فهم متطلباتك والتخطيط والتصميم وتوريد المنتجات والتصنيع والقوى العاملة والتشطيب - سيتم إدارة كل شيء بواسطة فريقنا المحترف.<br><br>
           *تخطيط الأثاث وتخطيط المساحه.<br>*اختيار ومواصفات الأثاث والأقمشة والإكسسوارات.<br>*التفاصيل الداخلية.<br>*اختيار الألوان والطلاء.<br>*التصميم للاحتياجات الخاصة.<br>*تصميم المطبخ والحمام.<br>*المعيشة في الهواء الطلق.</p>',
            '<p>الجانب الرئيسي الذي نركز عليه دائمًا هو جودة المنتجات التي نستخدمها. عند استخدام منتجات عالية الجودة، سيتجنب ذلك الصيانة والإصلاح المتكرر. في [لمسة ديزاين]، نتأكد من أن جودة المنتجات المستخدمة في مشروعك تضاهي معايير الصناعة الرائدة. نحن نستورد المنتجات فقط من الشركات المصنعة والموردين والموزعين المشهورين في جميع أنحاء العالم.<br><br>
           *تخطيط الأثاث وتخطيط المساحه.<br>*اختيار ومواصفات الأثاث والأقمشة والإكسسوارات.<br>*التفاصيل الداخلية.<br>*اختيار الألوان والطلاء.<br>*التصميم للاحتياجات الخاصة.<br>*تصميم المطبخ والحمام.<br>*المعيشة في الهواء الطلق.</p>',
            '<p>نحن نرشدك طوال العملية بأكملها، من مرحلة الإبداع إلى مرحلة التصور، بما في ذلك إدارة الموردين وشركات النقل والتركيب، مع الاهتمام بكل التفاصيل. خدمة عملاء مخصصة مع زيارات حصرية لصالات العرض الخاصة بنا والوصول المميز إلى ورش العمل الحرفية لدينا.<br><br>
           *تخطيط الأثاث وتخطيط المساحه.<br>*اختيار ومواصفات الأثاث والأقمشة والإكسسوارات.<br>*التفاصيل الداخلية.<br>*اختيار الألوان والطلاء.<br>*التصميم للاحتياجات الخاصة.<br>*تصميم المطبخ والحمام.<br>*المعيشة في الهواء الطلق.</p>',];
        for ($s = 0; $s < count($en_titles); $s++) {
            $service = Service::create([
                'ar' => [
                    'title' => $ar_titles[$s],
                    'description'=> $ar_description[$s]
                ],
                'en' => [
                    'title' => $en_titles[$s],
                    'description'=> $en_description[$s]
                ],
                'status' => 1
            ]);
            $service->file()->create([
                'path' => 'seeders/services/' . $images[$s],
                'type' => 'image'
            ]);
        }

    }

}
