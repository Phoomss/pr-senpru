<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\ProgramSeeder;
use Database\Seeders\ActivitySeeder;
use Database\Seeders\CareerOpportunitySeeder;
use Database\Seeders\FacultyMemberSeeder;
use Database\Seeders\FacultyResearchSeeder;
use Database\Seeders\LaboratorySeeder;
use Database\Seeders\StudentWorkSeeder;
use Database\Seeders\AlumnusSeeder;
use Database\Seeders\VideoSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        // create admin user
        $this->call(AdminUserSeeder::class);
        $this->call(ProgramSeeder::class);
        $this->call(ActivitySeeder::class);
        $this->call(CareerOpportunitySeeder::class);
        $this->call(FacultyMemberSeeder::class);
        $this->call(FacultyResearchSeeder::class);
        $this->call(LaboratorySeeder::class);
        $this->call(StudentWorkSeeder::class);
        $this->call(AlumnusSeeder::class);
        $this->call(VideoSeeder::class);
    }
}
