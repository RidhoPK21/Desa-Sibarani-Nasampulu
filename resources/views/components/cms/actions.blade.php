{{-- tombol aksi baris tabel: ubah + hapus sesuai permission --}}
@props(['edit' => null, 'delete' => null, 'deleteText' => null])
<div class="d-inline-flex gap-1">
    {{ $slot }}
    @if ($edit)
        <a href="{{ $edit }}" class="btn btn-falcon-default btn-sm" title="Ubah" data-bs-toggle="tooltip"><span class="fas fa-pen"></span></a>
    @endif
    @if ($delete)
        <button type="button" class="btn btn-falcon-danger btn-sm" title="Hapus" data-bs-toggle="tooltip" data-delete="{{ $delete }}" @if ($deleteText) data-text="{{ $deleteText }}" @endif><span class="fas fa-trash-alt"></span></button>
    @endif
</div>
