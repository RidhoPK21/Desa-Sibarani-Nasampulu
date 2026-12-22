@extends('cms.layouts.app')
@section('title', 'Pengaduan')
@section('page-title', 'Pengaduan Warga')
@section('page-subtitle', 'Aduan masuk dari formulir publik. Tanggapi agar warga bisa melacak status dengan nomor tiket.')

@php($warna = ['baru' => 'danger', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'secondary'])
@php($statusOpsi = array_column(\App\Enums\StatusPengaduan::options(), 'label', 'value'))
@php($kategoriOpsi = array_column(\App\Enums\KategoriPengaduan::options(), 'label', 'value'))
@section('content')
<div class="row g-3 mb-3">
    @foreach ($ringkasan as $status => $jumlah)
        <div class="col-6 col-lg-3">
            <a href="{{ route('cms.pengaduan.index', ['status' => $status]) }}" class="card h-100 text-decoration-none {{ request('status') === $status ? 'border border-'.$warna[$status] : '' }}">
                <div class="card-body py-3">
                    <h6 class="text-600 fs-10 mb-1">{{ $statusOpsi[$status] }}</h6>
                    <h4 class="mb-0 fw-bold text-{{ $warna[$status] }}">{{ $jumlah }}</h4>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="No. tiket, nama, judul..."></div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    @foreach ($statusOpsi as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriOpsi as $v => $l)<option value="{{ $v }}" @selected(request('kategori') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="text" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm js-date" placeholder="Dari tanggal"></div>
            <div class="col-md-2"><input type="text" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm js-date" placeholder="Sampai tanggal"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search"></span></button></div>
            @if (request()->hasAny(['search', 'status', 'kategori', 'dari', 'sampai']))<div class="col-auto"><a href="{{ route('cms.pengaduan.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
        @if ($errors->any())<div class="text-danger fs-10 mt-2">{{ $errors->first() }}</div>@endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>No. Tiket</th><th>Pelapor</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Masuk</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="font-monospace fs-10">{{ $item->nomor_tiket }}</td>
                        <td>{{ $item->nama }}<div class="fs-11 text-500">{{ $item->telepon }}</div></td>
                        <td>
                            <a href="{{ route('cms.pengaduan.show', $item) }}" class="fw-semi-bold">{{ \Illuminate\Support\Str::limit($item->judul, 60) }}</a>
                            @if ($item->lampiran_path)<span class="fas fa-paperclip text-500 ms-1" title="Ada lampiran"></span>@endif
                        </td>
                        <td><span class="badge badge-subtle-info">{{ $item->kategori->label() }}</span></td>
                        <td><span class="badge badge-subtle-{{ $warna[$item->status->value] }}">{{ $item->status->label() }}</span></td>
                        <td class="fs-10 text-700">{{ $item->created_at->translatedFormat('d M Y H:i') }}<div class="fs-11 text-500">{{ $item->created_at->diffForHumans() }}</div></td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="route('cms.pengaduan.show', $item)"
                                           :delete="auth()->user()->can('pengaduan.delete') ? route('cms.pengaduan.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="cms-empty"><span class="fas fa-bullhorn"></span>Belum ada pengaduan.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
