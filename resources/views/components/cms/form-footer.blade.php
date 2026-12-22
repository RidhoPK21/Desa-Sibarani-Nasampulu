@props(['back', 'label' => 'Simpan'])
<div class="card-footer cms-sticky-actions d-flex justify-content-end gap-2">
    <a href="{{ $back }}" class="btn btn-falcon-default btn-sm">Batal</a>
    <button type="submit" class="btn btn-primary btn-sm"><span class="fas fa-save me-1"></span>{{ $label }}</button>
</div>
