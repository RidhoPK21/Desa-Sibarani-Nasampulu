@extends('cms.layouts.app')
@php($labelVersi = $item->versi === 1 ? 'APBDes Murni' : 'APBDes Perubahan ke-'.($item->versi - 1))
@section('title', 'APBDes '.$item->tahun)
@section('page-title', 'APBDes '.$item->tahun)
@section('page-subtitle', $labelVersi.' · '.($item->is_aktif ? 'versi aktif' : 'arsip'))
@section('page-actions')
    <a href="{{ route('cms.apbdes.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
    @if ($item->is_aktif)
        @can('apbdes.update')<a href="{{ route('cms.apbdes.edit', $item) }}" class="btn btn-falcon-primary btn-sm"><span class="fas fa-pen me-1"></span>Koreksi / Isi Realisasi</a>@endcan
        @can('apbdes.create')<a href="{{ route('cms.apbdes.createRevision', $item) }}" class="btn btn-warning btn-sm"><span class="fas fa-code-branch me-1"></span>Buat Perubahan</a>@endcan
    @else
        @can('apbdes.update')
            <form method="POST" action="{{ route('cms.apbdes.activate', $item) }}" data-confirm="Jadikan versi ini sebagai APBDes aktif tahun {{ $item->tahun }}?">
                @csrf @method('PATCH')
                <button class="btn btn-success btn-sm"><span class="fas fa-check me-1"></span>Aktifkan Versi Ini</button>
            </form>
        @endcan
    @endif
@endsection

@section('content')
<div class="row g-3 mb-3">
    @foreach (['pendapatan' => ['Pendapatan', 'success'], 'belanja' => ['Belanja', 'primary']] as $key => [$label, $color])
        <div class="col-md-6 col-xl-3">
            <div class="card h-100"><div class="card-body">
                <h6 class="text-600 fs-10">{{ $label }}</h6>
                <h5 class="mb-1">{{ formatRupiah($ringkasan['anggaran'][$key]) }}</h5>
                <div class="progress cms-progress mb-1"><div class="progress-bar bg-{{ $color }}" style="width: {{ min(100, $ringkasan['persentase_realisasi'][$key]) }}%"></div></div>
                <div class="fs-11 text-500">Realisasi {{ formatRupiah($ringkasan['realisasi'][$key]) }} ({{ number_format($ringkasan['persentase_realisasi'][$key], 1, ',', '.') }}%)</div>
            </div></div>
        </div>
    @endforeach
    <div class="col-md-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <h6 class="text-600 fs-10">Surplus / Defisit</h6>
            <h5 class="mb-1 {{ $ringkasan['anggaran']['surplus_defisit'] < 0 ? 'text-danger' : 'text-success' }}">{{ formatRupiah($ringkasan['anggaran']['surplus_defisit']) }}</h5>
            <div class="fs-11 text-500">Pembiayaan netto {{ formatRupiah($ringkasan['anggaran']['pembiayaan_netto']) }}</div>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <h6 class="text-600 fs-10">SiLPA</h6>
            <h5 class="mb-1">{{ formatRupiah($ringkasan['anggaran']['silpa']) }}</h5>
            <div class="fs-11 text-500">Sisa lebih pembiayaan anggaran</div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Rincian Anggaran</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm cms-table mb-0">
                        <thead><tr><th>Uraian</th><th class="text-end">Anggaran</th><th class="text-end">Realisasi</th><th class="text-end">%</th></tr></thead>
                        <tbody>
                        @foreach (\App\Enums\JenisAnggaran::cases() as $jenis)
                            @php($rows = $item->items->where('jenis', $jenis))
                            @continue($rows->isEmpty())
                            <tr class="bg-body-tertiary"><td colspan="4" class="fw-bold">{{ $jenis->label() }}</td></tr>
                            @foreach ($rows as $row)
                                <tr>
                                    <td class="ps-3">{{ $row->uraian }}@if ($row->bidang)<div class="fs-11 text-500">{{ $row->bidang->label() }}</div>@endif</td>
                                    <td class="text-end text-nowrap">{{ formatRupiah($row->anggaran) }}</td>
                                    <td class="text-end text-nowrap">{{ formatRupiah($row->realisasi) }}</td>
                                    <td class="text-end">{{ (float) $row->anggaran > 0 ? number_format($row->realisasi / $row->anggaran * 100, 1, ',', '.') : '0' }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card mb-3">
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Riwayat Versi {{ $item->tahun }}</h6></div>
            <div class="list-group list-group-flush">
                @foreach ($riwayat as $v)
                    <a href="{{ route('cms.apbdes.show', $v) }}" class="list-group-item list-group-item-action {{ $v->is($item) ? 'active' : '' }}">
                        <div class="d-flex justify-content-between fs-10"><span class="fw-semi-bold">{{ $v->versi === 1 ? 'Murni' : 'Perubahan ke-'.($v->versi - 1) }}</span>@if ($v->is_aktif)<span class="badge bg-success">Aktif</span>@endif</div>
                        <div class="fs-11 opacity-75">{{ $v->created_at->format('d/m/Y H:i') }}</div>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="card"><div class="card-body fs-10">
            <div class="text-500">Keterangan</div><div class="mb-2">{{ $item->keterangan ?? '-' }}</div>
            <div class="text-500">Dibuat oleh</div><div>{{ $item->author?->name ?? '-' }}</div>
        </div></div>
    </div>
</div>
@endsection
