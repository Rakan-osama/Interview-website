@props(['label','value','tone','icon','href'])
<a class="stat tone-{{ $tone }}" href="{{ $href }}">
    <i aria-hidden="true" class="bi bi-{{ $icon }}"></i>
    <span>{{ $label }}</span><strong>{{ $value }}</strong>
</a>
