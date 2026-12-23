<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
   
     public function index(Request $request)
     {

    $query = Video::latest();

    // Search by title
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // Filter by status
    if ($request->filled('status')) {
        $query->where('is_active', $request->status);
    }

    $videos = $query->paginate(10)->withQueryString();

    return view('admin.videos.index', compact('videos'));

     }



    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video' => ['required', 'file', 'mimes:mp4,mov,webm,avi,mkv', 'max:102400'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['video_path'] = $request->file('video')
            ->store('videos', 'public');

        unset($validated['video']);

        Video::create($validated);

        return redirect()->route('admin.videos.index')
            ->with('success', 'Video uploaded successfully.');
    }

    public function show(Video $video)
    {
        return view('admin.videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm,avi,mkv', 'max:102400'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('video')) {
            Storage::disk('public')->delete($video->video_path);

            $validated['video_path'] = $request->file('video')
                ->store('videos', 'public');
        }

        unset($validated['video']);

        $video->update($validated);

        return redirect()->route('admin.videos.index')
            ->with('success', 'Video updated successfully.');
    }

    public function destroy(Video $video)
    {
        Storage::disk('public')->delete($video->video_path);

        $video->delete();

        return redirect()->route('admin.videos.index')
            ->with('success', 'Video deleted successfully.');
    }
}