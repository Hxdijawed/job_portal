<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\JobType;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 10 users
      // User::factory(10)->create();

        // Create 5 categories
        Category::factory(5)->create();

        // Create 5 job types
        JobType::factory(5)->create();
    }
}
