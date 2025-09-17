<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run()
    {
        $images = ['slider-img-1.jpg', 'slider-img-2.jpg', 'slider-img-3.jpg', 'slider-img-4.jpg'];
        $en_titles = ['Kitchen Designs', 'Kitchen Panels', 'Living Rooms', 'Dining Rooms'];
        $ar_titles = ['تصاميم المطبخ', 'لوحات المطبخ', 'غرف المعيشة', 'غرف الطعام'];
        $en_descriptions = ['<p>A kitchen that is all about conviviality! With its balanced colours of white and walnut</p>',
            '<p>Warmer thanks to the imitation walnut wood, more stylish with the taupe grey fr</p>',
            '<p>There is nothing like an XXL kitchen to give you plenty of storage space and style to …</p>',
            '<p>You will love taking time for yourself in this harmonious kitchen, whose ultra-matt fr…</p>'];

        $ar_descriptions = [
            '<p>مطبخ يجسد روح الود والمرح! بألوانه المتوازنة من الأبيض والجوز</p>',
            '<p>أكثر دفئًا بفضل تقليد خشب الجوز، وأكثر أناقة مع اللون الرمادي البني الفاتح</p>',
            '<p>لا يوجد شيء مثل المطبخ XXL الذي يوفر لك مساحة تخزين كبيرة وأناقة </p>',
            '<p>سوف تحب قضاء بعض الوقت لنفسك في هذا المطبخ المتناغم، والذي يتميز بأرضياته غير اللامعة للغاية.</p>'
        ];

        $icon = ['fa fa-clipboard', 'fa fa-star', 'fa fa-globe', 'fa fa-chess-rook' ];

        for ($s = 0; $s < count($ar_titles); $s++) {
            $slider = Slider::create([
                'ar' => [
                    'title' => $ar_titles[$s],
                    'description' => $ar_descriptions[$s]
                ],
                'en' => [
                    'title' => $en_titles[$s],
                    'description' => $en_descriptions[$s],

                ],
                'icon' => $icon[$s],
                'status' => 1
            ]);
            $slider->file()->create([
                'path' => 'seeders/sliders/' . $images[$s],
                'type' => 'image'
            ]);
        }
    }
}
