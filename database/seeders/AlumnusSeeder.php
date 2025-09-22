<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Alumnus;
use App\Models\Program;

class AlumnusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            Alumnus::create([
                'program_id' => $program->program_id,
                'name_th' => 'นายสุรชัย รักเรียน',
                'name_en' => 'Mr. Surachai Rakrian',
                'position_th' => 'หัวหน้าโปรแกรมเมอร์',
                'position_en' => 'Lead Programmer',
                'company_th' => 'บริษัท เทคโนโลยีไทย จำกัด',
                'company_en' => 'Tech Thai Co., Ltd.',
                'biography_th' => 'ทำงานในตำแหน่งสำคัญที่บริษัทเทคโนโลยีชั้นนำ และเป็นที่ปรึกษาด้านเทคนิคให้กับหลายองค์กร',
                'biography_en' => 'Works in a key position at a leading technology company and serves as a technical consultant for multiple organizations',
            ]);
            
            Alumnus::create([
                'program_id' => $program->program_id,
                'name_th' => 'นางสาวจิตรา ใจดี',
                'name_en' => 'Miss. Jitra Jaidee',
                'position_th' => 'ผู้จัดการโครงการ',
                'position_en' => 'Project Manager',
                'company_th' => 'บริษัท นวัตกรรมดิจิทัล จำกัด',
                'company_en' => 'Digital Innovation Co., Ltd.',
                'biography_th' => 'ประสบความสำเร็จในการจัดการโครงการซอฟต์แวร์ขนาดใหญ่ และได้รับรางวัลนวัตกรรมแห่งชาติ',
                'biography_en' => 'Successfully managed large-scale software projects and received the National Innovation Award',
            ]);
        }
    }
}
