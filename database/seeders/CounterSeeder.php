<?php

namespace Database\Seeders;

use App\Models\Counter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CounterSeeder extends Seeder
{
    public function run()
    {

        $number =   [ '395','2010' ];

        $en_title = ['Kitchens Designed', 'Since We Started'];
        $ar_title = ['المطابخ المصممة', 'منذ أن بدأنا'];

        // $icons = ['fas fa-camera', 'far fa-clock', 'far fa-address-card', 'fas fa-child'];

        for ($c = 0; $c < count($ar_title); $c++) {
            Counter::create([
                'ar' => [
                    'title' => $ar_title[$c],
                ],

                'en' => [
                    'title' => $en_title[$c],
                ],
                // 'icon' => $icons[$c],
                'number' => $number[$c],
                'status' => 1,
            ]);
        }
    }
}
