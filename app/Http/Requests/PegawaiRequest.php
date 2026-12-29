<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PegawaiRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Saat mengubah data, NIP milik pegawai itu sendiri tidak dianggap duplikat.
            'nip' => ['required', 'digits:18', Rule::unique('pegawai', 'nip')->ignore($this->route('pegawai'))],
            'nama' => ['required', 'string', 'max:150'],
            'unit_kerja' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return ['nip' => 'NIP', 'unit_kerja' => 'unit kerja'];
    }
}
