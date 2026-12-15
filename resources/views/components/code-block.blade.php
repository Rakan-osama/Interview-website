@props(['code', 'label', 'language' => null, 'filename' => null, 'scratch' => false])
@include('snippet-assets')
@php($syntax = \App\Support\CodeLanguage::name($language,$code))
<div class="snippet" data-snippet data-language="{{ $syntax }}">
    <div class="code-tools">
        <button type="button" data-copy aria-label="Copy code" title="Copy code"><i class="bi bi-copy" aria-hidden="true"></i><span class="visually-hidden">Copy</span></button>
        <span>{{ strtoupper($syntax) }}</span>
        <span role="status" class="small"></span>
        @if($scratch)<button type="button" data-edit-copy aria-pressed="false">Edit</button>@endif
        <span class="ms-auto text-truncate">{{ $filename ?? $label }}</span>
        @if(substr_count($code, "\n") >= 18)
            <button data-expand aria-expanded="false" type="button">Expand</button>
        @endif
        <button type="button" data-full aria-label="Fullscreen code" title="Fullscreen code" aria-pressed="false"><i class="bi bi-arrows-fullscreen"></i></button>
    </div>
    <pre tabindex="0" aria-label="{{ $label }}"><code data-code="{{ \App\Support\CodeLanguage::mode($language, $code) }}">{{ $code }}</code></pre>
    @if($scratch)
        <div hidden class="scratch">
            <p class="small px-3 pt-2">Local copy · Output refers to the original code.</p>
            <x-code-editor :editable="true" :language="$language" :label="$label" :code="$code" />
        </div>
    @endif
</div>
