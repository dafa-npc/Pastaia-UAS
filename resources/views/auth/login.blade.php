<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - La Pastaia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root { --maroon: #7C1D1D; --maroon-dark: #5E1515; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background-color: #3b0d0d;
            background-image:
                linear-gradient(135deg, rgba(124, 29, 29, .88), rgba(30, 8, 8, .92)),
                url('https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
        }
        .login-icon {
            width: 72px; height: 72px; border-radius: 50%;
            background: var(--maroon); color: #fff; font-size: 2rem;
            display: flex; align-items: center; justify-content: center;
            margin: -52px auto 1rem; box-shadow: 0 .5rem 1rem rgba(0,0,0,.25);
        }
        .btn-maroon {
            --bs-btn-color: #fff; --bs-btn-bg: var(--maroon); --bs-btn-border-color: var(--maroon);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--maroon-dark); --bs-btn-hover-border-color: var(--maroon-dark);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: #4a1010; --bs-btn-active-border-color: #4a1010;
        }
        .form-control:focus {
            border-color: var(--maroon); box-shadow: 0 0 0 .2rem rgba(124, 29, 29, .15);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

    <div class="card border-0 rounded-4 shadow-lg w-100" style="max-width: 420px;">
        <div class="card-body p-4 p-md-5 pt-0">
            <div class="login-icon"><i class="bi bi-cup-hot-fill"></i></div>

            <div class="text-center mb-4">
                <h4 class="fw-bold mb-0" style="color: var(--maroon);">La Pastaia</h4>
                <small class="text-muted">Masuk untuk mengelola data menu</small>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    @foreach ($errors->all() as $error)
                        <div><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" id="username" class="form-control"
                               value="{{ old('username') }}" placeholder="Masukkan username" autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control"
                               placeholder="Masukkan password">
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-maroon btn-lg">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('katalog.index') }}" class="small text-decoration-none" style="color: var(--maroon);">
                        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(function () {
            // Tampilkan / sembunyikan password
            $('#togglePassword').on('click', function () {
                const $input = $('#password');
                const show   = $input.attr('type') === 'password';
                $input.attr('type', show ? 'text' : 'password');
                $(this).find('i').toggleClass('bi-eye', !show).toggleClass('bi-eye-slash', show);
            });
        });
    </script>
</body>
</html>