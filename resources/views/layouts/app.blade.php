<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Backend Lab</title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/vendor/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/app.css">
    <script defer src="/assets/vendor/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('editor')
    <script defer src="/assets/js/workspace.js"></script>
    @stack('scripts')
</head>
<body>
    <main id="main">@yield('content')</main>
</body>
</html>
