@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Dokumen' : 'Unggah Dokumen')
@section('page-title', $editing ? 'Ubah Dokumen PPID' : 'Unggah Dokumen PPID')
@section('page-actions')
    <a href="{{ route('cms.dokumen-ppid.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.dokumen-ppid.update', $item) : route('cms.dokumen-ppid.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-body row">
            <x-cms.input name="judul" label="Judul Dokumen" :value="$item->judul" required maxlength="255" />
            <x-cms.select name="jenis" label="Jenis Informasi" col="col-md-4" :options="collect(\App\Enums\JenisDokumenPpid::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all()" :value="$item->jenis" required />
            <x-cms.input name="tahun" label="Tahun" type="number" col="col-md-4" :value="$item->tahun" min="1945" :max="now()->year + 1" />
            <x-cms.input name="tanggal_publikasi" label="Tanggal Publikasi" col="col-md-4" :value="$item->tanggal_publikasi?->toDateString()" class="js-date" />
            <x-cms.textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" rows="3" maxlength="5000" />
            <div class="col-md-8 mb-3">
                <label class="form-label {{ $editing ? '' : 'cms-required' }}" for="f_file">File Dokumen</label>
                <input id="f_file" type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".{{ implode(',.', config('desa.upload.document_mimes')) }}" @required(! $editing)>
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">{{ strtoupper(implode(', ', config('desa.upload.document_mimes'))) }}, maks {{ config('desa.upload.document_max_kb') / 1024 }} MB.@if ($editing) Kosongkan bila tidak mengganti file.@endif</div>
                @if ($editing)
                    <div class="fs-10 mt-1">File saat ini: <a href="{{ \App\Support\Uploads\FileStorage::url($item->file_path) }}" target="_blank" rel="noopener">{{ $item->file_name }}</a></div>
                @endif
            </div>
            <x-cms.switch name="is_published" label="Tampilkan di website" col="col-md-4 pt-md-4" :checked="$item->is_published ?? true" />
        </div>
        <x-cms.form-footer :back="route('cms.dokumen-ppid.index')" />
    </div>
</form>
@endsection
