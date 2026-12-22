@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Data Stunting' : 'Tambah Data Stunting')
@section('page-title', $editing ? 'Ubah Data Stunting' : 'Tambah Data Stunting')
@section('page-actions')
    <a href="{{ route('cms.stunting.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.stunting.update', $item) : route('cms.stunting.store') }}" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-body row">
            <x-cms.input name="tahun" type="number" label="Tahun" col="col-md-3" :value="$item->tahun" required min="2000" max="2100" />
            <x-cms.select name="dusun_id" label="Wilayah" col="col-md-5" :options="$dusun" :value="$item->dusun_id" placeholder="Rekap tingkat desa" />
            <div class="col-12"><h6 class="text-600 fs-10 mt-2">Balita</h6></div>
            <x-cms.input name="jumlah_balita" type="number" label="Balita Diukur" col="col-md-3" :value="$item->jumlah_balita ?? 0" required min="0" />
            <x-cms.input name="balita_stunting" type="number" label="Stunting (pendek)" col="col-md-3" :value="$item->balita_stunting ?? 0" min="0" />
            <x-cms.input name="balita_wasting" type="number" label="Wasting (kurus)" col="col-md-3" :value="$item->balita_wasting ?? 0" min="0" />
            <x-cms.input name="balita_underweight" type="number" label="Underweight" col="col-md-3" :value="$item->balita_underweight ?? 0" min="0" />
            <div class="col-12"><h6 class="text-600 fs-10 mt-2">Sasaran Lain</h6></div>
            <x-cms.input name="jumlah_baduta" type="number" label="Baduta (0–23 bln)" col="col-md-3" :value="$item->jumlah_baduta ?? 0" min="0" />
            <x-cms.input name="ibu_hamil" type="number" label="Ibu Hamil" col="col-md-3" :value="$item->ibu_hamil ?? 0" min="0" />
            <x-cms.input name="ibu_hamil_kek" type="number" label="Ibu Hamil KEK" col="col-md-3" :value="$item->ibu_hamil_kek ?? 0" min="0" />
            <x-cms.input name="keluarga_berisiko" type="number" label="Keluarga Berisiko" col="col-md-3" :value="$item->keluarga_berisiko ?? 0" min="0" />
            <x-cms.textarea name="keterangan" label="Keterangan" :value="$item->keterangan" rows="2" maxlength="500" />
        </div>
        <x-cms.form-footer :back="route('cms.stunting.index')" />
    </div>
</form>
@endsection
