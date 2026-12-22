@extends('cms.layouts.app')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')
@section('page-subtitle', 'Jejak audit: siapa mengubah apa dan kapan')

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="log_name" class="form-select form-select-sm">
                    <option value="">Semua modul</option>
                    @foreach ($logNames as $n)<option value="{{ $n }}" @selected(request('log_name') === $n)>{{ $n }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="text" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm js-date" placeholder="Dari tanggal"></div>
            <div class="col-md-2"><input type="text" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm js-date" placeholder="Sampai tanggal"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-filter me-1"></span>Filter</button></div>
            @if (request()->hasAny(['log_name', 'dari', 'sampai']))<div class="col-auto"><a href="{{ route('cms.activity-logs.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Waktu</th><th>Pengguna</th><th>Modul</th><th>Aksi</th><th>Keterangan</th><th></th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="text-nowrap fs-10">{{ $item->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $item->causer?->name ?? 'Sistem' }}</td>
                        <td><span class="badge badge-subtle-primary">{{ $item->log_name }}</span></td>
                        <td><span class="badge badge-subtle-{{ ['created' => 'success', 'updated' => 'info', 'deleted' => 'danger', 'login_failed' => 'warning'][$item->event] ?? 'secondary' }}">{{ $item->event ?? '-' }}</span></td>
                        <td class="fs-10">{{ $item->description }}@if ($item->subject_type)<div class="fs-11 text-500">{{ class_basename($item->subject_type) }} #{{ \Illuminate\Support\Str::limit((string) $item->subject_id, 8, '') }}</div>@endif</td>
                        <td class="cms-col-aksi">
                            @if ($item->properties->isNotEmpty())
                                <button class="btn btn-falcon-default btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#prop-{{ $item->id }}"><span class="fas fa-code"></span></button>
                            @endif
                        </td>
                    </tr>
                    @if ($item->properties->isNotEmpty())
                        <tr class="collapse" id="prop-{{ $item->id }}"><td colspan="6" class="bg-body-tertiary"><pre class="fs-11 mb-0 text-wrap">{{ json_encode($item->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre></td></tr>
                    @endif
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-history"></span>Belum ada aktivitas.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
