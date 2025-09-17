<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\models\Team;
class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $images = ['01.png', '02.png', '03.png', '04.png'];
        $ar_titles =['شداد  ال سعود','رشيده بدر','سالم القحطاني','فرح عبدالله'];
        $en_titles = ['Shadad Al Saudi', 'Rashida Badr', 'Salem Al Qahtani','Farah Abdul Allah'];
        $en_job_titles =['Financial Manager', 'Civil Engineer', 'Designer', 'Architect'];
        $ar_job_titles = ['مدير مالي', 'مهندس مدني', 'مصمم', 'مهندس معماري'];


        for($te = 0; $te < count($ar_titles); $te++){
            $team = Team::create(['ar' => [
                    'title' => $ar_titles[$te],
                    'job_title' => $ar_job_titles[$te],
                ],
                'en' => [
                    'title'=> $en_titles[$te],
                    'job_title'=>$en_job_titles[$te] ,
                ],
                'status' => 1
            ]);

            $team->file()->create([
                'path'=> 'seeders/team/' .$images[$te],
                'type'=> 'image'
            ]);


        }
    }
}
