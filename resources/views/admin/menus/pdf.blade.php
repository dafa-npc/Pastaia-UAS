<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }
        h2, p {
            text-align: center;
            margin: 0 0 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: middle;
        }
        th {
            background-color: #dddddd;
            text-align: center;
        }
        tr {
            page-break-inside: avoid;
        }
        .center { text-align: center; }
        .right  { text-align: right; }
        .noimg {
            width: 80px;
            height: 55px;
            border: 1px dashed #999;
            color: #999;
            font-size: 9px;
            text-align: center;
            line-height: 55px;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA MENU RESTORAN PASTA - LA PASTAIA</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Gambar</th>
                <th style="width: 7%;">ID</th>
                <th style="width: 20%;">Nama Menu</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 12%;">Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="center">
                        @if ($menu->gambar_base64)
                            <img src="{{ $menu->gambar_base64 }}" width="80" alt="{{ $menu->nama_menu }}">
                        @else
                            <div class="noimg">Tanpa Gambar</div>
                        @endif
                    </td>
                    <td class="center">{{ $menu->id_menu }}</td>
                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td class="right">{{ $menu->harga_rupiah }}</td>
                    <td>{{ $menu->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align: left; margin-top: 10px;">Total data: {{ $menus->count() }} menu</p>
</body>
</html>