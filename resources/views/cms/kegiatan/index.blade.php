@extends('cms.layouts.app')
@section('title', 'Kegiatan')
@section('page-title', 'Kegiatan Desa')
@section('page-subtitle', 'Program kerja, kegiatan, dan bantuan sosial')
@section('page-actions')
    @can('kegiatan.create')<a href="{{ route('cms.kegiatan.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Kegiatan</a>@endcan
@endsection

@php($statusColor = ['akan_datang' => 'info', 'berlangsung' => 'success', 'selesai' => 'secondary', 'dibatalkan' => 'danger'])
@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari judul kegiatan..."></div>
            <div class="col-md-3">
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua jenis</option>
                    @foreach (\App\Enums\JenisKegiatan::cases() as $j)<option value="{{ $j->value }}" @selected(request('jenis') === $j->value)>{{ $j->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\StatusKegiatan::cases() as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'jenis', 'status']))<div class="col-auto"><a href="{{ route('cms.kegiatan.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Kegiatan</th><th>Jenis</th><th>Tanggal</th><th>Status</th><th>Publikasi</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><div class="fw-semi-bold">{{ $item->judul }}</div><div class="fs-11 text-500"><span class="fas fa-map-marker-alt me-1"></span>{{ $item->lokasi ?? '-' }}</div></td>
                        <td>{{ $item->jenis->label() }}</td>
                        <td class="text-nowrap">{{ $item->tanggal_mulai->format('d/m/Y') }}@if ($item->tanggal_selesai && ! $item->tanggal_selesai->equalTo($item->tanggal_mulai)) – {{ $item->tanggal_selesai->format('d/m/Y') }}@endif</td>
                        <td><span class="badge badge-subtle-{{ $statusColor[$item->status->value] ?? 'secondary' }}">{{ $item->status->label() }}</span></td>
                        <td><span class="badge {{ $item->is_published ? 'badge-subtle-success' : 'badge-subtle-secondary' }}">{{ $item->is_published ? 'Tayang' : 'Draft' }}</span></td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('kegiatan.update') ? route('cms.kegiatan.edit', $item) : null"
                                           :delete="auth()->user()->can('kegiatan.delete') ? route('cms.kegiatan.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-calendar-alt"></span>Belum ada kegiatan.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
