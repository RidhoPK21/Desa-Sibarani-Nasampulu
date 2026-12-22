@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Wisata' : 'Tambah Wisata')
@section('page-title', $editing ? 'Ubah Destinasi Wisata' : 'Tambah Destinasi Wisata')
@section('page-actions')
    <a href="{{ route('cms.wisata.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection
@push('styles')<link href="{{ asset('falcon/vendors/leaflet/leaflet.css') }}" rel="stylesheet">@endpush

@section('content')
<form method="POST" action="{{ $editing ? route('cms.wisata.update', $item) : route('cms.wisata.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body row">
                    <x-cms.input name="nama" label="Nama Destinasi" :value="$item->nama" required maxlength="255" />
                    <x-cms.textarea name="ringkasan" label="Ringkasan" :value="$item->ringkasan" rows="2" maxlength="500" />
                    <x-cms.textarea name="konten" label="Deskripsi Lengkap" :value="$item->konten" editor />
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Lokasi</h6></div>
                <div class="card-body row">
                    <x-cms.input name="alamat" label="Alamat" :value="$item->alamat" maxlength="255" />
                    <div class="col-12 mb-2">
                        <div class="js-map-picker rounded border" style="height: 300px" data-lat="#f_latitude" data-lng="#f_longitude"
                             data-center-lat="{{ config('desa.peta.lat') }}" data-center-lng="{{ config('desa.peta.lng') }}" data-zoom="{{ config('desa.peta.zoom') }}"></div>
                        <div class="form-text">Opsional. Klik peta untuk menandai lokasi agar muncul di peta desa.</div>
                    </div>
                    <x-cms.input name="latitude" label="Latitude" col="col-md-6" :value="$item->latitude" inputmode="decimal" />
                    <x-cms.input name="longitude" label="Longitude" col="col-md-6" :value="$item->longitude" inputmode="decimal" />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Informasi Kunjungan</h6></div>
                <div class="card-body row">
                    <x-cms.input name="harga_tiket" type="number" label="Harga Tiket (Rp)" :value="$item->harga_tiket" min="0" help="0 = gratis, kosongkan bila belum diketahui." />
                    <x-cms.input name="jam_buka" label="Jam Buka" :value="$item->jam_buka" maxlength="100" />
                    <x-cms.input name="kontak" label="Kontak Pengelola" :value="$item->kontak" maxlength="30" />
                    <x-cms.textarea name="fasilitas" label="Fasilitas" :value="implode(PHP_EOL, old('fasilitas', $item->fasilitas ?? []))" rows="4" help="Satu fasilitas per baris." />
                    <x-cms.switch name="is_unggulan" label="Destinasi unggulan" :checked="$item->is_unggulan" />
                    <x-cms.switch name="is_published" label="Tayangkan di website" :checked="$item->is_published ?? true" />
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Gambar</h6></div>
                <div class="card-body row"><x-cms.image name="gambar" label="Gambar utama" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" remove-name="hapus_gambar" /></div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.wisata.index')" /></div>
</form>
@endsection
@push('scripts')<script src="{{ asset('falcon/vendors/leaflet/leaflet.js') }}"></script>@endpush
