<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stunting_anak', function (Blueprint $table) {
            $table->id();$table->string('slug');
            $table->string('bulan');$table->string('nik')->default('-');
            $table->string('nama');$table->enum('jk', ['L', 'P'])->default('L');
            $table->string('nama_ortu')->default('-');$table->string('desa_kel');
            $table->string('posyandu')->default('-');$table->string('usia')->default('-');
            $table->decimal('berat', 5, 2)->default(0);$table->decimal('tinggi', 5, 2)->default(0);
            $table->string('status_gizi')->default('Normal');$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stunting_anak');
    }
};