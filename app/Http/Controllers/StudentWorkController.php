<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentWork;
use App\Models\Program;

class StudentWorkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentWorks = StudentWork::with('program')->get();
        return view('student-works.index', compact('studentWorks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::all();
        return view('student-works.create', compact('programs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,program_id',
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'student_names' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:2100',
        ]);

        StudentWork::create($request->all());

        return redirect()->route('student-works.index')->with('success', 'Student work created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $studentWork = StudentWork::findOrFail($id);
        return view('student-works.show', compact('studentWork'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $studentWork = StudentWork::findOrFail($id);
        $programs = Program::all();
        return view('student-works.edit', compact('studentWork', 'programs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,program_id',
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'student_names' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:2100',
        ]);

        $studentWork = StudentWork::findOrFail($id);
        $studentWork->update($request->all());

        return redirect()->route('student-works.index')->with('success', 'Student work updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $studentWork = StudentWork::findOrFail($id);
        $studentWork->delete();

        return redirect()->route('student-works.index')->with('success', 'Student work deleted successfully.');
    }
}
