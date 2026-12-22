@include('snippet-assets')
@pushOnce('scripts')
    <script defer src="/assets/js/notes.js?v={{ filemtime(public_path('assets/js/notes.js')) }}"></script>
@endPushOnce
@php
    $tools = [
        ['heading','type-h2','Heading'], ['bold','type-bold','Bold (Ctrl+B)'],
        ['italic','type-italic','Italic (Ctrl+I)'], ['strike','type-strikethrough','Strikethrough'],
        ['bullet','list-ul','Bulleted list'], ['number','list-ol','Numbered list'],
        ['check','check2-square','Checklist'], ['quote','blockquote-left','Quote'],
        ['link','link-45deg','Link (Ctrl+K)'], ['inline','code','Inline code'],
        ['table','table','Table'], ['rule','hr','Divider'],
        ['undo','arrow-counterclockwise','Undo'], ['redo','arrow-clockwise','Redo'],
    ];
    $value = static fn ($key, $default = '') => is_scalar(old($key, $default)) ? old($key, $default) : '';
@endphp
<div class="note-composer" data-note-editor data-preview-url="{{ route('notes.preview') }}">
    <div class="d-flex align-items-center justify-content-between mb-1">
        <label class="form-label mb-0" for="note-title">Title</label>
        <label class="note-pin">
            <input class="form-check-input mt-0" type="checkbox" name="pinned" value="1" @checked($value('pinned', $draft->pinned ?? false))>
            <i class="bi bi-pin-angle" aria-hidden="true"></i> Pin note
        </label>
    </div>
    <input id="note-title" name="title" class="form-control fw-semibold mb-3" placeholder="Give your note a title" required maxlength="255" value="{{ $value('title', $draft->title ?? '') }}">
    @error('title') <x-alert type="danger">{{ $message }}</x-alert> @enderror
    <label class="form-label" for="note-tags">Tags <small class="muted fw-normal">Separate with commas</small></label>
    <input id="note-tags" name="tags" class="form-control" placeholder="e.g. PHP, patterns, review" maxlength="600"
           value="{{ $value('tags', isset($draft) && $draft->exists ? $draft->tags->pluck('name')->implode(', ') : '') }}">
    <div class="note-tags mt-1" data-tag-preview></div>
    @error('tags') <x-alert type="danger">{{ $message }}</x-alert> @enderror
    @error('tags.*') <x-alert type="danger">{{ $message }}</x-alert> @enderror
    <div class="d-flex align-items-center justify-content-between mt-3 mb-1">
        <label class="form-label mb-0" for="note-body">Note</label>
        <button type="button" class="btn btn-sm btn-link" data-preview-toggle aria-pressed="false" hidden>
            <i class="bi bi-eye me-1" aria-hidden="true"></i><span>Preview</span>
        </button>
    </div>
    <div class="note-workbench">
        <div class="note-tools" role="group" aria-label="Format note" hidden>
            @foreach($tools as [$action,$icon,$label])
                <button type="button" data-format="{{ $action }}" aria-label="{{ $label }}" title="{{ $label }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></button>
            @endforeach
            <div class="note-code-tool">
                <button type="button" data-format="block" title="Insert code block"><i class="bi bi-code-square me-1" aria-hidden="true"></i>Code</button>
                <select aria-label="Code language" data-language-select>
                    @foreach(['php','sql','javascript','html','css','json','bash','powershell','dockerfile','xml','yaml','blade','text'] as $language)
                        <option value="{{ $language }}">{{ strtoupper($language) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <textarea id="note-body" name="body" required maxlength="20000" rows="{{ $rows ?? 12 }}" dir="auto" placeholder="Write your thoughts, make a list or paste a code example…" aria-describedby="note-help">{{ "\n".$value('body', isset($draft) && $draft->exists ? $draft->editableBody() : '') }}</textarea>
        <div class="note-content note-preview" data-preview hidden></div>
        <div class="note-foot small muted">
            <span id="note-help">Markdown supported</span><span data-counter></span>
        </div>
    </div>
    <div class="small text-danger" data-editor-error role="alert"></div>
    @error('body') <x-alert type="danger">{{ $message }}</x-alert> @enderror
</div>
