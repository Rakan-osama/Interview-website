# Backend Lab — Brand assets

A geometric R monogram for Rakan, shaped like a forward terminal prompt with a lavender cursor. The symbol is intentionally minimal for browser tabs and navigation.

## Files
- backend-lab-icon.svg — scalable sidebar and app mark, transparent outer corners.
- backend-lab-wordmark.svg — optional horizontal light-mode wordmark.
- favicon.svg — scalable tab icon for modern browsers.
- favicon.ico — legacy browser icon with 16, 32 and 48 px variants.
- favicon-16x16.png, favicon-32x32.png, favicon-48x48.png — PNG browser icons.
- apple-touch-icon.png — 180 px Apple touch icon.
- icon-192.png, icon-512.png — Android/PWA icon sizes.

## Palette
- Midnight indigo: #31266E
- Electric indigo: #5145E5
- Lavender cursor: #C6BCFF
- White mark: #FFFFFF
- Dark wordmark: #152137

## Laravel installation
Copy the assets into your Laravel project's public/brand directory.
Add these links inside the head of your main Blade layout:

```blade
<link rel="icon" href="{{ asset('brand/favicon.ico') }}" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/svg+xml" href="{{ asset('brand/favicon.svg') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('brand/apple-touch-icon.png') }}">
```

Use the logo in your sidebar (keep the current Backend Lab text):

```blade
<img src="{{ asset('brand/backend-lab-icon.svg') }}"
     width="44" height="44" alt="" />
<span class="font-bold">Backend Lab</span>
```

The icon has transparent outer corners. It can be used on both the light and dark theme.
