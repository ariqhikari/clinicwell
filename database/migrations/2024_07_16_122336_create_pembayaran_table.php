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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->string('id', 7)->primary();

            $table->string('id_pegawai', 5);
            $table->foreign('id_pegawai')->references('id')->on('pegawai');

            $table->string('id_rekam_medis', 7);
            $table->foreign('id_rekam_medis')->references('id')->on('rekam_medis');

            $table->date("tanggal_pembayaran");
            $table->boolean("bpjs")->default(false);
            $table->string("teraphy", 150)->nullable();
            $table->integer("total_tindakan")->default(0); // 11
            $table->integer("total_obat")->default(0);  // 11
            $table->integer("total_biaya")->default(0); // 11
            $table->integer("uang_dibayar")->default(0); // 11
            $table->integer("uang_kembali")->default(0); // 11
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
