@extends('layouts.app')
@section('mainClass', 'auth-main')

@section('imports')
@if(config('services.recaptcha.site_key'))
<script src="https://www.google.com/recaptcha/api.js?hl={{ app()->getLocale() }}" async defer></script>
@endif
<script>
  
  document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("formulario").addEventListener('submit', validateRegistrationForm);
    });
    function validateRegistrationForm(event) {
  event.preventDefault();
  var username = document.getElementById("name").value;
  if(username.length == 0) {
    alert(@json(__('Please enter a username.')));
    return;
  }
  var clave = document.getElementById("password").value;
  if (clave.length < 6) {
    alert(@json(__('The password is invalid.')));
    return;
  }
  var confirmarClave = document.getElementById("password-confirm").value;
  if (confirmarClave != clave) {
      alert(@json(__('The password confirmation does not match.')));
      return;
  }
  var check = document.getElementById("terminosYCondiciones").checked;
  if(!check){
    alert(@json(__('Please accept the terms and conditions.')));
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
                <div class="card-header">{{ __('Sign up') }}</div>

                <div class="card-body">
                    <form id="formulario" method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3 row">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        
                        <div class="mb-3 row">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-1">

                            </div>
                            <div class="col-11 ps-2">
                                @if(config('services.recaptcha.site_key'))
                                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                @endif
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-12">
                            <div class="form-check align-center">
                                <input class="form-check-input" type="checkbox" value="" id="terminosYCondiciones">
                                <label class="form-check-label" for="terminosYCondiciones">{{ __('I have read and accept the ') }}<a href="/privacy-policy">{{ __('privacy policy') }}</a>.</label>
                            </div>
                            </div>
                        </div>

                       <div class="mb-3 row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-goodYellow">
                                    {{ __('Sign up') }}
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
