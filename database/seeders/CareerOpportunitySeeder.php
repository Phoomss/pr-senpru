<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CareerOpportunity;
use App\Models\Program;

class CareerOpportunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            CareerOpportunity::create([
                'program_id' => $program->program_id,
                'title_th' => 'นักพัฒนาซอฟต์แวร์',
                'title_en' => 'Software Developer',
                'description_th' => 'พัฒนาและบำรุงรักษาซอฟต์แวร์ต่างๆ ตามความต้องการขององค์กร',
                'description_en' => 'Develop and maintain various software according to organizational requirements',
            ]);
            
            CareerOpportunity::create([
                'program_id' => $program->program_id,
                'title_th' => 'นักวิเคราะห์ระบบ',
                'title_en' => 'System Analyst',
                'description_th' => 'วิเคราะห์และออกแบบระบบสารสนเทศเพื่อสนับสนุนการทำงานขององค์กร',
                'description_en' => 'Analyze and design information systems to support organizational operations',
            ]);
            
            CareerOpportunity::create([
                'program_id' => $program->program_id,
                'title_th' => 'ผู้จัดการโครงการซอฟต์แวร์',
                'title_en' => 'Software Project Manager',
                'description_th' => 'วางแผน จัดการ และควบคุมโครงการพัฒนาซอฟต์แวร์ตั้งแต่ต้นจนจบ',
                'description_en' => 'Plan, manage, and control software development projects from start to finish',
            ]);
        }
    }
}
