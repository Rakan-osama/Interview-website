@props(['code', 'label', 'language' => null])
<div class="snippet" data-snippet>
    <div class="d-flex gap-2 align-items-center flex-wrap px-3 py-2">
        <span class="me-auto">{{ $label }}</span>
        <span role="status"></span>
        <button class="btn btn-sm btn-outline-light" data-copy type="button">Copy</button>
        @if(substr_count($code, "\n") >= 18)
            <button class="btn btn-sm btn-outline-light" data-expand aria-expanded="false" type="button">Expand</button>
        @endif
    </div>
    <pre tabindex="0" aria-label="{{ $label }}"><code data-code="{{ \App\Support\CodeLanguage::mode($language, $code) }}">{{ $code }}</code></pre>
</div>
