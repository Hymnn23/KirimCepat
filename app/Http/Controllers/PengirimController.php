<?php

namespace App\Http\Controllers;

use App\Models\Pengirim;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PengirimController extends Controller
{
    public function index()
    {
        $pengirims = Pengirim::orderBy('id_pengirim')->get();

        return view('pengirim.index', compact('pengirims'));
    }

    public function create()
    {
        return view('pengirim.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengirim' => 'required|string|max:10|unique:tbl_pengirim,id_pengirim',
            'nama_pengirim' => 'required|string|max:100',
            'kategori_pelanggan' => 'required|in:Reguler,UMKM,Corporate',
            'no_hp' => 'nullable|string|max:15',
        ]);

        Pengirim::create($validated);

        return redirect()
            ->route('pengirim.index')
            ->with('success', 'Data pengirim berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $pengirim = Pengirim::findOrFail($id);

        return view('pengirim.edit', compact('pengirim'));
    }

    public function update(Request $request, string $id)
    {
        $pengirim = Pengirim::findOrFail($id);

        $validated = $request->validate([
            'nama_pengirim' => 'required|string|max:100',
            'kategori_pelanggan' => 'required|in:Reguler,UMKM,Corporate',
            'no_hp' => 'nullable|string|max:15',
        ]);

        $pengirim->update($validated);

        return redirect()
            ->route('pengirim.index')
            ->with('success', 'Data pengirim berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $pengirim = Pengirim::findOrFail($id);

        try {
            $pengirim->delete();

            return redirect()
                ->route('pengirim.index')
                ->with('success', 'Data pengirim berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('pengirim.index')
                ->with('error', 'Pengirim tidak dapat dihapus karena masih digunakan pada data pengiriman.');
        }
    }
}
