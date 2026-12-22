@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Banner' : 'Tambah Banner')
@section('page-title', $editing ? 'Ubah Banner' : 'Tambah Banner')
@section('page-actions')
    <a href="{{ route('cms.banner.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.banner.update', $item) : route('cms.banner.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-body row">
            <div class="col-lg-7 row">
                <x-cms.input name="judul" label="Judul" :value="$item->judul" required maxlength="150" />
                <x-cms.textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" rows="3" maxlength="500" />
                <x-cms.input name="tautan" label="Tautan" :value="$item->tautan" maxlength="500" placeholder="/berita atau https://..." help="Opsional. Alamat yang dibuka saat banner diklik: path di website (/berita) atau URL http(s)." />
                <x-cms.switch name="is_active" label="Tampilkan banner" :checked="$item->is_active" />
            </div>
            <div class="col-lg-5">
                <x-cms.image name="gambar" label="Gambar Banner" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" :required="! $editing" />
                <div class="form-text mt-n2 mb-3">Disarankan rasio 16:9, minimal 1600 px lebar.</div>
            </div>
        </div>
        <x-cms.form-footer :back="route('cms.banner.index')" />
    </div>
</form>
@endsection
