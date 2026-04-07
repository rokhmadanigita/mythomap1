<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function apiIndex()
    {
        $stories = Story::select('id', 'title', 'country', 'category', 'latitude', 'longitude')->get();
        return response()->json($stories);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stories = Story::all();
        return view('stories.index', compact('stories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'category' => 'required|in:mitologi,folklore,urban legend',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $data = $request->all();
        
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('images', 'public');
            }
            // Store multiple image paths as JSON
            $data['image'] = json_encode($imagePaths);
        }
        
        $data['user_id'] = auth()->id();
        // Remove images array from data since we've converted it to image JSON
        unset($data['images']);

        Story::create($data);

        return redirect()->route('stories.index')->with('success', 'Cerita berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Story $story)
    {
        return view('stories.show', compact('story'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Story $story)
    {
        return view('stories.edit', compact('story'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Story $story)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'category' => 'required|in:mitologi,folklore,urban legend',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $data = $request->all();
        
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('images', 'public');
            }
            // Store multiple image paths as JSON
            $data['image'] = json_encode($imagePaths);
        }
        
        // Remove images array from data since we've converted it to image JSON
        unset($data['images']);

        $story->update($data);

        return redirect()->route('stories.index')->with('success', 'Cerita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Story $story)
    {
        $story->delete();
        return redirect()->route('stories.index')->with('success', 'Cerita berhasil dihapus.');
    }
}
