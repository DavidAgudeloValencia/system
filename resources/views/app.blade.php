@php
    $seo = $page['props']['seo'] ?? [];
    $seoTitle = $seo['title'] ?? 'SystemForms';
    $seoDescription = $seo['description'] ?? 'SystemForms — encuestas anónimas sin fricción. Crea, publica y analiza encuestas con privacidad por diseño.';
    $seoKeywords = $seo['keywords'] ?? 'encuestas anónimas, crear encuestas online, SystemForms';
    $seoCanonical = $seo['canonical'] ?? null;
    $seoRobots = $seo['robots'] ?? 'noindex, nofollow';
    $seoImage = $seo['image'] ?? rtrim((string) config('app.url'), '/') . '/og-systemforms.png';
    $seoType = $seo['type'] ?? 'website';
    $seoLocale = $seo['locale'] ?? (app()->getLocale() === 'en' ? 'en_US' : 'es_CO');
    $seoJsonLd = $seo['json_ld'] ?? null;
    $adsenseClient = config('services.adsense.client');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title inertia>{{ $seoTitle }}</title>
        <meta name="description" content="{{ $seoDescription }}">
        <meta name="keywords" content="{{ $seoKeywords }}">
        <meta name="author" content="David Agudelo Valencia">
        <meta name="robots" content="{{ $seoRobots }}">

        @if ($seoCanonical)
            <link rel="canonical" href="{{ $seoCanonical }}">
        @endif

        <!-- Open Graph / Twitter -->
        <meta property="og:site_name" content="SystemForms">
        <meta property="og:locale" content="{{ $seoLocale }}">
        <meta property="og:type" content="{{ $seoType }}">
        <meta property="og:title" content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $seoDescription }}">
        @if ($seoCanonical)
            <meta property="og:url" content="{{ $seoCanonical }}">
        @endif
        <meta property="og:image" content="{{ $seoImage }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="SystemForms — encuestas anónimas">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $seoTitle }}">
        <meta name="twitter:description" content="{{ $seoDescription }}">
        <meta name="twitter:image" content="{{ $seoImage }}">

        @if ($seoJsonLd)
            <script type="application/ld+json">{!! json_encode($seoJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endif

        <!-- Google AdSense -->
        <meta name="google-adsense-account" content="{{ $adsenseClient }}">
        @if ($adsenseClient)
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $adsenseClient }}"
                    crossorigin="anonymous"></script>
        @endif

        <!-- Iconos / PWA -->
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="icon" href="/favicon-32x32.png" type="image/png" sizes="32x32">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">
        <meta name="theme-color" content="#111111">
        <meta name="apple-mobile-web-app-title" content="SystemForms">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
