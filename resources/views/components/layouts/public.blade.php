<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Reusable Admin UI is a reusable Laravel Blade component framework for building consistent admin interfaces.">
    <title>{{ $title ?? 'Reusable Admin UI Framework' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="rai-site">
    <a class="rai-skip-link" href="#main-content">Skip to content</a>
    <header class="rai-site-header">
        <div class="rai-site-header__inner">
            <a class="rai-brand" href="{{ route('home') }}" aria-label="Reusable Admin UI home">
                <span class="rai-brand__mark" aria-hidden="true">R</span>
                <span class="rai-brand__text">Reusable Admin UI<small>Laravel component framework</small></span>
            </a>
            <nav class="rai-main-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('playground.index') }}" @class(['is-active' => request()->is('playground*')]) @if(request()->is('playground*')) aria-current="page" @endif>Documentation</a>
                <a class="rai-nav-github" href="https://github.com/me-saurabhag/reusable-admin-ui" target="_blank" rel="noopener noreferrer">GitHub <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>
    <main id="main-content">
        {{ $slot }}
    </main>
    <footer class="rai-site-footer">
        <div class="rai-site-footer__inner">
            <span>Reusable Admin UI Framework</span>
            <span>Built for Laravel developers.</span>
        </div>
    </footer>
</body>
</html>
