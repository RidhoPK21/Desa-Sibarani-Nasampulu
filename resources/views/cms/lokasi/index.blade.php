@extends('cms.layouts.app')
@section('title', 'Peta & Lokasi')
@section('page-title', 'Peta & Lokasi Desa')
@section('page-subtitle', 'Titik kantor, sekolah, faskes, tempat ibadah, dan usaha yang tampil di peta desa.')
@section('page-actions')
    @can('lokasi.create')<a href="{{ route('cms.lokasi.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Lokasi</a>@endcan
@endsection

@php($kategori = array_column(\App\Enums\KategoriLokasi::options(), 'label', 'value'))
@push('styles')<link href="{{ asset('falcon/vendors/leaflet/leaflet.css') }}" rel="stylesheet">@endpush
@section('content')
<div class="card mb-3">
    <div id="peta-lokasi" style="height: 320px" class="rounded-top"></div>
</div>
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama atau alamat..."></div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $v => $l)<option value="{{ $v }}" @selected(request('kategori') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'kategori']))<div class="col-auto"><a href="{{ route('cms.lokasi.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Nama</th><th>Kategori</th><th>Dusun</th><th>Koordinat</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="fw-semi-bold">{{ $item->nama }}<div class="fs-11 text-500">{{ $item->alamat }}</div></td>
                        <td><span class="badge badge-subtle-info">{{ $item->kategori->label() }}</span></td>
                        <td class="fs-10">{{ $item->dusun?->nama ?? '-' }}</td>
                        <td class="fs-10 font-monospace"><a href="https://www.google.com/maps/search/?api=1&query={{ $item->latitude }},{{ $item->longitude }}" target="_blank" rel="noopener">{{ number_format($item->latitude, 5) }}, {{ number_format($item->longitude, 5) }}</a></td>
                        <td>{!! $item->is_published ? '<span class="badge badge-subtle-success">Tayang</span>' : '<span class="badge badge-subtle-secondary">Disembunyikan</span>' !!}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('lokasi.update') ? route('cms.lokasi.edit', $item) : null"
                                           :delete="auth()->user()->can('lokasi.delete') ? route('cms.lokasi.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-map-marked-alt"></span>Belum ada titik lokasi.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection

@php($titik = $items->map(fn ($i) => ['n' => $i->nama, 'k' => $i->kategori->label(), 'lat' => $i->latitude, 'lng' => $i->longitude])->values())
@push('scripts')
<script src="{{ asset('falcon/vendors/leaflet/leaflet.js') }}"></script>
<script>
(function () {
    var titik = {{ Js::from($titik) }};
    var map = L.map('peta-lokasi').setView([{{ config('desa.peta.lat') }}, {{ config('desa.peta.lng') }}], {{ config('desa.peta.zoom') }});
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    var group = L.featureGroup().addTo(map);
    titik.forEach(function (t) {
        L.circleMarker([t.lat, t.lng], { radius: 8, color: '#fff', weight: 2, fillColor: '#00a65a', fillOpacity: 1 })
            .bindPopup('<strong></strong><br><small></small>').on('popupopen', function (e) {
                var el = e.popup.getElement(); el.querySelector('strong').textContent = t.n; el.querySelector('small').textContent = t.k;
            }).addTo(group);
    });
    if (titik.length) { map.fitBounds(group.getBounds().pad(0.2), { maxZoom: 17 }); }
})();
</script>
@endpush
