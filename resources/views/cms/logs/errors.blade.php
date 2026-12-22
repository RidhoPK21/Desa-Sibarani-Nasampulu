@extends('cms.layouts.app')
@section('title', 'Log Error')
@section('page-title', 'Log Error')
@section('page-subtitle', 'Error server (5xx). Cari berdasarkan error_id yang diterima pengguna.')

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="error_id atau pesan..."></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Waktu</th><th>Request</th><th>Error</th><th>Pengguna</th><th class="cms-col-aksi"></th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="text-nowrap fs-10">{{ $item->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="fs-10"><span class="badge badge-subtle-dark">{{ $item->method }}</span> {{ \Illuminate\Support\Str::limit($item->url, 50) }}</td>
                        <td class="fs-10"><div class="fw-semi-bold">{{ class_basename($item->exception) }}</div><div class="text-600">{{ \Illuminate\Support\Str::limit($item->message, 90) }}</div></td>
                        <td class="fs-10">{{ $item->user?->name ?? '-' }}<div class="fs-11 text-500">{{ $item->ip_address }}</div></td>
                        <td class="cms-col-aksi"><a href="{{ route('cms.error-logs.show', $item) }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-eye"></span></a></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="cms-empty"><span class="fas fa-check-circle text-success"></span>Tidak ada error tercatat.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
