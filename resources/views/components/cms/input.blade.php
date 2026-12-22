@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'required' => false, 'help' => null, 'col' => 'col-12'])
@php($id = 'f_'.str_replace(['[', ']', '.'], '_', $name))
@php($key = str_replace(['[', ']'], ['.', ''], $name))
<div class="{{ $col }} mb-3">
    @if ($label)<label class="form-label {{ $required ? 'cms-required' : '' }}" for="{{ $id }}">{{ $label }}</label>@endif
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($key, $value) }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($key)]) }} @required($required)>
    @error($key)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
