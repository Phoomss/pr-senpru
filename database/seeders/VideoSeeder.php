<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Video;
use App\Models\Program;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            Video::create([
                'program_id' => $program->program_id,
                'title_th' => 'แนะนำหลักสูตรวิศวกรรมซอฟต์แวร์',
                'title_en' => 'Introduction to Software Engineering Program',
                'url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ', // Placeholder URL
                'description_th' => 'วิดีโอแนะนำหลักสูตรวิศวกรรมซอฟต์แวร์ สาขาวิชาวิศวกรรมซอฟต์แวร์',
                'description_en' => 'Introduction video to the Software Engineering program',
                'is_primary' => true,
            ]);
            
            Video::create([
                'program_id' => $program->program_id,
                'title_th' => 'กิจกรรมนักศึกษาประจำปี 2565',
                'title_en' => 'Student Activities 2022',
                'url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ', // Placeholder URL
                'description_th' => 'ไฮไลท์กิจกรรมนักศึกษาที่จัดขึ้นในปี 2565',
                'description_en' => 'Highlights of student activities held in 2022',
                'is_primary' => false,
            ]);
        }
    }
}
