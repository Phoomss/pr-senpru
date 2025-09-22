<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Program;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $videos = Video::with('program')->get();
        return view('videos.index', compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::all();
        return view('videos.create', compact('programs'));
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
            'url' => 'required|url',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'is_primary' => 'nullable|boolean',
        ]);

        // Ensure only one primary video per program
        if ($request->is_primary) {
            Video::where('program_id', $request->program_id)->update(['is_primary' => false]);
        }

        Video::create($request->all());

        return redirect()->route('videos.index')->with('success', 'Video created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $video = Video::findOrFail($id);
        return view('videos.show', compact('video'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $video = Video::findOrFail($id);
        $programs = Program::all();
        return view('videos.edit', compact('video', 'programs'));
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
            'url' => 'required|url',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'is_primary' => 'nullable|boolean',
        ]);

        $video = Video::findOrFail($id);
        
        // Ensure only one primary video per program
        if ($request->is_primary && !$video->is_primary) {
            Video::where('program_id', $request->program_id)->update(['is_primary' => false]);
        }

        $video->update($request->all());

        return redirect()->route('videos.index')->with('success', 'Video updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $video = Video::findOrFail($id);
        $video->delete();

        return redirect()->route('videos.index')->with('success', 'Video deleted successfully.');
    }
}
