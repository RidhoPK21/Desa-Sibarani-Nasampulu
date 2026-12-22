@extends('cms.layouts.app')
@section('title', 'APBDes')
@section('page-title', 'APBDes')
@section('page-subtitle', 'Anggaran Pendapatan dan Belanja Desa beserta riwayat perubahan')
@section('page-actions')
    @can('apbdes.create')<a href="{{ route('cms.apbdes.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>APBDes Baru</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2"><input type="number" name="tahun" value="{{ request('tahun') }}" class="form-control form-control-sm" placeholder="Tahun" min="1945" max="2100"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-filter me-1"></span>Filter</button></div>
            @if (request()->filled('tahun'))<div class="col-auto"><a href="{{ route('cms.apbdes.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Tahun</th><th>Versi</th><th class="text-end">Pendapatan</th><th class="text-end">Belanja</th><th class="text-end">Surplus/Defisit</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    @php($r = \App\Services\Apbdes\ApbdesSummary::fromSums($item))
                    <tr>
                        <td class="fw-bold">{{ $item->tahun }}</td>
                        <td>{{ $item->versi === 1 ? 'Murni' : 'Perubahan ke-'.($item->versi - 1) }}<div class="fs-11 text-500">{{ $item->keterangan }}</div></td>
                        <td class="text-end text-nowrap">{{ formatRupiah($r['anggaran']['pendapatan']) }}</td>
                        <td class="text-end text-nowrap">{{ formatRupiah($r['anggaran']['belanja']) }}</td>
                        <td class="text-end text-nowrap {{ $r['anggaran']['surplus_defisit'] < 0 ? 'text-danger' : 'text-success' }}">{{ formatRupiah($r['anggaran']['surplus_defisit']) }}</td>
                        <td>@if ($item->is_aktif)<span class="badge badge-subtle-success">Aktif</span>@else<span class="badge badge-subtle-secondary">Arsip</span>@endif</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="$item->is_aktif && auth()->user()->can('apbdes.update') ? route('cms.apbdes.edit', $item) : null"
                                           :delete="auth()->user()->can('apbdes.delete') ? route('cms.apbdes.destroy', $item) : null"
                                           delete-text="Versi ini dihapus permanen. Bila versi aktif dihapus, versi terakhir yang tersisa akan diaktifkan.">
                                <a href="{{ route('cms.apbdes.show', $item) }}" class="btn btn-falcon-primary btn-sm" title="Detail" data-bs-toggle="tooltip"><span class="fas fa-eye"></span></a>
                            </x-cms.actions>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="cms-empty"><span class="fas fa-wallet"></span>Belum ada APBDes.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
