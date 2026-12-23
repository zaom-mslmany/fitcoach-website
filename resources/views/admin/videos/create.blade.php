@extends('layouts.admin')

@section('title', 'Upload Video | FITCOACH')

@section('content')

<div class="mb-4">
    <h2>Upload New Video</h2>
    <p>Add a new workout video to your website.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-card">

    <form action="{{ route('admin.videos.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Video Title</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Video File</label>
            <input type="file"
                   name="video"
                   class="form-control"
                   accept=".mp4,.mov,.webm,.avi,.mkv"
                   required>
            <small class="text-muted">
                Allowed formats: MP4, MOV, WEBM, AVI, MKV. Maximum size: 100 MB.
            </small>
        </div>

        <div class="mb-4">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Upload Video
        </button>

        <a href="{{ route('admin.videos.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection