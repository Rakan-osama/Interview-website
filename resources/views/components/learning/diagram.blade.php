@props(['name','caption'])
<figure>
    <img class="lesson-diagram" src="/assets/diagrams/{{ $name }}.svg" alt="{{ $caption }}">
    <figcaption class="muted mt-2">{{ $caption }}</figcaption>
</figure>
