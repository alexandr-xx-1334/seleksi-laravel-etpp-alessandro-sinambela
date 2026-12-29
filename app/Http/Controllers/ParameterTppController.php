<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParameterTppRequest;
use App\Models\ParameterTpp;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ParameterTppController extends Controller
{
    public function edit(): View
    {
        return view('parameter.edit', ['parameter' => ParameterTpp::aktif()]);
    }

    public function update(ParameterTppRequest $request): RedirectResponse
    {
        ParameterTpp::aktif()->update($request->validated());

        return to_route('parameter.edit')
            ->with('sukses', 'Parameter disimpan dan dipakai mulai simulasi berikutnya.');
    }
}
