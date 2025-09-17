<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\NewsLetter;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call(LaratrustSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(SettingContactSeeder::class);
        $this->call(SliderSeeder::class);
        $this->call(FeatureSeeder::class);
        $this->call(CounterSeeder::class);
        $this->call(PageSeeder::class);
        $this->call(TestimonialSeeder::class);
        $this->call(TeamSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(ServicesSeeder::class);
        $this->call(ProjectsSeeder::class);
        // $this->call(CategoriesSeeder::class);
//        NewsLetter::factory(6000)->create();
    }
}
