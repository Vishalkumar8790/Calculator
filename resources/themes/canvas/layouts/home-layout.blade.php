<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="@lang('front.direction')"
    theme-mode="{{ (theme_option('dark_default_theme') == 'dark' && theme_option('enable_dark_mode') == 1 && request()->cookie('siteMode') != 'light') || request()->cookie('siteMode') === 'dark' ? 'dark' : 'light' }}">

<head>
    <meta name="app-search" content="{{ route('search') }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#ffffff">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="/themes/default/images/favicon.png">
    <style>
        #pwa-install-banner { position: fixed; bottom: 0; left: 0; right: 0; display: none; align-items: center; justify-content: space-between; gap: .75rem; padding: .85rem 1rem; background: rgba(0,0,0,.88); color: #fff; font-size: .95rem; z-index: 9999; }
        #pwa-install-banner button { border: none; border-radius: .4rem; padding: .55rem .9rem; cursor: pointer; }
        #pwa-install-banner button.pwa-close { background: transparent; color: #fff; font-weight: 700; }
    </style>
    @vite(['resources/themes/canvas/assets/sass/app.scss', 'resources/themes/canvas/assets/js/app.js'])
    @meta_tags()
    @meta_tags('header')
    @stack('page_header')
    @if (setting('enable_header_code', 0))
        {!! setting('header_code') !!}
    @endif
</head>

<body class="bg-white">
    <div id="pwa-install-banner">
        <span>Install this app on your device for quick access.</span>
        <div>
            <button type="button" onclick="promptInstall()">Install</button>
            <button type="button" class="pwa-close" onclick="dismissInstallBanner()">×</button>
        </div>
    </div>
    <x-application-theme-switch />
    <main class="main-wrapper">
        <x-application-navbar />
        <x-application-breadcrumbs />
        {{ $slot }}
    </main>
    <x-application-footer />
    <x-application-signout />
    <x-application-messages />
    <x-application-loader />
    <x-application-cookies-consent />
    <x-application-back-to-top />
    @meta_tags('footer')
    @stack('page_scripts')
    @if (setting('enable_footer_code', 0))
        {!! setting('footer_code') !!}
    @endif
    <script>
        window.addEventListener('load', () => {
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/service-worker.js').catch(() => {});
            }
        });
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            const banner = document.getElementById('pwa-install-banner');
            if (banner) {
                banner.style.display = 'flex';
            }
        });
        function promptInstall() {
            if (!deferredPrompt) {
                return;
            }
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then(() => {
                deferredPrompt = null;
                const banner = document.getElementById('pwa-install-banner');
                if (banner) {
                    banner.style.display = 'none';
                }
            });
        }
        function dismissInstallBanner() {
            const banner = document.getElementById('pwa-install-banner');
            if (banner) {
                banner.style.display = 'none';
            }
        }
    </script>
</body>

</html>
