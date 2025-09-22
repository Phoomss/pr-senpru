<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FacultyMember;
use App\Models\Program;

class FacultyMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facultyMembers = FacultyMember::with('program')->orderBy('display_order')->get();
        return view('faculty-members.index', compact('facultyMembers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::all();
        return view('faculty-members.create', compact('programs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,program_id',
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position_th' => 'required|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'biography_th' => 'nullable|string',
            'biography_en' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
        ]);

        FacultyMember::create($request->all());

        return redirect()->route('faculty-members.index')->with('success', 'Faculty member created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $facultyMember = FacultyMember::with('research')->findOrFail($id);
        return view('faculty-members.show', compact('facultyMember'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $facultyMember = FacultyMember::findOrFail($id);
        $programs = Program::all();
        return view('faculty-members.edit', compact('facultyMember', 'programs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,program_id',
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position_th' => 'required|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'biography_th' => 'nullable|string',
            'biography_en' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
        ]);

        $facultyMember = FacultyMember::findOrFail($id);
        $facultyMember->update($request->all());

        return redirect()->route('faculty-members.index')->with('success', 'Faculty member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $facultyMember = FacultyMember::findOrFail($id);
        $facultyMember->delete();

        return redirect()->route('faculty-members.index')->with('success', 'Faculty member deleted successfully.');
    }
}
