@extends('cms.layouts.app')
@section('title', 'Stunting')
@section('page-title', 'Data Stunting')
@section('page-subtitle', 'Hasil pengukuran balita per tahun. Isi per dusun, atau satu baris rekap desa (tanpa dusun).')
@section('page-actions')
    @can('stunting.create')<a href="{{ route('cms.stunting.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Data</a>@endcan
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
            @if (request()->filled('tahun'))<div class="col-auto"><a href="{{ route('cms.stunting.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Tahun</th><th>Wilayah</th><th class="text-end">Balita</th><th class="text-end">Stunting</th><th class="text-end">Prevalensi</th><th class="text-end">Wasting</th><th class="text-end">Bumil KEK</th><th class="text-end">Kel. Berisiko</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    @php($p = \App\Models\Stunting::prevalensi($item->balita_stunting, $item->jumlah_balita))
                    <tr>
                        <td class="fw-bold">{{ $item->tahun }}</td>
                        <td>{!! $item->dusun ? e($item->dusun->nama) : '<span class="badge badge-subtle-primary">Rekap Desa</span>' !!}</td>
                        <td class="text-end">{{ $item->jumlah_balita }}</td>
                        <td class="text-end">{{ $item->balita_stunting }}</td>
                        <td class="text-end fw-bold {{ $p !== null && $p >= 20 ? 'text-danger' : ($p !== null && $p >= 14 ? 'text-warning' : 'text-success') }}">{{ $p === null ? '-' : number_format($p, 2, ',', '.').'%' }}</td>
                        <td class="text-end">{{ $item->balita_wasting }}</td>
                        <td class="text-end">{{ $item->ibu_hamil_kek }}/{{ $item->ibu_hamil }}</td>
                        <td class="text-end">{{ $item->keluarga_berisiko }}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('stunting.update') ? route('cms.stunting.edit', $item) : null"
                                           :delete="auth()->user()->can('stunting.delete') ? route('cms.stunting.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9"><div class="cms-empty"><span class="fas fa-baby"></span>Belum ada data stunting.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
<div class="fs-10 text-600 mt-2">Warna prevalensi: hijau &lt; 14% (target nasional 2024), kuning 14–20%, merah ≥ 20% (ambang WHO masalah kesehatan masyarakat).</div>
@endsection
