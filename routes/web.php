<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengirimController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\TujuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('pengiriman.create');
});

Route::get('/pengiriman/create', [PengirimanController::class, 'create'])->name('pengiriman.create');
Route::post('/pengiriman', [PengirimanController::class, 'store'])->name('pengiriman.store');
Route::get('/pengiriman/{no_resi}', [PengirimanController::class, 'show'])->name('pengiriman.show');

Route::resource('tujuan', TujuanController::class)->except(['show']);
Route::resource('pengirim', PengirimController::class)->except(['show']);
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
