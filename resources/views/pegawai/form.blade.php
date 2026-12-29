@extends('layouts.app')
@section('judul', $pegawai->exists ? 'Ubah pegawai' : 'Tambah pegawai')

@section('isi')
    <form class="panel panel-isi form-sempit" method="post" novalidate
          action="{{ $pegawai->exists ? route('pegawai.update', $pegawai) : route('pegawai.store') }}">
        @csrf
        @if ($pegawai->exists) @method('PUT') @endif

        <x-isian nama="nip" label="NIP" :nilai="$pegawai->nip" inputmode="numeric" maxlength="18" petunjuk="18 digit angka tanpa spasi." />
        <x-isian nama="nama" label="Nama" :nilai="$pegawai->nama" maxlength="150" />
        <x-isian nama="unit_kerja" label="Unit kerja" :nilai="$pegawai->unit_kerja" maxlength="150" />
        <x-isian nama="jabatan" label="Jabatan" :nilai="$pegawai->jabatan" maxlength="150" />

        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-link" href="{{ route('pegawai.index') }}">Batal</a>
    </form>
@endsection
