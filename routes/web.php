<?php

use App\Http\Controllers\PengirimanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('pengiriman.create');
});

Route::get('/pengiriman/create', [PengirimanController::class, 'create'])->name('pengiriman.create');
Route::post('/pengiriman', [PengirimanController::class, 'store'])->name('pengiriman.store');
Route::get('/pengiriman/{no_resi}', [PengirimanController::class, 'show'])->name('pengiriman.show');
