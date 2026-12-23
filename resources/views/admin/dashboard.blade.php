@extends('layouts.admin')

@section('title', 'Dashboard | FITCOACH')

@section('content')

<div class="dashboard-welcome mb-4">
    <h2>Dashboard Overview</h2>

    <p>
        Welcome back, {{ auth()->user()->name }}.
        Here's your website overview.
    </p>
</div>

<div class="row g-4">

    <div class="col-lg-4 col-md-6">
        <div class="dashboard-card">
            <h6>Total Programs</h6>
            <h2>{{ $totalPrograms }}</h2>
            <p>Training Programs</p>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="dashboard-card">
            <h6>Active Programs</h6>
            <h2>{{ $activePrograms }}</h2>
            <p>Currently Available Programs</p>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="dashboard-card">
            <h6>Inactive Programs</h6>
            <h2>{{ $inactivePrograms }}</h2>
            <p>Unavailable Programs</p>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="dashboard-card">
            <h6>Total Videos</h6>
            <h2>{{ $totalVideos }}</h2>
            <p>Uploaded Videos</p>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="dashboard-card">
            <h6>Active Videos</h6>
            <h2>{{ $activeVideos }}</h2>
            <p>Currently Available Videos</p>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="dashboard-card">
            <h6>Inactive Videos</h6>
            <h2>{{ $inactiveVideos }}</h2>
            <p>Unavailable Videos</p>
        </div>
    </div>

</div>

@endsection