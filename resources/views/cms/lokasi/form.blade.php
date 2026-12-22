@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Lokasi' : 'Tambah Lokasi')
@section('page-title', $editing ? 'Ubah Lokasi' : 'Tambah Lokasi')
@section('page-actions')
    <a href="{{ route('cms.lokasi.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection
@push('styles')<link href="{{ asset('falcon/vendors/leaflet/leaflet.css') }}" rel="stylesheet">@endpush

@section('content')
<form method="POST" action="{{ $editing ? route('cms.lokasi.update', $item) : route('cms.lokasi.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body row">
                    <x-cms.input name="nama" label="Nama Lokasi" :value="$item->nama" required maxlength="255" />
                    <x-cms.select name="kategori" label="Kategori" col="col-md-6" :options="array_column(\App\Enums\KategoriLokasi::options(), 'label', 'value')" :value="$item->kategori" required />
                    <x-cms.select name="dusun_id" label="Dusun" col="col-md-6" :options="$dusun" :value="$item->dusun_id" />
                    <x-cms.input name="alamat" label="Alamat" :value="$item->alamat" maxlength="255" />
                    <div class="col-12 mb-2">
                        <label class="form-label cms-required">Titik Koordinat</label>
                        <div class="js-map-picker rounded border" style="height: 340px" data-lat="#f_latitude" data-lng="#f_longitude"
                             data-center-lat="{{ config('desa.peta.lat') }}" data-center-lng="{{ config('desa.peta.lng') }}" data-zoom="{{ config('desa.peta.zoom') }}"></div>
                        <div class="form-text">Klik peta untuk menentukan titik, atau isi koordinat manual.</div>
                    </div>
                    <x-cms.input name="latitude" label="Latitude" col="col-md-6" :value="$item->latitude" required inputmode="decimal" />
                    <x-cms.input name="longitude" label="Longitude" col="col-md-6" :value="$item->longitude" required inputmode="decimal" />
                    <x-cms.textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" rows="3" />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Info</h6></div>
                <div class="card-body row">
                    <x-cms.input name="telepon" label="Telepon" :value="$item->telepon" maxlength="30" />
                    <x-cms.input name="jam_operasional" label="Jam Operasional" :value="$item->jam_operasional" maxlength="100" placeholder="Senin–Jumat 08.00–15.00" />
                    <x-cms.switch name="is_published" label="Tampilkan di peta publik" :checked="$item->is_published ?? true" />
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Foto</h6></div>
                <div class="card-body row">
                    <x-cms.image name="gambar" label="Foto lokasi" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" remove-name="hapus_gambar" />
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.lokasi.index')" /></div>
</form>
@endsection
@push('scripts')<script src="{{ asset('falcon/vendors/leaflet/leaflet.js') }}"></script>@endpush
