@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Album' : 'Tambah Album')
@section('page-title', $editing ? 'Ubah Album Galeri' : 'Tambah Album Galeri')
@section('page-actions')
    <a href="{{ route('cms.galeri.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.galeri.update', $item) : route('cms.galeri.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body row">
                    <x-cms.input name="judul" label="Judul Album" :value="$item->judul" required maxlength="255" />
                    <x-cms.input name="tanggal" label="Tanggal" col="col-md-6" :value="$item->tanggal?->toDateString() ?? now()->toDateString()" class="js-date" required />
                    <x-cms.textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" rows="3" />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Status</h6></div>
                <div class="card-body row"><x-cms.switch name="is_published" label="Tayangkan di website" :checked="$item->is_published ?? true" /></div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Tambah Foto</h6></div>
                <div class="card-body">
                    <input type="file" name="foto[]" multiple accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror @error('foto.*') is-invalid @enderror">
                    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @foreach ($errors->get('foto.*') as $pesan)<div class="invalid-feedback d-block">{{ $pesan[0] }}</div>@endforeach
                    <div class="form-text">Maks 20 foto per simpan, total {{ \App\Services\Katalog\GaleriService::MAKS_FOTO }} per album. Foto dikompres otomatis.</div>
                </div>
            </div>
        </div>
        @if ($editing && $item->foto->isNotEmpty())
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-body-tertiary"><h6 class="mb-0">Foto dalam album ({{ $item->foto->count() }})</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($item->foto as $foto)
                                <div class="col-6 col-md-4 col-xl-2 cms-galeri-foto">
                                    <img src="{{ \App\Support\Uploads\FileStorage::url($foto->path) }}" alt="">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="hapus_foto[]" value="{{ $foto->id }}" id="hapus_{{ $foto->id }}">
                                        <label class="form-check-label fs-11 text-danger" for="hapus_{{ $foto->id }}">Hapus</label>
                                    </div>
                                    <input type="text" name="keterangan_foto[{{ $foto->id }}]" value="{{ old('keterangan_foto.'.$foto->id, $foto->keterangan) }}" class="form-control form-control-sm mt-1" placeholder="Keterangan" maxlength="255">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.galeri.index')" /></div>
</form>
@endsection
