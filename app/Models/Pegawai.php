<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = ['nip', 'nama', 'unit_kerja', 'jabatan'];

    public function simulasi(): HasMany
    {
        return $this->hasMany(SimulasiTpp::class);
    }
}
