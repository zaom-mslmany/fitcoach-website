<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard | FITCOACH')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script>
        const savedTheme = localStorage.getItem('admin-theme') || 'dark';
        document.documentElement.setAttribute('data-admin-theme', savedTheme);
    </script>
</head>

<body class="admin-body admin-layout">

    <div class="admin-wrapper">

        <aside class="admin-sidebar">

            <div class="admin-logo">
                FIT<span>COACH</span>
            </div>

            <nav class="admin-nav">

                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link">
                    Dashboard
                </a>

                <a href="{{ route('admin.programs.index') }}" class="admin-nav-link">
                    Programs
                </a>

                <a href="{{ route('admin.videos.index') }}" class="admin-nav-link">
                    Workout Videos
                </a>

                <a href="{{ route('admin.settings') }}" class="admin-nav-link">
                    Settings
                </a>

            </nav>

            <div class="admin-sidebar-footer">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout-btn">
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        <main class="admin-main">

            <header class="admin-header">
                <h5>Admin Panel</h5>

                <span>
                    Welcome, {{ auth()->user()->name }}
                </span>
            </header>

            <section class="admin-content">
                @yield('content')
            </section>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const themeSwitch = document.getElementById('darkModeSwitch');

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-admin-theme', theme);
            localStorage.setItem('admin-theme', theme);

            if (themeSwitch) {
                themeSwitch.checked = theme === 'dark';
            }
        }

        applyTheme(savedTheme);

        if (themeSwitch) {
            themeSwitch.addEventListener('change', function () {
                applyTheme(this.checked ? 'dark' : 'light');
            });
        }
    </script>

</body>
</html>