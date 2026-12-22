@extends('cms.layouts.app')
@section('title', 'Permohonan '.$item->nomor_registrasi)
@section('page-title', 'Permohonan '.$item->nomor_registrasi)
@section('page-subtitle', 'Diajukan '.$item->created_at->translatedFormat('d F Y H:i').' · batas jawab '.$item->batas_waktu->translatedFormat('d F Y'))
@section('page-actions')
    <a href="{{ route('cms.permohonan-informasi.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@php($warna = ['diterima' => 'danger', 'diproses' => 'warning', 'dikabulkan' => 'success', 'dikabulkan_sebagian' => 'info', 'ditolak' => 'secondary'])
@php($final = $item->status->isFinal())
@section('content')
@if ($item->isTerlambat())
    <div class="alert alert-danger py-2 fs-10"><span class="fas fa-exclamation-triangle me-1"></span>Permohonan ini telah melewati batas waktu jawaban.</div>
@endif
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom border-200">
                <h6 class="mb-0">Informasi yang Dimohon</h6>
                <span class="badge badge-subtle-{{ $warna[$item->status->value] }}">{{ $item->status->label() }}</span>
            </div>
            <div class="card-body fs-10">
                <h6 class="fs-10 text-600">Rincian informasi</h6>
                <p style="white-space: pre-line">{{ $item->rincian_informasi }}</p>
                <h6 class="fs-10 text-600">Tujuan penggunaan</h6>
                <p style="white-space: pre-line">{{ $item->tujuan_penggunaan }}</p>
                <dl class="row mb-0">
                    <dt class="col-sm-5">Cara memperoleh</dt><dd class="col-sm-7">{{ $item->cara_memperoleh->label() }}</dd>
                    <dt class="col-sm-5">Cara mendapatkan salinan</dt><dd class="col-sm-7 mb-0">{{ $item->cara_mendapatkan->label() }}</dd>
                </dl>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom border-200"><h6 class="mb-0">Pemohon</h6></div>
            <div class="card-body">
                <dl class="row mb-0 fs-10">
                    <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $item->nama }}</dd>
                    <dt class="col-sm-4">NIK</dt><dd class="col-sm-8 font-monospace">{{ $item->nomorIdentitasSamaran() }}</dd>
                    <dt class="col-sm-4">Pekerjaan</dt><dd class="col-sm-8">{{ $item->pekerjaan ?: '-' }}</dd>
                    <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $item->alamat }}</dd>
                    <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $item->telepon }}</dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $item->email ?: '-' }}</dd>
                    <dt class="col-sm-4">Diproses</dt><dd class="col-sm-8 mb-0">{{ $item->petugas?->name ?? '-' }}{{ $item->selesai_at ? ' · selesai '.$item->selesai_at->translatedFormat('d M Y H:i') : '' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header border-bottom border-200"><h6 class="mb-0">Tindak Lanjut</h6></div>
            <div class="card-body">
                @if ($item->lampiran_path)
                    <a href="{{ route('cms.permohonan-informasi.lampiran', $item) }}" class="btn btn-falcon-default btn-sm mb-3"><span class="fas fa-paperclip me-1"></span>{{ $item->lampiran_name }}</a>
                @endif
                @can('permohonan-informasi.update')
                    @if ($final)
                        <div class="alert alert-info fs-10 py-2 mb-0">Permohonan sudah diputus ({{ $item->status->label() }}) dan tidak dapat diubah lagi.</div>
                        @if ($item->jawaban)<p class="fs-10 mt-3 mb-0" style="white-space: pre-line">{{ $item->jawaban }}</p>@endif
                        @if ($item->alasan_penolakan)<p class="fs-10 mt-3 mb-0 text-danger" style="white-space: pre-line">{{ $item->alasan_penolakan }}</p>@endif
                    @else
                        <form method="POST" action="{{ route('cms.permohonan-informasi.update', $item) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <x-cms.select name="status" label="Status" :options="array_column(\App\Enums\StatusPermohonanInformasi::options(), 'label', 'value')" :value="$item->status" :placeholder="false" required />
                            <x-cms.textarea name="jawaban" label="Jawaban" :value="$item->jawaban" rows="5" help="Wajib bila dikabulkan (seluruh/sebagian)." />
                            <x-cms.textarea name="alasan_penolakan" label="Alasan penolakan" :value="$item->alasan_penolakan" rows="3" help="Wajib bila ditolak; sebutkan dasar pengecualian informasi." />
                            <div class="mb-3">
                                <label class="form-label" for="f_lampiran">Dokumen jawaban</label>
                                <input type="file" id="f_lampiran" name="lampiran" class="form-control @error('lampiran') is-invalid @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
                                @error('lampiran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Pemohon dapat mengunduhnya lewat tautan bertanda tangan dari halaman lacak.</div>
                            </div>
                            @unless ($item->diperpanjang)
                                <x-cms.switch name="perpanjang" label="Perpanjang batas waktu 7 hari kerja" help="Hanya bisa sekali." />
                            @endunless
                            <x-cms.textarea name="catatan_internal" label="Catatan internal" :value="$item->catatan_internal" rows="3" />
                            <button class="btn btn-success btn-sm"><span class="fas fa-save me-1"></span>Simpan</button>
                        </form>
                    @endif
                @else
                    <p class="fs-10 mb-0" style="white-space: pre-line">{{ $item->jawaban ?: 'Belum ada jawaban.' }}</p>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
