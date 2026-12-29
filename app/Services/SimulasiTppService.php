<?php

namespace App\Services;

use App\Models\ParameterTpp;
use App\Models\Pegawai;
use App\Models\SimulasiTpp;

class SimulasiTppService
{
    public function __construct(private KalkulatorTpp $kalkulator) {}

    /**
     * Menghitung TPP dengan parameter yang berlaku, lalu menyimpan hasilnya
     * beserta salinan data pegawai dan parameter sebagai riwayat.
     */
    public function jalankan(
        Pegawai $pegawai,
        int $bulan,
        int $tahun,
        string|float $persentaseKehadiran,
        string|float $persentaseKinerja,
    ): SimulasiTpp {
        $parameter = ParameterTpp::aktif();

        $hasil = $this->kalkulator->hitung(
            $parameter->nilai_dasar,
            $parameter->bobot_kehadiran,
            $parameter->bobot_kinerja,
            $persentaseKehadiran,
            $persentaseKinerja,
        );

        return SimulasiTpp::create([
            'pegawai_id' => $pegawai->id,
            'nip' => $pegawai->nip,
            'nama_pegawai' => $pegawai->nama,
            'unit_kerja' => $pegawai->unit_kerja,
            'jabatan' => $pegawai->jabatan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nilai_dasar' => $parameter->nilai_dasar,
            'bobot_kehadiran' => $parameter->bobot_kehadiran,
            'bobot_kinerja' => $parameter->bobot_kinerja,
            'persentase_kehadiran' => $persentaseKehadiran,
            'persentase_kinerja' => $persentaseKinerja,
            ...$hasil,
        ]);
    }
}
