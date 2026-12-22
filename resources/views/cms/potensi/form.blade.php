@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Potensi' : 'Tambah Potensi')
@section('page-title', $editing ? 'Ubah Potensi' : 'Tambah Potensi')
@section('page-actions')
    <a href="{{ route('cms.potensi.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.potensi.update', $item) : route('cms.potensi.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body row">
                    <x-cms.input name="judul" label="Judul" :value="$item->judul" required maxlength="255" />
                    <x-cms.select name="kategori" label="Kategori" col="col-md-8" :options="array_column(\App\Enums\KategoriPotensi::options(), 'label', 'value')" :value="$item->kategori" required />
                    <x-cms.input name="urutan" type="number" label="Urutan" col="col-md-4" :value="$item->urutan ?? 0" min="0" />
                    <x-cms.textarea name="ringkasan" label="Ringkasan" :value="$item->ringkasan" rows="2" maxlength="500" help="Tampil di kartu daftar potensi." />
                    <x-cms.textarea name="konten" label="Uraian Lengkap" :value="$item->konten" editor />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Status</h6></div>
                <div class="card-body row"><x-cms.switch name="is_published" label="Tayangkan di website" :checked="$item->is_published ?? true" /></div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Gambar</h6></div>
                <div class="card-body row"><x-cms.image name="gambar" label="Gambar utama" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" remove-name="hapus_gambar" /></div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.potensi.index')" /></div>
</form>
@endsection
