@extends('cms.layouts.app')
@section('title', 'Detail Error')
@section('page-title', 'Detail Error')
@section('page-subtitle', $item->id)
@section('page-actions')
    <a href="{{ route('cms.error-logs.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body row fs-10">
        @foreach (['Waktu' => $item->created_at->format('d/m/Y H:i:s'), 'Request' => $item->method.' '.$item->url, 'Status' => $item->status_code, 'Exception' => $item->exception, 'Pengguna' => $item->user?->name ?? '-', 'IP' => $item->ip_address, 'User Agent' => $item->user_agent] as $l => $v)
            <div class="col-md-6 mb-2"><div class="text-500">{{ $l }}</div><div class="text-break">{{ $v ?? '-' }}</div></div>
        @endforeach
        <div class="col-12"><div class="text-500">Pesan</div><div class="fw-semi-bold text-danger text-break">{{ $item->message }}</div></div>
    </div>
</div>
@if ($item->payload)
    <div class="card mb-3"><div class="card-header bg-body-tertiary"><h6 class="mb-0">Payload (sudah disensor)</h6></div>
        <div class="card-body"><pre class="fs-11 mb-0 text-wrap">{{ is_string($item->payload) ? $item->payload : json_encode($item->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre></div>
    </div>
@endif
<div class="card"><div class="card-header bg-body-tertiary"><h6 class="mb-0">Stack Trace</h6></div>
    <div class="card-body"><pre class="fs-11 mb-0 text-wrap" style="max-height:480px;overflow:auto">{{ $item->stack_trace }}</pre></div>
</div>
@endsection
