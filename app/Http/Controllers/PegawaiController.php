<?php

namespace App\Http\Controllers;

use App\Http\Requests\PegawaiRequest;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function index(): View
    {
        return view('pegawai.index', [
            'daftarPegawai' => Pegawai::orderBy('nama')->orderBy('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('pegawai.form', ['pegawai' => new Pegawai]);
    }

    public function store(PegawaiRequest $request): RedirectResponse
    {
        $pegawai = Pegawai::create($request->validated());

        return to_route('pegawai.index')->with('sukses', "Data {$pegawai->nama} ditambahkan.");
    }

    public function edit(Pegawai $pegawai): View
    {
        return view('pegawai.form', ['pegawai' => $pegawai]);
    }

    public function update(PegawaiRequest $request, Pegawai $pegawai): RedirectResponse
    {
        $pegawai->update($request->validated());

        return to_route('pegawai.index')->with('sukses', "Data {$pegawai->nama} diperbarui.");
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $pegawai->delete();

        return to_route('pegawai.index')
            ->with('sukses', "Data {$pegawai->nama} dihapus. Riwayat simulasinya tetap tersimpan.");
    }
}
