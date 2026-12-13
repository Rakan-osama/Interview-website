@pushOnce('editor')
    @php($cm = '/assets/vendor/codemirror@5.65.20')
    <link rel="stylesheet" href="{{ $cm }}/lib/codemirror.min.css">
    <script defer src="{{ $cm }}/lib/codemirror.min.js"></script>
    @foreach (['clike', 'xml', 'javascript', 'css', 'htmlmixed', 'php', 'sql'] as $mode)
        <script defer src="{{ $cm }}/mode/{{ $mode }}/{{ $mode }}.min.js"></script>
    @endforeach
    <script defer src="/assets/js/editor.js"></script>
@endPushOnce
