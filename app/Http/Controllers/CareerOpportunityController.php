<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CareerOpportunity;
use App\Models\Program;

class CareerOpportunityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $careerOpportunities = CareerOpportunity::with('program')->get();
        return view('career-opportunities.index', compact('careerOpportunities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::all();
        return view('career-opportunities.create', compact('programs'));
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
        ]);

        CareerOpportunity::create($request->all());

        return redirect()->route('career-opportunities.index')->with('success', 'Career opportunity created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $careerOpportunity = CareerOpportunity::findOrFail($id);
        return view('career-opportunities.show', compact('careerOpportunity'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $careerOpportunity = CareerOpportunity::findOrFail($id);
        $programs = Program::all();
        return view('career-opportunities.edit', compact('careerOpportunity', 'programs'));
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
        ]);

        $careerOpportunity = CareerOpportunity::findOrFail($id);
        $careerOpportunity->update($request->all());

        return redirect()->route('career-opportunities.index')->with('success', 'Career opportunity updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $careerOpportunity = CareerOpportunity::findOrFail($id);
        $careerOpportunity->delete();

        return redirect()->route('career-opportunities.index')->with('success', 'Career opportunity deleted successfully.');
    }
}
