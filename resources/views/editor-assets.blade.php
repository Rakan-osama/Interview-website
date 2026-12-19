@pushOnce('editor')
    @php($cm = '/assets/vendor/codemirror@5.65.20')
    <link rel="stylesheet" href="{{ $cm }}/lib/codemirror.min.css">
    <script defer src="{{ $cm }}/lib/codemirror.min.js"></script>
    <script defer src="{{ $cm }}/addon/mode/simple.min.js"></script>
    @foreach (['clike', 'xml', 'javascript', 'css', 'htmlmixed', 'php', 'sql', 'yaml', 'shell', 'powershell', 'dockerfile'] as $mode)
        <script defer src="{{ $cm }}/mode/{{ $mode }}/{{ $mode }}.min.js"></script>
    @endforeach
    <script defer src="{{ $cm }}/addon/edit/matchbrackets.js"></script>
    <script defer src="{{ $cm }}/addon/mode/overlay.js"></script>
    <script defer src="/assets/js/editor.js?v={{ filemtime(public_path('assets/js/editor.js')) }}"></script>
@endPushOnce
