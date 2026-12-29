@extends('layouts.app')
@use('App\Support\Format')
@section('judul', 'Riwayat simulasi')
@section('aksi')
    <a class="btn btn-primary" href="{{ route('simulasi.create') }}">Hitung TPP</a>
@endsection

@section('isi')
    <form class="d-flex flex-wrap align-items-center gap-2 mb-3" method="get" action="{{ route('simulasi.index') }}">
        <label for="periode">Periode</label>
        <select class="form-select w-auto" id="periode" name="periode">
            <option value="">Semua periode</option>
            @foreach ($daftarPeriode as $p)
                @php($kunci = sprintf('%04d-%02d', $p->tahun, $p->bulan))
                <option value="{{ $kunci }}" @selected($periodeDipilih === $kunci)>{{ $p->periode }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary">Tampilkan</button>
    </form>

    <section class="panel">
        @if ($riwayat->isEmpty())
            <p class="panel-isi redup m-0">{{ $periodeDipilih ? 'Tidak ada simulasi pada periode ini.' : 'Belum ada simulasi yang tersimpan.' }}</p>
        @else
            @include('partials.tabel-simulasi', ['daftar' => $riwayat])
        @endif
    </section>
    <div class="mt-3">{{ $riwayat->links('partials.halaman') }}</div>
@endsection
