<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Resi — KirimCepat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
            margin: 0;
            padding: 32px 16px;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #ddd;
            padding: 24px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        h1 {
            margin: 0;
            font-size: 22px;
        }
        .nav a, .btn {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #222;
            background: #222;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-outline {
            background: #fff;
            color: #222;
        }
        .summary {
            border: 1px solid #ddd;
            background: #f5f5f5;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-size: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }
        th {
            background: #f5f5f5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Laporan Resi</h1>
                <small>KirimCepat — Rekap transaksi pengiriman</small>
            </div>
            <div class="nav">
                <a href="{{ route('pengiriman.create') }}" class="btn btn-outline">Form Kirim</a>
                <a href="{{ route('pengirim.index') }}" class="btn btn-outline">Master Pengirim</a>
            </div>
        </div>

        <div class="summary">
            Total Pemasukan: <strong>Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</strong>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No. Resi</th>
                    <th>Tanggal</th>
                    <th>Pengirim</th>
                    <th>Tujuan</th>
                    <th>Layanan</th>
                    <th>Total Bayar</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengirimans as $item)
                    <tr>
                        <td>{{ $item->no_resi }}</td>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->pengirim->nama_pengirim ?? $item->id_pengirim }}</td>
                        <td>{{ $item->tujuan->kota_tujuan ?? $item->id_tujuan }}</td>
                        <td>{{ $item->jenis_layanan ?? '-' }}</td>
                        <td>Rp {{ number_format($item->total_bayar ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('pengiriman.show', $item->no_resi) }}" class="btn btn-outline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data pengiriman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
