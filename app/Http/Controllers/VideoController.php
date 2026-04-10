<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    // Show videos (students)
    public function index()
    {
        $videos = Video::latest()->get();
        return view('videos.index', compact('videos'));
    }

    // Admin upload form
    public function create()
    {
        return view('admin.videos.create');
    }

    // Store video
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'video' => 'required|mimes:mp4,mov,avi|max:20000',
        ]);

        $file = $request->file('video');
        $filename = time() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('uploads/videos', $filename, 'public');

        Video::create([
            'title' => $request->title,
            'video' => 'storage/' . $path,
            'course' => $request->course,
        ]);

        return back()->with('success', 'Video uploaded!');
    }
}
