<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterTpp extends Model
{
    /** Ketentuan awal dari studi kasus. */
    public const BAWAAN = [
        'nilai_dasar' => 5_000_000,
        'bobot_kehadiran' => 40,
        'bobot_kinerja' => 60,
    ];

    protected $table = 'parameter_tpp';

    protected $fillable = ['nilai_dasar', 'bobot_kehadiran', 'bobot_kinerja'];

    protected function casts(): array
    {
        return [
            'nilai_dasar' => 'integer',
            'bobot_kehadiran' => 'decimal:2',
            'bobot_kinerja' => 'decimal:2',
        ];
    }

    /** Parameter yang berlaku; dibuat dari nilai bawaan kalau belum ada. */
    public static function aktif(): self
    {
        return static::query()->oldest('id')->first() ?? static::create(self::BAWAAN)->refresh();
    }
}
