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
        Schema::create('rekam_medis_obat', function (Blueprint $table) {
            $table->string('id', 6)->primary();

            $table->string('id_rekam_medis', 7);
            $table->foreign('id_rekam_medis')->references('id')->on('rekam_medis');

            $table->string('id_obat', 6);
            $table->foreign('id_obat')->references('id')->on('obat');

            $table->integer('jumlah'); // 10
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis_obat');
    }
};
