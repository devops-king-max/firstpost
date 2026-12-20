@php($theme = data_get($page, 'props.auth.user.theme', 'light'))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $htmlDir ?? 'ltr' }}" data-theme="{{ $theme }}" @class(['dark' => $theme === 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @include('partials.gtm')

        {{-- Resolves the "system" theme before the first paint and follows the
             OS setting while the page is open. Explicit themes are rendered by
             the server; resources/js/preferences.ts keeps both in step. --}}
        <script>
            (function () {
                var root = document.documentElement;
                var media = window.matchMedia('(prefers-color-scheme: dark)');
                var apply = function () {
                    if (root.dataset.theme === 'system') {
                        root.classList.toggle('dark', media.matches);
                    }
                };
                apply();
                media.addEventListener('change', apply);
            })();
        </script>

        {{-- Inline page-paint background. Matches `--background` so the
             first paint doesn't flash before CSS loads. --}}
        <style>
            html {
                background-color: #ffffff;
                color-scheme: light;
            }

            html.dark {
                background-color: #0f1a1b;
                color-scheme: dark;
            }
        </style>

        <title data-inertia>{{ config('app.name', 'FirstPost') }}</title>

        {{-- Search and link previews (Zalo, Facebook, Messenger): the brand and a one-line pitch, not the server's APP_NAME. --}}
        <meta name="description" content="FirstPost: lên kế hoạch nội dung, viết bài bằng AI, duyệt và đăng bài lên Facebook theo lịch, rồi theo dõi hiệu quả trong một nơi.">
        <meta name="application-name" content="FirstPost">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="FirstPost">
        <meta property="og:title" content="FirstPost - Lên kế hoạch và đăng bài mạng xã hội">
        <meta property="og:description" content="Lên kế hoạch nội dung, viết bài bằng AI, duyệt và đăng bài lên Facebook theo lịch, rồi theo dõi hiệu quả trong một nơi.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('apple-touch-icon.png') }}">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="FirstPost - Lên kế hoạch và đăng bài mạng xã hội">
        <meta name="twitter:description" content="Lên kế hoạch nội dung, viết bài bằng AI, duyệt và đăng bài lên Facebook theo lịch, rồi theo dõi hiệu quả trong một nơi.">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        {{-- Installable app (PWA): "Add to Home Screen" on the phone opens FirstPost like a native app. --}}
        <link rel="manifest" href="/manifest.webmanifest">
        <meta name="theme-color" content="#05C9C2">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-title" content="FirstPost">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">

        <!-- Fonts: Be Vietnam Pro (UI body and headings, Latin + Vietnamese), Inter
             (fallback for the Cyrillic, Greek, Arabic, CJK and Hebrew scripts),
             JetBrains Mono (code/tokens). The logo uses Be Vietnam Pro 800. -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Inter:wght@400..700&family=Outfit:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @include('partials.gtm-noscript')
        @inertia
    </body>
</html>
