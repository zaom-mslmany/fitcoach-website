@extends('layouts.admin')

@section('title', 'Manage Programs | FITCOACH')

@section('content')


@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Training Programs</h2>
        <p class="text-secondary">Manage your training programs.</p>
    </div>

    <a href="{{ route('admin.programs.create') }}" class="btn btn-orange">
        Add New Program
    </a>
</div>

<div class="dashboard-card">

    <table class="table table-dark table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($programs as $program)
                <tr>
                    <td>
                        @if($program->image)
                            <img src="{{ asset('storage/' . $program->image) }}"
                                 width="60" height="60"
                                 style="object-fit: cover; border-radius: 8px;">
                        @else
                            No Image
                        @endif
                    </td>

                    <td>{{ $program->title }}</td>

                    <td>{{ Str::limit($program->description, 50) }}</td>

                    <td>{{ $program->price ?? 'Free' }}</td>

                    <td>
                        {{ $program->is_active ? 'Active' : 'Inactive' }}
                    </td>

                    <td>
            <a href="{{ route('admin.programs.edit', $program->id) }}"class="btn btn-sm btn-warning">
                                      Edit
            </a>

            <form action="{{ route('admin.programs.destroy', $program->id) }}"
               method="POST"
               class="d-inline"
               onsubmit="return confirm('Are you sure you want to delete this program?')">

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
                    <td colspan="6" class="text-center py-4">
                        No programs found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection