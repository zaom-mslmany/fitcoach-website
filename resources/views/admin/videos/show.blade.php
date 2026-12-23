@extends('layouts.admin')

@section('title', 'Video Details | FITCOACH')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Video Details</h2>

    <div>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
            Back
        </a>

        <a href="{{ route('admin.videos.edit', $video->id) }}" class="btn btn-warning">
            Edit Video
        </a>
    </div>
</div>

<div class="card bg-dark text-white border-secondary">
    <div class="card-body">

        <h4>{{ $video->title }}</h4>

        <p class="text-secondary">
            {{ $video->description ?? 'No description available.' }}
        </p>

        <p>
            Status:

            @if($video->is_active)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </p>

        <hr>

        <video controls width="100%">
            <source src="{{ asset('storage/' . $video->video_path) }}">
            Your browser does not support video playback.
        </video>

    </div>
</div>

@endsection