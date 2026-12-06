<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Testimoni - Jasa Foto Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
        .alert,
        .table,
        .form-control,
        .form-select,
        .dropdown-menu {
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
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link">Dashboard</a>
            <a href="{{ route('admin.projects.index') }}" class="admin-nav-link">Data Portofolio</a>
            <a href="{{ url('/admin/users') }}" class="admin-nav-link">Data Users</a>
            <a href="{{ route('admin.testimonials.index') }}" class="admin-nav-link active">Data Testimoni</a>
        </aside>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="fw-bold mb-1" style="font-size: 28px;">Data Testimoni</h1>
                    <p class="text-muted mb-0">Kelola ulasan dan testimoni klien.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary fw-semibold" style="background-color: #2563eb; border-color: #2563eb;">
                        Tambah Testimoni
                    </a>
                    <a href="{{ route('admin.testimonials.exportPdf') }}" target="_blank" class="btn btn-danger fw-semibold">
                        Cetak PDF
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table id="testimonialsTable" class="table table-bordered table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nama Klien</th>
                            <th>Perusahaan / Jabatan</th>
                            <th>Rating</th>
                            <th>Pesan Testimoni</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($testimonials as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $item->client_name }}</td>
                                <td>{{ $item->company ?? '-' }}</td>
                                <td>{{ $item->rating }} / 5</td>
                                <td>{{ $item->message }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.testimonials.edit', $item) }}" class="btn btn-sm btn-warning fw-semibold">Edit</a>
                                        <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger fw-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data testimoni.</td>
                            </tr>
                        @endforelse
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
            $('#testimonialsTable').DataTable();
        });
    </script>
</body>
</html>