<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimulasiTppRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'pegawai_id' => ['required', 'integer', 'exists:pegawai,id'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'persentase_kehadiran' => ['required', 'numeric', 'decimal:0,2', 'between:0,100'],
            'persentase_kinerja' => ['required', 'numeric', 'decimal:0,2', 'between:0,100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'pegawai_id' => 'pegawai',
            'persentase_kehadiran' => 'persentase kehadiran',
            'persentase_kinerja' => 'persentase kinerja',
        ];
    }
}
