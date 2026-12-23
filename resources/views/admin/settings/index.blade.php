@extends('layouts.admin')

@section('title', 'Settings | FITCOACH')

@section('content')

<div class="dashboard-welcome mb-4">
    <h2>Settings</h2>
    <p>Manage your account security and website appearance.</p>
</div>

<div class="row g-4">

    {{-- Change Password --}}
    <div class="col-lg-6">
        <div class="admin-card p-4">

            <h4 class="mb-2">Change Password</h4>

            <p class="text-muted mb-4">
                Update your account password to keep it secure.
            </p>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.settings.password') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Current Password</label>

                    <input
                        type="password"
                        name="current_password"
                        class="form-control"
                        placeholder="Enter current password"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter new password"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Confirm new password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-orange">
                    Update Password
                </button>

            </form>

        </div>
    </div>

    {{-- Appearance --}}
    <div class="col-lg-6">
        <div class="admin-card p-4">

            <h4 class="mb-2">Appearance</h4>

            <p class="text-muted mb-4">
                Customize the dashboard appearance.
            </p>

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h6 class="mb-1">Dark Mode</h6>

                    <small class="text-muted">
                        Use a dark theme for your dashboard.
                    </small>
                </div>

                <div class="form-check form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        id="darkModeSwitch"
                        checked
                    >
                </div>

            </div>

            <p class="text-muted mb-0">
                Dark mode is currently the default theme.
            </p>

        </div>
    </div>

</div>

@endsection