<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="/assets/js/theme.js"></script>
    <link rel="icon" href="/assets/backend-lab-brand/favicon.ico">
    <link rel="icon" type="image/svg+xml" href="/assets/backend-lab-brand/favicon.svg">
    <link rel="apple-touch-icon" href="/assets/backend-lab-brand/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>@yield('title') · Backend Lab</title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    @unless(request()->routeIs('tracks'))
        <link rel="stylesheet" href="/assets/vendor/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    @endunless
    <link rel="stylesheet" href="/assets/css/app.css?v={{ filemtime(public_path('assets/css/app.css')) }}">
    @unless(request()->routeIs('tracks'))
        <link rel="stylesheet" href="/assets/css/brand.css?v={{ filemtime(public_path('assets/css/brand.css')) }}">
    @endunless
    <script defer src="/assets/vendor/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('editor')
    <script defer src="/assets/js/workspace.js?v={{ filemtime(public_path('assets/js/workspace.js')) }}"></script>
    @stack('scripts')
</head>
<body>
    <div id="notifications" role="status" aria-live="polite"></div>
    @guest
        <button class="btn guest-theme" data-theme-toggle aria-label="Dark theme" title="Toggle dark theme" type="button"><i class="bi bi-moon-stars"></i></button>
    @endguest
    <main id="main">@yield('content')</main>
</body>
</html>
