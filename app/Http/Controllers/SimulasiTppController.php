<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimulasiTppRequest;
use App\Models\ParameterTpp;
use App\Models\Pegawai;
use App\Models\SimulasiTpp;
use App\Services\SimulasiTppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SimulasiTppController extends Controller
{
    /** Riwayat simulasi, bisa disaring per periode (?periode=2026-12). */
    public function index(Request $request): View
    {
        $periode = $request->string('periode')->toString();
        $adaFilter = preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $periode, $cocok) === 1;

        return view('simulasi.index', [
            'riwayat' => SimulasiTpp::query()
                ->when($adaFilter, fn ($query) => $query
                    ->where('tahun', (int) $cocok[1])
                    ->where('bulan', (int) $cocok[2]))
                ->latest()->latest('id')
                ->paginate(10)
                ->withQueryString(),
            'daftarPeriode' => SimulasiTpp::query()
                ->select('tahun', 'bulan')->distinct()
                ->orderByDesc('tahun')->orderByDesc('bulan')
                ->get(),
            'periodeDipilih' => $adaFilter ? $periode : '',
        ]);
    }

    public function create(): View
    {
        return view('simulasi.create', [
            'daftarPegawai' => Pegawai::orderBy('nama')->get(),
            'parameter' => ParameterTpp::aktif(),
        ]);
    }

    public function store(SimulasiTppRequest $request, SimulasiTppService $service): RedirectResponse
    {
        $data = $request->validated();

        $simulasi = $service->jalankan(
            Pegawai::findOrFail($data['pegawai_id']),
            (int) $data['bulan'],
            (int) $data['tahun'],
            $data['persentase_kehadiran'],
            $data['persentase_kinerja'],
        );

        return to_route('simulasi.show', $simulasi)->with('sukses', 'Simulasi dihitung dan disimpan ke riwayat.');
    }

    /** Menampilkan hasil yang tersimpan, tanpa menghitung ulang. */
    public function show(SimulasiTpp $simulasi): View
    {
        return view('simulasi.show', ['simulasi' => $simulasi]);
    }
}
