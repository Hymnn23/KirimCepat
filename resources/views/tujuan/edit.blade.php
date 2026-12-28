<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tujuan - KirimCepat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
        h1 {
            margin-top: 0;
            color: #243b53;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }
        button {
            background: #2563eb;
            color: white;
        }
        .back {
            background: #6b7280;
            color: white;
        }
        .error {
            color: #dc2626;
            margin-top: 5px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Data Tujuan</h1>

        <form action="{{ route('tujuan.update', $tujuan->id_tujuan) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="id_tujuan">ID Tujuan</label>
            <input type="text" id="id_tujuan" name="id_tujuan"
                maxlength="10"
                value="{{ old('id_tujuan', $tujuan->id_tujuan) }}" required>
            @error('id_tujuan')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="kota_tujuan">Kota Tujuan</label>
            <input type="text" id="kota_tujuan" name="kota_tujuan"
                maxlength="50"
                value="{{ old('kota_tujuan', $tujuan->kota_tujuan) }}" required>
            @error('kota_tujuan')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="tarif_per_kg">Tarif per Kg (Rp)</label>
            <input type="number" id="tarif_per_kg" name="tarif_per_kg"
                min="1"
                value="{{ old('tarif_per_kg', $tujuan->tarif_per_kg) }}" required>
            @error('tarif_per_kg')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="estimasi_hari">Estimasi Pengiriman</label>
            <input type="text" id="estimasi_hari" name="estimasi_hari"
                maxlength="20" placeholder="Contoh: 1-2 Hari"
                value="{{ old('estimasi_hari', $tujuan->estimasi_hari) }}" required>
            @error('estimasi_hari')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('tujuan.index') }}" class="back">Kembali</a>
        </form>
    </div>
</body>
</html>
