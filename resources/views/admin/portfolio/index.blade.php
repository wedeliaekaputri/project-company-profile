<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Portofolio - Jasa Foto Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            margin: 0;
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
        }
        .admin-nav-link {
            display: block;
            padding: 10px 20px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            border-left: 3px solid transparent;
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
            background-color: #ffffff;
            padding: 28px 32px;
        }
        .btn,
        .form-control,
        .form-select,
        .alert,
        .badge,
        .dropdown-menu {
            border-radius: 0 !important;
        }
        .portfolio-thumb {
            width: 64px;
            height: 48px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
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
            <a href="{{ url('/') }}" target="_blank" class="text-white fw-semibold text-decoration-none">Lihat Website</a>
            <a href="{{ route('admin.dashboard') }}" class="text-white fw-semibold text-decoration-none">Dashboard</a>

            <div class="dropdown">
                <button class="btn btn-link text-white fw-semibold text-decoration-none dropdown-toggle p-0"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    Administrator
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width: 210px;">
                    <li>
                        <div class="dropdown-item-text">
                            <div class="fw-bold" style="color: #111827;">
                                {{ Auth::user()->name ?? 'Administrator' }}
                            </div>
                            <div class="small text-muted">
                                {{ Auth::user()->email ?? 'admin@example.com' }}
                            </div>
                        </div>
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
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->is('admin') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.projects.index') }}" class="admin-nav-link {{ request()->is('admin/projects*') ? 'active' : '' }}">
                Data Portofolio
            </a>
            <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                Data Users
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="admin-nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                Data Testimoni
            </a>
        </aside>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="fw-bold mb-0" style="font-size: 28px; color: #1f2937;">Data Portofolio</h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary fw-semibold" style="background-color: #2563eb; border-color: #2563eb;">
                        Tambah Portofolio
                    </a>
                    <a href="{{ route('admin.projects.exportPdf') }}" class="btn btn-danger fw-semibold">
                        Cetak PDF
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table id="portfolioTable" class="table table-bordered table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Kategori</th>
                            <th>Klien</th>
                            <th>Tahun</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects ?? [] as $index => $project)
                            @php
                                $judul = $project->judul ?? $project->title ?? '-';
                                $kategori = $project->kategori ?? $project->category ?? '-';
                                $klien = $project->klien ?? $project->client ?? '-';
                                $tahun = $project->tahun ?? $project->year ?? '-';
                                $deskripsi = $project->deskripsi ?? $project->description ?? '-';
                                $status = $project->status ?? 'Active';
                                $rawGambar = $project->gambar ?? $project->image ?? null;

                                if ($rawGambar) {
                                    $gambarUrl = \Illuminate\Support\Str::startsWith($rawGambar, ['http://', 'https://'])
                                        ? $rawGambar
                                        : (\Illuminate\Support\Str::startsWith($rawGambar, ['images/', 'storage/'])
                                            ? asset($rawGambar)
                                            : asset('storage/' . ltrim($rawGambar, '/')));
                                } else {
                                    $gambarUrl = null;
                                }
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($gambarUrl)
                                        <img src="{{ $gambarUrl }}" alt="{{ $judul }}" class="portfolio-thumb">
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $judul }}</td>
                                <td>{{ $kategori }}</td>
                                <td>{{ $klien }}</td>
                                <td>{{ $tahun }}</td>
                                <td style="max-width: 320px;">{{ $deskripsi }}</td>
                                <td>
                                    @if ($status === 'Active')
                                        <span class="badge bg-primary">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Archived</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-warning btn-sm text-white fw-semibold">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100 fw-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#portfolioTable').DataTable();
        });
    </script>
</body>
</html>