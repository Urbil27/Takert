@extends('layouts.app')
@section('navAttrb')
    navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')

    <div style="margin-top: 16vh" class="container">
        <div class="row">
            <div class="col-12 text-center">
                <img style="height: 250px" src="img/sad.png" alt="">

            </div>
        </div>
        <div class="row">
            <h1 class="mt-3 col-12 text-center">Te echaremos de menos :(</h1>
        </div>
        <div class="row">
            <div class="mt-3 col-12 text-center">
                <a href="/plans"><button class="btn btn-success">Volverme a suscribir</button></a>
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                    <button class="btn btn-danger">Cerrar sesión</button>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>

        </div>
    </div>
@endsection
