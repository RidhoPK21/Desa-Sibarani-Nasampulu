@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Perangkat Desa' : 'Tambah Perangkat Desa')
@section('page-title', $editing ? 'Ubah Perangkat Desa' : 'Tambah Perangkat Desa')
@section('page-actions')
    <a href="{{ route('cms.perangkat-desa.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.perangkat-desa.update', $item) : route('cms.perangkat-desa.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-body row">
            <div class="col-lg-7 row">
                <x-cms.input name="nama" label="Nama Lengkap" :value="$item->nama" required maxlength="150" />
                <x-cms.input name="jabatan" label="Jabatan" :value="$item->jabatan" required maxlength="100" list="jabatan-list" />
                <datalist id="jabatan-list">
                    @foreach (['Kepala Desa', 'Sekretaris Desa', 'Kaur Keuangan', 'Kaur Perencanaan', 'Kaur Tata Usaha dan Umum', 'Kasi Pemerintahan', 'Kasi Kesejahteraan', 'Kasi Pelayanan', 'Kepala Dusun'] as $j)<option value="{{ $j }}">@endforeach
                </datalist>
                <x-cms.select name="kelompok" label="Kelompok (SOTK)" col="col-md-6" :options="array_column(\App\Enums\KelompokPerangkat::options(), 'label', 'value')" :value="$item->kelompok" :placeholder="false" />
                <x-cms.select name="atasan_id" label="Atasan Langsung" col="col-md-6" :options="$atasan" :value="$item->atasan_id" placeholder="— Puncak struktur —" search />
                <x-cms.input name="nip" label="NIP / NIPD" :value="$item->nip" maxlength="30" inputmode="numeric" help="Hanya tampil di CMS, tidak dipublikasikan." />
                <x-cms.switch name="is_active" label="Masih menjabat (tampil di website)" :checked="$item->is_active" />
            </div>
            <div class="col-lg-5">
                <x-cms.image name="foto" label="Foto" :url="\App\Support\Uploads\FileStorage::url($item->foto)" remove-name="hapus_foto" />
            </div>
        </div>
        <x-cms.form-footer :back="route('cms.perangkat-desa.index')" />
    </div>
</form>
@endsection
