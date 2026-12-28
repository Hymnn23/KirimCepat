<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Pengirim — KirimCepat</title>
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
        .nav, .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #222;
            background: #222;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }
        .btn-outline {
            background: #fff;
            color: #222;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 13px;
        }
        .alert {
            padding: 12px 14px;
            border: 1px solid #ddd;
            background: #f5f5f5;
            margin-bottom: 16px;
            font-size: 14px;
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
                <h1>Master Pengirim</h1>
                <small>KirimCepat — Kelola data pengirim</small>
            </div>
            <div class="nav">
                <a href="{{ route('pengiriman.create') }}" class="btn btn-outline">Form Kirim</a>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline">Laporan Resi</a>
                <a href="{{ route('pengirim.create') }}" class="btn">+ Tambah Pengirim</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID Pengirim</th>
                    <th>Nama Pengirim</th>
                    <th>Kategori</th>
                    <th>No. HP</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengirims as $pengirim)
                    <tr>
                        <td>{{ $pengirim->id_pengirim }}</td>
                        <td>{{ $pengirim->nama_pengirim }}</td>
                        <td>{{ $pengirim->kategori_pelanggan }}</td>
                        <td>{{ $pengirim->no_hp ?: '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('pengirim.edit', $pengirim->id_pengirim) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form action="{{ route('pengirim.destroy', $pengirim->id_pengirim) }}" method="POST" onsubmit="return confirm('Hapus data pengirim ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data pengirim.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
