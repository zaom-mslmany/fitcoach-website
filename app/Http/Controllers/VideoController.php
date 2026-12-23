<?php

namespace App\Http\Controllers;
use App\Models\Video;
use Illuminate\Http\Request;
class VideoController extends Controller
{
      public function index()
      {
        $videos = Video::where('is_active', true)
            ->latest()
            ->get();

        return view('pages.videos.index', compact('videos'));
    }
}






