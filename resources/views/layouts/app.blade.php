<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/takert-mark.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/js/app.js', 'resources/sass/app.scss'])
    @stack('head')
</head>
<body>
    <nav class="navbar navbar-expand-lg app-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ auth()->check() ? route('establishment.show') : route('home') }}">
                <img class="brand-mark" src="{{ asset('img/takert-mark.svg') }}" alt="">
                <span>{{ config('app.name') }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-navigation" aria-controls="main-navigation" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="main-navigation">
                <ul class="navbar-nav me-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('establishment.show') }}">{{ __('My establishment') }}</a>
                        </li>
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Log in') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-cta" href="{{ route('register') }}">{{ __('Create account') }}</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a id="user-menu" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ auth()->user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="user-menu">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('Account settings') }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">{{ __('Log out') }}</button>
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="app-main @yield('mainClass', 'workspace-main')">
        @if (session('status'))
            <div class="container">
                <div class="alert alert-info" role="status">{{ session('status') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="app-footer">
        <div class="container">
            <div class="app-footer-content d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <a class="footer-brand" href="{{ route('home') }}" aria-label="{{ config('app.name') }} - {{ __('home') }}">
                    <img class="brand-mark" src="{{ asset('img/takert-mark.svg') }}" alt="">
                    <span>{{ config('app.name') }}</span>
                </a>
                <p>{{ __('An app to manage and publish digital menus.') }}</p>
            </div>
            <div class="app-footer-bottom d-flex justify-content-between">
                <span>© {{ date('Y') }} {{ config('app.name') }}</span>
                <a href="{{ route('privacy-policy') }}">{{ __('Privacy policy') }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
