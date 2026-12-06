<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Portofolio</title>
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
        .portfolio-thumb {
            width: 72px;
            height: 48px;
            object-fit: cover;
            display: block;
            border: 1px solid #e2e8f0;
        }
        .badge-active {
            color: #1d4ed8;
            font-weight: bold;
        }
        .badge-archived {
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
        <h2>LAPORAN DATA PORTOFOLIO</h2>
        <p>JASAFOTOJAKARTA.COM — Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th style="width: 82px;">Gambar</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Klien</th>
                <th style="width: 55px;">Tahun</th>
                <th>Deskripsi</th>
                <th style="width: 70px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $i => $item)
                @php
                    $st = $item->status ?? 'Active';
                    $rawImg = $item->gambar ?? $item->image ?? null;
                    $resolvedPath = null;

                    if ($rawImg) {
                        if (str_starts_with($rawImg, 'http://') || str_starts_with($rawImg, 'https://')) {
                            $resolvedPath = $rawImg;
                        } else {
                            $cleanPath = ltrim(preg_replace('/^(public\/|storage\/)/', '', $rawImg), '/');
                            if (file_exists(public_path($cleanPath))) {
                                $resolvedPath = public_path($cleanPath);
                            } elseif (file_exists(public_path('storage/' . $cleanPath))) {
                                $resolvedPath = public_path('storage/' . $cleanPath);
                            }
                        }
                    }
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if ($resolvedPath)
                            <img src="{{ $resolvedPath }}" alt="{{ $item->judul ?? $item->title ?? 'Gambar Portofolio' }}" class="portfolio-thumb">
                        @else
                            <span style="color: #64748b; font-size: 10px;">-</span>
                        @endif
                    </td>
                    <td>{{ $item->judul ?? $item->title ?? '-' }}</td>
                    <td>{{ $item->kategori ?? $item->category ?? '-' }}</td>
                    <td>{{ $item->klien ?? '-' }}</td>
                    <td>{{ $item->tahun ?? '-' }}</td>
                    <td>{{ $item->deskripsi ?? $item->description ?? '-' }}</td>
                    <td>
                        <span class="{{ strtolower($st) === 'archived' ? 'badge-archived' : 'badge-active' }}">
                            {{ $st }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Belum ada data portofolio.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Data: {{ $projects->count() }} Portofolio
    </div>
</body>
</html>