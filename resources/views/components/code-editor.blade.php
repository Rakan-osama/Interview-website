@props(['language' => 'php', 'label', 'code' => '', 'editable' => false])
@include('editor-assets')
<div class="code-editor" data-editor data-language="{{ \App\Support\CodeLanguage::name($language, $code) }}">
    <div data-editor-toolbar hidden>
        <div class="code-tools flex-wrap">
            <span class="me-auto">{{ strtoupper(\App\Support\CodeLanguage::name($language,$code)) }}</span>
            @foreach(['undo'=>'Undo','redo'=>'Redo'] as $command=>$title)
                <button type="button" data-command="{{ $command }}" disabled>{{ $title }}</button>
            @endforeach
            <button type="button" data-editor-copy class="editor-action">Copy code</button>
            @unless($editable)
                <button type="button" data-editor-edit class="editor-action">Edit code</button>
            @endunless
            <button type="button" data-editor-reset class="editor-action" disabled>Reset code</button>
            <button type="button" data-full aria-pressed="false" aria-label="Fullscreen editor" title="Fullscreen editor"><i class="bi bi-arrows-fullscreen"></i></button>
            <span data-editor-status role="status" class="small"></span>
        </div>
        @if(\App\Support\CodeLanguage::name($language,$code) === 'php')
            <div class="code-tools py-1">Tab to indent · Shift+Tab to outdent · Esc to leave</div>
        @endif
    </div>
    <textarea {{ $attributes->class('form-control') }} aria-label="{{ $label }}" rows="6" spellcheck="false" autocapitalize="off" @readonly(!$editable)
              data-code="{{ \App\Support\CodeLanguage::mode($language, $code) ?? 'text/plain' }}">{{ "\n".$code }}</textarea>
</div>
