<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Program;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();

        if ($program) {
            Activity::create([
                'program_id' => $program->program_id,
                'title_th' => 'กิจกรรมที่ 1',
                'descript_th' => 'รายละเอียดกิจกรรมที่ 1',
                'activity_date' => '2025-10-01',
            ]);

            Activity::create([
                'program_id' => $program->program_id,
                'title_th' => 'กิจกรรมที่ 2',
                'descript_th' => 'รายละเอียดกิจกรรมที่ 2',
                'activity_date' => '2025-10-15',
            ]);
        }
    }
}
