@extends('cms.layouts.app')
@section('title', 'Indeks Desa Membangun')
@section('page-title', 'Indeks Desa Membangun (IDM)')
@section('page-subtitle', 'Skor IDM dihitung otomatis dari rata-rata IKS, IKE, dan IKL; status mengikuti ambang Kemendesa.')
@section('page-actions')
    @can('idm.create')<a href="{{ route('cms.idm.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Data</a>@endcan
@endsection

@php($color = ['mandiri' => 'success', 'maju' => 'primary', 'berkembang' => 'info', 'tertinggal' => 'warning', 'sangat_tertinggal' => 'danger'])
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Tahun</th><th class="text-end">IKS</th><th class="text-end">IKE</th><th class="text-end">IKL</th><th class="text-end">Skor IDM</th><th>Status</th><th>Keterangan</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="fw-bold">{{ $item->tahun }}</td>
                        <td class="text-end">{{ number_format($item->skor_iks, 4, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($item->skor_ike, 4, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($item->skor_ikl, 4, ',', '.') }}</td>
                        <td class="text-end fw-bold">{{ number_format($item->skor_idm, 4, ',', '.') }}</td>
                        <td><span class="badge badge-subtle-{{ $color[$item->status->value] ?? 'secondary' }}">{{ $item->status->label() }}</span></td>
                        <td class="fs-10 text-700">{{ \Illuminate\Support\Str::limit($item->keterangan, 60) ?: '-' }}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('idm.update') ? route('cms.idm.edit', $item) : null"
                                           :delete="auth()->user()->can('idm.delete') ? route('cms.idm.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="cms-empty"><span class="fas fa-chart-line"></span>Belum ada data IDM.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
