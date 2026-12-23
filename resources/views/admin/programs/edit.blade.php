@extends('layouts.admin')

@section('title', 'Edit Program | FITCOACH')

@section('content')

<h2 class="mb-4">Edit Program</h2>

<div class="dashboard-card">

    <form action="{{ route('admin.programs.update', $program->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Program Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $program->title) }}" required>
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"
                      rows="5" required>{{ old('description', $program->description) }}</textarea>
            @error('description') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control"
                   step="0.01" min="0"
                   value="{{ old('price', $program->price) }}">
            @error('price') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label>

            @if($program->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $program->image) }}"
                         width="120" class="rounded">
                </div>
            @endif

            <input type="file" name="image" class="form-control" accept="image/*">
            @error('image') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ old('is_active', $program->is_active) == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('is_active', $program->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-orange">Update Program</button>

        <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection