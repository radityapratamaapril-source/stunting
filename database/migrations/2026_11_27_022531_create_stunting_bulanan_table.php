<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stunting_bulanan', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->integer('bulan_index'); // 0 = Jan, 11 = Des
            $table->year('tahun')->default(2026);
            $table->integer('jumlah')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stunting_bulanan');
    }
};  