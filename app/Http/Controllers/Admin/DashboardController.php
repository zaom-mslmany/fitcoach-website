<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Video;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPrograms = Program::count();

        $activePrograms = Program::where('is_active', true)->count();

        $inactivePrograms = Program::where('is_active', false)->count();

        $totalVideos = Video::count();

        $activeVideos = Video::where('is_active', true)->count();

        $inactiveVideos = Video::where('is_active', false)->count();

        return view('admin.dashboard', compact(
            'totalPrograms',
            'activePrograms',
            'inactivePrograms',
            'totalVideos',
            'activeVideos',
            'inactiveVideos'
        ));
    }
}