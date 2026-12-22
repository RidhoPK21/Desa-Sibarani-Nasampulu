@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Program Bansos' : 'Tambah Program Bansos')
@section('page-title', $editing ? 'Ubah Program Bansos' : 'Tambah Program Bansos')
@section('page-actions')
    <a href="{{ route('cms.bansos.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.bansos.update', $item) : route('cms.bansos.store') }}" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-body row">
            <x-cms.input name="tahun" type="number" label="Tahun" col="col-md-3" :value="$item->tahun" required min="2000" max="2100" />
            <x-cms.select name="jenis" label="Jenis Program" col="col-md-5" :options="array_column(\App\Enums\JenisBansos::options(), 'label', 'value')" :value="$item->jenis" required />
            <x-cms.select name="sumber_dana" label="Sumber Dana" col="col-md-4" :options="array_column(\App\Enums\SumberDana::options(), 'label', 'value')" :value="$item->sumber_dana" required />
            <x-cms.input name="nama_program" label="Nama Program" :value="$item->nama_program" required maxlength="150" placeholder="BLT Dana Desa 2026" />
            <x-cms.input name="jumlah_penerima" type="number" label="Jumlah Penerima (KPM/jiwa)" col="col-md-4" :value="$item->jumlah_penerima ?? 0" required min="0" />
            <x-cms.input name="nilai_per_penerima" type="number" label="Nilai per Penerima / Tahun (Rp)" col="col-md-4" :value="$item->nilai_per_penerima" min="0" />
            <x-cms.input name="total_anggaran" type="number" label="Total Anggaran (Rp)" col="col-md-4" :value="$item->total_anggaran" min="0" help="Kosongkan agar dihitung: penerima × nilai." />
            <x-cms.textarea name="keterangan" label="Keterangan" :value="$item->keterangan" rows="2" maxlength="500" />
        </div>
        <x-cms.form-footer :back="route('cms.bansos.index')" />
    </div>
</form>
@endsection
