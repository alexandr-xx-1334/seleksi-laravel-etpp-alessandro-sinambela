{{-- Satu input beserta label, satuan, petunjuk, dan pesan kesalahannya. --}}
@props(['nama', 'label', 'nilai' => null, 'awalan' => null, 'akhiran' => null, 'petunjuk' => null])

<div class="mb-3">
    <label class="form-label" for="{{ $nama }}">{{ $label }}</label>
    <div class="input-group has-validation">
        @if ($awalan)<span class="input-group-text">{{ $awalan }}</span>@endif
        <input id="{{ $nama }}" name="{{ $nama }}" value="{{ old($nama, $nilai) }}"
               @if ($errors->has($nama)) aria-invalid="true" aria-describedby="{{ $nama }}-salah" @endif
               {{ $attributes->merge(['type' => 'text'])->class(['form-control', 'is-invalid' => $errors->has($nama)]) }}>
        @if ($akhiran)<span class="input-group-text">{{ $akhiran }}</span>@endif
        @error($nama)<div class="invalid-feedback" id="{{ $nama }}-salah">{{ $message }}</div>@enderror
    </div>
    @if ($petunjuk)<div class="form-text">{{ $petunjuk }}</div>@endif
</div>
