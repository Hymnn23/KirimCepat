<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengirim extends Model
{
    protected $table = 'tbl_pengirim';
    protected $primaryKey = 'id_pengirim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pengirim',
        'nama_pengirim',
        'kategori_pelanggan',
        'no_hp',
    ];

    public function pengiriman(): HasMany
    {
        return $this->hasMany(Pengiriman::class, 'id_pengirim', 'id_pengirim');
    }
}
