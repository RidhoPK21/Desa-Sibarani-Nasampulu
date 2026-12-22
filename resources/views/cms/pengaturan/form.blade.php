@extends('cms.layouts.app')
@section('title', 'Pengaturan Situs')
@section('page-title', 'Pengaturan Situs')
@section('page-subtitle', 'Jam layanan kantor desa, kontak penting, tautan terkait, dan teks berjalan di website.')

@php($bisaUbah = auth()->user()->can('pengaturan.update'))
@php($jam = collect(old('jam_layanan', $item->jam_layanan ?? []))->keyBy('hari'))
@php($kontak = old('kontak_penting', $item->kontak_penting ?? []))
@php($tautan = old('tautan_terkait', $item->tautan_terkait ?? []))
@section('content')
<form method="POST" action="{{ route('cms.pengaturan.update') }}" class="cms-form">
    @csrf @method('PUT')
    <fieldset @disabled(! $bisaUbah)>
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Jam Layanan Kantor Desa</h6><div class="fs-11 text-500">Kosongkan jam untuk hari libur.</div></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Hari</th><th>Buka</th><th>Tutup</th></tr></thead>
                        <tbody>
                        @foreach ($hari as $i => $h)
                            <tr>
                                <td class="align-middle text-capitalize fw-semi-bold">{{ $h }}<input type="hidden" name="jam_layanan[{{ $i }}][hari]" value="{{ $h }}"></td>
                                <td><input type="time" name="jam_layanan[{{ $i }}][buka]" value="{{ $jam[$h]['buka'] ?? '' }}" class="form-control form-control-sm @error("jam_layanan.$i.buka") is-invalid @enderror"></td>
                                <td><input type="time" name="jam_layanan[{{ $i }}][tutup]" value="{{ $jam[$h]['tutup'] ?? '' }}" class="form-control form-control-sm @error("jam_layanan.$i.tutup") is-invalid @enderror">
                                    @error("jam_layanan.$i.tutup")<div class="invalid-feedback">{{ $message }}</div>@enderror</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Tampilan</h6></div>
                <div class="card-body row">
                    <x-cms.textarea name="teks_berjalan" label="Teks Berjalan" :value="$item->teks_berjalan" rows="2" maxlength="500" help="Pengumuman singkat di bagian atas website. Kosongkan untuk menyembunyikan." />
                    <x-cms.switch name="tampilkan_statistik_kunjungan" label="Tampilkan statistik pengunjung di website" :checked="$item->tampilkan_statistik_kunjungan" />
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card mb-3" data-repeater="kontak_penting">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Kontak Penting</h6>
                    <button type="button" class="btn btn-falcon-success btn-sm" data-repeater-add><span class="fas fa-plus me-1"></span>Tambah</button>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm cms-table mb-0">
                        <thead><tr><th>Nama Layanan</th><th style="width:170px">Nomor</th><th>Keterangan</th><th style="width:80px"></th></tr></thead>
                        <tbody data-repeater-body>
                        @foreach ($kontak as $i => $k)
                            <tr data-repeater-row>
                                <td><input name="kontak_penting[{{ $i }}][nama]" value="{{ $k['nama'] ?? '' }}" class="form-control form-control-sm @error("kontak_penting.$i.nama") is-invalid @enderror" maxlength="100"></td>
                                <td><input name="kontak_penting[{{ $i }}][nomor]" value="{{ $k['nomor'] ?? '' }}" class="form-control form-control-sm @error("kontak_penting.$i.nomor") is-invalid @enderror" maxlength="30"></td>
                                <td><input name="kontak_penting[{{ $i }}][keterangan]" value="{{ $k['keterangan'] ?? '' }}" class="form-control form-control-sm" maxlength="100"></td>
                                <td class="text-end"><button type="button" class="btn btn-link btn-sm p-1 js-up"><span class="fas fa-arrow-up"></span></button><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <template>
                        <tr data-repeater-row>
                            <td><input name="kontak_penting[__i__][nama]" class="form-control form-control-sm" maxlength="100" placeholder="Puskesmas"></td>
                            <td><input name="kontak_penting[__i__][nomor]" class="form-control form-control-sm" maxlength="30" placeholder="0632-xxxxxx"></td>
                            <td><input name="kontak_penting[__i__][keterangan]" class="form-control form-control-sm" maxlength="100"></td>
                            <td class="text-end"><button type="button" class="btn btn-link btn-sm p-1 js-up"><span class="fas fa-arrow-up"></span></button><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                        </tr>
                    </template>
                    <div class="cms-empty py-3" data-repeater-empty>Belum ada kontak.</div>
                </div>
            </div>
            <div class="card" data-repeater="tautan_terkait">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Tautan Terkait</h6>
                    <button type="button" class="btn btn-falcon-success btn-sm" data-repeater-add><span class="fas fa-plus me-1"></span>Tambah</button>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm cms-table mb-0">
                        <thead><tr><th style="width:35%">Label</th><th>URL</th><th style="width:80px"></th></tr></thead>
                        <tbody data-repeater-body>
                        @foreach ($tautan as $i => $t)
                            <tr data-repeater-row>
                                <td><input name="tautan_terkait[{{ $i }}][label]" value="{{ $t['label'] ?? '' }}" class="form-control form-control-sm @error("tautan_terkait.$i.label") is-invalid @enderror" maxlength="100"></td>
                                <td><input name="tautan_terkait[{{ $i }}][url]" value="{{ $t['url'] ?? '' }}" type="url" class="form-control form-control-sm @error("tautan_terkait.$i.url") is-invalid @enderror" maxlength="255"></td>
                                <td class="text-end"><button type="button" class="btn btn-link btn-sm p-1 js-up"><span class="fas fa-arrow-up"></span></button><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <template>
                        <tr data-repeater-row>
                            <td><input name="tautan_terkait[__i__][label]" class="form-control form-control-sm" maxlength="100"></td>
                            <td><input name="tautan_terkait[__i__][url]" type="url" class="form-control form-control-sm" maxlength="255" placeholder="https://"></td>
                            <td class="text-end"><button type="button" class="btn btn-link btn-sm p-1 js-up"><span class="fas fa-arrow-up"></span></button><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                        </tr>
                    </template>
                    <div class="cms-empty py-3" data-repeater-empty>Belum ada tautan.</div>
                </div>
            </div>
        </div>
    </div>
    </fieldset>
    @if ($bisaUbah)<div class="card mt-3"><x-cms.form-footer :back="route('cms.dashboard')" /></div>@endif
</form>
@endsection
