<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portofolio - Admin</title>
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
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.projects.index') }}" class="admin-nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                Data Portofolio
            </a>
            <a href="{{ url('/admin/users') }}" class="admin-nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                Data Users
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="admin-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                Data Testimoni
            </a>
        </aside>

        <main class="admin-content">
            <h1 class="fw-bold mb-4" style="font-size: 30px; color: #1f2937;">Edit Portofolio</h1>

            @if ($errors->any())
                <div class="alert alert-danger rounded-0">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $currentJudul = old('judul', $portfolio->judul ?? $portfolio->title ?? '');
                $currentKategori = old('kategori', $portfolio->kategori ?? $portfolio->category ?? '');
                $currentDeskripsi = old('deskripsi', $portfolio->deskripsi ?? $portfolio->description ?? '');
                $currentKlien = old('klien', $portfolio->klien ?? '');
                $currentTahun = old('tahun', $portfolio->tahun ?? date('Y'));
                $currentStatus = old('status', $portfolio->status ?? 'Active');
                $currentImg = $portfolio->gambar ?? $portfolio->image ?? null;
            @endphp

            <form action="{{ route('admin.projects.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Judul Portofolio</label>
                        <input type="text" name="judul" value="{{ $currentJudul }}" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select rounded-0" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Photography" {{ $currentKategori == 'Photography' ? 'selected' : '' }}>Photography</option>
                            <option value="Videography" {{ $currentKategori == 'Videography' ? 'selected' : '' }}>Videography</option>
                            <option value="Design" {{ $currentKategori == 'Design' ? 'selected' : '' }}>Design</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select rounded-0">
                            <option value="Active" {{ $currentStatus == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Archived" {{ $currentStatus == 'Archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ganti Image (Opsional)</label>
                        <input type="file" name="gambar" class="form-control rounded-0" accept="image/*">
                        @if($currentImg)
                            @php
                                $previewImg = \Illuminate\Support\Str::startsWith($currentImg, ['http://', 'https://'])
                                    ? $currentImg
                                    : (\Illuminate\Support\Str::startsWith($currentImg, 'images/')
                                        ? asset($currentImg)
                                        : asset('storage/' . $currentImg));
                            @endphp
                            <div class="mt-2 d-flex align-items-center gap-2">
                                <img src="{{ $previewImg }}" alt="Gambar saat ini" style="width: 72px; height: 54px; object-fit: cover; border: 1px solid #cbd5e1;">
                                <span class="text-muted small">Gambar saat ini</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Klien (Opsional)</label>
                        <input type="text" name="klien" value="{{ $currentKlien }}" class="form-control rounded-0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tahun</label>
                        <input type="text" name="tahun" value="{{ $currentTahun }}" class="form-control rounded-0">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="deskripsi" rows="4" class="form-control rounded-0" required>{{ $currentDeskripsi }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-0 px-4 fw-semibold" style="background-color: #2563eb; border-color: #2563eb;">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-danger rounded-0 px-4 fw-semibold">
                        Batal
                    </a>
                </div>
            </form>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>