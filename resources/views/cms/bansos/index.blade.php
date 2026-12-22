@extends('cms.layouts.app')
@section('title', 'Bantuan Sosial')
@section('page-title', 'Bantuan Sosial')
@section('page-subtitle', 'Rekap program bansos per tahun untuk halaman infografis (tanpa data pribadi penerima).')
@section('page-actions')
    @can('bansos.create')<a href="{{ route('cms.bansos.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Program</a>@endcan
@endsection

@php($rp = fn ($n) => $n === null ? '-' : 'Rp'.number_format($n, 0, ',', '.'))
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
            @if (request()->filled('tahun'))<div class="col-auto"><a href="{{ route('cms.bansos.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Tahun</th><th>Program</th><th>Sumber Dana</th><th class="text-end">Penerima</th><th class="text-end">Nilai/Penerima</th><th class="text-end">Total Anggaran</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="fw-bold">{{ $item->tahun }}</td>
                        <td>{{ $item->nama_program }}<div class="fs-11 text-500">{{ $item->jenis->label() }}</div></td>
                        <td><span class="badge badge-subtle-info">{{ $item->sumber_dana->label() }}</span></td>
                        <td class="text-end">{{ number_format($item->jumlah_penerima, 0, ',', '.') }}</td>
                        <td class="text-end fs-10">{{ $rp($item->nilai_per_penerima) }}</td>
                        <td class="text-end fw-semi-bold">{{ $rp($item->total_efektif) }}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('bansos.update') ? route('cms.bansos.edit', $item) : null"
                                           :delete="auth()->user()->can('bansos.delete') ? route('cms.bansos.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="cms-empty"><span class="fas fa-hand-holding-heart"></span>Belum ada data bantuan sosial.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
