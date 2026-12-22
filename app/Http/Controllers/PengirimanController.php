<?php

namespace App\Http\Controllers;

use App\Models\Pengirim;
use App\Models\Pengiriman;
use App\Models\Tujuan;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function create()
    {
        $daftarPengirim = Pengirim::orderBy('nama_pengirim')->get();
        $daftarTujuan = Tujuan::orderBy('kota_tujuan')->get();

        return view('pengiriman.create', compact('daftarPengirim', 'daftarTujuan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengirim' => ['required', 'exists:tbl_pengirim,id_pengirim'],
            'id_tujuan' => ['required', 'exists:tbl_tujuan,id_tujuan'],
            'jenis_layanan' => ['required', 'in:Reguler,Express'],
            'berat_kg' => ['required', 'integer', 'min:1'],
        ], [
            'id_pengirim.required' => 'Pengirim wajib dipilih.',
            'id_tujuan.required' => 'Kota tujuan wajib dipilih.',
            'jenis_layanan.required' => 'Jenis layanan wajib dipilih.',
            'berat_kg.required' => 'Berat paket wajib diisi.',
            'berat_kg.min' => 'Berat paket minimal 1 kg.',
        ]);

        $pengirim = Pengirim::findOrFail($validated['id_pengirim']);
        $tujuan = Tujuan::findOrFail($validated['id_tujuan']);
        $berat = (int) $validated['berat_kg'];

        // Hitung biaya layanan & total ongkir
        $biayaLayanan = $validated['jenis_layanan'] === 'Express' ? 15000 : 0;
        $totalOngkir = ($tujuan->tarif_per_kg * $berat) + $biayaLayanan;

        // Aturan diskon:
        // 1. UMKM atau Corporate dengan berat >= 5 kg -> 15%
        // 2. Semua kategori dengan berat >= 10 kg -> 10%
        // 3. Selain itu -> 0%
        if (in_array($pengirim->kategori_pelanggan, ['UMKM', 'Corporate'], true) && $berat >= 5) {
            $diskon = (int) round($totalOngkir * 0.15);
        } elseif ($berat >= 10) {
            $diskon = (int) round($totalOngkir * 0.10);
        } else {
            $diskon = 0;
        }

        $totalBayar = $totalOngkir - $diskon;

        // Generate nomor resi unik harian (maks. 11 karakter, muat di VARCHAR(15))
        $prefix = 'KC' . date('ymd');
        $last = Pengiriman::where('no_resi', 'like', $prefix . '%')
            ->orderBy('no_resi', 'desc')
            ->first();
        $nextNumber = $last ? ((int) substr($last->no_resi, -3)) + 1 : 1;
        $noResi = $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $pengiriman = Pengiriman::create([
            'no_resi' => $noResi,
            'tanggal' => now()->toDateString(),
            'id_pengirim' => $pengirim->id_pengirim,
            'id_tujuan' => $tujuan->id_tujuan,
            'jenis_layanan' => $validated['jenis_layanan'],
            'berat_kg' => $berat,
            'total_ongkir' => $totalOngkir,
            'diskon' => $diskon,
            'total_bayar' => $totalBayar,
        ]);

        return redirect()->route('pengiriman.show', $pengiriman->no_resi);
    }

    public function show(string $no_resi)
    {
        $pengiriman = Pengiriman::with(['pengirim', 'tujuan'])->findOrFail($no_resi);

        $biayaLayanan = $pengiriman->jenis_layanan === 'Express' ? 15000 : 0;
        $biayaBerat = $pengiriman->total_ongkir - $biayaLayanan;
        $persenDiskon = ($pengiriman->total_ongkir > 0 && $pengiriman->diskon > 0)
            ? (int) round(($pengiriman->diskon / $pengiriman->total_ongkir) * 100)
            : 0;

        return view('pengiriman.show', compact('pengiriman', 'biayaLayanan', 'biayaBerat', 'persenDiskon'));
    }
}
