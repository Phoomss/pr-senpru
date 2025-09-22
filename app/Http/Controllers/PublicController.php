<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Program;
use App\Models\CareerOpportunity;
use App\Models\FacultyMember;
use App\Models\Laboratory;
use App\Models\StudentWork;
use App\Models\Alumnus;
use App\Models\Video;

class PublicController extends Controller
{
    public function index()
    {
        $program = Program::with(['activities', 'careerOpportunities', 'facultyMembers', 'laboratories', 'studentWorks', 'alumni', 'videos'])->first();
        $activities = $program->activities ?? collect();
        $careerOpportunities = $program->careerOpportunities ?? collect();
        $facultyMembers = $program->facultyMembers ?? collect();
        $laboratories = $program->laboratories ?? collect();
        $studentWorks = $program->studentWorks ?? collect();
        $alumni = $program->alumni ?? collect();
        $videos = $program->videos ?? collect();
        $primaryVideo = $videos->where('is_primary', true)->first();
        $updatedAt = $program?->updated_at;

        return view('index', compact('program', 'activities', 'careerOpportunities', 'facultyMembers', 'laboratories', 'studentWorks', 'alumni', 'videos', 'primaryVideo', 'updatedAt'));
    }
}
