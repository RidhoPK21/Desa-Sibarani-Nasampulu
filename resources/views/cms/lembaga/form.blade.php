@extends('cms.layouts.app')
@php($editing = $item->exists)
@php($pengurus = old('pengurus', $editing ? $item->pengurus->map(fn ($p) => ['nama' => $p->nama, 'jabatan' => $p->jabatan])->all() : []))
@section('title', $editing ? 'Ubah Lembaga' : 'Tambah Lembaga')
@section('page-title', $editing ? 'Ubah Lembaga Desa' : 'Tambah Lembaga Desa')
@section('page-actions')
    <a href="{{ route('cms.lembaga.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.lembaga.update', $item) : route('cms.lembaga.store') }}" enctype="multipart/form-data" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body row">
                    <x-cms.input name="nama" label="Nama Lembaga" col="col-md-8" :value="$item->nama" required maxlength="255" />
                    <x-cms.input name="singkatan" label="Singkatan" col="col-md-4" :value="$item->singkatan" maxlength="30" />
                    <x-cms.select name="jenis" label="Jenis" col="col-md-6" :options="array_column(\App\Enums\JenisLembaga::options(), 'label', 'value')" :value="$item->jenis" required />
                    <x-cms.input name="dasar_hukum" label="Dasar Hukum" col="col-md-6" :value="$item->dasar_hukum" maxlength="255" />
                    <x-cms.textarea name="ringkasan" label="Ringkasan" :value="$item->ringkasan" rows="2" maxlength="500" />
                    <x-cms.textarea name="konten" label="Tugas & Fungsi" :value="$item->konten" editor />
                </div>
            </div>
            <div class="card" data-repeater="pengurus">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <div><h6 class="mb-0">Susunan Pengurus</h6><div class="fs-11 text-500">Urutan tampil mengikuti urutan baris.</div></div>
                    <button type="button" class="btn btn-falcon-success btn-sm" data-repeater-add><span class="fas fa-plus me-1"></span>Tambah Pengurus</button>
                </div>
                <div class="card-body p-0">
                    {{-- penanda agar daftar kosong tetap terkirim (menghapus semua pengurus) --}}
                    <input type="hidden" name="pengurus" value="">
                    <table class="table table-sm cms-table mb-0">
                        <thead><tr><th>Jabatan</th><th>Nama</th><th style="width:80px"></th></tr></thead>
                        <tbody data-repeater-body>
                        @foreach ($pengurus as $i => $p)
                            <tr data-repeater-row>
                                <td><input name="pengurus[{{ $i }}][jabatan]" value="{{ $p['jabatan'] ?? '' }}" class="form-control form-control-sm @error("pengurus.$i.jabatan") is-invalid @enderror" required maxlength="100"></td>
                                <td><input name="pengurus[{{ $i }}][nama]" value="{{ $p['nama'] ?? '' }}" class="form-control form-control-sm @error("pengurus.$i.nama") is-invalid @enderror" required maxlength="150"></td>
                                <td class="text-end"><button type="button" class="btn btn-link btn-sm p-1 js-up" title="Naikkan"><span class="fas fa-arrow-up"></span></button><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <template>
                        <tr data-repeater-row>
                            <td><input name="pengurus[__i__][jabatan]" class="form-control form-control-sm" required maxlength="100" placeholder="Ketua"></td>
                            <td><input name="pengurus[__i__][nama]" class="form-control form-control-sm" required maxlength="150"></td>
                            <td class="text-end"><button type="button" class="btn btn-link btn-sm p-1 js-up" title="Naikkan"><span class="fas fa-arrow-up"></span></button><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                        </tr>
                    </template>
                    <div class="cms-empty py-3" data-repeater-empty>Belum ada pengurus.</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Info</h6></div>
                <div class="card-body row">
                    <x-cms.input name="alamat" label="Alamat Sekretariat" :value="$item->alamat" maxlength="255" />
                    <x-cms.input name="kontak" label="Kontak" :value="$item->kontak" maxlength="30" />
                    <x-cms.input name="urutan" type="number" label="Urutan" :value="$item->urutan ?? 0" min="0" />
                    <x-cms.switch name="is_published" label="Tayangkan di website" :checked="$item->is_published ?? true" />
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Logo / Foto</h6></div>
                <div class="card-body row"><x-cms.image name="gambar" label="Gambar" :url="\App\Support\Uploads\FileStorage::url($item->gambar)" remove-name="hapus_gambar" /></div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.lembaga.index')" /></div>
</form>
@endsection
