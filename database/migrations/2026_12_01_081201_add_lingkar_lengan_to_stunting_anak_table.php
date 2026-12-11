<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stunting_anak', function (Blueprint $table) {
    $table->decimal('lingkar_lengan', 5, 2)->default(0)->after('tinggi');
});
    }

    public function down(): void
    {
        Schema::table('stunting_anak', function (Blueprint $table) {
        });
    }
};
