<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;

class LaporanController extends Controller
{
    public function index()
    {
        $pengirimans = Pengiriman::with(['pengirim', 'tujuan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('no_resi')
            ->get();

        $totalPemasukan = $pengirimans->sum('total_bayar');

        return view('laporan.index', compact('pengirimans', 'totalPemasukan'));
    }
}
