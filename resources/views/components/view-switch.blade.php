@props(['target','icon','label'])
<div role="group" class="btn-group mb-3" aria-label="Display options" data-view-switch="{{ $target }}" hidden>
    <button type="button" class="btn btn-outline-secondary" aria-controls="{{ $target }}" aria-pressed="true" value="cards"><i class="bi bi-{{ $icon }}"></i> {{ $label }}</button>
    <button type="button" class="btn btn-outline-secondary" aria-controls="{{ $target }}" aria-pressed="false" value="list"><i class="bi bi-list-ul"></i> List</button>
</div>
