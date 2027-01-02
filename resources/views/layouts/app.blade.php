<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PayUp')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700;1,800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('Assets/favicon-32x32.png') }}">
    @stack('styles')
</head>

<body>
    @if (!request()->is('login', '/'))
        <nav class="navbar navbar-expand-lg payup-navbar">
            <div class="container-fluid px-0">
                <a class="navbar-brand payup-logo" href="{{ url('/admin') }}">
                    <span class="pay-text">Pay</span><span class="up-badge">Up</span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#adminNavbarContent" aria-controls="adminNavbarContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="adminNavbarContent">
                    @if (session('role') == 'admin')
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin', 'admin/*') ? 'active' : '' }}"
                                    href="{{ url('/admin') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('jabatan', 'jabatan/*') ? 'active' : '' }}"
                                    href="{{ url('/jabatan') }}">Jabatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('karyawan', 'karyawan/*') ? 'active' : '' }}"
                                    href="{{ url('/karyawan') }}">Karyawan</a>
                            </li>
                        </ul>
                    @endif
                    <div
                        class="ms-auto d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0">
                        <form action="{{ url('/logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-logout w-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endif

    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    @yield('JS')

    <!-- Membuat tidak reset scroll position -->
    <script>
        document.addEventListener('submit', (e) => {
            const form = e.target;
            // Simpan posisi scroll hanya untuk form aksi (bukan form filter GET)
            if (form.method && form.method.toUpperCase() === 'POST') {
                sessionStorage.setItem('scrollPos_' + location.pathname, window.scrollY);
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const key = 'scrollPos_' + location.pathname;
            const pos = sessionStorage.getItem(key);
            if (pos !== null) {
                window.scrollTo(0, parseInt(pos, 10));
                sessionStorage.removeItem(key);
            }
        });
    </script>

</body>

</html>
