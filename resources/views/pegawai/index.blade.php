@extends('layouts.app')
@section('judul', 'Pegawai')
@section('aksi')
    <a class="btn btn-primary" href="{{ route('pegawai.create') }}">Tambah pegawai</a>
@endsection

@section('isi')
    <section class="panel">
        @if ($daftarPegawai->isEmpty())
            <p class="panel-isi redup m-0">Belum ada data pegawai.</p>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Unit kerja</th>
                        <th>Jabatan</th>
                        <th><span class="visually-hidden">Aksi</span></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($daftarPegawai as $pegawai)
                        <tr>
                            <td>{{ $pegawai->nama }}</td>
                            <td>{{ $pegawai->nip }}</td>
                            <td>{{ $pegawai->unit_kerja }}</td>
                            <td>{{ $pegawai->jabatan }}</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('pegawai.edit', $pegawai) }}" aria-label="Ubah {{ $pegawai->nama }}">Ubah</a>
                                <form class="d-inline" method="post" action="{{ route('pegawai.destroy', $pegawai) }}"
                                      data-konfirmasi="Hapus data {{ $pegawai->nama }}? Riwayat simulasinya tetap tersimpan.">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $pegawai->nama }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    <div class="mt-3">{{ $daftarPegawai->links('partials.halaman') }}</div>
@endsection

@push('skrip')
    <script>
        document.querySelectorAll('form[data-konfirmasi]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!confirm(form.dataset.konfirmasi)) event.preventDefault();
            });
        });
    </script>
@endpush
