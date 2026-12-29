<?php

namespace Tests\Feature;

use App\Models\ParameterTpp;
use App\Models\Pegawai;
use App\Models\SimulasiTpp;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SimulasiTppTest extends TestCase
{
    use RefreshDatabase;

    private Pegawai $pegawai;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pegawai = Pegawai::create([
            'nip' => '198503122010011001', 'nama' => 'Budi Santoso',
            'unit_kerja' => 'Dinas Kominfo', 'jabatan' => 'Pranata Komputer',
        ]);
    }

    private function masukan(array $ubahan = []): array
    {
        return $ubahan + [
            'pegawai_id' => $this->pegawai->id, 'bulan' => 12, 'tahun' => 2026,
            'persentase_kehadiran' => 90, 'persentase_kinerja' => 80,
        ];
    }

    public function test_simulasi_dihitung_disimpan_dan_ditampilkan(): void
    {
        $this->get('/simulasi/create')->assertOk()->assertSee('Budi Santoso');

        $respons = $this->post('/simulasi', $this->masukan());
        $simulasi = SimulasiTpp::sole();
        $respons->assertRedirect("/simulasi/{$simulasi->id}");

        $this->get("/simulasi/{$simulasi->id}")->assertOk()->assertSeeInOrder([
            'Budi Santoso', 'Desember 2026', 'Rp4.200.000', 'Rp5.000.000',
            '40%', '90%', 'Rp1.800.000', '60%', '80%', 'Rp2.400.000',
        ]);
        $this->get('/')->assertOk()->assertSee('Rp4.200.000');
    }

    public function test_riwayat_tidak_berubah_saat_parameter_diganti_dan_pegawai_dihapus(): void
    {
        $this->post('/simulasi', $this->masukan());
        $simulasi = SimulasiTpp::sole();

        ParameterTpp::aktif()->update(['nilai_dasar' => 9_000_000, 'bobot_kehadiran' => 50, 'bobot_kinerja' => 50]);
        $this->delete("/pegawai/{$this->pegawai->id}");

        $this->get('/simulasi')->assertSee('Budi Santoso')->assertSee('Rp4.200.000');
        $this->get("/simulasi/{$simulasi->id}")->assertOk()->assertSee('Rp5.000.000')->assertDontSee('Rp9.000.000');
        $this->assertNull($simulasi->refresh()->pegawai_id);
    }

    public function test_simulasi_berulang_di_periode_sama_disimpan_semua(): void
    {
        $this->post('/simulasi', $this->masukan());
        $this->post('/simulasi', $this->masukan(['persentase_kinerja' => 100]));

        $this->assertSame([4_200_000, 4_800_000], SimulasiTpp::orderBy('id')->pluck('total')->all());
    }

    public function test_riwayat_bisa_disaring_per_periode(): void
    {
        $this->post('/simulasi', $this->masukan());
        $this->post('/simulasi', $this->masukan(['bulan' => 11, 'persentase_kinerja' => 100]));

        $this->get('/simulasi')->assertSee('Rp4.200.000')->assertSee('Rp4.800.000');
        $this->get('/simulasi?periode=2026-11')->assertSee('Rp4.800.000')->assertDontSee('Rp4.200.000');
        $this->get('/simulasi?periode=2025-01')->assertSee('Tidak ada simulasi pada periode ini');
        $this->get('/simulasi?periode=ngawur')->assertOk()->assertSee('Rp4.200.000');
    }

    #[DataProvider('masukanTidakValid')]
    public function test_masukan_tidak_valid_ditolak(string $kolom, mixed $nilai): void
    {
        $this->post('/simulasi', $this->masukan([$kolom => $nilai]))->assertSessionHasErrors($kolom);
        $this->assertDatabaseCount('simulasi_tpp', 0);
    }

    public static function masukanTidakValid(): array
    {
        return [
            'pegawai tidak dipilih' => ['pegawai_id', ''],
            'pegawai tidak ada' => ['pegawai_id', 999],
            'bulan 13' => ['bulan', 13],
            'tahun kosong' => ['tahun', ''],
            'kehadiran di atas 100' => ['persentase_kehadiran', '100.01'],
            'kehadiran negatif' => ['persentase_kehadiran', -1],
            'kinerja kosong' => ['persentase_kinerja', ''],
            'kinerja tiga desimal' => ['persentase_kinerja', '80.555'],
        ];
    }

    public function test_halaman_hitung_mengarahkan_menambah_pegawai_kalau_masih_kosong(): void
    {
        $this->pegawai->delete();

        $this->get('/simulasi/create')->assertOk()->assertSee('Belum ada pegawai');
    }

    public function test_seeder_aman_dijalankan_dua_kali(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('pegawai', 6);
        $this->assertDatabaseCount('simulasi_tpp', 6);
    }
}
