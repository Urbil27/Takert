<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/takert-mark.svg') }}">

    @vite(['resources/js/app.js', 'resources/sass/app.scss'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @section('imports')
    @show
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg app-navbar">
            <div class="container">
                <a class="navbar-brand" href="@guest {{ url('/') }} @else {{ url('/my-establishments') }} @endguest">
                    <img class="brand-mark" src="{{ asset('img/takert-mark.svg') }}" alt="">
                    <span>{{ config('app.name') }}</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                    @guest
                    @else
                    <li class="nav-item">
                                    <a class="nav-link" href="{{ route('myEstablishments') }}">{{ __('My establishment') }}</a>
                                </li>
                    @endguest
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Log in') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link nav-cta" href="{{ route('register') }}">{{ __('Create account') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="/profile-configuration">
                                        {{ __('Account settings') }}
                                    </a>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Log out') }}
                                    </a>
                                   

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="app-main @yield('mainClass')">
            @yield('content')
        </main>
    </div>
    <footer class="app-footer">
        <div class="container">
            <div class="app-footer-content d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <a class="footer-brand" href="{{ url('/') }}" aria-label="{{ config('app.name') }} - {{ __('home') }}">
                    <img class="brand-mark" src="{{ asset('img/takert-mark.svg') }}" alt="">
                    <span>{{ config('app.name') }}</span>
                </a>
                <p>{{ __('An app to manage and publish digital menus.') }}</p>
            </div>
            <div class="app-footer-bottom">
                <span>© {{ date('Y') }} {{ config('app.name') }}</span>
            </div>
        </div>
    </footer>
</body>
</html>
