@extends('layouts.app')
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Verifica tu correo electrónico</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            Hemos enviado un correo de verificación a tu correo electrónico.
                        </div>
                    @endif

                    Antes de continuar debes verificar tu correo electrónico
                    Si no has recivido ningún correo nuestro,
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">Por favor, haz clic aqui para que enviemos otro correo.</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
