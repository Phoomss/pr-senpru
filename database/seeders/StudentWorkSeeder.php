<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StudentWork;
use App\Models\Program;

class StudentWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            StudentWork::create([
                'program_id' => $program->program_id,
                'title_th' => 'ระบบจัดการคลังสินค้าอัจฉริยะ',
                'title_en' => 'Smart Warehouse Management System',
                'description_th' => 'โปรเจกต์จบระดับปริญญาตรีที่พัฒนาเป็นเว็บแอปพลิเคชันสำหรับจัดการคลังสินค้าด้วย RFID',
                'description_en' => 'Undergraduate final project developed as a web application for warehouse management using RFID',
                'student_names' => 'นายสุรชัย รักเรียน, นางสาวสุนิสา งามจิต',
                'year' => 2025,
            ]);
            
            StudentWork::create([
                'program_id' => $program->program_id,
                'title_th' => 'แอปพลิเคชันแนะนำเมนูอาหารตามสุขภาพ',
                'title_en' => 'Health-Based Menu Recommendation Application',
                'description_th' => 'แอปพลิเคชันมือถือที่แนะนำเมนูอาหารตามโภชนาการและความชอบของผู้ใช้',
                'description_en' => 'Mobile application that recommends menus based on nutrition and user preferences',
                'student_names' => 'นายชัยชนะ ชนะชัย, นางสาวจิตรา ใจดี',
                'year' => 2025,
            ]);
        }
    }
}
