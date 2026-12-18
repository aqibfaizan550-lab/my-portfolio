<?php

namespace Database\Seeders;

use App\Models\Chart;
use App\Models\Course;
use App\Models\Courses;
use App\Models\Footer;
use App\Models\HomePageEtc;
use App\Models\Information;
use App\Models\Project;
use App\Models\Projects;
use App\Models\Service;
use App\Models\Services;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default User
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 50 Records per model
        User::factory(50)->create();
        Chart::factory(50)->create();
        Services::factory(50)->create();
        HomePageEtc::factory(50)->create();
        Projects::factory(50)->create();
        Courses::factory(50)->create();
        Footer::factory(50)->create();
        Information::factory(50)->create();
    }
}