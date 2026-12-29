<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulasiTpp extends Model
{
    protected $table = 'simulasi_tpp';

    protected $fillable = [
        'pegawai_id', 'nip', 'nama_pegawai', 'unit_kerja', 'jabatan',
        'bulan', 'tahun',
        'nilai_dasar', 'bobot_kehadiran', 'bobot_kinerja',
        'persentase_kehadiran', 'persentase_kinerja',
        'nilai_kehadiran', 'nilai_kinerja', 'total',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'nilai_dasar' => 'integer',
            'bobot_kehadiran' => 'decimal:2',
            'bobot_kinerja' => 'decimal:2',
            'persentase_kehadiran' => 'decimal:2',
            'persentase_kinerja' => 'decimal:2',
            'nilai_kehadiran' => 'integer',
            'nilai_kinerja' => 'integer',
            'total' => 'integer',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    /** Contoh: "Desember 2026". */
    protected function periode(): Attribute
    {
        return Attribute::get(fn () => Format::periode($this->bulan, $this->tahun));
    }
}
