{{-- upload gambar dengan preview; removeName = nama field boolean/array untuk menghapus gambar lama --}}
@props(['name', 'label', 'url' => null, 'required' => false, 'removeName' => null, 'removeValue' => '1', 'col' => 'col-12'])
@php($id = 'f_'.$name)
<div class="{{ $col }} mb-3">
    <label class="form-label {{ $required ? 'cms-required' : '' }}" for="{{ $id }}">{{ $label }}</label>
    <div class="mb-2">
        <img id="{{ $id }}_preview" src="{{ $url }}" alt="" class="cms-image-preview {{ $url ? '' : 'd-none' }}">
    </div>
    <input id="{{ $id }}" name="{{ $name }}" type="file" accept="image/jpeg,image/png,image/webp" data-preview="#{{ $id }}_preview"
        class="form-control @error($name) is-invalid @enderror" @required($required && ! $url)>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">JPG/PNG/WEBP, maks {{ number_format(config('desa.upload.image_max_kb') / 1024, 0) }} MB, sisi terpanjang maks {{ config('desa.upload.image_max_dimension') }} px. Gambar otomatis dikompres.</div>
    @if ($url && $removeName)
        <div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" id="{{ $id }}_hapus" name="{{ $removeName }}" value="{{ $removeValue }}">
            <label class="form-check-label fs-10 text-danger" for="{{ $id }}_hapus">Hapus gambar saat ini</label>
        </div>
    @endif
</div>
