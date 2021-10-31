<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! htmlScriptTagJsApi(['lang' => 'es']) !!}
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{config("app.name")}}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <style>
        main{
            min-height: calc(100vh - 0px - 325px);
        }
    </style>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Imports -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    @section('imports')
    @show
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md @section('navAttrb')@show">
            <div class="container">
                <a class="navbar-brand" href="@guest {{ url('/') }} @else {{ url('/misEstablecimientos') }} @endguest">
                    {{config("app.name")}}
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">
                    @guest
                    @else
                    <li class="nav-item">
                                    <a class="nav-link" href="/misEstablecimientos">Mis establecimientos</a>
                                </li>
                    @endguest
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Registrarse</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="/profile-configuration">
                                        Configuración de la cuenta
                                    </a>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        Cerrar sesión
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

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    <footer class="bg-goodYellow text-white" style="min-height: 270px; padding-top:50px;">
        <div class="container">
           <div class="row " style="margin-right: -30px!important;">
                <h4 class="col-12 text-center">Redes sociales</h4>
           </div>
            <div class="row text-center" style="margin-top: 40px;">
                <div class="col-4" >
                    <a href="https://www.instagram.com/takert_platform/">
                        <img style="height: 30px;" src="{{ asset('img/instagram.png') }}" alt="">
                    </a>        
                    </div> 
                <div class="col-4" style="margin-left:-60px;">
                    <a href="https://facebook.com">
                        <img style="height: 30px;" src="{{ asset('img/facebook-f.png') }}" alt="">
                    </a>
                </div>               
                <div class="col-4" style="margin-left:-60px;">
                    <a href="twitter.com">
                        <img style="height: 30px;" src="{{ asset('img/twitter.png') }}" alt="">
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 50px;">
                <h6 class="col-12">Copyright 2021 &copy; Urbil Melin</h6>
            </div>
        </div>
    </footer>

</body>
</html>
