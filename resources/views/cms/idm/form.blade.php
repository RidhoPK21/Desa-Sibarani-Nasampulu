@extends('cms.layouts.app')
@php($editing = $item->exists)
@section('title', $editing ? 'Ubah IDM' : 'Tambah IDM')
@section('page-title', $editing ? 'Ubah Data IDM '.$item->tahun : 'Tambah Data IDM')
@section('page-actions')
    <a href="{{ route('cms.idm.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.idm.update', $item) : route('cms.idm.store') }}" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-body row">
            <div class="col-lg-8 row">
                <x-cms.input name="tahun" label="Tahun" type="number" col="col-md-3" :value="$item->tahun ?? now()->year" required min="2015" :max="now()->year + 1" />
                <div class="col-md-9"></div>
                @foreach (['skor_iks' => 'Indeks Ketahanan Sosial (IKS)', 'skor_ike' => 'Indeks Ketahanan Ekonomi (IKE)', 'skor_ikl' => 'Indeks Ketahanan Lingkungan (IKL)'] as $f => $l)
                    <x-cms.input :name="$f" :label="$l" type="number" step="0.0001" min="0" max="1" col="col-md-4" :value="$item->{$f}" required class="js-skor" />
                @endforeach
                <x-cms.textarea name="keterangan" label="Keterangan" :value="$item->keterangan" rows="3" maxlength="2000" />
            </div>
            <div class="col-lg-4">
                <div class="border rounded-3 p-3 text-center bg-body-tertiary">
                    <div class="fs-10 text-600">Perkiraan Skor IDM</div>
                    <div class="fs-4 fw-bold" id="preview-skor">–</div>
                    <div id="preview-status" class="badge badge-subtle-primary">–</div>
                    <hr>
                    <div class="fs-11 text-500 text-start">
                        Mandiri &gt; 0,8155 · Maju &gt; 0,7072 · Berkembang &gt; 0,5989 · Tertinggal &gt; 0,4907 · Sangat Tertinggal ≤ 0,4907
                    </div>
                </div>
            </div>
        </div>
        <x-cms.form-footer :back="route('cms.idm.index')" />
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var inputs = document.querySelectorAll('.js-skor');
        function hitung() {
            var vals = [].map.call(inputs, function (i) { return parseFloat(i.value); });
            if (vals.some(isNaN)) { return; }
            var skor = (vals[0] + vals[1] + vals[2]) / 3;
            var status = skor > .8155 ? 'Mandiri' : skor > .7072 ? 'Maju' : skor > .5989 ? 'Berkembang' : skor > .4907 ? 'Tertinggal' : 'Sangat Tertinggal';
            document.getElementById('preview-skor').textContent = skor.toFixed(4).replace('.', ',');
            document.getElementById('preview-status').textContent = status;
        }
        inputs.forEach(function (i) { i.addEventListener('input', hitung); });
        hitung();
    })();
</script>
@endpush
