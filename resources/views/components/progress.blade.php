@props(['label','percent'])
<progress {{ $attributes->class('completion') }} aria-label="{{ $label }}" value="{{ $percent }}" max="100">{{ $percent }}%</progress>
