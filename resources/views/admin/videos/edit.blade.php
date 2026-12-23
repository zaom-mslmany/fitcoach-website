@extends('layouts.admin')

@section('title', 'Edit Video | FITCOACH')

@section('content')

<div class="mb-4">
    <h2>Edit Video</h2>
</div>

<div class="card bg-dark text-white border-secondary">
    <div class="card-body">

        <form action="{{ route('admin.videos.update', $video->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Video Title</label>
                <input type="text" name="title" class="form-control"
                    value="{{ old('title', $video->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $video->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Video</label>
                <video controls width="100%">
                    <source src="{{ asset('storage/' . $video->video_path) }}">
                </video>
            </div>

            <div class="mb-3">
                <label class="form-label">Replace Video (Optional)</label>
                <input type="file" name="video" class="form-control"
                    accept=".mp4,.mov,.webm,.avi,.mkv">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ old('is_active', $video->is_active) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('is_active', $video->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">Update Video</button>

            <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">Cancel</a>

        </form>

    </div>
</div>

@endsection