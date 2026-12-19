@pushOnce('scripts')
    <script defer src="/assets/js/lesson.js?v={{ filemtime(public_path('assets/js/lesson.js')) }}"></script>
    <script defer src="/assets/js/practice.js?v={{ filemtime(public_path('assets/js/practice.js')) }}"></script>
@endPushOnce
