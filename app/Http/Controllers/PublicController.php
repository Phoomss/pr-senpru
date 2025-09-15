<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Program;

class PublicController extends Controller
{
    public function index()
    {
        $program = Program::first();
        $activities = Activity::all();
        $updatedAt = $program?->updated_at;

        return view('index', compact('program', 'activities', 'updatedAt'));
    }
}
