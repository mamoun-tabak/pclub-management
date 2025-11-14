<?php

namespace Database\Seeders;

use App\Models\Committee;
use App\Models\Student;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Committee::factory(5)->hasStudents(10)->create();

        // Student::factory()->mamoun()->create();
    }
}
