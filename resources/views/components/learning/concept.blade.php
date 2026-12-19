@props(['objective' => null])
<section id="concept" class="concept-panel">
    @if(filled($objective))
        <div class="lesson-objective">
            <i class="bi bi-bullseye" aria-hidden="true"></i>
            <div><strong>Learning goal</strong>{{ $objective }}</div>
        </div>
    @endif
    <h2>Key concept</h2>
    {{ $slot }}
</section>
