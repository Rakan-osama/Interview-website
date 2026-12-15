@props(['name', 'label', 'type' => 'text'])
<label class="form-label" for="{{ $name }}">{{ $label }}</label>
<input id="{{ $name }}" @error($name) aria-invalid="true" @enderror name="{{ $name }}" type="{{ $type }}" {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>
