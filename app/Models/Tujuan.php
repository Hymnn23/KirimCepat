<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tujuan extends Model
{
    protected $table = 'tbl_tujuan';
    protected $primaryKey = 'id_tujuan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tujuan',
        'kota_tujuan',
        'tarif_per_kg',
        'estimasi_hari',
    ];

    public function pengiriman(): HasMany
    {
        return $this->hasMany(Pengiriman::class, 'id_tujuan', 'id_tujuan');
    }
}
