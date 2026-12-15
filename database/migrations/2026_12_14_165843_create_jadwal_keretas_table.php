<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_keretas', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('nama_kereta');
            $table->string('stasiun_awal');
            $table->string('stasiun_tujuan');
            $table->time('waktu_keberangkatan');
            $table->time('waktu_kedatangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_keretas');
    }
};
