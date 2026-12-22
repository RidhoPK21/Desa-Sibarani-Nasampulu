@extends('cms.layouts.app')
@section('title', 'Profil Desa')
@section('page-title', 'Profil Desa')
@section('page-subtitle', 'Identitas, wilayah, visi misi, dan sambutan kepala desa')
@php($canEdit = auth()->user()->can('profil-desa.update'))

@section('content')
<form method="POST" action="{{ route('cms.profil-desa.update') }}" enctype="multipart/form-data" class="cms-form">
    @csrf @method('PUT')
    <fieldset @disabled(! $canEdit)>
    <ul class="nav nav-tabs mb-3" role="tablist">
        @foreach (['identitas' => 'Identitas', 'wilayah' => 'Wilayah', 'visi' => 'Sejarah & Visi Misi', 'sambutan' => 'Kepala Desa', 'media' => 'Gambar & Media Sosial'] as $tab => $label)
            <li class="nav-item"><a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-{{ $tab }}" role="tab">{{ $label }}</a></li>
        @endforeach
    </ul>
    <div class="card">
        <div class="card-body tab-content">
            <div class="tab-pane fade show active" id="tab-identitas" role="tabpanel">
                <div class="row">
                    <x-cms.input name="nama_desa" label="Nama Desa" col="col-md-6" :value="$item->nama_desa" required maxlength="150" />
                    <x-cms.input name="kode_desa" label="Kode Desa (Kemendagri)" col="col-md-6" :value="$item->kode_desa" maxlength="20" placeholder="12.12.04.2010" />
                    <x-cms.input name="kecamatan" label="Kecamatan" col="col-md-4" :value="$item->kecamatan" maxlength="100" />
                    <x-cms.input name="kabupaten" label="Kabupaten" col="col-md-4" :value="$item->kabupaten" maxlength="100" />
                    <x-cms.input name="provinsi" label="Provinsi" col="col-md-4" :value="$item->provinsi" maxlength="100" />
                    <x-cms.input name="alamat_kantor" label="Alamat Kantor Desa" col="col-md-8" :value="$item->alamat_kantor" maxlength="255" />
                    <x-cms.input name="kode_pos" label="Kode Pos" col="col-md-4" :value="$item->kode_pos" maxlength="10" inputmode="numeric" />
                    <x-cms.input name="telepon" label="Telepon" col="col-md-6" :value="$item->telepon" maxlength="30" />
                    <x-cms.input name="email" label="Email" type="email" col="col-md-6" :value="$item->email" maxlength="255" />
                </div>
            </div>
            <div class="tab-pane fade" id="tab-wilayah" role="tabpanel">
                <div class="row">
                    <x-cms.input name="luas_wilayah" label="Luas Wilayah (km²)" type="number" step="0.01" col="col-md-4" :value="$item->luas_wilayah" min="0" />
                    <x-cms.input name="latitude" label="Latitude" type="number" step="0.0000001" col="col-md-4" :value="$item->latitude" />
                    <x-cms.input name="longitude" label="Longitude" type="number" step="0.0000001" col="col-md-4" :value="$item->longitude" />
                    <x-cms.input name="batas_utara" label="Batas Utara" col="col-md-6" :value="$item->batas_utara" maxlength="255" />
                    <x-cms.input name="batas_selatan" label="Batas Selatan" col="col-md-6" :value="$item->batas_selatan" maxlength="255" />
                    <x-cms.input name="batas_timur" label="Batas Timur" col="col-md-6" :value="$item->batas_timur" maxlength="255" />
                    <x-cms.input name="batas_barat" label="Batas Barat" col="col-md-6" :value="$item->batas_barat" maxlength="255" />
                </div>
            </div>
            <div class="tab-pane fade" id="tab-visi" role="tabpanel">
                <div class="row">
                    <x-cms.textarea name="visi" label="Visi" :value="$item->visi" rows="3" maxlength="2000" />
                    <x-cms.textarea name="misi" label="Misi" :value="$item->misi" editor />
                    <x-cms.textarea name="sejarah" label="Sejarah Desa" :value="$item->sejarah" editor />
                </div>
            </div>
            <div class="tab-pane fade" id="tab-sambutan" role="tabpanel">
                <div class="row">
                    <div class="col-lg-8 row">
                        <x-cms.input name="nama_kepala_desa" label="Nama Kepala Desa" :value="$item->nama_kepala_desa" maxlength="150" />
                        <x-cms.textarea name="kata_sambutan" label="Kata Sambutan" :value="$item->kata_sambutan" editor />
                    </div>
                    <div class="col-lg-4">
                        <x-cms.image name="foto_kepala_desa" label="Foto Kepala Desa" :url="\App\Support\Uploads\FileStorage::url($item->foto_kepala_desa)" remove-name="hapus_gambar[]" remove-value="foto_kepala_desa" />
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="tab-media" role="tabpanel">
                <div class="row">
                    <x-cms.image name="logo" label="Logo Desa" col="col-md-4" :url="\App\Support\Uploads\FileStorage::url($item->logo)" remove-name="hapus_gambar[]" remove-value="logo" />
                    <x-cms.image name="gambar_struktur_organisasi" label="Bagan Struktur Organisasi" col="col-md-4" :url="\App\Support\Uploads\FileStorage::url($item->gambar_struktur_organisasi)" remove-name="hapus_gambar[]" remove-value="gambar_struktur_organisasi" />
                    <x-cms.image name="gambar_peta" label="Peta Wilayah" col="col-md-4" :url="\App\Support\Uploads\FileStorage::url($item->gambar_peta)" remove-name="hapus_gambar[]" remove-value="gambar_peta" />
                    <div class="col-12"><hr><h6 class="mb-3">Media Sosial</h6></div>
                    @foreach (\App\Http\Requests\Api\V1\Admin\ProfilDesaRequest::SOSMED as $sosmed)
                        <x-cms.input name="media_sosial[{{ $sosmed }}]" :label="ucfirst($sosmed === 'x' ? 'X (Twitter)' : $sosmed)" type="url" col="col-md-6" :value="$item->media_sosial[$sosmed] ?? null" placeholder="https://" maxlength="255" />
                    @endforeach
                </div>
            </div>
        </div>
        @if ($canEdit)
            <x-cms.form-footer :back="route('cms.dashboard')" label="Simpan Profil" />
        @endif
    </div>
    </fieldset>
    @if ($item->updated_at)
        <p class="fs-11 text-500 mt-2">Terakhir diperbarui {{ $item->updated_at->translatedFormat('d F Y H:i') }}</p>
    @endif
</form>
@endsection

@push('scripts')
<script>
    // buka tab yang berisi field error setelah validasi gagal
    (function () {
        var invalid = document.querySelector('.tab-pane .is-invalid');
        if (invalid) { bootstrap.Tab.getOrCreateInstance(document.querySelector('[href="#' + invalid.closest('.tab-pane').id + '"]')).show(); }
    })();
</script>
@endpush
