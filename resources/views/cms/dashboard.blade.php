@extends('cms.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="card mb-3 overflow-hidden">
    <div class="bg-holder bg-card" style="background-image:url({{ asset('falcon/img/illustrations/bg-shape.png') }});opacity:.35;background-position:right top;background-size:auto 160%;"></div>
    <div class="card-body position-relative">
        <h3 class="mb-1">Horas, {{ auth()->user()->name }}!</h3>
        <p class="text-600 mb-0">Ringkasan data Desa {{ config('desa.nama') }} per {{ now()->translatedFormat('d F Y') }}.</p>
    </div>
</div>

<div class="row g-3 mb-3">
    @php($cards = [
        ['Berita Tayang', $stat['berita_tayang'], 'fa-newspaper', 'primary', $stat['berita_draft'].' draft', 'cms.berita.index', 'berita.view'],
        ['Kegiatan', $stat['kegiatan'], 'fa-calendar-alt', 'info', 'semua status', 'cms.kegiatan.index', 'kegiatan.view'],
        ['Dokumen PPID', $stat['dokumen'], 'fa-file-alt', 'warning', 'dokumen publik', 'cms.dokumen-ppid.index', 'dokumen-ppid.view'],
        ['Total Penduduk', number_format($penduduk['total_penduduk'], 0, ',', '.'), 'fa-users', 'success', $penduduk['jumlah_kk'].' KK · '.$penduduk['jumlah_dusun'].' dusun', 'cms.dusun.index', 'dusun.view'],
        ['Pengaduan Baru', $stat['pengaduan_baru'], 'fa-bullhorn', 'danger', $stat['pengaduan_proses'].' sedang diproses', 'cms.pengaduan.index', 'pengaduan.view'],
        ['Permohonan Informasi', $stat['permohonan_aktif'], 'fa-envelope-open-text', 'secondary', $stat['permohonan_terlambat'].' melewati batas waktu', 'cms.permohonan-informasi.index', 'permohonan-informasi.view'],
    ])
    @foreach ($cards as [$label, $value, $icon, $color, $sub, $route, $perm])
        <div class="col-sm-6 col-xxl-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <span class="cms-stat-icon bg-{{ $color }}-subtle text-{{ $color }} me-3"><span class="fas {{ $icon }}"></span></span>
                    <div class="flex-1">
                        <h6 class="text-600 mb-1 fs-10">{{ $label }}</h6>
                        <h4 class="mb-0 fw-bold">{{ $value }}</h4>
                        <div class="fs-11 text-500">{{ $sub }}</div>
                    </div>
                    @can($perm)<a href="{{ route($route) }}" class="stretched-link" aria-label="{{ $label }}"></a>@endcan
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card mb-3">
    <div class="card-header border-bottom border-200 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Pengunjung Website</h6>
        <span class="fs-11 text-500">kunjungan / pengunjung unik</span>
    </div>
    <div class="card-body">
        <div class="row g-3 align-items-center">
            <div class="col-lg-4">
                <div class="row g-2 text-center">
                    @foreach (['hari_ini' => 'Hari Ini', 'kemarin' => 'Kemarin', 'minggu_ini' => 'Minggu Ini', 'bulan_ini' => 'Bulan Ini', 'total' => 'Total'] as $k => $label)
                        <div class="{{ $k === 'total' ? 'col-12' : 'col-6' }}">
                            <div class="border rounded-3 py-2">
                                <div class="fs-11 text-600">{{ $label }}</div>
                                <div class="fw-bold">{{ number_format($kunjungan[$k]['kunjungan'], 0, ',', '.') }}</div>
                                <div class="fs-11 text-500">{{ number_format($kunjungan[$k]['pengunjung'], 0, ',', '.') }} pengunjung</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-8"><canvas id="chart-kunjungan" height="110"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center bg-body-tertiary">
                <h6 class="mb-0">APBDes {{ $apbdes?->tahun ?? '' }} @if($apbdes)<span class="badge badge-subtle-primary ms-1">{{ $apbdes->versi === 1 ? 'Murni' : 'Perubahan ke-'.($apbdes->versi - 1) }}</span>@endif</h6>
                @if ($apbdes) @can('apbdes.view')<a class="btn btn-link btn-sm px-0" href="{{ route('cms.apbdes.show', $apbdes) }}">Detail <span class="fas fa-chevron-right ms-1 fs-11"></span></a>@endcan @endif
            </div>
            <div class="card-body">
                @if ($ringkasan)
                    @foreach (['pendapatan' => ['Pendapatan', 'success'], 'belanja' => ['Belanja', 'primary']] as $key => [$label, $color])
                        @php($persen = $ringkasan['persentase_realisasi'][$key])
                        <div class="mb-4">
                            <div class="d-flex justify-content-between fs-10 mb-1">
                                <span class="fw-semi-bold">{{ $label }}</span>
                                <span class="text-600">{{ formatRupiah($ringkasan['realisasi'][$key]) }} / {{ formatRupiah($ringkasan['anggaran'][$key]) }}</span>
                            </div>
                            <div class="progress cms-progress"><div class="progress-bar bg-{{ $color }}" style="width: {{ min(100, $persen) }}%"></div></div>
                            <div class="fs-11 text-500 mt-1">Realisasi {{ number_format($persen, 1, ',', '.') }}%</div>
                        </div>
                    @endforeach
                    <canvas id="chart-bidang" height="140"></canvas>
                @else
                    <div class="cms-empty"><span class="fas fa-wallet"></span>Belum ada APBDes aktif.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Indeks Desa Membangun</h6></div>
            <div class="card-body">
                @if ($idm->isNotEmpty())
                    @php($last = $idm->last())
                    <div class="d-flex align-items-center mb-3">
                        <h2 class="mb-0 me-3">{{ number_format($last->skor_idm, 4, ',', '.') }}</h2>
                        <div><span class="badge badge-subtle-success fs-10">{{ $last->status->label() }}</span><div class="fs-11 text-500 mt-1">Tahun {{ $last->tahun }}</div></div>
                    </div>
                    <canvas id="chart-idm" height="190"></canvas>
                @else
                    <div class="cms-empty"><span class="fas fa-chart-line"></span>Belum ada data IDM.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Kegiatan Mendatang</h6></div>
            <div class="card-body p-0">
                @forelse ($kegiatanMendatang as $k)
                    <div class="d-flex px-3 py-2 border-bottom border-200">
                        <div class="text-center me-3 rounded-2 bg-primary-subtle px-2 py-1" style="min-width:48px">
                            <div class="fs-11 text-primary fw-semi-bold text-uppercase">{{ $k->tanggal_mulai->translatedFormat('M') }}</div>
                            <div class="fs-8 fw-bold text-primary lh-1">{{ $k->tanggal_mulai->format('d') }}</div>
                        </div>
                        <div class="flex-1">
                            <div class="fs-10 fw-semi-bold">{{ $k->judul }}</div>
                            <div class="fs-11 text-500">{{ $k->jenis->label() }} · {{ $k->lokasi ?? '-' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="cms-empty"><span class="fas fa-calendar"></span>Tidak ada kegiatan mendatang.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Berita Terbaru</h6></div>
            <div class="card-body p-0">
                @forelse ($beritaTerbaru as $b)
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom border-200">
                        <div class="me-2">
                            <div class="fs-10 fw-semi-bold">{{ \Illuminate\Support\Str::limit($b->judul, 48) }}</div>
                            <div class="fs-11 text-500">{{ $b->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="badge {{ $b->is_published ? 'badge-subtle-success' : 'badge-subtle-secondary' }}">{{ $b->is_published ? 'Tayang' : 'Draft' }}</span>
                    </div>
                @empty
                    <div class="cms-empty"><span class="fas fa-newspaper"></span>Belum ada berita.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex justify-content-between"><h6 class="mb-0">Aktivitas Terakhir</h6>
                @can('activity-log.view')<a class="btn btn-link btn-sm p-0" href="{{ route('cms.activity-logs.index') }}">Semua</a>@endcan
            </div>
            <div class="card-body p-0">
                @forelse ($aktivitas as $a)
                    <div class="px-3 py-2 border-bottom border-200">
                        <div class="fs-10"><span class="fw-semi-bold">{{ $a->causer?->name ?? 'Sistem' }}</span> · {{ $a->description }}</div>
                        <div class="fs-11 text-500">{{ $a->log_name }} · {{ $a->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="cms-empty"><span class="fas fa-history"></span>Tidak ada aktivitas untuk ditampilkan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('falcon/vendors/chart/chart.min.js') }}"></script>
<script>
    (function () {
        var rupiah = function (v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); };
        new Chart(document.getElementById('chart-kunjungan'), {
            type: 'line',
            data: {
                labels: @json(array_map(fn ($h) => \Illuminate\Support\Carbon::parse($h['tanggal'])->format('d/m'), $kunjungan['harian_30_hari'])),
                datasets: [
                    { label: 'Kunjungan', data: @json(array_column($kunjungan['harian_30_hari'], 'kunjungan')), borderColor: '#2c7be5', backgroundColor: 'rgba(44,123,229,.12)', fill: true, tension: .3 },
                    { label: 'Pengunjung', data: @json(array_column($kunjungan['harian_30_hari'], 'pengunjung')), borderColor: '#00a65a', tension: .3 },
                ],
            },
            options: { plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
        });
        @if ($ringkasan)
        new Chart(document.getElementById('chart-bidang'), {
            type: 'bar',
            data: {
                labels: @json(array_column($ringkasan['belanja_per_bidang'], 'label')),
                datasets: [
                    { label: 'Anggaran', data: @json(array_column($ringkasan['belanja_per_bidang'], 'anggaran')), backgroundColor: 'rgba(44,123,229,.35)' },
                    { label: 'Realisasi', data: @json(array_column($ringkasan['belanja_per_bidang'], 'realisasi')), backgroundColor: '#2c7be5' },
                ],
            },
            options: { indexAxis: 'y', plugins: { tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + rupiah(c.raw); } } } }, scales: { x: { ticks: { callback: function (v) { return (v / 1e6) + ' jt'; } } } } },
        });
        @endif
        @if ($idm->isNotEmpty())
        new Chart(document.getElementById('chart-idm'), {
            type: 'line',
            data: {
                labels: @json($idm->pluck('tahun')),
                datasets: [{ label: 'Skor IDM', data: @json($idm->pluck('skor_idm')->map(fn ($v) => (float) $v)), borderColor: '#1f8a70', backgroundColor: 'rgba(31,138,112,.15)', fill: true, tension: .3 }],
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { suggestedMin: .4, suggestedMax: 1 } } },
        });
        @endif
    })();
</script>
@endpush
