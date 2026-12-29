@extends('layouts.app')
@use('App\Support\Format')
@section('judul', 'Hasil simulasi')
@section('aksi')
    <div>
        <a class="btn btn-link" href="{{ route('simulasi.index') }}">Lihat riwayat</a>
        <a class="btn btn-primary" href="{{ route('simulasi.create') }}">Hitung lagi</a>
    </div>
@endsection

@section('isi')
    <div class="row g-3">
        <div class="col-lg-5">
            <section class="panel panel-isi h-100">
                <h2>{{ $simulasi->nama_pegawai }}</h2>
                <dl class="rincian">
                    <dt>NIP</dt><dd>{{ $simulasi->nip }}</dd>
                    <dt>Unit kerja</dt><dd>{{ $simulasi->unit_kerja }}</dd>
                    <dt>Jabatan</dt><dd>{{ $simulasi->jabatan }}</dd>
                    <dt>Periode</dt><dd>{{ $simulasi->periode }}</dd>
                    <dt>Dihitung</dt><dd>{{ $simulasi->created_at->translatedFormat('j F Y, H.i') }}</dd>
                </dl>
            </section>
        </div>
        <div class="col-lg-7">
            <section class="panel h-100">
                <div class="panel-isi">
                    <div class="redup">Total TPP simulasi</div>
                    <div class="hasil-total">{{ Format::rupiah($simulasi->total) }}</div>
                    <div class="redup">dari nilai dasar {{ Format::rupiah($simulasi->nilai_dasar) }}</div>
                </div>
                <div class="table-responsive border-top">
                    <table class="table">
                        <thead>
                        <tr><th>Komponen</th><th class="angka">Bobot</th><th class="angka">Persentase</th><th class="angka">Nilai</th></tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>Kehadiran</td>
                            <td class="angka">{{ Format::persen($simulasi->bobot_kehadiran) }}</td>
                            <td class="angka">{{ Format::persen($simulasi->persentase_kehadiran) }}</td>
                            <td class="angka">{{ Format::rupiah($simulasi->nilai_kehadiran) }}</td>
                        </tr>
                        <tr>
                            <td>Kinerja</td>
                            <td class="angka">{{ Format::persen($simulasi->bobot_kinerja) }}</td>
                            <td class="angka">{{ Format::persen($simulasi->persentase_kinerja) }}</td>
                            <td class="angka">{{ Format::rupiah($simulasi->nilai_kinerja) }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <p class="panel-isi redup small border-top m-0">Nilai komponen = nilai dasar × bobot × persentase, dibulatkan ke rupiah terdekat.</p>
            </section>
        </div>
    </div>
@endsection
