@props(['settings', 'heroImageUrl' => null, 'metaTitle' => null, 'metaDescription' => null, 'ogImage' => null])

@php
    $brand = $settings->brand_name ?? 'Gloss Nails';
    $pageTitle = $metaTitle ?? $brand;
    $pageDescription = $metaDescription ?? ($settings->hero_subtitle ?? '');
    $shareImage = $ogImage ?? $heroImageUrl;
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#fbf8f7">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    @if ($shareImage)
        <meta property="og:image" content="{{ $shareImage }}">
    @endif
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    @fonts
    <script>
        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('js-reveal');
            window.setTimeout(function () {
                if (!window.__gnRevealReady) {
                    document.documentElement.classList.remove('js-reveal');
                }
            }, 1500);
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-canvas text-ink">
    <a href="#main" class="skip-link">Lompat ke konten</a>
    {{ $slot }}
</body>
</html>
