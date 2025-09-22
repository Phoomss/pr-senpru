<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FacultyMember;
use App\Models\Program;

class FacultyMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            FacultyMember::create([
                'program_id' => $program->program_id,
                'name_th' => 'ดร. สมชาย ใจดี',
                'name_en' => 'Dr. Somchai Jaidee',
                'position_th' => 'หัวหน้าสาขา',
                'position_en' => 'Head of Department',
                'email' => 'somchai@example.com',
                'phone' => '02-123-4567',
                'biography_th' => 'จบปริญญาเอกด้านวิศวกรรมซอฟต์แวร์จากมหาวิทยาลัยชั้นนำของสหรัฐอเมริกา',
                'biography_en' => 'Ph.D. in Software Engineering from a leading university in the United States',
                'display_order' => 1,
            ]);
            
            FacultyMember::create([
                'program_id' => $program->program_id,
                'name_th' => 'ผศ. สมหญิง รักเรียน',
                'name_en' => 'Asst. Prof. Somying Rakrian',
                'position_th' => 'ผู้ช่วยศาสตราจารย์',
                'position_en' => 'Assistant Professor',
                'email' => 'somying@example.com',
                'phone' => '02-123-4568',
                'biography_th' => 'เชี่ยวชาญด้านปัญญาประดิษฐ์และการเรียนรู้ของเครื่อง',
                'biography_en' => 'Expert in artificial intelligence and machine learning',
                'display_order' => 2,
            ]);
            
            FacultyMember::create([
                'program_id' => $program->program_id,
                'name_th' => 'อ. สมศรี งามจิต',
                'name_en' => 'Lect. Somsri Ngamjit',
                'position_th' => 'อาจารย์',
                'position_en' => 'Lecturer',
                'email' => 'somsri@example.com',
                'phone' => '02-123-4569',
                'biography_th' => 'เชี่ยวชาญด้านการพัฒนาเว็บแอปพลิเคชันและฐานข้อมูล',
                'biography_en' => 'Expert in web application development and databases',
                'display_order' => 3,
            ]);
        }
    }
}
