{{-- options: [value => label] --}}
@props(['name', 'label' => null, 'options' => [], 'value' => null, 'required' => false, 'help' => null, 'placeholder' => '— Pilih —', 'col' => 'col-12', 'search' => false])
@php($id = 'f_'.str_replace(['[', ']', '.'], '_', $name))
@php($current = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value))
<div class="{{ $col }} mb-3">
    @if ($label)<label class="form-label {{ $required ? 'cms-required' : '' }}" for="{{ $id }}">{{ $label }}</label>@endif
    <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->class(['form-select', 'js-select2' => $search, 'is-invalid' => $errors->has($name)]) }} @required($required)>
        @if ($placeholder !== false)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $val => $text)
            <option value="{{ $val }}" @selected($current === (string) $val)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
