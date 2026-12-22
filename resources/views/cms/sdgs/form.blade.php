@extends('cms.layouts.app')
@section('title', 'Skor SDGs Desa '.$detail['tahun'])
@section('page-title', 'Skor SDGs Desa '.$detail['tahun'])
@section('page-subtitle', 'Isi skor 0–100. Kosongkan tujuan yang belum dinilai.')
@section('page-actions')
    <a href="{{ route('cms.sdgs.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('cms.sdgs.update', $detail['tahun']) }}" class="cms-form">
    @csrf @method('PUT')
    <div class="card">
        <div class="card-body">
            @error('skor')<div class="alert alert-danger py-2 fs-10">{{ $message }}</div>@enderror
            <div class="row g-3">
                @foreach ($detail['tujuan'] as $t)
                    <div class="col-md-6 col-xl-4">
                        <label class="form-label fs-10" for="skor_{{ $t['tujuan'] }}"><span class="badge bg-primary me-1">{{ $t['tujuan'] }}</span>{{ $t['nama'] }}</label>
                        <input type="number" step="0.01" min="0" max="100" id="skor_{{ $t['tujuan'] }}" name="skor[{{ $t['tujuan'] }}]"
                               value="{{ old('skor.'.$t['tujuan'], $t['skor']) }}" class="form-control form-control-sm @error('skor.'.$t['tujuan']) is-invalid @enderror">
                        @error('skor.'.$t['tujuan'])<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </div>
        </div>
        <x-cms.form-footer :back="route('cms.sdgs.index')" />
    </div>
</form>
@endsection
