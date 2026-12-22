<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pengirim', function (Blueprint $table) {
            $table->string('id_pengirim', 10)->primary();
            $table->string('nama_pengirim', 100);
            $table->enum('kategori_pelanggan', ['Reguler', 'UMKM', 'Corporate']);
            $table->string('no_hp', 15)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pengirim');
    }
};
