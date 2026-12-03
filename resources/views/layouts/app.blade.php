<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Student Notice Board') | Student Notice Board</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-nb">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-megaphone-fill me-2"></i>Student Notice Board</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home', 'notices.show') ? 'active' : '' }}" href="{{ route('home') }}">Notices</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.notices.*') ? 'active' : '' }}" href="{{ route('admin.notices.index') }}">Manage Notices</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Categories</a></li>
                    <li class="nav-item ms-lg-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm" href="{{ route('login') }}"><i class="bi bi-shield-lock me-1"></i>Admin Login</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('hero')
    <div class="container py-4">
        @include('partials.alerts')
        @yield('content')
    </div>
</main>

<footer class="py-3 mt-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between small">
        <span>&copy; {{ date('Y') }} Student Notice Board Management System</span>
        <span>Built with Laravel &amp; MySQL &middot; Shakil Islam (ID: 093221510011), ZUMS</span>
    </div>
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script>
    // Delete confirmation for every form that has the data-confirm attribute
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>
