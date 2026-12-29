@extends('layouts.app')
@use('App\Support\Format')
@section('judul', 'Dashboard')
@section('aksi')
    <a class="btn btn-primary" href="{{ route('simulasi.create') }}">Hitung TPP</a>
@endsection

@section('isi')
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <section class="panel panel-isi h-100">
                <h2>Parameter yang berlaku</h2>
                <div class="hasil-total">{{ Format::rupiah($parameter->nilai_dasar) }}</div>
                <p class="redup mb-2">Nilai dasar TPP</p>
                <p class="mb-0">
                    Kehadiran {{ Format::persen($parameter->bobot_kehadiran) }}, kinerja {{ Format::persen($parameter->bobot_kinerja) }}.
                    <a href="{{ route('parameter.edit') }}">Ubah parameter</a>
                </p>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="panel panel-isi h-100">
                <h2>Data tersimpan</h2>
                <dl class="rincian">
                    <dt>Pegawai</dt>
                    <dd><a href="{{ route('pegawai.index') }}">{{ $jumlahPegawai }} orang</a></dd>
                    <dt>Simulasi</dt>
                    <dd><a href="{{ route('simulasi.index') }}">{{ $jumlahSimulasi }} perhitungan</a></dd>
                </dl>
            </section>
        </div>
    </div>

    <h2>Simulasi terbaru</h2>
    <section class="panel">
        @if ($simulasiTerbaru->isEmpty())
            <p class="panel-isi redup m-0">Belum ada simulasi. Pilih <a href="{{ route('simulasi.create') }}">Hitung TPP</a> untuk membuat yang pertama.</p>
        @else
            @include('partials.tabel-simulasi', ['daftar' => $simulasiTerbaru])
        @endif
    </section>
@endsection
