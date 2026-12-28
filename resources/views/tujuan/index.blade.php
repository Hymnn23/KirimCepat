<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Tujuan - KirimCepat</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-edit {
            background: #e5a000;
        }

        .btn-delete {
            background: #dc2626;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eaf0f8;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Master Data Tujuan</h1>
        <p>Kelola data kota tujuan pengiriman KirimCepat.</p>

        <a href="{{ route('tujuan.create') }}" class="btn">
            + Tambah Tujuan
        </a>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Tujuan</th>
                    <th>Kota Tujuan</th>
                    <th>Tarif per Kg</th>
                    <th>Estimasi Hari</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tujuans as $index => $tujuan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $tujuan->id_tujuan }}</td>
                        <td>{{ $tujuan->kota_tujuan }}</td>
                        <td>Rp {{ number_format($tujuan->tarif_per_kg, 0, ',', '.') }}</td>
                        <td>{{ $tujuan->estimasi_hari }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('tujuan.edit', $tujuan->id_tujuan) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('tujuan.destroy', $tujuan->id_tujuan) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus tujuan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada data tujuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
