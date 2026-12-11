<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('posyandu_summary', function (Blueprint $table) {
        $table->id();
        $table->string('desa_kel');
        $table->integer('jumlah_posyandu')->default(0);
        $table->integer('jumlah_kader')->default(0);
        $table->integer('memiliki_gedung')->default(0);
        $table->integer('pratama')->default(0);
        $table->integer('madya')->default(0);
        $table->integer('purnama')->default(0);
        $table->integer('mandiri')->default(0);
        $table->string('tahun')->default('2025');
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('posyandu_summary');
    }
};
