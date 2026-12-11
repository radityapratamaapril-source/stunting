<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penkes_posyandu', function (Blueprint $table) {
            $table->id();
            $table->string('desa_kel'); // Untuk filter dropdown 8 desa / kelurahan
            $table->string('nama_posyandu');
            $table->text('alamat');
            $table->string('jam_buka');
            $table->date('tanggal');
            $table->string('nama_petugas');
            $table->year('tahun')->default(2026);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penkes_posyandu');
    }
};