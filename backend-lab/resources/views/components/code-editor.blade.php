@props(['language' => 'php', 'label', 'code' => '', 'editable' => false])
@include('editor-assets')
<div class="code-editor" data-editor>
    <div data-editor-toolbar hidden>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <button type="button" data-editor-copy class="btn btn-sm btn-outline-secondary">Copy code</button>
            @unless($editable)
                <button type="button" data-editor-edit class="btn btn-sm btn-outline-secondary">Edit code</button>
            @endunless
            <button type="button" data-editor-reset class="btn btn-sm btn-outline-secondary" disabled>Reset code</button>
            <span data-editor-status role="status" class="small"></span>
        </div>
    </div>
    <textarea {{ $attributes->class('form-control') }} aria-label="{{ $label }}" rows="6" @readonly(!$editable)
              data-code="{{ \App\Support\CodeLanguage::mode($language, $code) ?? 'text/plain' }}">{{ "\n".$code }}</textarea>
</div>
