@extends('cms.layouts.app')
@section('title', 'SDGs Desa')
@section('page-title', 'SDGs Desa')
@section('page-subtitle', 'Skor 0–100 untuk 18 tujuan SDGs Desa per tahun (Permendesa PDTT 21/2020).')
@section('page-actions')
    @can('sdgs.update')
        <form method="POST" action="{{ route('cms.sdgs.create') }}" class="d-flex gap-2">
            @csrf
            <input type="number" name="tahun" value="{{ now()->year }}" min="2000" max="2100" class="form-control form-control-sm" style="width: 100px" required>
            <button class="btn btn-success btn-sm text-nowrap"><span class="fas fa-edit me-1"></span>Isi Skor</button>
        </form>
    @endcan
@endsection

@php($warna = ['baik' => 'success', 'cukup' => 'info', 'kurang' => 'warning', 'sangat_kurang' => 'danger'])
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header border-bottom border-200"><h6 class="mb-0">Riwayat per Tahun</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover cms-table mb-0">
                    <thead class="bg-body-tertiary"><tr><th>Tahun</th><th class="text-end">Rata-rata</th><th class="text-center">Tujuan</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($tahunList as $t)
                        <tr>
                            <td class="fw-bold">{{ $t['tahun'] }}</td>
                            <td class="text-end">{{ number_format($t['rata_rata'], 2, ',', '.') }}</td>
                            <td class="text-center fs-10">{{ $t['jumlah_tujuan'] }}/18</td>
                            <td class="cms-col-aksi">
                                <x-cms.actions :edit="auth()->user()->can('sdgs.update') ? route('cms.sdgs.edit', $t['tahun']) : null"
                                               :delete="auth()->user()->can('sdgs.delete') ? route('cms.sdgs.destroy', $t['tahun']) : null" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="cms-empty"><span class="fas fa-bullseye"></span>Belum ada skor SDGs.</div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        @if ($detail)
            <div class="card">
                <div class="card-header border-bottom border-200 d-flex justify-content-between">
                    <h6 class="mb-0">Skor {{ $detail['tahun'] }}</h6>
                    <span class="fs-10">Rata-rata <strong>{{ number_format($detail['rata_rata'], 2, ',', '.') }}</strong></span>
                </div>
                <div class="card-body">
                    @foreach ($detail['tujuan'] as $t)
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-{{ $warna[$t['kategori']] ?? 'secondary' }} me-2" style="width: 28px">{{ $t['tujuan'] }}</span>
                            <div class="flex-1">
                                <div class="d-flex justify-content-between fs-10"><span>{{ $t['nama'] }}</span><strong>{{ $t['skor'] === null ? '-' : number_format($t['skor'], 2, ',', '.') }}</strong></div>
                                <div class="progress" style="height: 6px"><div class="progress-bar bg-{{ $warna[$t['kategori']] ?? 'secondary' }}" style="width: {{ $t['skor'] ?? 0 }}%"></div></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
