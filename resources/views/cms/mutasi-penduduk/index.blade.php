@extends('cms.layouts.app')
@section('title', 'Mutasi Penduduk')
@section('page-title', 'Mutasi Penduduk')
@section('page-subtitle', 'Rekap bulanan kelahiran, kematian, pendatang, dan pindah keluar.')
@section('page-actions')
    @can('mutasi-penduduk.create')<a href="{{ route('cms.mutasi-penduduk.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Data</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua tahun</option>
                    @foreach ($tahunList as $t)<option value="{{ $t }}" @selected((int) request('tahun') === (int) $t)>{{ $t }}</option>@endforeach
                </select>
            </div>
            @if (request()->filled('tahun'))<div class="col-auto"><a href="{{ route('cms.mutasi-penduduk.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Periode</th><th>Wilayah</th><th class="text-end">Lahir</th><th class="text-end">Meninggal</th><th class="text-end">Datang</th><th class="text-end">Pindah</th><th class="text-end">Selisih</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    @php($j = fn ($k) => $item->{$k.'_laki'} + $item->{$k.'_perempuan'})
                    @php($selisih = $j('lahir') + $j('datang') - $j('meninggal') - $j('pindah'))
                    <tr>
                        <td class="fw-bold">{{ \Illuminate\Support\Carbon::create($item->tahun, $item->bulan)->translatedFormat('F Y') }}</td>
                        <td>{!! $item->dusun ? e($item->dusun->nama) : '<span class="badge badge-subtle-primary">Rekap Desa</span>' !!}</td>
                        @foreach (['lahir', 'meninggal', 'datang', 'pindah'] as $k)
                            <td class="text-end">{{ $j($k) }}<div class="fs-11 text-500">L {{ $item->{$k.'_laki'} }} · P {{ $item->{$k.'_perempuan'} }}</div></td>
                        @endforeach
                        <td class="text-end fw-bold {{ $selisih < 0 ? 'text-danger' : 'text-success' }}">{{ $selisih > 0 ? '+' : '' }}{{ $selisih }}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('mutasi-penduduk.update') ? route('cms.mutasi-penduduk.edit', $item) : null"
                                           :delete="auth()->user()->can('mutasi-penduduk.delete') ? route('cms.mutasi-penduduk.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="cms-empty"><span class="fas fa-exchange-alt"></span>Belum ada data mutasi.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
