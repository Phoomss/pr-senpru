<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $media = Media::all();
        return view('media.index', compact('media'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('media.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mediaable_id' => 'required|integer',
            'mediaable_type' => 'required|string|in:App\Models\Activity,App\Models\FacultyMember,App\Models\Laboratory,App\Models\StudentWork,App\Models\Alumnus',
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480',
            'is_cover' => 'nullable|boolean',
        ]);

        $filePath = $request->file('file')->store('media', 'public');
        
        // If this is a cover image, unset cover flag for other media of the same entity
        if ($request->is_cover) {
            Media::where('mediaable_id', $request->mediaable_id)
                ->where('mediaable_type', $request->mediaable_type)
                ->update(['is_cover' => false]);
        }
        
        Media::create([
            'mediaable_id' => $request->mediaable_id,
            'mediaable_type' => $request->mediaable_type,
            'file_path' => $filePath,
            'file_type' => $request->file('file')->getClientOriginalExtension(),
            'is_cover' => $request->is_cover ?? false,
        ]);

        return redirect()->route('media.index')->with('success', 'Media uploaded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $media = Media::findOrFail($id);
        return view('media.show', compact('media'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $media = Media::findOrFail($id);
        return view('media.edit', compact('media'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'mediaable_id' => 'required|integer',
            'mediaable_type' => 'required|string|in:App\Models\Activity,App\Models\FacultyMember,App\Models\Laboratory,App\Models\StudentWork,App\Models\Alumnus',
            'is_cover' => 'nullable|boolean',
        ]);

        $media = Media::findOrFail($id);
        
        // If this is a cover image, unset cover flag for other media of the same entity
        if ($request->is_cover && !$media->is_cover) {
            Media::where('mediaable_id', $request->mediaable_id)
                ->where('mediaable_type', $request->mediaable_type)
                ->update(['is_cover' => false]);
        }
        
        $media->update($request->all());

        return redirect()->route('media.index')->with('success', 'Media updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $media = Media::findOrFail($id);
        
        // Delete the file from storage
        \Storage::disk('public')->delete($media->file_path);
        
        $media->delete();

        return redirect()->route('media.index')->with('success', 'Media deleted successfully.');
    }
}
