<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - La Pastaia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root { --maroon: #7C1D1D; --maroon-dark: #5E1515; --sidebar-w: 260px; }
        body { font-family: 'Poppins', sans-serif; background-color: #f4f5f7; }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w);
            background: #1f2024; color: #cbd5e1; z-index: 1040;
            display: flex; flex-direction: column; transition: transform .25s ease;
        }
        .sidebar .brand {
            padding: 1.25rem 1.5rem; color: #fff; font-weight: 600; font-size: 1.15rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar .nav-label {
            font-size: .7rem; letter-spacing: .08em; text-transform: uppercase;
            padding: 1.25rem 1.5rem .5rem; color: #6b7280;
        }
        .sidebar .nav-item-link {
            display: flex; align-items: center; gap: .75rem; width: calc(100% - 1.5rem);
            margin: .15rem .75rem; padding: .65rem 1rem; border-radius: .6rem;
            color: #cbd5e1; text-decoration: none; background: none; border: 0; text-align: left;
            font-size: .92rem;
        }
        .sidebar .nav-item-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-item-link.active { background: var(--maroon); color: #fff; }
        .sidebar .nav-item-link i { font-size: 1.1rem; }
        .sidebar-footer { margin-top: auto; padding-bottom: 1rem; border-top: 1px solid rgba(255,255,255,.08); }

        /* ===== Konten utama ===== */
        .main-wrapper { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: .75rem 1.5rem; }
        .content { padding: 1.5rem; flex: 1; }

        .sidebar-backdrop {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            .main-wrapper { margin-left: 0; }
        }

        /* ===== Komponen ===== */
        .btn-maroon {
            --bs-btn-color: #fff; --bs-btn-bg: var(--maroon); --bs-btn-border-color: var(--maroon);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--maroon-dark); --bs-btn-hover-border-color: var(--maroon-dark);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: #4a1010; --bs-btn-active-border-color: #4a1010;
        }
        .text-maroon { color: var(--maroon) !important; }
        .kpi-icon {
            width: 52px; height: 52px; border-radius: 1rem; display: flex;
            align-items: center; justify-content: center; font-size: 1.5rem;
        }
        .thumb-menu { width: 72px; height: 54px; object-fit: cover; border-radius: .5rem; }
        .form-control:focus, .form-select:focus {
            border-color: var(--maroon); box-shadow: 0 0 0 .2rem rgba(124, 29, 29, .15);
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="brand"><i class="bi bi-cup-hot-fill me-2"></i>La Pastaia</div>

        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('menus.index') }}"
           class="nav-item-link {{ request()->routeIs('menus.index', 'menus.create', 'menus.edit', 'menus.show') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard Data Menu
        </a>
        <a href="{{ route('katalog.index') }}" target="_blank" class="nav-item-link">
            <i class="bi bi-shop"></i> Lihat Katalog Publik
        </a>
        <a href="{{ route('menus.export-pdf') }}" class="nav-item-link">
            <i class="bi bi-file-earmark-pdf-fill"></i> Export Laporan PDF
        </a>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="nav-item-link">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- Area utama --}}
    <div class="main-wrapper">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary d-lg-none" id="btnSidebar" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-semibold">@yield('page_title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-4 text-maroon"></i>
                <div class="lh-1 d-none d-sm-block">
                    <div class="fw-semibold">{{ Auth::user()->name }}</div>
                    <small class="text-muted">{{ Auth::user()->username }}</small>
                </div>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 auto-dismiss" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="text-center text-muted py-3 border-top bg-white">
            <small>&copy; {{ date('Y') }} La Pastaia &middot; UAS Rekayasa Web &middot; 251011700622</small>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(function () {
            // Buka / tutup sidebar di layar kecil
            $('#btnSidebar, #sidebarBackdrop').on('click', function () {
                $('#sidebar').toggleClass('show');
                $('#sidebarBackdrop').toggleClass('show');
            });

            // Alert sukses hilang otomatis setelah 4 detik
            setTimeout(function () {
                $('.auto-dismiss').fadeOut(400, function () { $(this).remove(); });
            }, 4000);
        });
    </script>
    @stack('scripts')
</body>
</html>