<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengirim - KirimCepat</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f5f5f5; color: #222; margin: 0; padding: 32px 16px; }
        .container { max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 24px; }
        h1 { font-size: 20px; margin: 0 0 18px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        input, select { width: 100%; padding: 9px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
        input[readonly] { background: #f5f5f5; color: #555; }
        .error-box { background: #fef2f2; border: 1px solid #e5a5a5; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .error-box ul { margin: 4px 0 0 18px; padding: 0; }
        .actions { display: flex; gap: 10px; margin-top: 18px; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; border: 1px solid #222; cursor: pointer; background: #fff; color: #222; }
        .btn-primary { background: #222; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Pengirim</h1>

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa input:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengirim.update', $pengirim->id_pengirim) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="id_pengirim">ID Pengirim</label>
            <input type="text" id="id_pengirim" value="{{ $pengirim->id_pengirim }}" readonly>
        </div>

        <div class="field">
            <label for="nama_pengirim">Nama Pengirim</label>
            <input type="text" id="nama_pengirim" name="nama_pengirim" value="{{ old('nama_pengirim', $pengirim->nama_pengirim) }}" maxlength="100" required>
        </div>

        <div class="field">
            <label for="kategori_pelanggan">Kategori Pelanggan</label>
            <select id="kategori_pelanggan" name="kategori_pelanggan" required>
                @foreach (['Reguler', 'UMKM', 'Corporate'] as $kategori)
                    <option value="{{ $kategori }}" @selected(old('kategori_pelanggan', $pengirim->kategori_pelanggan) === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="no_hp">No. HP (opsional)</label>
            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pengirim->no_hp) }}" maxlength="15">
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('pengirim.index') }}" class="btn">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
