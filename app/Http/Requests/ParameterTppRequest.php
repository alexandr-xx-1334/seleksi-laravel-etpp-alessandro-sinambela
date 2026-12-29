<?php

namespace App\Http\Requests;

use App\Services\KalkulatorTpp;
use App\Support\Format;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ParameterTppRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nilai_dasar' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'bobot_kehadiran' => ['required', 'numeric', 'decimal:0,2', 'between:0,100'],
            'bobot_kinerja' => ['required', 'numeric', 'decimal:0,2', 'between:0,100'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                // Total baru dicek kalau kedua bobot sudah berupa angka yang valid.
                if ($validator->errors()->hasAny(['bobot_kehadiran', 'bobot_kinerja'])) {
                    return;
                }

                $total = KalkulatorTpp::perSepuluhRibu($this->input('bobot_kehadiran'))
                    + KalkulatorTpp::perSepuluhRibu($this->input('bobot_kinerja'));

                if ($total !== 10_000) {
                    $validator->errors()->add(
                        'total_bobot',
                        'Total bobot kehadiran dan kinerja harus 100%. Saat ini '.Format::persen($total / 100).'.',
                    );
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'nilai_dasar' => 'nilai dasar TPP',
            'bobot_kehadiran' => 'bobot kehadiran',
            'bobot_kinerja' => 'bobot kinerja',
        ];
    }
}
