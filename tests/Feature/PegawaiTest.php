<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PegawaiTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = [
        'nip' => '198503122010011001',
        'nama' => 'Budi Santoso',
        'unit_kerja' => 'Dinas Kominfo',
        'jabatan' => 'Pranata Komputer',
    ];

    public function test_menambah_menampilkan_mengubah_dan_menghapus_pegawai(): void
    {
        $this->get('/pegawai')->assertOk()->assertSee('Belum ada data pegawai');
        $this->get('/pegawai/create')->assertOk();

        $this->post('/pegawai', self::DATA)->assertRedirect('/pegawai');
        $pegawai = Pegawai::sole();
        $this->get('/pegawai')->assertSee('Budi Santoso')->assertSee('198503122010011001');

        $this->get("/pegawai/{$pegawai->id}/edit")->assertOk()->assertSee('Budi Santoso');
        // NIP tidak diubah, jadi tidak boleh dianggap duplikat.
        $this->put("/pegawai/{$pegawai->id}", ['jabatan' => 'Analis'] + self::DATA)->assertSessionHasNoErrors();
        $this->assertSame('Analis', $pegawai->refresh()->jabatan);

        $this->delete("/pegawai/{$pegawai->id}")->assertRedirect('/pegawai');
        $this->assertDatabaseCount('pegawai', 0);
    }

    #[DataProvider('dataTidakValid')]
    public function test_data_tidak_valid_ditolak(string $kolom, ?string $nilai): void
    {
        $this->post('/pegawai', [$kolom => $nilai] + self::DATA)->assertSessionHasErrors($kolom);
        $this->assertDatabaseCount('pegawai', 0);
    }

    public static function dataTidakValid(): array
    {
        return [
            'nip kosong' => ['nip', ''],
            'nip kurang dari 18 digit' => ['nip', '12345'],
            'nip berisi huruf' => ['nip', '19850312201001100A'],
            'nama kosong' => ['nama', '   '],
            'unit kerja kosong' => ['unit_kerja', null],
            'jabatan kosong' => ['jabatan', ''],
        ];
    }

    public function test_nip_yang_sudah_terdaftar_ditolak(): void
    {
        Pegawai::create(self::DATA);

        $this->post('/pegawai', ['nama' => 'Orang Lain'] + self::DATA)
            ->assertSessionHasErrors(['nip' => 'NIP sudah terdaftar.']);
        $this->assertDatabaseCount('pegawai', 1);
    }
}
