<?php

namespace App\Http\Controllers;

use App\Models\ParameterTpp;
use App\Models\Pegawai;
use App\Models\SimulasiTpp;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'jumlahPegawai' => Pegawai::count(),
            'jumlahSimulasi' => SimulasiTpp::count(),
            'parameter' => ParameterTpp::aktif(),
            'simulasiTerbaru' => SimulasiTpp::latest()->latest('id')->limit(5)->get(),
        ]);
    }
}
