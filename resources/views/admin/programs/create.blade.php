@extends('layouts.admin')

@section('title', 'Add Program | FITCOACH')

@section('content')

<div class="mb-4">
    <h2>Add New Program</h2>
    <p class="text-secondary">Create a new training program.</p>
</div>

<div class="dashboard-card">

 <form action="{{ route('admin.programs.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Program Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" step="0.01">
        </div>

        <div class="mb-3">
            <label class="form-label">Program Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-4">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-orange">
            Save Program
        </button>

        <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection