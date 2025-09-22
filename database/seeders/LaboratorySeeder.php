<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Laboratory;
use App\Models\Program;

class LaboratorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            Laboratory::create([
                'program_id' => $program->program_id,
                'name_th' => 'ห้องปฏิบัติการพัฒนาซอฟต์แวร์',
                'name_en' => 'Software Development Lab',
                'description_th' => 'ห้องปฏิบัติการสำหรับการพัฒนาแอปพลิเคชันซอฟต์แวร์ทุกประเภท',
                'description_en' => 'Laboratory for developing all types of software applications',
            ]);
            
            Laboratory::create([
                'program_id' => $program->program_id,
                'name_th' => 'ห้องปฏิบัติการระบบเครือข่าย',
                'name_en' => 'Network Systems Lab',
                'description_th' => 'ห้องปฏิบัติการสำหรับการศึกษาและทดลองระบบเครือข่ายคอมพิวเตอร์',
                'description_en' => 'Laboratory for studying and experimenting with computer network systems',
            ]);
        }
    }
}
