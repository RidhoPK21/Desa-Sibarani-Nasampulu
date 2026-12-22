@extends('cms.layouts.app')
@php
    $editing = $item->exists;
    $rows = old('statistik', $statistik);
    $kategoriOptions = collect(\App\Enums\KategoriStatistik::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp
@section('title', $editing ? 'Ubah Dusun' : 'Tambah Dusun')
@section('page-title', $editing ? 'Ubah Dusun '.$item->nama : 'Tambah Dusun')
@section('page-actions')
    <a href="{{ route('cms.dusun.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.dusun.update', $item) : route('cms.dusun.store') }}" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card mb-3">
        <div class="card-header bg-body-tertiary"><h6 class="mb-0">Data Dusun</h6></div>
        <div class="card-body row">
            <x-cms.input name="kode" label="Kode" col="col-md-2" :value="$item->kode" required maxlength="10" placeholder="D01" />
            <x-cms.input name="nama" label="Nama Dusun" col="col-md-5" :value="$item->nama" required maxlength="100" />
            <x-cms.input name="kepala_dusun" label="Kepala Dusun" col="col-md-5" :value="$item->kepala_dusun" maxlength="150" />
            <x-cms.input name="jumlah_kk" label="Jumlah KK" type="number" col="col-md-4" :value="$item->jumlah_kk ?? 0" min="0" />
            <x-cms.input name="penduduk_laki" label="Penduduk Laki-laki" type="number" col="col-md-4" :value="$item->penduduk_laki ?? 0" min="0" />
            <x-cms.input name="penduduk_perempuan" label="Penduduk Perempuan" type="number" col="col-md-4" :value="$item->penduduk_perempuan ?? 0" min="0" />
            <x-cms.input name="wajib_pilih_laki" label="Wajib Pilih Laki-laki" type="number" col="col-md-4" :value="$item->wajib_pilih_laki ?? 0" min="0" help="Usia ≥ 17 tahun atau sudah kawin." />
            <x-cms.input name="wajib_pilih_perempuan" label="Wajib Pilih Perempuan" type="number" col="col-md-4" :value="$item->wajib_pilih_perempuan ?? 0" min="0" />
            <x-cms.input name="penduduk_sementara" label="Penduduk Sementara" type="number" col="col-md-4" :value="$item->penduduk_sementara ?? 0" min="0" help="Bukan KTP desa, tinggal sementara." />
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
            <div><h6 class="mb-0">Statistik Penduduk</h6><div class="fs-11 text-500">Agama, pendidikan, pekerjaan, usia, perkawinan, golongan darah, kewarganegaraan. Label dalam satu kategori tidak boleh sama.</div></div>
            <button type="button" class="btn btn-falcon-success btn-sm" id="add-stat"><span class="fas fa-plus me-1"></span>Tambah Baris</button>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm cms-table mb-0">
                <thead><tr><th style="width:220px">Kategori</th><th>Label</th><th style="width:160px">Jumlah</th><th style="width:40px"></th></tr></thead>
                <tbody id="stat-rows">
                @foreach ($rows as $i => $row)
                    <tr>
                        <td><select name="statistik[{{ $i }}][kategori]" class="form-select form-select-sm @error("statistik.$i.kategori") is-invalid @enderror" required>
                            @foreach ($kategoriOptions as $v => $l)<option value="{{ $v }}" @selected(($row['kategori'] ?? '') === $v)>{{ $l }}</option>@endforeach
                        </select></td>
                        <td><input name="statistik[{{ $i }}][label]" value="{{ $row['label'] ?? '' }}" class="form-control form-control-sm @error("statistik.$i.label") is-invalid @enderror" required maxlength="100">
                            @error("statistik.$i.label")<div class="invalid-feedback">{{ $message }}</div>@enderror</td>
                        <td><input name="statistik[{{ $i }}][jumlah]" value="{{ $row['jumlah'] ?? 0 }}" type="number" min="0" class="form-control form-control-sm text-end" required></td>
                        <td><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <template id="stat-template">
                <tr>
                    <td><select name="statistik[__i__][kategori]" class="form-select form-select-sm" required>
                        @foreach ($kategoriOptions as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach
                    </select></td>
                    <td><input name="statistik[__i__][label]" class="form-control form-control-sm" required maxlength="100"></td>
                    <td><input name="statistik[__i__][jumlah]" value="0" type="number" min="0" class="form-control form-control-sm text-end" required></td>
                    <td><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove"><span class="fas fa-times"></span></button></td>
                </tr>
            </template>
            <div class="cms-empty py-3 {{ count($rows) ? 'd-none' : '' }}" id="stat-empty">Belum ada statistik. Klik "Tambah Baris".</div>
        </div>
        <x-cms.form-footer :back="route('cms.dusun.index')" />
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var tbody = document.getElementById('stat-rows');
        var tpl = document.getElementById('stat-template').innerHTML;
        function reindex() {
            tbody.querySelectorAll('tr').forEach(function (tr, i) {
                tr.querySelectorAll('[name]').forEach(function (el) { el.name = el.name.replace(/statistik\[(\d+|__i__)\]/, 'statistik[' + i + ']'); });
            });
            document.getElementById('stat-empty').classList.toggle('d-none', tbody.children.length > 0);
        }
        document.getElementById('add-stat').addEventListener('click', function () {
            var last = tbody.querySelector('tr:last-child select');
            tbody.insertAdjacentHTML('beforeend', tpl);
            if (last) { tbody.querySelector('tr:last-child select').value = last.value; }
            reindex();
            tbody.querySelector('tr:last-child input').focus();
        });
        tbody.addEventListener('click', function (e) {
            var b = e.target.closest('.js-remove');
            if (b) { b.closest('tr').remove(); reindex(); }
        });
    })();
</script>
@endpush
