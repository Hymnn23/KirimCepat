<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pengiriman', function (Blueprint $table) {
            $table->string('no_resi', 15)->primary();
            $table->date('tanggal');
            $table->string('id_pengirim', 10);
            $table->string('id_tujuan', 10);
            $table->enum('jenis_layanan', ['Reguler', 'Express']);
            $table->integer('berat_kg');
            $table->integer('total_ongkir');
            $table->integer('diskon');
            $table->integer('total_bayar');
            $table->timestamps();

            $table->foreign('id_pengirim')
                ->references('id_pengirim')->on('tbl_pengirim')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('id_tujuan')
                ->references('id_tujuan')->on('tbl_tujuan')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pengiriman');
    }
};
