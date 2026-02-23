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
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->string("id", 7)->primary();

            $table->string('id_pegawai', 5);
            $table->foreign('id_pegawai')->references('id')->on('pegawai');

            $table->string('id_pasien', 7);
            $table->foreign('id_pasien')->references('id')->on('pasien');

            $table->date("tanggal_pemeriksaan");
            $table->string('keluhan', 150)->nullable();
            $table->string('konsumsi_obat_saat_ini', 55)->nullable();
            $table->string('alergi_obat', 55)->nullable();
            $table->string('riwayat_penyakit_dahulu', 55)->nullable();
            $table->string('kesadaran', 25)->nullable();
            $table->string('tekanan_darah', 7)->nullable();
            $table->integer('nadi')->nullable(); // 3
            $table->integer('pernafasan')->nullable(); // 3
            $table->float('suhu')->nullable(); // 4
            $table->integer('saturasi')->nullable(); // 3
            $table->string('fisik', 150)->nullable();
            $table->string('assesment', 55)->nullable();
            $table->string('plan', 150)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
