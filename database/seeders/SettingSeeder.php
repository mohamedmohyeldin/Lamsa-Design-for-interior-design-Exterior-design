<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run()
    {
        $setting = Setting::create([
            'ar' => [
                'website_title' => 'لمسه التصميم',
                'footer_description' => '<p>شركة رائدة متخصصة في مجال التخطيط الحضري ، والتصميم المعماري ، والتصميم الداخلي ، وصناعة الأثاث</p>',
                'address' => 'خالد بن الوليد، الرياض،النسيم الغربي ، المملكة العربية السعودية',
                'copyrights' => 'جميع الحقوق محفوظة لشركة لمسه للتصميم © 2024',
                'meta_keywords' => 'متخصصون في التصميم الداخلي والحدائق والواجهات الخارجية وتنفيذ جميع الأعمال',
                'meta_title' => 'لمسه التصميم',
                'meta_description' => 'شركة رائدة متخصصة في مجال التخطيط الحضري ، والتصميم المعماري ، والتصميم الداخلي ، وصناعة الأثاث. تم بناء الشركة على أساس ثقة العملاء ، وهو حجر الزاوية.',
            ],
            'en' => [
                'website_title' => 'Lamsa Desing',
                'footer_description' => '<p>A Leading Company Specialized In The Field Of Urban Planning, Architectural Design, Interior Design, And The Furniture Industry.</p>',
                'address' => 'Khalid ibn waleed, An Nasim Al Gharbi, Riyadah, KSA, Riyadh, Saudi Arabia',
                'copyrights' => 'All Rights Reserved To Lamsa For Design © 2024',
                'meta_keywords' => 'They specialize in interior design, gardens, external interfaces and the implementation of all works',
                'meta_title' => 'Lamsa Desing',
                'meta_description' => 'A Leading Company Specialized In The Field Of Urban Planning, Architectural Design, Interior Design, And The Furniture Industry. The Company Was Built On The Basis Of Customer Trust, Which Is The Cornerstone.',
            ],
            'contact_email' => 'admin@touchksa.com',
            'newsletter_email' => 'admin@touchksa.com',
            'map' => '<iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d226.5162725624934!2d46.830917248999526!3d24.71794025653597!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjTCsDQzJzA0LjUiTiA0NsKwNDknNTEuNiJF!5e0!3m2!1sen!2seg!4v1730110490229!5m2!1sen!2seg" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
        ]);
        $setting->file()->create([
            'path' => 'seeders/settings/logo.png',
            'type' => 'logo'
        ]);

        $setting->file()->create([
            'path' => 'seeders/settings/logo-white.png',
            'type' => 'white_logo'
        ]);

        $setting->file()->create([
            'path' => 'seeders/settings/logo.png',
            'type' => 'favicon'
        ]);

        $setting->file()->create([
            'path' => 'seeders/settings/',
            'type' => 'contact_img'
        ]);

        $setting->file()->create([
            'path' => 'seeders/settings/logo-white.png',
            'type' => 'footer_img'
        ]);


        $setting->file()->create([
            'path' => 'seeders/settings/breadcrumb.jpg',
            'type' => 'breadcrumb'
        ]);
    }
}
