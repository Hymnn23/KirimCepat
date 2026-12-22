<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resi {{ $pengiriman->no_resi }} - KirimCepat</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f5f5f5; color: #222; margin: 0; padding: 32px 16px; }
        .container { max-width: 560px; margin: 0 auto; background: #fff; padding: 28px; border: 1px solid #ddd; border-radius: 6px; }
        .header { border-bottom: 1px solid #222; padding-bottom: 14px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: baseline; }
        h1 { font-size: 19px; margin: 0; }
        .resi { font-size: 14px; font-weight: bold; }
        .status { font-size: 13px; color: #166534; margin: 0 0 18px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 18px; }
        td { padding: 7px 0; border-bottom: 1px solid #eee; }
        td.label { color: #555; width: 45%; }
        td.value { text-align: right; font-weight: bold; }
        .summary td { border-bottom: none; padding: 5px 0; }
        .summary tr.total td { border-top: 1px solid #222; padding-top: 10px; font-size: 16px; }
        .actions { display: flex; gap: 10px; margin-top: 22px; }
        .btn { flex: 1; text-align: center; padding: 10px; border-radius: 4px; font-size: 14px; font-weight: bold; text-decoration: none; cursor: pointer; }
        .btn-back { background: #222; color: #fff; border: 1px solid #222; }
        .btn-print { background: #fff; color: #222; border: 1px solid #222; }
        @media print {
            body { background: #fff; padding: 0; }
            .container { border: none; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Resi Pengiriman KirimCepat</h1>
            <span class="resi">{{ $pengiriman->no_resi }}</span>
        </div>

        <p class="status">Transaksi berhasil disimpan ke database.</p>

        <table>
            <tr>
                <td class="label">Tanggal</td>
                <td class="value">{{ \Carbon\Carbon::parse($pengiriman->tanggal)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Pengirim</td>
                <td class="value">{{ $pengiriman->pengirim->nama_pengirim }}</td>
            </tr>
            <tr>
                <td class="label">Kategori Pelanggan</td>
                <td class="value">{{ $pengiriman->pengirim->kategori_pelanggan }}</td>
            </tr>
            <tr>
                <td class="label">Kota Tujuan</td>
                <td class="value">{{ $pengiriman->tujuan->kota_tujuan }} ({{ $pengiriman->tujuan->estimasi_hari }})</td>
            </tr>
            <tr>
                <td class="label">Jenis Layanan</td>
                <td class="value">{{ $pengiriman->jenis_layanan }}</td>
            </tr>
            <tr>
                <td class="label">Berat Paket</td>
                <td class="value">{{ $pengiriman->berat_kg }} kg</td>
            </tr>
        </table>

        <table class="summary">
            <tr>
                <td class="label">Biaya Berat</td>
                <td class="value">Rp {{ number_format($biayaBerat, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Biaya Layanan ({{ $pengiriman->jenis_layanan }})</td>
                <td class="value">Rp {{ number_format($biayaLayanan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total Ongkir</td>
                <td class="value">Rp {{ number_format($pengiriman->total_ongkir, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Diskon ({{ $persenDiskon }}%)</td>
                <td class="value">- Rp {{ number_format($pengiriman->diskon, 0, ',', '.') }}</td>
            </tr>
            <tr class="total">
                <td class="label"><strong>Total Bayar</strong></td>
                <td class="value">Rp {{ number_format($pengiriman->total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="actions">
            <a href="{{ route('pengiriman.create') }}" class="btn btn-back">Kembali</a>
            <button type="button" onclick="window.print()" class="btn btn-print">Cetak Resi</button>
        </div>
    </div>
</body>
</html>
