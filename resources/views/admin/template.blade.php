<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --admin-topbar-bg: #9c0b17;
            --admin-topbar-hover: #7e0812;
            --admin-sidebar-bg: #ffffff;
            --admin-sidebar-border: #e5e7eb;
            --admin-sidebar-text: #334155;
            --admin-sidebar-hover: #f8fafc;
            --admin-sidebar-active: #fef2f2;
            --admin-surface-bg: #f8f9fa;
        }

        body {
            background-color: var(--admin-surface-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-navbar {
            background-color: var(--admin-topbar-bg);
            min-height: 56px;
        }

        .admin-navbar .nav-link {
            color: rgba(255, 255, 255, 0.92);
            font-weight: 500;
            border-radius: 6px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .admin-navbar .nav-link:hover,
        .admin-navbar .nav-link:focus {
            color: #ffffff;
            background-color: var(--admin-topbar-hover);
        }

        .brand-logo {
            height: 38px;
            width: auto;
            object-fit: contain;
            border-radius: 6px;
            display: block;
        }

        .sidebar {
            width: 200px;
            min-height: calc(100vh - 56px);
            background-color: var(--admin-sidebar-bg);
            border-right: 1px solid var(--admin-sidebar-border);
            position: fixed;
            left: 0;
            top: 56px;
            padding-top: 16px;
            z-index: 1020;
        }

        .sidebar a {
            display: block;
            color: var(--admin-sidebar-text);
            padding: 10px 18px;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar a:hover {
            background-color: var(--admin-sidebar-hover);
            color: #0f172a;
        }

        .sidebar a.active {
            background-color: var(--admin-sidebar-active);
            color: #9c0b17;
            border-left: 4px solid #9c0b17;
            font-weight: 600;
        }

        .content {
            margin-top: 56px;
            margin-left: 200px;
            padding: 24px;
            flex: 1 0 auto;
        }

        .admin-footer {
            margin-left: 200px;
        }

        .card {
            border: 0;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
                top: 0;
                border-right: 0;
                border-bottom: 1px solid var(--admin-sidebar-border);
                padding-top: 8px;
                margin-top: 56px;
            }

            .content,
            .admin-footer {
                margin-top: 0;
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark admin-navbar fixed-top shadow-sm px-3">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2 py-0" href="{{ route('admin_dashboard') }}">
                <img src="{{ asset('img/logo2.jpg') }}" alt="Logo" class="brand-logo">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link px-2 py-1" href="{{ route('home') }}">Dashboard Web</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-decoration-none px-2 py-1">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <aside class="sidebar shadow-sm">
        <h6 class="text-uppercase text-muted px-3 mb-2 small fw-bold">Admin Menu</h6>
        <a href="{{ route('admin_dashboard') }}" class="{{ request()->routeIs('admin_dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
            Data Menu
        </a>
        <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">
            Artikel / Berita
        </a>
        <a href="{{ route('admin.company-profile.index') }}" class="{{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
            Profil Perusahaan
        </a>
        <a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
            Galeri
        </a>
    </aside>

    <main class="content">
        @yield('content')
    </main>

    <footer class="bg-white text-dark text-center border-top py-3 admin-footer">
        <div class="container-fluid">
            <p class="mb-0 small text-muted">&copy; {{ date('Y') }} MyProfile. All rights reserved.</p>
        </div>
    </footer>

    @yield('script')
</body>
</html>