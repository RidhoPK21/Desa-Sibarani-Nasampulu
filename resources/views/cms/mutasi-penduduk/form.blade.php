@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah Mutasi Penduduk' : 'Tambah Mutasi Penduduk')
@section('page-title', $editing ? 'Ubah Mutasi Penduduk' : 'Tambah Mutasi Penduduk')
@section('page-actions')
    <a href="{{ route('cms.mutasi-penduduk.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@php($bulan = collect(range(1, 12))->mapWithKeys(fn ($b) => [$b => \Illuminate\Support\Carbon::create(2000, $b)->translatedFormat('F')])->all())
@section('content')
<form method="POST" action="{{ $editing ? route('cms.mutasi-penduduk.update', $item) : route('cms.mutasi-penduduk.store') }}" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-body row">
            <x-cms.input name="tahun" type="number" label="Tahun" col="col-md-3" :value="$item->tahun" required min="2000" max="2100" />
            <x-cms.select name="bulan" label="Bulan" col="col-md-3" :options="$bulan" :value="$item->bulan ?? now()->month" required />
            <x-cms.select name="dusun_id" label="Wilayah" col="col-md-6" :options="$dusun" :value="$item->dusun_id" placeholder="Rekap tingkat desa" />
            <div class="col-12">
                <table class="table table-sm mb-3">
                    <thead><tr><th></th><th>Laki-laki</th><th>Perempuan</th></tr></thead>
                    <tbody>
                    @foreach (['lahir' => 'Kelahiran', 'meninggal' => 'Kematian', 'datang' => 'Pendatang', 'pindah' => 'Pindah Keluar'] as $k => $label)
                        <tr>
                            <td class="align-middle fw-semi-bold">{{ $label }}</td>
                            @foreach (['laki', 'perempuan'] as $jk)
                                <td><input type="number" min="0" name="{{ $k }}_{{ $jk }}" value="{{ old($k.'_'.$jk, $item->{$k.'_'.$jk} ?? 0) }}" class="form-control form-control-sm @error($k.'_'.$jk) is-invalid @enderror">
                                    @error($k.'_'.$jk)<div class="invalid-feedback">{{ $message }}</div>@enderror</td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <x-cms.form-footer :back="route('cms.mutasi-penduduk.index')" />
    </div>
</form>
@endsection
