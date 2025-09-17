<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $images=['01.png', '02.png', '01.png', '02.png'];
        $en_titles=['Hamdan Ibrahim','Asmahan El Fahd','Abduallah Zayed','Samira Al Qahtani'];
        $ar_titles = ['حمدان إبراهيم', 'أسمهان الفهد', 'عبدالله زايد', 'سميره القحطاني'];
        $en_description = ['<p>One of the best designers I have ever dealt with</p>', '<p>lamsa one of the best company for designing and home decoration, i love this company so much.</p>',
        '<p>They have designs and ideas for decorations of the most wonderful </p>', '<p>impressed by the professionalism and attention to detail</p>'];
        $ar_description = ['<p>من أفضل المصممين الذين تعاملت معهم على الإطلاق</p>', '<p>لمسة واحدة من أفضل الشركات لتصميم وديكور المنزل، وأنا أحب هذه الشركة كثيرا.</p>',
         '<p>لديهم تصاميم وافكار للديكورات من اروع ما يكون</p>', '<p>أعجبت بالاحترافية والاهتمام بالتفاصيل</p>'];

        for($t = 0; $t < count($ar_titles); $t++){
            $testimonial = Testimonial::create([
                'ar'=>[
                    'title'=> $ar_titles[$t],
                    'description' => $ar_description[$t]
                ],

                'en'=>[
                    'title'=> $en_titles[$t],
                    'description'=>$en_description[$t]
                ],
                'status'=>1
            ]);
            $testimonial->file()->create([
                'path'=> 'seeders/testimonial/' .$images[$t],
                'type' => 'image'
            ]);
        }
    }
}
