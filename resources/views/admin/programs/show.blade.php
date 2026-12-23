@extends('layouts.admin')

@section('title', 'Program Details | FITCOACH')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Program Details</h2>

    <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">
        Back to Programs
    </a>
</div>

<div class="dashboard-card">

    @if($program->image)
        <img src="{{ asset('storage/' . $program->image) }}"
             alt="{{ $program->title }}"
             style="width: 250px; height: 180px; object-fit: cover; border-radius: 12px;"
             class="mb-4">
    @endif

    <h3>{{ $program->title }}</h3>

    <p class="text-secondary mt-3">Description</p>
    <p>{{ $program->description }}</p>

    <p class="mt-3">
        <strong>Price:</strong>
        {{ $program->price ?? 'Free' }}
    </p>

    <p>
        <strong>Status:</strong>
        {{ $program->is_active ? 'Active' : 'Inactive' }}
    </p>

    <p class="text-secondary">
        Created: {{ $program->created_at->format('Y-m-d') }}
    </p>

</div>

@endsection