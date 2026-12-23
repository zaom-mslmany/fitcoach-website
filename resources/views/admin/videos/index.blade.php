@extends('layouts.admin')

@section('title', 'Manage Videos | FITCOACH')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Workout Videos</h2>
        <p>Manage your workout videos.</p>
    </div>

    <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">
        Upload New Video
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


<form action="{{ route('admin.videos.index') }}" method="GET" class="mb-4">

    <div class="row g-3">

        <div class="col-md-6">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by video title..."
                value="{{ request('search') }}"
            >
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Status</option>

                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>

    </div>

</form>

<div class="table-responsive">
    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th>Video</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($videos as $video)
                <tr>
                    <td>
                        <video width="120" controls>
                            <source src="{{ asset('storage/' . $video->video_path) }}">
                        </video>
                    </td>

                    <td>{{ $video->title }}</td>

                    <td>{{ Str::limit($video->description, 50) }}</td>

                    <td>
                        @if($video->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.videos.show', $video->id) }}"
                           class="btn btn-sm btn-info">
                            View
                        </a>

                        <a href="{{ route('admin.videos.edit', $video->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.videos.destroy', $video->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this video?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">
                        No videos uploaded yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $videos->links() }}
</div>

@endsection