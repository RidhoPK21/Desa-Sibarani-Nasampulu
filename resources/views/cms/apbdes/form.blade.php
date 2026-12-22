@extends('cms.layouts.app')
@php
    $titles = ['store' => 'APBDes Baru', 'update' => 'Koreksi APBDes '.$item->tahun, 'revise' => 'APBDes Perubahan '.$item->tahun];
    $action = match ($mode) {
        'store' => route('cms.apbdes.store'),
        'update' => route('cms.apbdes.update', $item),
        'revise' => route('cms.apbdes.revise', $item),
    };
    $rows = old('items', $items ?: [['jenis' => 'pendapatan', 'bidang' => null, 'uraian' => '', 'anggaran' => '', 'realisasi' => '']]);
    $jenisOptions = collect(\App\Enums\JenisAnggaran::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    $bidangOptions = collect(\App\Enums\BidangBelanja::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp
@section('title', $titles[$mode])
@section('page-title', $titles[$mode])
@section('page-subtitle', match ($mode) {
    'store' => 'Buat APBDes murni untuk tahun anggaran baru.',
    'update' => 'Koreksi salah input atau isi realisasi pada versi yang sama. Untuk perubahan anggaran resmi gunakan "Buat Perubahan".',
    'revise' => 'Menerbitkan versi baru (Perda Perubahan). Versi lama tetap tersimpan sebagai arsip.',
})
@section('page-actions')
    <a href="{{ $item->exists ? route('cms.apbdes.show', $item) : route('cms.apbdes.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $action }}" class="cms-form" id="apbdes-form">
    @csrf
    @if ($mode === 'update') @method('PUT') @endif
    <div class="card mb-3">
        <div class="card-body row">
            @if ($mode === 'store')
                <x-cms.input name="tahun" label="Tahun Anggaran" type="number" col="col-md-3" :value="now()->year" required min="2000" :max="now()->year + 2" />
            @else
                <div class="col-md-3 mb-3"><label class="form-label">Tahun Anggaran</label><input class="form-control" value="{{ $item->tahun }}" disabled></div>
            @endif
            <x-cms.input name="keterangan" :label="$mode === 'revise' ? 'Alasan Perubahan' : 'Keterangan'" col="col-md-9" :value="$mode === 'revise' ? null : $item->keterangan" :required="$mode === 'revise'" maxlength="2000" placeholder="{{ $mode === 'revise' ? 'cth. Penyesuaian Dana Desa sesuai Perpres' : 'Opsional' }}" />
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Rincian Anggaran</h6>
            <button type="button" class="btn btn-falcon-success btn-sm" id="add-row"><span class="fas fa-plus me-1"></span>Tambah Baris</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive scrollbar">
                <table class="table table-sm cms-table mb-0">
                    <thead><tr><th style="width:180px">Jenis</th><th style="width:220px">Bidang (belanja)</th><th>Uraian</th><th style="width:170px">Anggaran (Rp)</th><th style="width:170px">Realisasi (Rp)</th><th style="width:40px"></th></tr></thead>
                    <tbody id="rows">
                    @foreach ($rows as $i => $row)
                        @php($jenis = $row['jenis'] instanceof \BackedEnum ? $row['jenis']->value : $row['jenis'])
                        @php($bidang = ($row['bidang'] ?? null) instanceof \BackedEnum ? $row['bidang']->value : ($row['bidang'] ?? null))
                        <tr class="cms-repeater-row">
                            <td><select name="items[{{ $i }}][jenis]" class="form-select form-select-sm js-jenis @error("items.$i.jenis") is-invalid @enderror" required>
                                @foreach ($jenisOptions as $v => $l)<option value="{{ $v }}" @selected($jenis === $v)>{{ $l }}</option>@endforeach
                            </select></td>
                            <td><select name="items[{{ $i }}][bidang]" class="form-select form-select-sm js-bidang @error("items.$i.bidang") is-invalid @enderror">
                                <option value="">—</option>
                                @foreach ($bidangOptions as $v => $l)<option value="{{ $v }}" @selected($bidang === $v)>{{ $l }}</option>@endforeach
                            </select></td>
                            <td><input name="items[{{ $i }}][uraian]" value="{{ $row['uraian'] ?? '' }}" class="form-control form-control-sm @error("items.$i.uraian") is-invalid @enderror" required maxlength="255"></td>
                            <td><input name="items[{{ $i }}][anggaran]" value="{{ $row['anggaran'] ?? '' }}" type="number" step="0.01" min="0" class="form-control form-control-sm text-end js-num @error("items.$i.anggaran") is-invalid @enderror" required></td>
                            <td><input name="items[{{ $i }}][realisasi]" value="{{ $row['realisasi'] ?? '' }}" type="number" step="0.01" min="0" class="form-control form-control-sm text-end js-num @error("items.$i.realisasi") is-invalid @enderror"></td>
                            <td><button type="button" class="btn btn-link text-danger btn-sm p-1 js-remove" title="Hapus baris"><span class="fas fa-times"></span></button></td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="bg-body-tertiary fs-10" id="totals"></tfoot>
                </table>
            </div>
        </div>
        <x-cms.form-footer :back="$item->exists ? route('cms.apbdes.show', $item) : route('cms.apbdes.index')" :label="$mode === 'revise' ? 'Terbitkan Perubahan' : 'Simpan'" />
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var tbody = document.getElementById('rows');
        var labels = @json($jenisOptions);
        var rupiah = function (v) { return 'Rp ' + Math.round(v).toLocaleString('id-ID'); };

        function reindex() {
            tbody.querySelectorAll('tr').forEach(function (tr, i) {
                tr.querySelectorAll('[name]').forEach(function (el) { el.name = el.name.replace(/items\[\d+\]/, 'items[' + i + ']'); });
            });
        }
        function toggleBidang(tr) {
            var belanja = tr.querySelector('.js-jenis').value === 'belanja';
            var bidang = tr.querySelector('.js-bidang');
            bidang.disabled = !belanja;
            bidang.required = belanja;
            if (!belanja) { bidang.value = ''; }
        }
        function totals() {
            var sum = {};
            tbody.querySelectorAll('tr').forEach(function (tr) {
                var j = tr.querySelector('.js-jenis').value;
                var nums = tr.querySelectorAll('.js-num');
                sum[j] = sum[j] || [0, 0];
                sum[j][0] += parseFloat(nums[0].value) || 0;
                sum[j][1] += parseFloat(nums[1].value) || 0;
            });
            var html = '';
            Object.keys(labels).forEach(function (j) {
                if (!sum[j]) { return; }
                html += '<tr><td colspan="3" class="text-end fw-semi-bold">Total ' + labels[j] + '</td><td class="text-end">' + rupiah(sum[j][0]) + '</td><td class="text-end">' + rupiah(sum[j][1]) + '</td><td></td></tr>';
            });
            var p = sum.pendapatan || [0, 0], b = sum.belanja || [0, 0];
            var s = p[0] - b[0];
            html += '<tr><td colspan="3" class="text-end fw-bold">Surplus / Defisit</td><td class="text-end fw-bold ' + (s < 0 ? 'text-danger' : 'text-success') + '">' + rupiah(s) + '</td><td colspan="2"></td></tr>';
            document.getElementById('totals').innerHTML = html;
        }

        document.getElementById('add-row').addEventListener('click', function () {
            var last = tbody.querySelector('tr:last-child');
            var clone = last.cloneNode(true);
            clone.querySelectorAll('input').forEach(function (i) { i.value = ''; i.classList.remove('is-invalid'); });
            clone.querySelectorAll('select').forEach(function (s) { s.classList.remove('is-invalid'); });
            clone.querySelector('.js-jenis').value = last.querySelector('.js-jenis').value;
            tbody.appendChild(clone);
            reindex(); toggleBidang(clone); totals();
            clone.querySelector('input').focus();
        });
        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('.js-remove');
            if (!btn) { return; }
            if (tbody.querySelectorAll('tr').length === 1) { return; }
            btn.closest('tr').remove();
            reindex(); totals();
        });
        tbody.addEventListener('change', function (e) {
            if (e.target.classList.contains('js-jenis')) { toggleBidang(e.target.closest('tr')); }
            totals();
        });
        tbody.addEventListener('input', totals);
        tbody.querySelectorAll('tr').forEach(toggleBidang);
        totals();
    })();
</script>
@endpush
