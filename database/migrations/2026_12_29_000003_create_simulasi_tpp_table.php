<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulasi_tpp', function (Blueprint $table) {
            $table->id();

            // Pegawai boleh dihapus; riwayatnya tetap ada lewat salinan data di bawah.
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawai')->nullOnDelete();

            // Salinan data pegawai saat dihitung.
            $table->char('nip', 18);
            $table->string('nama_pegawai', 150);
            $table->string('unit_kerja', 150);
            $table->string('jabatan', 150);

            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');

            // Salinan parameter saat dihitung.
            $table->unsignedBigInteger('nilai_dasar');
            $table->decimal('bobot_kehadiran', 5, 2);
            $table->decimal('bobot_kinerja', 5, 2);

            $table->decimal('persentase_kehadiran', 5, 2);
            $table->decimal('persentase_kinerja', 5, 2);

            // Hasil dalam rupiah bulat.
            $table->unsignedBigInteger('nilai_kehadiran');
            $table->unsignedBigInteger('nilai_kinerja');
            $table->unsignedBigInteger('total');

            $table->timestamps(); // created_at = waktu perhitungan

            $table->index(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulasi_tpp');
    }
};
