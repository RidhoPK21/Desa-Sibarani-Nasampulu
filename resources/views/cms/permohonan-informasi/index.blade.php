@extends('cms.layouts.app')
@section('title', 'Permohonan Informasi')
@section('page-title', 'Permohonan Informasi Publik')
@section('page-subtitle', 'Wajib dijawab paling lambat 10 hari kerja dan dapat diperpanjang 7 hari kerja (UU 14/2008).')

@php($warna = ['diterima' => 'danger', 'diproses' => 'warning', 'dikabulkan' => 'success', 'dikabulkan_sebagian' => 'info', 'ditolak' => 'secondary'])
@php($statusOpsi = array_column(\App\Enums\StatusPermohonanInformasi::options(), 'label', 'value'))
@section('content')
<div class="row g-3 mb-3">
    @foreach ($ringkasan as $status => $jumlah)
        @php($aktif = $status === 'terlambat' ? request()->boolean('terlambat') : request('status') === $status)
        <div class="col-6 col-md-4 col-xxl-2">
            <a href="{{ route('cms.permohonan-informasi.index', $status === 'terlambat' ? ['terlambat' => 1] : ['status' => $status]) }}"
               class="card h-100 text-decoration-none {{ $aktif ? 'border border-primary' : '' }}">
                <div class="card-body py-3">
                    <h6 class="text-600 fs-10 mb-1">{{ $status === 'terlambat' ? 'Lewat Batas Waktu' : $statusOpsi[$status] }}</h6>
                    <h4 class="mb-0 fw-bold text-{{ $status === 'terlambat' ? 'danger' : $warna[$status] }}">{{ $jumlah }}</h4>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="No. registrasi, nama, rincian..."></div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    @foreach ($statusOpsi as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="text" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm js-date" placeholder="Dari tanggal"></div>
            <div class="col-md-2"><input type="text" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm js-date" placeholder="Sampai tanggal"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search"></span></button></div>
            @if (request()->hasAny(['search', 'status', 'terlambat', 'dari', 'sampai']))<div class="col-auto"><a href="{{ route('cms.permohonan-informasi.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
        @if ($errors->any())<div class="text-danger fs-10 mt-2">{{ $errors->first() }}</div>@endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>No. Registrasi</th><th>Pemohon</th><th>Rincian Informasi</th><th>Status</th><th>Batas Waktu</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="font-monospace fs-10">{{ $item->nomor_registrasi }}</td>
                        <td>{{ $item->nama }}<div class="fs-11 text-500">{{ $item->pekerjaan ?: $item->telepon }}</div></td>
                        <td><a href="{{ route('cms.permohonan-informasi.show', $item) }}" class="fw-semi-bold">{{ \Illuminate\Support\Str::limit($item->rincian_informasi, 70) }}</a></td>
                        <td><span class="badge badge-subtle-{{ $warna[$item->status->value] }}">{{ $item->status->label() }}</span></td>
                        <td class="fs-10">
                            <span class="{{ $item->isTerlambat() ? 'text-danger fw-bold' : 'text-700' }}">{{ $item->batas_waktu->translatedFormat('d M Y') }}</span>
                            @if ($item->diperpanjang)<span class="badge badge-subtle-warning ms-1">diperpanjang</span>@endif
                            @if ($item->isTerlambat())<div class="fs-11 text-danger">terlambat</div>@endif
                        </td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="route('cms.permohonan-informasi.show', $item)"
                                           :delete="auth()->user()->can('permohonan-informasi.delete') ? route('cms.permohonan-informasi.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-envelope-open-text"></span>Belum ada permohonan informasi.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
