<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Users</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
        }
        .header {
            text-align: center;
            margin-bottom: 18px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #1e3a8a;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge-admin {
            color: #1d4ed8;
            font-weight: bold;
        }
        .badge-user {
            color: #475569;
            font-weight: bold;
        }
        .footer {
            margin-top: 16px;
            font-size: 10px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA USERS</h2>
        <p>JASAFOTOJAKARTA.COM — Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Name</th>
                <th>Email</th>
                <th style="width: 115px;">Phone</th>
                <th>Address</th>
                <th style="width: 70px;">Role</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $user)
                @php
                    $role = strtolower($user->role ?? 'user');
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $user->name ?? '-' }}</td>
                    <td>{{ $user->email ?? '-' }}</td>
                    <td>{{ $user->phone ?? $user->no_hp ?? '-' }}</td>
                    <td>{{ $user->address ?? $user->alamat ?? '-' }}</td>
                    <td>
                        <span class="{{ $role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                            {{ $user->role ?? 'user' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data user.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Data: {{ $users->count() }} Users
    </div>
</body>
</html>