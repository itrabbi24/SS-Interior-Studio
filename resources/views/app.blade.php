<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-default-theme="{{ $settings['appearance']['default_theme'] ?? 'system' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $meta['title'] }}</title>
    <meta name="description" content="{{ $meta['description'] }}">
    <meta name="keywords" content="{{ $settings['seo']['keywords'] ?? '' }}">
    <meta name="robots" content="{{ $meta['robots'] }}">
    <link rel="canonical" href="{{ $meta['canonical'] }}">
    <meta property="og:site_name" content="{{ $settings['general']['site_name'] }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'bn' ? 'bn_BD' : 'en_US' }}">
    <meta property="og:type" content="{{ $meta['type'] }}">
    <meta property="og:title" content="{{ $meta['title'] }}">
    <meta property="og:description" content="{{ $meta['description'] }}">
    <meta property="og:url" content="{{ $meta['canonical'] }}">
    <meta property="og:image" content="{{ \Illuminate\Support\Str::startsWith($meta['image'], 'http') ? $meta['image'] : url($meta['image']) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#0f1115" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#f7f5f2" media="(prefers-color-scheme: light)">
    @if(!empty($settings['seo']['google_site_verification']))
    <meta name="google-site-verification" content="{{ $settings['seo']['google_site_verification'] }}">
    @endif
    <link rel="icon" href="{{ $settings['general']['favicon_url'] ?? '/favicon.png' }}">
    <link rel="apple-touch-icon" href="/brand/icon-192.png">
    <script type="application/ld+json">{!! json_encode($meta['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    <script>
        // Apply saved/system theme before paint to avoid a light→dark flash.
        (function () {
            var d = document.documentElement, s = localStorage.getItem('theme') || d.dataset.defaultTheme;
            var dark = s === 'dark' || (s === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
            d.classList.toggle('dark', dark);
        })();
        window.__SITE__ = @json($settings, JSON_HEX_TAG);
        window.__LOCALE__ = @json(app()->getLocale());
        window.__HERO__ = @json($hero ?? null);
    </script>
    @php($ap = $settings['appearance'])
    {{-- Theme colours & heading font chosen in Admin → Settings → Appearance --}}
    <style>:root{--brand-base:{{ e($ap['primary_color']) }};--accent-base:{{ e($ap['accent_color']) }};--light-bg:{{ e($ap['light_bg']) }};--dark-bg:{{ e($ap['dark_bg']) }};@if(($ap['heading_font'] ?? 'modern') === 'serif')--heading-font-base:'Instrument Serif',ui-serif,Georgia,serif;--heading-weight-base:400;@elseif(($ap['heading_font'] ?? '') === 'classic')--heading-font-base:'Fraunces Variable',ui-serif,Georgia,serif;--heading-weight-base:500;@endif}</style>
    @if(!empty($hero))
    <link rel="preload" as="image" href="{{ $hero }}" fetchpriority="high">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($settings['seo']['google_analytics_id']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['seo']['google_analytics_id'] }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ $settings['seo']['google_analytics_id'] }}');</script>
    @endif
    @if(!empty($settings['seo']['facebook_pixel_id']))
    <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $settings['seo']['facebook_pixel_id'] }}');fbq('track','PageView');</script>
    @endif
</head>
<body class="bg-paper text-ink antialiased">
    @include('partials.loader')
    <div id="app"></div>
    <noscript>
        <h1>{{ $meta['title'] }}</h1>
        <p>{{ $meta['description'] }}</p>
        <p>{{ $settings['contact']['phone'] }} · {{ $settings['contact']['email'] }} · {{ $settings['contact']['address'] }}</p>
    </noscript>
</body>
</html>
