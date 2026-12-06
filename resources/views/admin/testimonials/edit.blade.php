<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Testimoni - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; margin: 0; color: #1f2937; }
        .admin-topbar { background-color: #2563eb; min-height: 60px; padding: 10px 24px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #1d4ed8; }
        .admin-wrapper { display: flex; min-height: calc(100vh - 60px); }
        .admin-sidebar { width: 220px; background-color: #1e293b; color: #ffffff; flex-shrink: 0; padding: 20px 0; }
        .admin-sidebar-title { font-weight: 700; font-size: 16px; padding: 0 20px 14px 20px; color: #ffffff; }
        .admin-nav-link { display: block; padding: 10px 20px; color: #cbd5e1; text-decoration: none; font-size: 14px; border-left: 3px solid transparent; }
        .admin-nav-link:hover, .admin-nav-link.active { background-color: rgba(37, 99, 235, 0.25); border-left: 3px solid #3b82f6; color: #ffffff; font-weight: 600; }
        .admin-content { flex-grow: 1; background-color: #ffffff; padding: 28px 32px; }
        .btn, .alert, .form-control, .form-select { border-radius: 0 !important; }
    </style>
</head>
<body>
    <header class="admin-topbar">
        <a href="{{ url('/') }}" class="text-white text-decoration-none fw-bold">JASAFOTOJAKARTA.COM</a>
        <div class="d-flex align-items-center gap-4">
            <a href="{{ url('/') }}" class="text-white fw-semibold text-decoration-none">Lihat Website</a>
            <a href="{{ route('admin.dashboard') }}" class="text-white fw-semibold text-decoration-none">Dashboard</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-light btn-sm fw-semibold" style="color: #111827;">Logout</button>
            </form>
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
            <h1 class="fw-bold mb-1" style="font-size: 28px;">Edit Testimoni</h1>
            <p class="text-muted mb-4">Perbarui data testimoni klien.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" style="max-width: 640px;">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Klien *</label>
                    <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $testimonial->client_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Perusahaan / Jabatan</label>
                    <input type="text" name="company" class="form-control" value="{{ old('company', $testimonial->company) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Rating (1 - 5) *</label>
                    <select name="rating" class="form-select" required>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>{{ $i }} / 5</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Pesan Testimoni *</label>
                    <textarea name="message" rows="4" class="form-control" required>{{ old('message', $testimonial->message) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold px-4" style="background-color: #2563eb; border-color: #2563eb;">Update</button>
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary fw-semibold px-4">Kembali</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>