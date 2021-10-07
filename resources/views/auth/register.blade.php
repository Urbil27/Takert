@extends('layouts.app')
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('imports')
<script>
  
  document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("formulario").addEventListener('submit', validarFormulario); 
    });
    function validarFormulario(evento) {
  evento.preventDefault();
  var usuario = document.getElementById("name").value;
  if(usuario.length == 0) {
    alert('No has escrito nada en el usuario');
    return;
  }
  var clave = document.getElementById("password").value;
  if (clave.length < 6) {
    alert('La clave no es válida');
    return;
  }
  var confirmarClave = document.getElementById("password-confirm").value;
  if (confirmarClave != clave) {
      alert('No has puesto la misma contraseña en el campo de confirmación');
      return;
  }
  var check = document.getElementById("terminosYCondiciones").checked;
  if(!check){
    alert("Por favor acepta los terminos y condiciones");
  }
  var response = grecaptcha.getResponse();

    if(response.length == 0){
        alert("captcha mal");
        return;
    }
  this.submit();
}
</script>
@endsection
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Registrarse</div>

                <div class="card-body">
                    <form id="formulario" method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">Nombre</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        
                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">Correo electrónico</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">Contraseña</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">Confirmar contraseña</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-1">

                            </div>
                            <div class="col-11 pl-2">
                                {!! htmlFormSnippet(["theme" => "light","size" => "normal","tabindex" => "3","callback" => "callbackFunction","expired-callback" => "expiredCallbackFunction","error-callback" => "errorCallbackFunction",]) !!}
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-12">
                            <div class="form-check align-center">
                                <input class="form-check-input" type="checkbox" value="" id="terminosYCondiciones">
                                <label class="form-check-label" for="defaultCheck1">He leido y acepto la <a href="/privacy-policy">politica de privacidad</a>.</label>
                            </div>
                            </div>
                        </div>

                       <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-goodYellow">
                                    Registrarse
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
