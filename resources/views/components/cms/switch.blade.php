{{-- hidden 0 dikirim lebih dulu agar switch mati tetap tersimpan sebagai false --}}
@props(['name', 'label', 'checked' => false, 'help' => null, 'col' => 'col-12', 'disabled' => false])
@php($id = 'f_'.$name)
<div class="{{ $col }} mb-3">
    @unless ($disabled)<input type="hidden" name="{{ $name }}" value="0">@endunless
    <div class="form-check form-switch mb-0">
        <input class="form-check-input" type="checkbox" role="switch" id="{{ $id }}" name="{{ $name }}" value="1" @checked((bool) old($name, $checked)) @disabled($disabled) {{ $attributes }}>
        <label class="form-check-label" for="{{ $id }}">{{ $label }}</label>
    </div>
    @error($name)<div class="text-danger fs-10">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
