@props(['label'])
<nav aria-label="{{ $label }}" {{ $attributes->class('workspace-tabs') }}>{{ $slot }}</nav>
