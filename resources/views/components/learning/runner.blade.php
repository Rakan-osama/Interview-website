@props(['language','code','label','expected'])
<div class="my-3" data-runner="{{ $language }}" data-expected="{{ $expected }}">
    <x-code-editor :editable="true" :language="$language" :label="$label" :code="$code" />
    <div class="d-flex gap-2 align-items-center flex-wrap my-2">
        <button type="button" class="btn btn-sm btn-primary" data-run hidden><i class="bi bi-play-fill"></i> Run Code</button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-stop hidden>Stop</button>
        <small class="muted">{{ $language === 'php' ? 'PHP 8.5 · Runs in this browser' : 'MariaDB · Read-only lab_sales' }}</small>
    </div>
    <div role="status" data-result class="small"></div>
    <pre class="output-panel preserve" data-output hidden></pre>
</div>
