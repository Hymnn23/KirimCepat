<?php

namespace App\Http\Controllers;

use App\Models\Tujuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class TujuanController extends Controller
{
    /**
     * Menampilkan daftar tujuan.
     */
    public function index()
    {
        $tujuans = Tujuan::orderBy('id_tujuan')->get();

        return view('tujuan.index', compact('tujuans'));
    }

    /**
     * Menampilkan form tambah tujuan.
     */
    public function create()
    {
        return view('tujuan.create');
    }

    /**
     * Menyimpan tujuan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tujuan' => 'required|string|max:10|unique:tbl_tujuan,id_tujuan',
            'kota_tujuan' => 'required|string|max:50',
            'tarif_per_kg' => 'required|integer|min:1',
            'estimasi_hari' => 'required|string|max:20',
        ]);

        Tujuan::create($validated);

        return redirect()
            ->route('tujuan.index')
            ->with('success', 'Data tujuan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit tujuan.
     */
    public function edit(string $tujuan)
    {
        $tujuan = Tujuan::findOrFail($tujuan);

        return view('tujuan.edit', compact('tujuan'));
    }

    /**
     * Memperbarui data tujuan.
     */
    public function update(Request $request, string $tujuan)
    {
        $dataTujuan = Tujuan::findOrFail($tujuan);

        $validated = $request->validate([
            'id_tujuan' => [
                'required',
                'string',
                'max:10',
                Rule::unique('tbl_tujuan', 'id_tujuan')
                    ->ignore($dataTujuan->id_tujuan, 'id_tujuan'),
            ],
            'kota_tujuan' => 'required|string|max:50',
            'tarif_per_kg' => 'required|integer|min:1',
            'estimasi_hari' => 'required|string|max:20',
        ]);

        $dataTujuan->update($validated);

        return redirect()
            ->route('tujuan.index')
            ->with('success', 'Data tujuan berhasil diperbarui.');
    }

    /**
     * Menghapus data tujuan.
     */
    public function destroy(string $tujuan)
    {
        $dataTujuan = Tujuan::findOrFail($tujuan);

        // Periksa apakah tujuan masih digunakan pengiriman.
        $sedangDigunakan = DB::table('tbl_pengiriman')
            ->where('id_tujuan', $dataTujuan->id_tujuan)
            ->exists();

        if ($sedangDigunakan) {
            return redirect()
                ->route('tujuan.index')
                ->with('error', 'Tujuan tidak dapat dihapus karena masih digunakan dalam data pengiriman.');
        }

        try {
            $dataTujuan->delete();
        } catch (QueryException $e) {
            // Antisipasi jika terjadi penggunaan data saat proses penghapusan.
            if (($e->errorInfo[1] ?? null) == 1451) {
                return redirect()
                    ->route('tujuan.index')
                    ->with('error', 'Tujuan tidak dapat dihapus karena masih digunakan dalam data pengiriman.');
            }

            throw $e;
        }

        return redirect()
            ->route('tujuan.index')
            ->with('success', 'Data tujuan berhasil dihapus.');
    }
}
