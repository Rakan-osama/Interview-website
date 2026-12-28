@pushOnce('editor')
    @php($cm = '/assets/vendor/codemirror@5.65.20')
    <link rel="stylesheet" href="{{ $cm }}/lib/codemirror.min.css">
    <script defer src="/assets/js/editor.js?v={{ filemtime(public_path('assets/js/editor.js')) }}"></script>
@endPushOnce
