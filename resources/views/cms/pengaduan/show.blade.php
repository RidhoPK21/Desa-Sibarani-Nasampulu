@extends('cms.layouts.app')
@section('title', 'Pengaduan '.$item->nomor_tiket)
@section('page-title', $item->judul)
@section('page-subtitle', 'Tiket '.$item->nomor_tiket.' · masuk '.$item->created_at->translatedFormat('d F Y H:i'))
@section('page-actions')
    <a href="{{ route('cms.pengaduan.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@php($warna = ['baru' => 'danger', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'secondary'])
@php($final = $item->status->isFinal())
@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom border-200">
                <h6 class="mb-0">Isi Pengaduan</h6>
                <span class="badge badge-subtle-{{ $warna[$item->status->value] }}">{{ $item->status->label() }}</span>
            </div>
            <div class="card-body">
                <div class="mb-3 fs-10 text-700">
                    <span class="badge badge-subtle-info me-2">{{ $item->kategori->label() }}</span>
                    @if ($item->lokasi)<span class="fas fa-map-marker-alt me-1"></span>{{ $item->lokasi }}@endif
                </div>
                <p class="mb-0" style="white-space: pre-line">{{ $item->isi }}</p>
                @if ($item->lampiran_path)
                    <hr>
                    <a href="{{ route('cms.pengaduan.lampiran', $item) }}" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-paperclip me-1"></span>{{ $item->lampiran_name }} ({{ number_format($item->lampiran_size / 1024, 0, ',', '.') }} KB)
                    </a>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom border-200"><h6 class="mb-0">Pelapor</h6></div>
            <div class="card-body">
                <dl class="row mb-0 fs-10">
                    <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $item->nama }}</dd>
                    <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8"><a href="https://wa.me/{{ preg_replace('/^0/', '62', $item->telepon) }}" target="_blank" rel="noopener">{{ $item->telepon }}</a></dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $item->email ?: '-' }}</dd>
                    <dt class="col-sm-4">Ditangani</dt><dd class="col-sm-8">{{ $item->petugas?->name ?? '-' }}{{ $item->ditanggapi_at ? ' · '.$item->ditanggapi_at->translatedFormat('d M Y H:i') : '' }}</dd>
                    <dt class="col-sm-4">Selesai</dt><dd class="col-sm-8 mb-0">{{ $item->selesai_at?->translatedFormat('d M Y H:i') ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header border-bottom border-200"><h6 class="mb-0">Tanggapan</h6></div>
            <div class="card-body">
                @can('pengaduan.update')
                    @if ($final)<div class="alert alert-info fs-10 py-2">Status sudah final. Tanggapan masih bisa diperbaiki, tetapi status tidak bisa dibuka kembali.</div>@endif
                    <form method="POST" action="{{ route('cms.pengaduan.update', $item) }}">
                        @csrf @method('PUT')
                        <x-cms.select name="status" label="Status" :options="$final ? [$item->status->value => $item->status->label()] : array_column(\App\Enums\StatusPengaduan::options(), 'label', 'value')" :value="$item->status" :placeholder="false" required />
                        <x-cms.select name="kategori" label="Kategori" :options="array_column(\App\Enums\KategoriPengaduan::options(), 'label', 'value')" :value="$item->kategori" :placeholder="false" />
                        <x-cms.textarea name="tanggapan" label="Tanggapan untuk warga" :value="$item->tanggapan" rows="5" help="Tampil di halaman lacak pengaduan. Wajib diisi bila status selesai/ditolak." />
                        <x-cms.textarea name="catatan_internal" label="Catatan internal" :value="$item->catatan_internal" rows="3" help="Hanya terlihat oleh petugas." />
                        <button class="btn btn-success btn-sm"><span class="fas fa-save me-1"></span>Simpan</button>
                    </form>
                @else
                    <p class="fs-10 mb-0" style="white-space: pre-line">{{ $item->tanggapan ?: 'Belum ada tanggapan.' }}</p>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
