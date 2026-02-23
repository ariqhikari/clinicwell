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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->string('id', 5)->primary();
            $table->string('nama', 55);
            $table->string('email', 35)->unique();
            $table->string('SIP', 16)->unique();
            $table->string('STR', 16)->unique();
            $table->string('no_telepon', 13);
            $table->string('alamat', 55);
            $table->enum('role', ['Petugas Administrasi', 'Dokter', "Manajer"]);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
