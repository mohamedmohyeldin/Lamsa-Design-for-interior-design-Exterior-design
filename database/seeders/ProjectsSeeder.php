<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectsSeeder extends Seeder
{

    public function run()
    {

        $images = ['1.jpg', '2.jpg', '3.jpg','4.jpg','5.jpg', '1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg',];
        $en_titles = ['Exterior', 'Commercial', 'Residential','Exterior', 'Commercial', 'Residential'];
        $ar_titles = ['تصميمات خارجيه', 'تجاري', 'سكني','تصميمات خارجيه', 'تجاري', 'سكني'];
        for ($s = 0; $s < count($en_titles); $s++) {
            $project = Project::create([
                'ar' => [
                    'title' => $ar_titles[$s],
                ],
                'en' => [
                    'title' => $en_titles[$s],
                ],
                'status' => 1
            ]);
            for ($p = 0; $p < count($images); $p++) {

                if ($p == 0) {
                    $project->file()->create([
                        'path' => 'seeders/project/' .$en_titles[$s].'/' .$images[$p],
                        'type' => 'image'
                    ]);
                } else {
                    $project->file()->create([
                        'path' => 'seeders/project/' .$en_titles[$s].'/' .$images[$p],
                        'type' => 'image' . $p
                    ]);
                }
            }
        }
        // loop data for projects
        $images = ['1.jpg','2.jpg','3.jpg', '4.jpg', '5.jpg','1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg'];
        $en_titles = ['Caffee and restaurant', 'Lobby Hotel','Caffee and restaurant', 'Lobby Hotel'];
        $ar_titles = ['فندق ومطعم', 'بهو الفندق', 'فندق ومطعم', 'بهو الفندق'];
        for ($s = 0; $s < count($en_titles); $s++) {
            $project = Project::create([
                'ar' => [
                    'title' => $ar_titles[$s],
                ],
                'en' => [
                    'title' => $en_titles[$s],
                ],
                'status' => 1
            ]);
            for ($p = 0; $p < count($images); $p++) {
                if ($p == 0) {
                    $project->file()->create([
                        'path' => 'seeders/project/' .$en_titles[$s] .'/' .$images[$p],
                        'type' => 'image'
                    ]);
                } else {
                    $project->file()->create([
                        'path' => 'seeders/project/' .$en_titles[$s] .'/' .$images[$p],
                        'type' => 'image' . $p
                    ]);
                }
            }
        }
    }



}
