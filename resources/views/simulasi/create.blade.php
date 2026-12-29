@extends('layouts.app')
@use('App\Support\Format')
@section('judul', 'Hitung TPP')

@section('isi')
    @if ($daftarPegawai->isEmpty())
        <div class="panel panel-isi form-sempit">
            <p>Belum ada pegawai yang bisa dihitung. Tambahkan data pegawai dulu.</p>
            <a class="btn btn-primary" href="{{ route('pegawai.create') }}">Tambah pegawai</a>
        </div>
    @else
        <form class="panel panel-isi form-sempit" method="post" action="{{ route('simulasi.store') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="pegawai_id">Pegawai</label>
                <select id="pegawai_id" name="pegawai_id" @class(['form-select', 'is-invalid' => $errors->has('pegawai_id')])>
                    <option value="">Pilih pegawai</option>
                    @foreach ($daftarPegawai as $pegawai)
                        <option value="{{ $pegawai->id }}" @selected(old('pegawai_id') == $pegawai->id)>{{ $pegawai->nama }} ({{ $pegawai->nip }})</option>
                    @endforeach
                </select>
                @error('pegawai_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label class="form-label" for="bulan">Bulan</label>
                    <select id="bulan" name="bulan" @class(['form-select', 'is-invalid' => $errors->has('bulan')])>
                        @foreach (Format::BULAN as $angka => $namaBulan)
                            <option value="{{ $angka }}" @selected(old('bulan', now()->month) == $angka)>{{ $namaBulan }}</option>
                        @endforeach
                    </select>
                    @error('bulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <x-isian nama="tahun" label="Tahun" type="number" min="2000" max="2100" :nilai="now()->year" />
                </div>
                <div class="col-sm-6">
                    <x-isian nama="persentase_kehadiran" label="Persentase kehadiran" type="number" min="0" max="100" step="0.01" akhiran="%" />
                </div>
                <div class="col-sm-6">
                    <x-isian nama="persentase_kinerja" label="Persentase kinerja" type="number" min="0" max="100" step="0.01" akhiran="%" />
                </div>
            </div>
            <p class="redup">
                Nilai dasar {{ Format::rupiah($parameter->nilai_dasar) }}, bobot kehadiran {{ Format::persen($parameter->bobot_kehadiran) }},
                bobot kinerja {{ Format::persen($parameter->bobot_kinerja) }}.
                <a href="{{ route('parameter.edit') }}">Ubah parameter</a>
            </p>
            <button class="btn btn-primary">Hitung dan simpan</button>
        </form>
    @endif
@endsection
