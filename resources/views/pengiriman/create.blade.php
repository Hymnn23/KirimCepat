<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pengiriman - KirimCepat</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f5f5f5; color: #222; margin: 0; padding: 32px 16px; }
        .container { max-width: 560px; margin: 0 auto; background: #fff; padding: 28px; border: 1px solid #ddd; border-radius: 6px; }
        h1 { font-size: 20px; margin: 0 0 6px; }
        .subtitle { font-size: 13px; color: #666; margin: 0 0 22px; }
        .field { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        select, input[type="number"] { width: 100%; padding: 9px 10px; border: 1px solid #bbb; border-radius: 4px; font-size: 14px; background: #fff; }
        .radio-group { display: flex; gap: 16px; }
        .radio-option { display: flex; align-items: center; gap: 6px; font-weight: normal; font-size: 14px; cursor: pointer; }
        .error-box { background: #fef2f2; border: 1px solid #e5a5a5; color: #991b1b; padding: 10px 14px; border-radius: 4px; margin-bottom: 18px; font-size: 13px; }
        .error-box ul { margin: 4px 0 0 18px; padding: 0; }
        .preview { background: #fafafa; border: 1px solid #e0e0e0; border-radius: 4px; padding: 14px 16px; margin: 20px 0; font-size: 14px; }
        .preview-row { display: flex; justify-content: space-between; margin-bottom: 6px; }
        .preview-row.total { border-top: 1px solid #ccc; padding-top: 8px; margin-top: 8px; margin-bottom: 0; font-weight: bold; font-size: 15px; }
        .hint { font-size: 12px; color: #666; margin-top: 4px; }
        button { width: 100%; padding: 11px; background: #222; color: #fff; border: none; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; }
        button:hover { background: #3b3b3b; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form Transaksi Pengiriman</h1>
        <p class="subtitle">KirimCepat &mdash; Hitung tarif &amp; simpan data pengiriman paket</p>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali input Anda:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pengiriman.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="id_pengirim">Pengirim</label>
                <select name="id_pengirim" id="id_pengirim" required>
                    <option value="">-- Pilih Pengirim --</option>
                    @foreach ($daftarPengirim as $pengirim)
                        <option value="{{ $pengirim->id_pengirim }}"
                            data-kategori="{{ $pengirim->kategori_pelanggan }}"
                            {{ old('id_pengirim') === $pengirim->id_pengirim ? 'selected' : '' }}>
                            {{ $pengirim->nama_pengirim }} ({{ $pengirim->kategori_pelanggan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="id_tujuan">Kota Tujuan</label>
                <select name="id_tujuan" id="id_tujuan" required>
                    <option value="">-- Pilih Kota Tujuan --</option>
                    @foreach ($daftarTujuan as $tujuan)
                        <option value="{{ $tujuan->id_tujuan }}"
                            data-tarif="{{ $tujuan->tarif_per_kg }}"
                            data-estimasi="{{ $tujuan->estimasi_hari }}"
                            {{ old('id_tujuan') === $tujuan->id_tujuan ? 'selected' : '' }}>
                            {{ $tujuan->kota_tujuan }} &mdash; Rp {{ number_format($tujuan->tarif_per_kg, 0, ',', '.') }}/kg ({{ $tujuan->estimasi_hari }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Jenis Layanan</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="jenis_layanan" value="Reguler"
                            {{ old('jenis_layanan', 'Reguler') === 'Reguler' ? 'checked' : '' }}>
                        Reguler (+Rp 0)
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="jenis_layanan" value="Express"
                            {{ old('jenis_layanan') === 'Express' ? 'checked' : '' }}>
                        Express (+Rp 15.000)
                    </label>
                </div>
            </div>

            <div class="field">
                <label for="berat_kg">Berat Paket (kg)</label>
                <input type="number" name="berat_kg" id="berat_kg" min="1" step="1"
                    value="{{ old('berat_kg', 1) }}" required>
                <div class="hint">Diskon 15% untuk UMKM/Corporate (&ge; 5 kg) atau 10% untuk semua (&ge; 10 kg).</div>
            </div>

            <div class="preview">
                <div class="preview-row">
                    <span>Total Ongkir</span>
                    <span id="prev-ongkir">Rp 0</span>
                </div>
                <div class="preview-row">
                    <span>Diskon <span id="prev-persen">(0%)</span></span>
                    <span id="prev-diskon">Rp 0</span>
                </div>
                <div class="preview-row total">
                    <span>Total Bayar</span>
                    <span id="prev-bayar">Rp 0</span>
                </div>
            </div>

            <button type="submit">Simpan &amp; Buat Resi</button>
        </form>
    </div>

    <script>
        const selectPengirim = document.getElementById('id_pengirim');
        const selectTujuan = document.getElementById('id_tujuan');
        const inputBerat = document.getElementById('berat_kg');
        const radiosLayanan = document.querySelectorAll('input[name="jenis_layanan"]');

        const formatRp = (angka) => 'Rp ' + angka.toLocaleString('id-ID');

        function hitungEstimasi() {
            const optPengirim = selectPengirim.options[selectPengirim.selectedIndex];
            const optTujuan = selectTujuan.options[selectTujuan.selectedIndex];
            const kategori = optPengirim ? (optPengirim.dataset.kategori || '') : '';
            const tarif = optTujuan ? (parseInt(optTujuan.dataset.tarif || '0', 10)) : 0;
            const berat = Math.max(0, parseInt(inputBerat.value || '0', 10));
            const layananEl = document.querySelector('input[name="jenis_layanan"]:checked');
            const biayaLayanan = (layananEl && layananEl.value === 'Express') ? 15000 : 0;

            if (!tarif || !berat) {
                document.getElementById('prev-ongkir').textContent = 'Rp 0';
                document.getElementById('prev-persen').textContent = '(0%)';
                document.getElementById('prev-diskon').textContent = 'Rp 0';
                document.getElementById('prev-bayar').textContent = 'Rp 0';
                return;
            }

            const totalOngkir = (tarif * berat) + biayaLayanan;
            let persen = 0;

            if ((kategori === 'UMKM' || kategori === 'Corporate') && berat >= 5) {
                persen = 15;
            } else if (berat >= 10) {
                persen = 10;
            }

            const diskon = Math.round(totalOngkir * (persen / 100));
            const totalBayar = totalOngkir - diskon;

            document.getElementById('prev-ongkir').textContent = formatRp(totalOngkir);
            document.getElementById('prev-persen').textContent = `(${persen}%)`;
            document.getElementById('prev-diskon').textContent = '- ' + formatRp(diskon);
            document.getElementById('prev-bayar').textContent = formatRp(totalBayar);
        }

        selectPengirim.addEventListener('change', hitungEstimasi);
        selectTujuan.addEventListener('change', hitungEstimasi);
        inputBerat.addEventListener('input', hitungEstimasi);
        radiosLayanan.forEach((r) => r.addEventListener('change', hitungEstimasi));
        document.addEventListener('DOMContentLoaded', hitungEstimasi);
    </script>
</body>
</html>
