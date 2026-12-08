<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelkomRPL Showcase - Portofolio Karya Siswa</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; background-color: #f3f4f6; color: #1f2937; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; line-height: 1.5; }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1140px; margin: 0 auto; padding: 0 20px; }
        .py-4 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
        .py-5 { padding-top: 3rem; padding-bottom: 3rem; }
        .p-4 { padding: 1.5rem; }
        .p-5 { padding: 2.5rem; }
        .mb-0 { margin-bottom: 0; } .mb-1 { margin-bottom: 0.25rem; } .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; } .mb-4 { margin-bottom: 1.5rem; } .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; } .mt-5 { margin-top: 3rem; } .ms-1 { margin-left: 0.25rem; }
        
        /* Navbar Telkom */
        .navbar-telkom { background: linear-gradient(90deg, #111827 0%, #b91c1c 100%); color: #fff; padding: 14px 0; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .navbar-telkom .container { display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-size: 1.25rem; font-weight: 800; color: #fff; display: flex; align-items: center; gap: 10px; }
        .d-flex { display: flex; } .align-items-center { align-items: center; } .justify-content-between { justify-content: space-between; }
        .justify-content-center { justify-content: center; } .flex-column { flex-direction: column; } .flex-grow-1 { flex-grow: 1; }
        .gap-1 { gap: 0.25rem; } .gap-2 { gap: 0.5rem; } .d-inline { display: inline; } .d-grid { display: grid; }
        .w-100 { width: 100%; } .h-100 { height: 100%; } .text-center { text-align: center; }
        .fw-bold { font-weight: 700; } .fw-semibold { font-weight: 600; } .small { font-size: 0.875rem; }
        .text-white { color: #fff; } .text-danger { color: #dc2626; } .text-dark { color: #111827; }
        .text-muted, .text-secondary { color: #6b7280; } .text-uppercase { text-transform: uppercase; }

        /* Buttons */
        .btn { display: inline-block; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; cursor: pointer; border: 1px solid transparent; transition: 0.2s; text-align: center; }
        .btn-sm { padding: 6px 12px; font-size: 0.82rem; }
        .btn-telkom { background-color: #dc2626; color: #fff; }
        .btn-telkom:hover { background-color: #991b1b; }
        .btn-light { background-color: #fff; color: #dc2626; }
        .btn-light:hover { background-color: #f9fafb; }
        .btn-dark { background-color: #1f2937; color: #fff; }
        .btn-success { background-color: #16a34a; color: #fff; }
        .btn-warning { background-color: #f59e0b; color: #111827; }
        .btn-outline-light { border-color: rgba(255,255,255,0.6); color: #fff; background: transparent; }
        .btn-outline-light:hover { background: rgba(255,255,255,0.15); }
        .btn-outline-danger { border-color: #dc2626; color: #dc2626; background: transparent; }
        .btn-outline-danger:hover { background: #dc2626; color: #fff; }
        .btn-outline-secondary { border-color: #d1d5db; color: #374151; background: #fff; }

        /* Badges & Alerts */
        .badge { display: inline-block; padding: 3px 9px; font-size: 0.75rem; font-weight: 700; border-radius: 999px; }
        .bg-light { background: #fff; } .bg-danger { background: #dc2626; color: #fff; }
        .bg-warning { background: #fbbf24; color: #111827; } .bg-success { background: #16a34a; color: #fff; }
        .bg-danger-subtle { background: #fee2e2; color: #b91c1c; }
        .bg-success-subtle { background: #dcfce7; color: #15803d; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .btn-close { display: none; }

        /* Grid & Cards */
        .row { display: flex; flex-wrap: wrap; margin: 0 -10px; }
        .g-2 > * { padding: 6px; } .g-4 > * { padding: 12px; }
        .col-12 { width: 100%; } .col-md-3 { width: 25%; } .col-md-4 { width: 33.333%; }
        .col-md-5 { width: 41.666%; } .col-md-6 { width: 50%; } .col-md-7 { width: 58.333%; } .col-lg-8 { width: 66.666%; }
        @media (max-width: 768px) { .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-lg-8 { width: 100%; } }
        
        .card { background: #fff; border-radius: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); overflow: hidden; }
        .card-project { transition: transform 0.2s, box-shadow 0.2s; }
        .card-project:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(0,0,0,0.12); }
        .card-img-top, .img-fluid { width: 100%; display: block; }
        .card-body { padding: 1.25rem; }
        .rounded-4 { border-radius: 16px; }
        .position-relative { position: relative; } .position-absolute { position: absolute; }
        .top-0 { top: 0; } .end-0 { right: 0; } .m-2 { margin: 0.5rem; }
        .display-5 { font-size: 2.1rem; margin: 0.5rem 0; }
        .lead { font-size: 1.05rem; opacity: 0.9; }

        /* Forms & Table */
        .form-label { display: block; margin-bottom: 4px; color: #374151; }
        .form-control, .form-select { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.92rem; font-family: inherit; background: #fff; }
        .form-control:focus, .form-select:focus { outline: none; border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220,38,38,0.15); }
        .table-responsive { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .table th { font-size: 0.85rem; color: #6b7280; text-transform: uppercase; }
        footer { background: #fff; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <nav class="navbar-telkom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-telkom.jpeg') }}" alt="Logo SMK Telkom" style="height: 36px; width: auto; background: #fff; padding: 3px 6px; border-radius: 6px;">
                TelkomRPL <span class="badge bg-light text-danger">Showcase</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Dashboard Saya</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar Siswa</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted py-4 mt-5">
        <small>© {{ date('Y') }} <strong>TelkomRPL Showcase</strong> — Etalase Karya Digital Siswa Rekayasa Perangkat Lunak</small>
    </footer>
</body>
</html>