<?php

namespace Database\Seeders;

use App\Models\Pengirim;
use App\Models\Tujuan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $daftarTujuan = [
            ['id_tujuan' => 'TJ01', 'kota_tujuan' => 'Bandung', 'tarif_per_kg' => 12000, 'estimasi_hari' => '1-2 Hari'],
            ['id_tujuan' => 'TJ02', 'kota_tujuan' => 'Semarang', 'tarif_per_kg' => 20000, 'estimasi_hari' => '2-3 Hari'],
            ['id_tujuan' => 'TJ03', 'kota_tujuan' => 'Yogyakarta', 'tarif_per_kg' => 22000, 'estimasi_hari' => '2-3 Hari'],
            ['id_tujuan' => 'TJ04', 'kota_tujuan' => 'Surabaya', 'tarif_per_kg' => 28000, 'estimasi_hari' => '3-4 Hari'],
        ];

        foreach ($daftarTujuan as $tujuan) {
            Tujuan::updateOrCreate(['id_tujuan' => $tujuan['id_tujuan']], $tujuan);
        }

        $daftarPengirim = [
            ['id_pengirim' => 'PG01', 'nama_pengirim' => 'Budi Santoso', 'kategori_pelanggan' => 'Reguler', 'no_hp' => '081234567890'],
            ['id_pengirim' => 'PG02', 'nama_pengirim' => 'Toko Batik Nusantara', 'kategori_pelanggan' => 'UMKM', 'no_hp' => '085678901234'],
            ['id_pengirim' => 'PG03', 'nama_pengirim' => 'PT Maju Logistik', 'kategori_pelanggan' => 'Corporate', 'no_hp' => '082112233445'],
        ];

        foreach ($daftarPengirim as $pengirim) {
            Pengirim::updateOrCreate(['id_pengirim' => $pengirim['id_pengirim']], $pengirim);
        }
    }
}
