<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function apiIndex()
    {
        $stories = Story::select('id', 'title', 'country', 'category', 'latitude', 'longitude', 'image', 'audio', 'description', 'user_id')->get();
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
            'category' => 'required|in:mitologi,folklore,urban legend,dongeng,religi,non-fiksi',
            'description' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
            'audio' => 'nullable|mimes:mp3,wav,ogg,m4a|max:10240',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $data = $request->except(['images', 'audio']);

        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('images', 'public');
            }
            $data['image'] = json_encode($imagePaths);
        }

        if ($request->hasFile('audio')) {
            $data['audio'] = $request->file('audio')->store('audio', 'public');
        }

        $data['user_id'] = auth()->id();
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
        if (auth()->id() !== $story->user_id) {
            return redirect()->route('stories.index')->with('error', 'Anda tidak memiliki akses.');
        }
        return view('stories.edit', compact('story'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Story $story)
    {
        if (auth()->id() !== $story->user_id) {
            return redirect()->route('stories.index')->with('error', 'Anda tidak memiliki akses.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'category' => 'required|in:mitologi,folklore,urban legend,dongeng,religi,non-fiksi',
            'description' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
            'removed_images' => 'nullable|string',
            'audio' => 'nullable|mimes:mp3,wav,ogg,m4a|max:10240',
            'remove_audio' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $data = $request->except(['images', 'audio', 'removed_images', 'remove_audio']);

        // Handle existing images
        $currentImages = json_decode($story->image, true) ?? [];
        $removedImages = json_decode($request->removed_images, true) ?? [];

        // Filter out removed images from disk and array
        $updatedImages = array_filter($currentImages, function($path) use ($removedImages) {
            if (in_array($path, $removedImages)) {
                Storage::disk('public')->delete($path);
                return false;
            }
            return true;
        });

        // Add new images (append)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $updatedImages[] = $image->store('images', 'public');
            }
        }

        $data['image'] = json_encode(array_values($updatedImages));

        // Handle Audio Removal
        if ($request->remove_audio == '1') {
            if ($story->audio) {
                Storage::disk('public')->delete($story->audio);
                $data['audio'] = null;
            }
        }

        // Handle New Audio Upload (will overwrite removal if both happen, though JS prevents this)
        if ($request->hasFile('audio')) {
            if ($story->audio) {
                Storage::disk('public')->delete($story->audio);
            }
            $data['audio'] = $request->file('audio')->store('audio', 'public');
        }

        $story->update($data);

        return redirect()->route('stories.index')->with('success', 'Cerita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Story $story)
    {
        if (auth()->id() !== $story->user_id) {
            return redirect()->route('stories.index')->with('error', 'Anda tidak memiliki akses.');
        }

        if ($story->image) {
            $images = json_decode($story->image, true);
            if (is_array($images)) {
                foreach ($images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }
        }
        if ($story->audio) {
            Storage::disk('public')->delete($story->audio);
        }

        $story->delete();
        return redirect()->route('stories.index')->with('success', 'Cerita berhasil dihapus.');
    }
}
