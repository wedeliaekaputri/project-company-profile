<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Testimoni Klien</title>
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
        .rating-badge {
            font-weight: bold;
            color: #1d4ed8;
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
        <h2>LAPORAN DATA TESTIMONI KLIEN</h2>
        <p>JASAFOTOJAKARTA.COM — Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th style="width: 150px;">Nama Klien</th>
                <th style="width: 150px;">Perusahaan</th>
                <th style="width: 75px;">Rating</th>
                <th>Pesan / Testimoni</th>
            </tr>
        </thead>
        <tbody>
            @forelse($testimonials as $i => $item)
                @php
                    $rating = $item->rating ?? 5;
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->client_name ?? $item->name ?? '-' }}</td>
                    <td>{{ $item->company ?? '-' }}</td>
                    <td>
                        <span class="rating-badge">{{ $rating }} / 5</span>
                    </td>
                    <td>{{ $item->message ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data testimoni.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Data: {{ $testimonials->count() }} Testimoni
    </div>
</body>
</html>