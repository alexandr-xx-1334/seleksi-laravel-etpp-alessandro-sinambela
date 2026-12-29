<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel ini hanya berisi satu baris: parameter yang sedang berlaku.
        Schema::create('parameter_tpp', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nilai_dasar');
            $table->decimal('bobot_kehadiran', 5, 2);
            $table->decimal('bobot_kinerja', 5, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parameter_tpp');
    }
};
