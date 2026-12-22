@extends('cms.layouts.app')
@section('title', 'Dusun & Penduduk')
@section('page-title', 'Dusun & Penduduk')
@section('page-subtitle', 'Data kependudukan per dusun; total desa dihitung otomatis.')
@section('page-actions')
    @can('dusun.create')<a href="{{ route('cms.dusun.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Dusun</a>@endcan
@endsection

@section('content')
<div class="row g-3 mb-3">
    @foreach ([['Dusun', $total['jumlah_dusun'], 'fa-map-marked-alt', 'primary'], ['Kepala Keluarga', $total['jumlah_kk'], 'fa-home', 'info'], ['Laki-laki', $total['penduduk_laki'], 'fa-male', 'success'], ['Perempuan', $total['penduduk_perempuan'], 'fa-female', 'warning']] as [$l, $v, $icon, $c])
        <div class="col-6 col-lg-3">
            <div class="card"><div class="card-body d-flex align-items-center">
                <span class="cms-stat-icon bg-{{ $c }}-subtle text-{{ $c }} me-3"><span class="fas {{ $icon }}"></span></span>
                <div><div class="fs-10 text-600">{{ $l }}</div><h5 class="mb-0">{{ number_format($v, 0, ',', '.') }}</h5></div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-hover cms-table mb-0">
                        <thead class="bg-body-tertiary"><tr><th>Kode</th><th>Dusun</th><th>Kepala Dusun</th><th class="text-end">KK</th><th class="text-end">L</th><th class="text-end">P</th><th class="text-end">Total</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                        <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td><span class="badge badge-subtle-dark">{{ $item->kode }}</span></td>
                                <td class="fw-semi-bold">{{ $item->nama }}</td>
                                <td>{{ $item->kepala_dusun ?? '-' }}</td>
                                <td class="text-end">{{ number_format($item->jumlah_kk, 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($item->penduduk_laki, 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($item->penduduk_perempuan, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">{{ number_format($item->penduduk_laki + $item->penduduk_perempuan, 0, ',', '.') }}</td>
                                <td class="cms-col-aksi">
                                    <x-cms.actions :edit="auth()->user()->can('dusun.update') ? route('cms.dusun.edit', $item) : null"
                                                   :delete="auth()->user()->can('dusun.delete') ? route('cms.dusun.destroy', $item) : null"
                                                   delete-text="Dusun beserta seluruh statistiknya akan dihapus." />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><div class="cms-empty"><span class="fas fa-users"></span>Belum ada data dusun.</div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Statistik Desa</h6></div>
            <div class="card-body">
                @php($adaData = false)
                @foreach ($total['statistik'] as $kategori)
                    @continue(empty($kategori['data']))
                    @php($adaData = true)
                    @php($sum = max(1, array_sum(array_column($kategori['data'], 'jumlah'))))
                    <h6 class="fs-10 text-700 mt-2">{{ $kategori['label'] }}</h6>
                    @foreach ($kategori['data'] as $row)
                        <div class="d-flex justify-content-between fs-11"><span>{{ $row['label'] }}</span><span class="text-600">{{ number_format($row['jumlah'], 0, ',', '.') }}</span></div>
                        <div class="progress mb-1" style="height:4px"><div class="progress-bar" style="width: {{ $row['jumlah'] / $sum * 100 }}%"></div></div>
                    @endforeach
                @endforeach
                @unless ($adaData)<div class="cms-empty py-3"><span class="fas fa-chart-bar"></span>Belum ada statistik.</div>@endunless
            </div>
        </div>
    </div>
</div>
@endsection
