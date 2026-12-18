<?php

namespace Database\Seeders;

use App\Models\ClassItem;
use App\Models\Facility;
use App\Models\Teacher;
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
        User::factory(10)->create();
        Facility::factory(10)->create();
        Teacher::factory(10)->create();
        ClassItem::factory(10)->create();
    }
}
