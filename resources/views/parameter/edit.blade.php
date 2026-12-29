@extends('layouts.app')
@use('App\Support\Format')
@section('judul', 'Parameter TPP')

@section('isi')
    <form class="panel panel-isi form-sempit" method="post" action="{{ route('parameter.update') }}" novalidate>
        @csrf
        @method('PUT')

        <x-isian nama="nilai_dasar" label="Nilai dasar TPP" type="number" min="0" step="1" awalan="Rp"
                 :nilai="$parameter->nilai_dasar" petunjuk="Angka saja, tanpa titik. Maksimal 1.000.000.000." />
        <div class="row">
            <div class="col-sm-6">
                <x-isian nama="bobot_kehadiran" label="Bobot kehadiran" type="number" min="0" max="100" step="0.01" akhiran="%"
                         :nilai="(float) $parameter->bobot_kehadiran" />
            </div>
            <div class="col-sm-6">
                <x-isian nama="bobot_kinerja" label="Bobot kinerja" type="number" min="0" max="100" step="0.01" akhiran="%"
                         :nilai="(float) $parameter->bobot_kinerja" />
            </div>
        </div>

        <p id="total-bobot" class="redup" aria-live="polite">Total bobot harus 100%.</p>
        @error('total_bobot')<div class="alert alert-danger" role="alert">{{ $message }}</div>@enderror

        <button class="btn btn-primary">Simpan</button>
        <p class="form-text mb-0 mt-3">Perubahan berlaku untuk simulasi berikutnya. Riwayat yang sudah tersimpan tidak berubah.</p>
    </form>
@endsection

@push('skrip')
    <script>
        // Hanya membantu pengguna; pemeriksaan sebenarnya ada di ParameterTppRequest.
        const bobot = ['bobot_kehadiran', 'bobot_kinerja'].map((id) => document.getElementById(id));
        const info = document.getElementById('total-bobot');

        function tampilkanTotal() {
            const total = bobot.reduce((jumlah, input) => jumlah + Math.round(Number(input.value) * 100), 0) / 100;
            const pas = total === 100;
            info.textContent = `Total bobot ${total.toLocaleString('id-ID')}%` + (pas ? '.' : ', harus 100%.');
            info.classList.toggle('text-danger', !pas);
            info.classList.toggle('redup', pas);
        }

        bobot.forEach((input) => input.addEventListener('input', tampilkanTotal));
        tampilkanTotal();
    </script>
@endpush
