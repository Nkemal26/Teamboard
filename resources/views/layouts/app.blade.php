<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TeamBoard') — Internal Intranet</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --tb-navy: #0f2942;
            --tb-navy-dark: #0a1d30;
            --tb-accent: #2563eb;
            --tb-teal: #0d9488;
            --tb-bg: #f1f5f9;
            --tb-border: rgba(15, 41, 66, 0.08);
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--tb-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .tb-navbar {
            background: linear-gradient(135deg, var(--tb-navy) 0%, #163a5c 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        .tb-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #5eead4;
        }

        .tb-navbar .nav-link {
            color: rgba(255, 255, 255, 0.82);
            font-weight: 500;
            font-size: 0.92rem;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .tb-navbar .nav-link:hover,
        .tb-navbar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.14);
        }

        .tb-search-input {
            background-color: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }

        .tb-search-input::placeholder {
            color: rgba(255, 255, 255, 0.65);
        }

        .tb-search-input:focus {
            background-color: #ffffff;
            color: #1e293b;
            border-color: #ffffff;
            box-shadow: none;
        }

        .card {
            border: 1px solid var(--tb-border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }

        .card-header {
            border-bottom: 1px solid var(--tb-border);
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            padding: 0.9rem 1.25rem;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary {
            background-color: var(--tb-navy);
            border-color: var(--tb-navy);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #163a5c;
            border-color: #163a5c;
        }

        .btn-outline-primary {
            color: var(--tb-navy);
            border-color: rgba(15, 41, 66, 0.25);
        }

        .btn-outline-primary:hover {
            background-color: var(--tb-navy);
            border-color: var(--tb-navy);
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #cbd5e1;
            padding: 0.55rem 0.85rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--tb-accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 600;
            border-bottom-width: 1px;
        }

        .tb-hover-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .tb-hover-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 41, 66, 0.08) !important;
        }

        main {
            flex: 1;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark tb-navbar sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 me-4" href="{{ auth()->check() ? route('home') : route('login') }}">
                <span class="tb-brand-icon">
                    <i class="bi bi-grid-1x2-fill"></i>
                </span>
                <span>TeamBoard</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                @auth
                    @php
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                        $latestNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                    @endphp

                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-house-door me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                                <i class="bi bi-person-badge me-1"></i> Directory
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}" href="{{ route('announcements.index') }}">
                                <i class="bi bi-megaphone me-1"></i> Announcements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" href="{{ route('documents.index') }}">
                                <i class="bi bi-folder2-open me-1"></i> Documents
                            </a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-sliders me-1"></i> Admin
                                </a>
                                <ul class="dropdown-menu border-0 shadow mt-2 rounded-3">
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2 text-primary"></i> Manage Users</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.departments.index') }}"><i class="bi bi-building me-2 text-primary"></i> Departments</a></li>
                                </ul>
                            </li>
                        @endif
                    </ul>

                    <form class="d-flex me-lg-3 my-2 my-lg-0" method="GET" action="{{ route('search') }}">
                        <div class="input-group input-group-sm">
                            <input type="search" name="q" value="{{ request('q') }}" class="form-control tb-search-input" placeholder="Search intranet...">
                            <button class="btn btn-light text-dark px-3" type="submit" title="Search"><i class="bi bi-search"></i></button>
                        </div>
                    </form>

                    <ul class="navbar-nav align-items-lg-center gap-1">
                        <!-- Notifications Bell -->
                        <li class="nav-item dropdown me-1">
                            <a class="nav-link position-relative {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                                <i class="bi bi-bell-fill"></i>
                                @if ($unreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                    </span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-end border-0 shadow mt-2 rounded-3 p-0" style="width: 320px;">
                                <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                    <span class="fw-bold small">Notifications</span>
                                    @if ($unreadCount > 0)
                                        <form method="POST" action="{{ route('notifications.read-all') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none small">Mark all read</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="list-group list-group-flush">
                                    @forelse ($latestNotifications as $note)
                                        <a href="{{ route('notifications.read', $note->id) }}"
                                           class="list-group-item list-group-item-action py-2 px-3 {{ is_null($note->read_at) ? 'bg-primary-subtle bg-opacity-25' : '' }}">
                                            <div class="d-flex gap-2 align-items-start">
                                                <i class="bi {{ $note->data['icon'] ?? 'bi-bell' }} text-primary mt-1"></i>
                                                <div class="min-w-0">
                                                    <div class="small fw-semibold text-truncate">{{ $note->data['message'] ?? 'Update' }}</div>
                                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $note->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="p-3 text-center text-muted small">No notifications yet.</div>
                                    @endforelse
                                </div>
                                <div class="border-top text-center py-2">
                                    <a href="{{ route('notifications.index') }}" class="small text-decoration-none fw-semibold">View all notifications</a>
                                </div>
                            </div>
                        </li>

                        <!-- User Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-2 py-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                @if (auth()->user()->avatar_path)
                                    <img src="{{ route('employees.avatar', auth()->user()) }}" alt="{{ auth()->user()->name }}" class="rounded-circle object-fit-cover border border-white border-opacity-50" width="30" height="30">
                                @else
                                    <span class="rounded-circle bg-white bg-opacity-25 text-white d-inline-flex align-items-center justify-content-center fw-semibold" style="width:30px;height:30px;font-size:0.75rem;">
                                        {{ auth()->user()->initials() }}
                                    </span>
                                @endif
                                <span class="d-none d-xl-inline">{{ auth()->user()->name }}</span>
                                <span class="badge {{ auth()->user()->isAdmin() ? 'bg-warning text-dark' : 'bg-info-subtle text-dark' }}">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2 rounded-3">
                                <li>
                                    <div class="px-3 py-2">
                                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                                        <div class="text-muted small">{{ auth()->user()->email }}</div>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person-gear me-2 text-secondary"></i> My Profile
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                @endauth

                @guest
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <span class="navbar-text text-white-50 small">
                                <i class="bi bi-shield-lock me-1"></i> Private Intranet &bull; Authorised Access Only
                            </span>
                        </li>
                    </ul>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted small">
            <span>&copy; {{ date('Y') }} <strong>TeamBoard</strong> &mdash; Internal Employee Platform</span>
            <span>Intranet Systems Development</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>