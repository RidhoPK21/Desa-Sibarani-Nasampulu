@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Produk' : 'Tambah Produk')
@section('page-title', $editing ? 'Ubah Produk UMKM' : 'Tambah Produk UMKM')
@section('page-actions')
    <a href="{{ route('cms.produk.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.produk.update', $item) : route('cms.produk.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body row">
                    <x-cms.input name="nama" label="Nama Produk" :value="$item->nama" required maxlength="255" />
                    <x-cms.select name="kategori" label="Kategori" col="col-md-6" :options="array_column(\App\Enums\KategoriProduk::options(), 'label', 'value')" :value="$item->kategori" required />
                    <x-cms.input name="satuan" label="Satuan" col="col-md-6" :value="$item->satuan" maxlength="30" placeholder="per 500 gram" />
                    <x-cms.input name="harga" type="number" label="Harga Jual (Rp)" col="col-md-6" :value="$item->harga" required min="0" />
                    <x-cms.input name="harga_coret" type="number" label="Harga Coret (Rp)" col="col-md-6" :value="$item->harga_coret" min="0" help="Opsional, harga sebelum diskon." />
                    <x-cms.textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" editor />
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Penjual</h6></div>
                <div class="card-body row">
                    <x-cms.input name="nama_usaha" label="Nama Usaha" col="col-md-6" :value="$item->nama_usaha" required maxlength="150" />
                    <x-cms.input name="pemilik" label="Pemilik" col="col-md-6" :value="$item->pemilik" maxlength="150" />
                    <x-cms.input name="whatsapp" label="Nomor WhatsApp" col="col-md-6" :value="$item->whatsapp" required placeholder="081234567890" />
                    <x-cms.input name="alamat" label="Alamat" col="col-md-6" :value="$item->alamat" maxlength="255" />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Status</h6></div>
                <div class="card-body row">
                    <x-cms.switch name="is_tersedia" label="Stok tersedia" :checked="$item->is_tersedia ?? true" />
                    <x-cms.switch name="is_published" label="Tayangkan di website" :checked="$item->is_published ?? true" />
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Foto Produk</h6></div>
                <div class="card-body row"><x-cms.image name="gambar" label="Foto" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" remove-name="hapus_gambar" /></div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.produk.index')" /></div>
</form>
@endsection
