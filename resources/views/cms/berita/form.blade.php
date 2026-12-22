@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Berita' : 'Tambah Berita')
@section('page-title', $editing ? 'Ubah Berita' : 'Tambah Berita')
@section('page-actions')
    <a href="{{ route('cms.berita.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.berita.update', $item) : route('cms.berita.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body row">
                    <x-cms.input name="judul" label="Judul" :value="$item->judul" required maxlength="255" />
                    <x-cms.textarea name="ringkasan" label="Ringkasan" :value="$item->ringkasan" rows="2" maxlength="500" help="Tampil di daftar berita. Maks 500 karakter." />
                    <x-cms.textarea name="konten" label="Isi Berita" :value="$item->konten" editor required />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Publikasi</h6></div>
                <div class="card-body row">
                    @can('berita.publish')
                        <x-cms.switch name="is_published" label="Tayangkan di website" :checked="$item->is_published" />
                        <x-cms.input name="published_at" label="Jadwal tayang" :value="$item->published_at?->format('Y-m-d H:i')" class="js-datetime" help="Kosongkan untuk tayang sekarang." />
                    @else
                        <div class="col-12"><div class="alert alert-info fs-10 mb-0">Berita disimpan sebagai draft. Admin akan meninjau dan menayangkannya.</div></div>
                    @endcan
                    @if ($editing)
                        <div class="col-12 fs-11 text-500">Dibuat {{ $item->created_at->format('d/m/Y H:i') }} oleh {{ $item->author?->name ?? '-' }}</div>
                    @endif
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Gambar Utama</h6></div>
                <div class="card-body row">
                    <x-cms.image name="gambar" label="Gambar" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" remove-name="hapus_gambar" />
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.berita.index')" /></div>
</form>
@endsection
