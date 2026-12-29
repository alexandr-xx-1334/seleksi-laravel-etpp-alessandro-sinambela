<?php

namespace Database\Seeders;

use App\Models\ParameterTpp;
use App\Models\Pegawai;
use App\Models\SimulasiTpp;
use App\Services\SimulasiTppService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Data contoh; semua nama dan NIP fiktif. Aman dijalankan berulang kali. */
    public function run(SimulasiTppService $service): void
    {
        ParameterTpp::aktif();

        $daftar = [
            ['198503122010011001', 'Budi Santoso', 'Dinas Komunikasi dan Informatika', 'Pranata Komputer Ahli Muda'],
            ['199007252015032002', 'Siti Rahmawati', 'Badan Kepegawaian Daerah', 'Analis SDM Aparatur'],
            ['198811052012011003', 'Andi Pratama', 'Dinas Kesehatan', 'Perencana Ahli Pertama'],
            ['199204182019032004', 'Dewi Lestari', 'Dinas Pendidikan', 'Pengelola Data'],
            ['197909302005011005', 'Rudi Hartono', 'Sekretariat Daerah', 'Kepala Subbagian Umum'],
            ['199512012022032006', 'Maya Putri', 'Badan Keuangan Daerah', 'Bendahara'],
        ];

        $pegawai = [];
        foreach ($daftar as [$nip, $nama, $unitKerja, $jabatan]) {
            $pegawai[] = Pegawai::firstOrCreate(
                ['nip' => $nip],
                ['nama' => $nama, 'unit_kerja' => $unitKerja, 'jabatan' => $jabatan],
            );
        }

        if (SimulasiTpp::exists()) {
            return;
        }

        // [pegawai, bulan, tahun, kehadiran, kinerja]
        $simulasi = [
            [1, 10, 2026, 95, 88.5],
            [2, 10, 2026, 100, 100],
            [3, 11, 2026, 0, 75],
            [4, 11, 2026, 87.5, 92.25],
            [0, 11, 2026, 100, 70],
            [0, 12, 2026, 90, 80], // contoh di soal: total Rp4.200.000
        ];

        foreach ($simulasi as [$indeks, $bulan, $tahun, $kehadiran, $kinerja]) {
            $service->jalankan($pegawai[$indeks], $bulan, $tahun, $kehadiran, $kinerja);
        }
    }
}
