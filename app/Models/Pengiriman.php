<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    protected $table = 'tbl_pengiriman';
    protected $primaryKey = 'no_resi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'no_resi',
        'tanggal',
        'id_pengirim',
        'id_tujuan',
        'jenis_layanan',
        'berat_kg',
        'total_ongkir',
        'diskon',
        'total_bayar',
    ];

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(Pengirim::class, 'id_pengirim', 'id_pengirim');
    }

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(Tujuan::class, 'id_tujuan', 'id_tujuan');
    }
}
