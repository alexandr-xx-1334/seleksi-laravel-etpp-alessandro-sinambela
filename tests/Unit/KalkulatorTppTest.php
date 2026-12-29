<?php

namespace Tests\Unit;

use App\Services\KalkulatorTpp;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class KalkulatorTppTest extends TestCase
{
    #[DataProvider('kasus')]
    public function test_hasil_sesuai_rumus(array $masukan, array $harapan): void
    {
        $hasil = (new KalkulatorTpp)->hitung(...$masukan);

        $this->assertSame($harapan, array_values($hasil));
    }

    public static function kasus(): array
    {
        // [dasar, bobot hadir, bobot kinerja, % hadir, % kinerja] => [hadir, kinerja, total]
        return [
            'contoh di soal' => [[5_000_000, 40, 60, 90, 80], [1_800_000, 2_400_000, 4_200_000]],
            'kehadiran 100%' => [[5_000_000, 40, 60, 100, 80], [2_000_000, 2_400_000, 4_400_000]],
            'kehadiran 0%' => [[5_000_000, 40, 60, 0, 80], [0, 2_400_000, 2_400_000]],
            'semua 100% sama dengan nilai dasar' => [[5_000_000, 40, 60, 100, 100], [2_000_000, 3_000_000, 5_000_000]],
            'nilai dasar nol' => [[0, 40, 60, 90, 80], [0, 0, 0]],
            'bobot dan persentase desimal' => [[5_000_000, '33.33', '66.67', '87.55', '92.25'], [1_459_021, 3_075_154, 4_534_175]],
            'tepat setengah rupiah dibulatkan ke atas' => [[1, 50, 50, 100, 98], [1, 0, 1]],
            'nilai dasar maksimal tidak overflow' => [[1_000_000_000, 40, 60, 100, 100], [400_000_000, 600_000_000, 1_000_000_000]],
        ];
    }
}
