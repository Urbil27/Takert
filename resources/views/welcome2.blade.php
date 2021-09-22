<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{config("app.name")}}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Imports -->
    <style>
        body{
            background-image: url('img/Background.png');
            background-repeat: no-repeat;
            background-size: cover;
           /* background-position-y: -800px;*/ 
        }
        @media (min-width: 1600px) {
            body{
                background-position-y: -600px;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark bg-transparentDark shadow-sm" style="height:100px;">
            <div class="container">
                <a class="navbar-brand" href="@guest {{ url('/') }} @else {{ url('/misEstablecimientos') }} @endguest">
                    <h1 style="font-size:1.125rem;">{{config("app.name")}}</h1>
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
                                    <a class="nav-link" href="{{ url('/misEstablecimientos') }}">Mis establecimientos</a>
                                </li>
                    @endguest
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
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
            <div class="container">
                <div class="row">
                    <h2 class="col-12 text-light" style="margin-top: 100px;">¡Adaptate al cambio!</h2>
                </div>
                <div class="row ">
                    <div class="col-xl-9 bg-transparentDark p-5" style="margin-left: 150px;">
                        <p class="text-light" style="font-size:20px;">
                            Debido a la pandemia de la COVID-19 los comercios hosteleros se han 
                            visto obligados a adoptar ciertas medidas de digitalización como la 
                            carta electrónica, nosotros creemos que este tipo de cosas pueden
                            suponer un progreso y no tienen porque irse cuando se termine la 
                            pandemia, por eso ofrecemos una innovadora solución de carta 
                            electrónica en la que puedes marcar como agotados ciertos platos 
                            y asi al cliente le aparecerán como tal y no los pedirá, tambien 
                            podemos eliminar y crear productos nuevos de una carta 
                            dinamicamente, evitando volver a enviar a imprimir la carta, el QR 
                            o volver a enviar a diseñar la carta.
                        </p>
                    </div>
                </div>
                <div class="row" style="margin-top: 100px; margin-right:110px;">
                    <h2 class="col-12 text-light text-right">¡Viva la digitalización!</h2>
                </div>
                <div class="row" style="margin-bottom:100px;">
                    <div class="col-xl-9 bg-transparentDark p-5" style="margin-right: 150px; ">
                        <p class="text-light" style="font-size:20px;">
                            La digitalización ha venido para quedarse y debes adaptar tu
                            negocio a los nuevos tiempos, con Takert tus potenciales
                            clientes podrán ver la carta de tu restaurante totalmente 
                            actualizada desde la comodidad de su casa y con esto 
                            conseguirás atraer a más clientes que no hayan estado nunca
                            en tu restaurante.
                        </p>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
    <footer class="bg-transparentDark text-white" style="min-height: 320px; padding-top:100px;">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-sm-12">
                    <div class="container">
                        <div class="row">
                            <h4 class="col-12" >Redes sociales</h4>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <img style="height: 30px;" src="{{ asset('img/instagram.png') }}" alt="">
                            
                           
                                <img style="height: 30px;" src="{{ asset('img/facebook-f.png') }}" alt="">
                           
                                <img style="height: 30px;" src="{{ asset('img/twitter.png') }}" alt="">
                            </div> 
                        </div>
                    </div>
                   
                   
                </div>
                <div class="col-xl-4 col-sm-12">
                    <div class="container">
                        <div class="row">
                            <h4 class="col-12">Legal</h4>
                        </div>
                        <div class="row">
                            <a href="" class="col-12 text-white">Politica de privacidad</a>
                        </div>
                        <div class="row" >
                            <a href="" class="col-12 text-white">Términos y condiciones</a>
                        </div>
                       
                    </div>
                </div>
                <div class="col-xl-4 col-sm-12">
                    <div class="container">
                        <div class="row">
                            <h4 class="col-12">Enlaces de interés</h4>
                        </div>
                        <div class="row">
                            <a href="" class="col-12 text-white">Contacto</a>
                        </div>
                        <div class="row" >
                            <a href="" class="col-12 text-white">Documentación</a>
                        </div>
                        <div class="row">
                            <a href="" class="col-12 text-white">Web del desarrollador</a>
                        </div>    
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>




