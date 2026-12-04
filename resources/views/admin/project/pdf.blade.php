<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #9c0b17;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            color: #9c0b17;
        }
        .meta {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #9c0b17;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .menu-img {
            width: 55px;
            height: 45px;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA MENU MIXUE</h2>
        <div>Rekapitulasi Daftar Produk &amp; Minuman</div>
    </div>

    <div class="meta">
        Dicetak pada: {{ now()->format('d M Y H:i') }} | Total Data: {{ $projects->count() }} menu
    </div>

    <table>
        <thead>
            <tr>
                <th width="35" class="text-center">No</th>
                <th width="70" class="text-center">Gambar</th>
                <th>Nama Menu</th>
                <th width="95">Kategori</th>
                <th width="90">Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $index => $item)
                @php
                    $fullImagePath = !empty($item->image) ? public_path($item->image) : null;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        @if ($fullImagePath && file_exists($fullImagePath))
                            <img src="{{ $fullImagePath }}" alt="{{ $item->name }}" class="menu-img">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category ?? '-' }}</td>
                    <td>{{ $item->price ?? '-' }}</td>
                    <td>{{ $item->description ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>