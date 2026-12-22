@extends('cms.layouts.app')
@section('title', 'Dokumen PPID')
@section('page-title', 'Dokumen PPID')
@section('page-subtitle', 'Informasi publik: berkala, serta merta, dan setiap saat')
@section('page-actions')
    @can('dokumen-ppid.create')<a href="{{ route('cms.dokumen-ppid.create') }}" class="btn btn-success btn-sm"><span class="fas fa-upload me-1"></span>Unggah Dokumen</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari judul dokumen..."></div>
            <div class="col-md-3">
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua jenis</option>
                    @foreach (\App\Enums\JenisDokumenPpid::cases() as $j)<option value="{{ $j->value }}" @selected(request('jenis') === $j->value)>{{ $j->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="number" name="tahun" value="{{ request('tahun') }}" class="form-control form-control-sm" placeholder="Tahun" min="1945" max="2100"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'jenis', 'tahun']))<div class="col-auto"><a href="{{ route('cms.dokumen-ppid.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Dokumen</th><th>Jenis</th><th>Tahun</th><th>File</th><th>Publikasi</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><div class="fw-semi-bold">{{ $item->judul }}</div><div class="fs-11 text-500">{{ $item->tanggal_publikasi?->format('d/m/Y') ?? '-' }}</div></td>
                        <td>{{ $item->jenis->label() }}</td>
                        <td>{{ $item->tahun ?? '-' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ \App\Support\Uploads\FileStorage::url($item->file_path) }}" target="_blank" rel="noopener" class="fs-10"><span class="fas fa-file-download me-1"></span>{{ \Illuminate\Support\Str::limit($item->file_name, 28) }}</a>
                            <div class="fs-11 text-500">{{ number_format($item->file_size / 1024, 0, ',', '.') }} KB</div>
                        </td>
                        <td><span class="badge {{ $item->is_published ? 'badge-subtle-success' : 'badge-subtle-secondary' }}">{{ $item->is_published ? 'Publik' : 'Draft' }}</span></td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('dokumen-ppid.update') ? route('cms.dokumen-ppid.edit', $item) : null"
                                           :delete="auth()->user()->can('dokumen-ppid.delete') ? route('cms.dokumen-ppid.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-file-alt"></span>Belum ada dokumen.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
