<?php

namespace App\Services;

/**
 * Rumus simulasi TPP. Tidak menyentuh database supaya mudah diuji.
 *
 *   Nilai kehadiran = nilai dasar x bobot kehadiran x persentase kehadiran
 *   Nilai kinerja   = nilai dasar x bobot kinerja x persentase kinerja
 *   Total           = nilai kehadiran + nilai kinerja
 */
class KalkulatorTpp
{
    /**
     * Bobot dan persentase memakai skala 0-100 (contoh: 40 berarti 40%).
     *
     * @return array{nilai_kehadiran: int, nilai_kinerja: int, total: int}
     */
    public function hitung(
        int $nilaiDasar,
        string|float $bobotKehadiran,
        string|float $bobotKinerja,
        string|float $persentaseKehadiran,
        string|float $persentaseKinerja,
    ): array {
        $nilaiKehadiran = $this->komponen($nilaiDasar, $bobotKehadiran, $persentaseKehadiran);
        $nilaiKinerja = $this->komponen($nilaiDasar, $bobotKinerja, $persentaseKinerja);

        return [
            'nilai_kehadiran' => $nilaiKehadiran,
            'nilai_kinerja' => $nilaiKinerja,
            // Menjumlahkan komponen yang sudah bulat, jadi total selalu cocok dengan rinciannya.
            'total' => $nilaiKehadiran + $nilaiKinerja,
        ];
    }

    /**
     * Persen diubah ke per-sepuluh-ribu (40,25% -> 4025) supaya perkalian memakai
     * bilangan bulat dan bebas dari galat pembulatan float.
     */
    private function komponen(int $nilaiDasar, string|float $bobot, string|float $persentase): int
    {
        $pembagi = 10_000 * 10_000;
        $hasil = $nilaiDasar * self::perSepuluhRibu($bobot) * self::perSepuluhRibu($persentase);

        // Menambah setengah pembagi = membulatkan ke rupiah terdekat.
        return intdiv($hasil + intdiv($pembagi, 2), $pembagi);
    }

    public static function perSepuluhRibu(string|float $persen): int
    {
        return (int) round((float) $persen * 100);
    }
}
