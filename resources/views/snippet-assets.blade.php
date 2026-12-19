@pushOnce('editor')
    @php($highlight = '/assets/vendor/highlight@11.13.0')
    @foreach(['highlight','dockerfile','powershell'] as $script)
        <script defer src="{{ $highlight }}/{{ $script }}.min.js"></script>
    @endforeach
    <script defer src="/assets/js/snippets.js?v={{ filemtime(public_path('assets/js/snippets.js')) }}"></script>
@endPushOnce
