<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Jasa Foto Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            margin: 0;
            color: #1f2937;
        }
        .admin-topbar {
            background-color: #2563eb;
            min-height: 60px;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #1d4ed8;
        }
        .admin-wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        .admin-sidebar {
            width: 220px;
            background-color: #1e293b;
            color: #ffffff;
            flex-shrink: 0;
            padding: 20px 0;
        }
        .admin-sidebar-title {
            font-weight: 700;
            font-size: 16px;
            padding: 0 20px 14px 20px;
            color: #ffffff;
            letter-spacing: 0.2px;
        }
        .admin-nav-link {
            display: block;
            padding: 10px 20px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }
        .admin-nav-link:hover,
        .admin-nav-link.active {
            background-color: rgba(37, 99, 235, 0.25);
            border-left: 3px solid #3b82f6;
            color: #ffffff;
            font-weight: 600;
        }
        .admin-content {
            flex-grow: 1;
            background-color: #f8fafc;
            padding: 28px 32px;
        }
        .dash-panel {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 24px 28px;
        }
        .stat-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #2563eb;
            padding: 22px 24px;
            height: 100%;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }
        .stat-box.accent-indigo {
            border-left-color: #4f46e5;
        }
        .stat-box.accent-amber {
            border-left-color: #ea580c;
        }
        .stat-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748b;
        }
        .stat-number {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.15;
            color: #0f172a;
            margin: 8px 0 6px 0;
        }
        .stat-sub {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 14px;
        }
        .stat-link {
            font-size: 13px;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }
        .stat-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }
        .btn,
        .alert,
        .dropdown-menu,
        .badge {
            border-radius: 0 !important;
        }
    </style>
</head>
<body>
    <header class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold">
                <img src="{{ asset('images/logo.png') }}" alt="Jasa Foto Jakarta" style="height: 36px; width: auto; background: #ffffff; padding: 3px;">
                <span>JASAFOTOJAKARTA.COM</span>
            </a>
        </div>
        <div class="d-flex align-items-center gap-4">
            <a href="{{ url('/') }}" class="text-white fw-semibold text-decoration-none">Lihat Website</a>
            <a href="{{ route('admin.dashboard') }}" class="text-white fw-semibold text-decoration-none">Dashboard</a>

            <div class="dropdown">
                <button class="btn btn-link text-white fw-semibold text-decoration-none dropdown-toggle p-0"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    Administrator
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li>
                        <span class="dropdown-item-text small text-muted">
                            {{ Auth::user()->email ?? 'admin@example.com' }}
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item fw-semibold" style="color: #111827;">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-title">Admin Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->is('admin') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.projects.index') }}" class="admin-nav-link {{ request()->is('admin/projects*') ? 'active' : '' }}">Data Portofolio</a>
            <a href="{{ url('/admin/users') }}" class="admin-nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">Data Users</a>
            <a href="{{ route('admin.testimonials.index') }}" class="admin-nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">Data Testimoni</a>
        </aside>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $totalPortfolio = $totalPortfolio ?? (\App\Models\Portfolio::count() ?? 0);
                $totalUsers = $totalUsers ?? (\App\Models\User::count() ?? 0);
                $totalTestimonials = $totalTestimonials ?? (\App\Models\Testimonial::count() ?? 0);
            @endphp

            <div class="dash-panel mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <span class="badge bg-primary mb-2">SISTEM ADMINISTRASI</span>
                        <h1 class="fw-bold mb-1" style="font-size: 30px; color: #0f172a;">Admin Dashboard</h1>
                        <p class="text-muted mb-0" style="font-size: 14.5px;">
                            Selamat datang kembali, <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>. Kelola konten portofolio, testimoni klien, dan data pengguna dari satu tempat.
                        </p>
                    </div>
                    <div class="text-md-end small text-muted">
                        <div>Status Database</div>
                        <div class="fw-semibold text-success">Terhubung &amp; Aktif</div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-box">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stat-label">Total Data Portofolio</span>
                            <span class="badge bg-light text-primary border">Karya &amp; Proyek</span>
                        </div>
                        <div class="stat-number">{{ $totalPortfolio }}</div>
                        <div class="stat-sub">Total item portofolio yang tersimpan di sistem</div>
                        <a href="{{ route('admin.projects.index') }}" class="stat-link">
                            Kelola Data Portofolio &rarr;
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-box accent-indigo">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stat-label">Total Data Users</span>
                            <span class="badge bg-light text-dark border">Akun Terdaftar</span>
                        </div>
                        <div class="stat-number">{{ $totalUsers }}</div>
                        <div class="stat-sub">Total akun pengguna &amp; administrator aktif</div>
                        <a href="{{ url('/admin/users') }}" class="stat-link">
                            Kelola Data Users &rarr;
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-box accent-amber">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stat-label">Total Data Testimoni</span>
                            <span class="badge bg-light text-dark border">Ulasan Klien</span>
                        </div>
                        <div class="stat-number">{{ $totalTestimonials }}</div>
                        <div class="stat-sub">Total testimoni klien yang tampil &amp; tersimpan</div>
                        <a href="{{ route('admin.testimonials.index') }}" class="stat-link">
                            Kelola Data Testimoni &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="dash-panel">
                <div class="fw-bold mb-1" style="font-size: 16px; color: #0f172a;">Aksi Cepat</div>
                <p class="text-muted small mb-3">Pintasan untuk menambah data baru, mengunduh laporan PDF, atau mengatur data sistem.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary fw-semibold px-3 py-2" style="background-color: #2563eb; border-color: #2563eb;">
                        + Tambah Portofolio
                    </a>
                    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary fw-semibold px-3 py-2" style="background-color: #ea580c; border-color: #ea580c;">
                        + Tambah Testimoni
                    </a>
                    <a href="{{ route('admin.projects.exportPdf') }}" class="btn btn-danger fw-semibold px-3 py-2">
                        Cetak PDF Portofolio
                    </a>
                    <a href="{{ url('/admin/users') }}" class="btn btn-dark fw-semibold px-3 py-2">
                        Kelola Users
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>