<?php

namespace Tests\Feature;

use App\Models\ParameterTpp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ParameterTppTest extends TestCase
{
    use RefreshDatabase;

    public function test_memakai_nilai_bawaan_kalau_belum_diatur(): void
    {
        $this->get('/parameter')->assertOk()->assertSee('5000000');
        $this->assertDatabaseHas('parameter_tpp', ParameterTpp::BAWAAN);
    }

    public function test_parameter_valid_disimpan_tanpa_menambah_baris(): void
    {
        foreach ([[6_000_000, '33.33', '66.67'], [0, '100', '0']] as [$dasar, $hadir, $kinerja]) {
            $this->put('/parameter', ['nilai_dasar' => $dasar, 'bobot_kehadiran' => $hadir, 'bobot_kinerja' => $kinerja])
                ->assertSessionHasNoErrors();
            $this->assertSame($dasar, ParameterTpp::sole()->nilai_dasar);
        }
    }

    #[DataProvider('parameterTidakValid')]
    public function test_parameter_tidak_valid_ditolak(array $ubahan, string $kolom): void
    {
        $this->put('/parameter', $ubahan + ['nilai_dasar' => 6_000_000, 'bobot_kehadiran' => 40, 'bobot_kinerja' => 60])
            ->assertSessionHasErrors($kolom);
        $this->assertSame(5_000_000, ParameterTpp::aktif()->nilai_dasar);
    }

    public static function parameterTidakValid(): array
    {
        return [
            'total bobot kurang' => [['bobot_kinerja' => 50], 'total_bobot'],
            'total bobot lebih sedikit saja' => [['bobot_kinerja' => '60.01'], 'total_bobot'],
            'bobot negatif walau total 100' => [['bobot_kehadiran' => -10, 'bobot_kinerja' => 110], 'bobot_kehadiran'],
            'bobot bukan angka' => [['bobot_kehadiran' => 'abc'], 'bobot_kehadiran'],
            'nilai dasar negatif' => [['nilai_dasar' => -1], 'nilai_dasar'],
            'nilai dasar bukan angka' => [['nilai_dasar' => 'lima juta'], 'nilai_dasar'],
            'nilai dasar kosong' => [['nilai_dasar' => ''], 'nilai_dasar'],
        ];
    }
}
