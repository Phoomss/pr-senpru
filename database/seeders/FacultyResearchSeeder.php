<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FacultyResearch;
use App\Models\FacultyMember;

class FacultyResearchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facultyMembers = FacultyMember::all();
        
        if ($facultyMembers->count() > 0) {
            // Research for first faculty member
            FacultyResearch::create([
                'faculty_id' => $facultyMembers[0]->faculty_id,
                'title_th' => 'การพัฒนาซอฟต์แวร์ที่มีประสิทธิภาพสูง',
                'title_en' => 'High-Performance Software Development',
                'description_th' => 'งานวิจัยเกี่ยวกับการพัฒนาซอฟต์แวร์ที่สามารถประมวลผลข้อมูลจำนวนมากได้อย่างรวดเร็ว',
                'description_en' => 'Research on software development that can process large amounts of data quickly',
                'publication_date' => '2025-01-15',
            ]);
            
            // Research for second faculty member
            FacultyResearch::create([
                'faculty_id' => $facultyMembers[1]->faculty_id,
                'title_th' => 'การประยุกต์ใช้ปัญญาประดิษฐ์ในภาคธุรกิจ',
                'title_en' => 'AI Applications in Business',
                'description_th' => 'วิจัยการใช้เทคโนโลยีปัญญาประดิษฐ์ในการปรับปรุงกระบวนการทำงานขององค์กร',
                'description_en' => 'Research on using AI technology to improve organizational workflows',
                'publication_date' => '2025-03-22',
            ]);
        }
    }
}
