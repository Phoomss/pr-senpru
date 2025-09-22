<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumnus;
use App\Models\Program;

class AlumnusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumni = Alumnus::with('program')->get();
        return view('alumni.index', compact('alumni'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::all();
        return view('alumni.create', compact('programs'));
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
            'position_th' => 'nullable|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'company_th' => 'nullable|string|max:255',
            'company_en' => 'nullable|string|max:255',
            'biography_th' => 'nullable|string',
            'biography_en' => 'nullable|string',
        ]);

        Alumnus::create($request->all());

        return redirect()->route('alumni.index')->with('success', 'Alumnus created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $alumnus = Alumnus::findOrFail($id);
        return view('alumni.show', compact('alumnus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $alumnus = Alumnus::findOrFail($id);
        $programs = Program::all();
        return view('alumni.edit', compact('alumnus', 'programs'));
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
            'position_th' => 'nullable|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'company_th' => 'nullable|string|max:255',
            'company_en' => 'nullable|string|max:255',
            'biography_th' => 'nullable|string',
            'biography_en' => 'nullable|string',
        ]);

        $alumnus = Alumnus::findOrFail($id);
        $alumnus->update($request->all());

        return redirect()->route('alumni.index')->with('success', 'Alumnus updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $alumnus = Alumnus::findOrFail($id);
        $alumnus->delete();

        return redirect()->route('alumni.index')->with('success', 'Alumnus deleted successfully.');
    }
}
