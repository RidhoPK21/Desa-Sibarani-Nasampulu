@props(['name', 'label' => null, 'value' => null, 'required' => false, 'help' => null, 'rows' => 4, 'editor' => false, 'col' => 'col-12'])
@php($id = 'f_'.str_replace(['[', ']', '.'], '_', $name))
<div class="{{ $col }} mb-3">
    @if ($label)<label class="form-label {{ $required ? 'cms-required' : '' }}" for="{{ $id }}">{{ $label }}</label>@endif
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
        {{ $attributes->class(['form-control', 'js-editor' => $editor, 'is-invalid' => $errors->has($name)]) }}>{{ old($name, $value) }}</textarea>
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
