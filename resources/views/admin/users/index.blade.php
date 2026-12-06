<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Users - Jasa Foto Jakarta</title>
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
        .form-control,
        .form-select,
        .alert,
        .badge,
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
            <div id="alertBox" class="alert alert-success d-none mb-4" role="alert"></div>

            <!-- Section Daftar / Tabel Users -->
            <div id="usersListSection">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h1 class="fw-bold mb-1" style="font-size: 28px; color: #1f2937;">Data Users</h1>
                        <p class="text-muted mb-0">Kelola data pengguna dan administrator sistem.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary fw-semibold" style="background-color: #2563eb; border-color: #2563eb;" onclick="showAddForm()">
                            Tambah User
                        </button>
                        <a href="{{ route('admin.users.exportPdf') }}" target="_blank" class="btn btn-danger fw-semibold">
                            Cetak PDF
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="usersTable" class="table table-bordered table-hover align-middle w-100">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody"></tbody>
                    </table>
                </div>
            </div>

            <!-- Section Tambah User (Full Halaman Putih) -->
            <div id="addUserSection" class="d-none">
                <h1 class="fw-bold mb-1" style="font-size: 28px; color: #1f2937;">Tambah User</h1>
                <p class="text-muted mb-4">Masukkan data pengguna baru ke dalam sistem.</p>

                <form id="addUserForm" style="max-width: 640px;">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password *</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" class="form-select">
                            <option value="">Pilih Role</option>
                            <option value="admin">admin</option>
                            <option value="user">user</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-4" style="background-color: #2563eb; border-color: #2563eb;">Simpan</button>
                        <button type="button" class="btn btn-danger fw-semibold px-4" onclick="showListSection()">Batal</button>
                    </div>
                </form>
            </div>

            <!-- Section Edit User (Full Halaman Putih) -->
            <div id="editUserSection" class="d-none">
                <h1 class="fw-bold mb-1" style="font-size: 28px; color: #1f2937;">Edit User</h1>
                <p class="text-muted mb-4">Perbarui informasi akun pengguna.</p>

                <form id="editUserForm" style="max-width: 640px;">
                    <input type="hidden" name="id" id="editUserId">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email *</label>
                        <input type="email" name="email" id="editEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" id="editPassword" class="form-control" minlength="6" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" id="editPhone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" id="editAddress" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" id="editRole" class="form-select">
                            <option value="admin">admin</option>
                            <option value="user">user</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-4" style="background-color: #2563eb; border-color: #2563eb;">Update</button>
                        <button type="button" class="btn btn-danger fw-semibold px-4" onclick="showListSection()">Batal</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        const API_TOKEN = @json($token ?? '');
        let dtInstance = null;

        function showAlert(msg, type = 'success') {
            const box = document.getElementById('alertBox');
            box.className = `alert alert-${type} mb-4`;
            box.textContent = msg;
            box.classList.remove('d-none');
        }

        function hideAlert() {
            document.getElementById('alertBox').classList.add('d-none');
        }

        function showListSection() {
            document.getElementById('addUserSection').classList.add('d-none');
            document.getElementById('editUserSection').classList.add('d-none');
            document.getElementById('usersListSection').classList.remove('d-none');
            if (dtInstance) {
                dtInstance.columns.adjust();
            }
        }

        function showAddForm() {
            hideAlert();
            document.getElementById('addUserForm').reset();
            document.getElementById('usersListSection').classList.add('d-none');
            document.getElementById('editUserSection').classList.add('d-none');
            document.getElementById('addUserSection').classList.remove('d-none');
        }

        function headersWithAuth(extra = {}) {
            return {
                'Accept': 'application/json',
                'Authorization': `Bearer ${API_TOKEN}`,
                ...extra,
            };
        }

        function initDataTable() {
            if (dtInstance) {
                dtInstance.destroy();
            }
            dtInstance = $('#usersTable').DataTable();
        }

        async function fetchUsers() {
            const res = await fetch('/api/users', {
                method: 'GET',
                headers: headersWithAuth(),
            });
            const json = await res.json();

            if (!res.ok) {
                showAlert(json.message || 'Gagal mengambil data user.', 'danger');
                initDataTable();
                return;
            }

            const list = Array.isArray(json) ? json : (json.data || []);
            const html = list.map((u, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td class="fw-semibold">${escapeHtml(u.name ?? '-')}</td>
                    <td>${escapeHtml(u.email ?? '-')}</td>
                    <td>${escapeHtml(u.phone ?? '-')}</td>
                    <td>${escapeHtml(u.address ?? '-')}</td>
                    <td>
                        <span class="badge ${u.role === 'admin' ? 'bg-primary' : 'bg-secondary'}">
                            ${escapeHtml(u.role ?? 'user')}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <button type="button" class="btn btn-warning btn-sm text-white fw-semibold" onclick="openEditForm(${u.id})">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm fw-semibold" onclick="deleteUser(${u.id})">Hapus</button>
                        </div>
                    </td>
                </tr>
            `).join('');

            if (dtInstance) {
                dtInstance.destroy();
            }
            document.getElementById('usersTableBody').innerHTML = html;
            dtInstance = $('#usersTable').DataTable();

            if (json.message) {
                showAlert(json.message, 'success');
            }
        }

        document.getElementById('addUserForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const fd = new FormData(this);

            const res = await fetch('/api/users', {
                method: 'POST',
                headers: headersWithAuth(),
                body: fd,
            });
            const json = await res.json();

            if (res.ok) {
                showListSection();
                await fetchUsers();
                showAlert(json.message || 'User berhasil ditambahkan.', 'success');
            } else {
                showAlert(json.message || 'Gagal menambahkan user.', 'danger');
            }
        });

        async function openEditForm(id) {
            hideAlert();
            const res = await fetch(`/api/users/${id}`, {
                method: 'GET',
                headers: headersWithAuth(),
            });
            const json = await res.json();
            const u = json.data ?? json;

            if (!res.ok || !u || !u.id) {
                showAlert(json.message || 'Gagal mengambil detail user.', 'danger');
                return;
            }

            document.getElementById('editUserId').value = u.id;
            document.getElementById('editName').value = u.name || '';
            document.getElementById('editEmail').value = u.email || '';
            document.getElementById('editPassword').value = '';
            document.getElementById('editPhone').value = u.phone || '';
            document.getElementById('editAddress').value = u.address || '';
            document.getElementById('editRole').value = u.role || 'user';

            document.getElementById('usersListSection').classList.add('d-none');
            document.getElementById('addUserSection').classList.add('d-none');
            document.getElementById('editUserSection').classList.remove('d-none');
        }

        document.getElementById('editUserForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const id = document.getElementById('editUserId').value;
            const params = new URLSearchParams();
            params.append('name', document.getElementById('editName').value);
            params.append('email', document.getElementById('editEmail').value);
            const pw = document.getElementById('editPassword').value;
            if (pw) {
                params.append('password', pw);
            }
            params.append('phone', document.getElementById('editPhone').value);
            params.append('address', document.getElementById('editAddress').value);
            params.append('role', document.getElementById('editRole').value);

            const res = await fetch(`/api/users/${id}`, {
                method: 'PUT',
                headers: headersWithAuth({
                    'Content-Type': 'application/x-www-form-urlencoded',
                }),
                body: params.toString(),
            });
            const json = await res.json();

            if (res.ok) {
                showListSection();
                await fetchUsers();
                showAlert(json.message || 'User berhasil diperbarui.', 'success');
            } else {
                showAlert(json.message || 'Gagal memperbarui user.', 'danger');
            }
        });

        async function deleteUser(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                return;
            }

            const res = await fetch(`/api/users/${id}`, {
                method: 'DELETE',
                headers: headersWithAuth(),
            });
            const json = await res.json();

            if (res.ok) {
                await fetchUsers();
                showAlert(json.message || 'User berhasil dihapus.', 'success');
            } else {
                showAlert(json.message || 'Gagal menghapus user.', 'danger');
            }
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        document.addEventListener('DOMContentLoaded', function () {
            initDataTable();
            fetchUsers();
        });
    </script>
</body>
</html>