<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_tujuan', function (Blueprint $table) {
            $table->string('id_tujuan', 10)->primary();
            $table->string('kota_tujuan', 50);
            $table->integer('tarif_per_kg');
            $table->string('estimasi_hari', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_tujuan');
    }
};
