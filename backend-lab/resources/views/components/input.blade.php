@props(['name', 'label', 'type' => 'text'])
<label class="form-label" for="{{ $name }}">{{ $label }}</label>
<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>
