@use('App\Support\Format')
<div class="table-responsive">
    <table class="table">
        <thead>
        <tr>
            <th>Pegawai</th>
            <th>Periode</th>
            <th class="angka">Nilai kehadiran</th>
            <th class="angka">Nilai kinerja</th>
            <th class="angka">Total TPP</th>
            <th>Waktu perhitungan</th>
            <th><span class="visually-hidden">Aksi</span></th>
        </tr>
        </thead>
        <tbody>
        @foreach ($daftar as $simulasi)
            <tr>
                <td>{{ $simulasi->nama_pegawai }}<div class="redup small">{{ $simulasi->nip }}</div></td>
                <td class="text-nowrap">{{ $simulasi->periode }}</td>
                <td class="angka">{{ Format::rupiah($simulasi->nilai_kehadiran) }}<div class="redup small">{{ Format::persen($simulasi->persentase_kehadiran) }}</div></td>
                <td class="angka">{{ Format::rupiah($simulasi->nilai_kinerja) }}<div class="redup small">{{ Format::persen($simulasi->persentase_kinerja) }}</div></td>
                <td class="angka total">{{ Format::rupiah($simulasi->total) }}</td>
                <td class="text-nowrap">{{ $simulasi->created_at->translatedFormat('j M Y, H.i') }}</td>
                <td class="text-end"><a href="{{ route('simulasi.show', $simulasi) }}" aria-label="Rincian simulasi {{ $simulasi->nama_pegawai }}, {{ $simulasi->periode }}">Rincian</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
