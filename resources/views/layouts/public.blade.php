<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'La Pastaia')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root { --maroon: #7C1D1D; --maroon-dark: #5E1515; }
        body { font-family: 'Poppins', sans-serif; background-color: #faf6f3; }

        .navbar-maroon { background-color: var(--maroon); }

        .btn-maroon {
            --bs-btn-color: #fff; --bs-btn-bg: var(--maroon); --bs-btn-border-color: var(--maroon);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--maroon-dark); --bs-btn-hover-border-color: var(--maroon-dark);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: #4a1010; --bs-btn-active-border-color: #4a1010;
            --bs-btn-disabled-bg: var(--maroon); --bs-btn-disabled-border-color: var(--maroon);
        }
        .btn-outline-maroon {
            --bs-btn-color: var(--maroon); --bs-btn-border-color: var(--maroon);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--maroon); --bs-btn-hover-border-color: var(--maroon);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--maroon-dark); --bs-btn-active-border-color: var(--maroon-dark);
        }
        .text-maroon { color: var(--maroon) !important; }

        .menu-card { transition: transform .2s ease, box-shadow .2s ease; }
        .menu-card:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.12) !important; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand navbar-dark navbar-maroon sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('katalog.index') }}">
                <i class="bi bi-cup-hot-fill me-1"></i> La Pastaia
            </a>

            {{-- Link navigasi --}}
            <ul class="navbar-nav flex-row gap-1 me-auto ms-2">
                <li class="nav-item">
                    <a class="nav-link px-2 {{ request()->routeIs('katalog.*') ? 'active fw-semibold' : '' }}"
                       href="{{ route('katalog.index') }}">
                        <i class="bi bi-grid"></i><span class="d-none d-sm-inline ms-1">Katalog</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}"
                       href="{{ route('about') }}">
                        <i class="bi bi-info-circle"></i><span class="d-none d-sm-inline ms-1">Tentang</span>
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                {{-- Tombol keranjang (diisi oleh halaman katalog) --}}
                @yield('navbar_cart')

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        <i class="bi bi-person-lock me-1"></i><span class="d-none d-sm-inline">Login Admin</span>
                    </a>
                @endguest

                @auth
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-speedometer2 me-1"></i><span class="d-none d-sm-inline">Dashboard Admin</span>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted py-4 border-top bg-white">
        <small>&copy; {{ date('Y') }} La Pastaia &middot; UAS Rekayasa Web &middot; 251011700622</small>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>