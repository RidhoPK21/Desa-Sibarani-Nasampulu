@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Kegiatan' : 'Tambah Kegiatan')
@section('page-title', $editing ? 'Ubah Kegiatan' : 'Tambah Kegiatan')
@section('page-actions')
    <a href="{{ route('cms.kegiatan.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.kegiatan.update', $item) : route('cms.kegiatan.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body row">
                    <x-cms.input name="judul" label="Judul Kegiatan" :value="$item->judul" required maxlength="255" />
                    <x-cms.select name="jenis" label="Jenis" col="col-md-6" :options="collect(\App\Enums\JenisKegiatan::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all()" :value="$item->jenis" required />
                    <x-cms.input name="lokasi" label="Lokasi" col="col-md-6" :value="$item->lokasi" maxlength="255" />
                    <x-cms.input name="tanggal_mulai" label="Tanggal Mulai" col="col-md-6" :value="$item->tanggal_mulai?->toDateString()" class="js-date" required />
                    <x-cms.input name="tanggal_selesai" label="Tanggal Selesai" col="col-md-6" :value="$item->tanggal_selesai?->toDateString()" class="js-date" help="Kosongkan bila hanya satu hari." />
                    <x-cms.textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" editor />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Status</h6></div>
                <div class="card-body row">
                    <x-cms.switch name="is_published" label="Tayangkan di website" :checked="$item->is_published ?? true" />
                    <x-cms.switch name="dibatalkan" label="Kegiatan dibatalkan" :checked="$item->dibatalkan" help="Status otomatis dihitung dari tanggal, kecuali dibatalkan." />
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Gambar</h6></div>
                <div class="card-body row">
                    <x-cms.image name="gambar" label="Gambar" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" remove-name="hapus_gambar" />
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.kegiatan.index')" /></div>
</form>
@endsection
