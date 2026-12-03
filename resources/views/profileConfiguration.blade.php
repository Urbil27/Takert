@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('imports')


@endsection
@section('content')
<!-- Modal -->
<script>
    function validateUserName() {
        let userNameForm = document.getElementById('userNameForm');
        let userName = document.getElementById('name').value.split(',');
        let nameRegex = RegExp(/[A-z]{1,40}/g);
        let validName = nameRegex.test(userName);
        if (!validName) {
            alert("Por favor introduce un nombre de usuario válido");
            return;
        }
        userNameForm.submit();
    }

    function validateUserEmail() {
        let userEmailForm = document.getElementById('userEmailForm');
        let userEmail = document.getElementById('email').value.split(',');
        let nameRegex = RegExp(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,10})+$/g);
        let validName = nameRegex.test(userEmail);
        if (!validName) {
            alert("Por favor introduce un email válido");
            return;
        }
        userEmailForm.submit();
    }
</script>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/delete-user" method="post">
      @csrf
      <div class="modal-body container">
          <div class="row">
            <label for="">Contraseña de tu cuenta</label>
          </div>
          <div class="row">
            <input type="password" class="form-control col-12" name="password">
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-danger">Eliminar cuenta</button>
      </div>
      </form>
    </div>
  </div>
</div>
<div class="container">
    <div class="row">
        <h1>Configuración del usuario</h1>
    </div>

</div>
<div class="container profile-settings">
    <div class="row" style="margin-top: 20px;">
        <h3>Cambiar información de tu cuenta</h3>
    </div>
    <div class="row">
        <div class="container">
            <div class="row" style="margin-top: 20px;">
                <h4>
                    Cambiar nombre de usuario
                </h4>
            </div>

            <form action="/change-user-name" id="userNameForm" method="post">
            @csrf
                <div class="row">
                    <label for="name" >Nuevo nombre de usuaro</label>
                </div>
                <div class="row">
                    <input type="text" id="name" name="name" class="form-control" value="{{Auth::user()->name}}">
                </div>
                <div class="row">
                    <button type="button" onclick="validateUserName()" class="btn btn-goodYellow" style="margin-top: 20px;">Cambiar</button>
                </div>
            </form>
            <div class="row" style="margin-top: 20px;">
                    <h4>
                        Cambiar correo electrónico
                    </h4>
            </div>
            <form action="/change-user-email" id="userEmailForm" method="post">
                @csrf
                <div class="row">
                    <label for="">Nuevo correo electrónico</label>
                </div>
                <div class="row">
                    <input type="email" name="email" id="email" class="form-control" value="{{Auth::user()->email}}">
                </div>
                <div class="row">
                    <button type="button" onclick="validateUserEmail()" class="btn btn-goodYellow" style="margin-top: 20px;">Cambiar</button>
                </div>
            </form>
            <div class="row" style="margin-top: 20px;">
                    <h4>
                        Cambiar contraseña
                    </h4>
            </div>
            <form action="/change-user-password" method="post">
            @csrf
                <div class="row">
                    <label for="">Contraseña actual</label>
                </div>
                <div class="row">
                    <input type="password" name="oldPassword" class="form-control">
                </div>
                <div class="row">
                    <label for="">Nueva contraseña</label>
                </div>
                <div class="row">
                    <input type="password" name="newPassword" class="form-control">
                </div>
                <div class="row">
                    <button type="submit" class="btn btn-goodYellow" style="margin-top: 20px;">Cambiar</button>
                </div>
            </form>
           <div class="row" style="margin-top: 20px;">
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">Eliminar cuenta</button>
           </div>
        </div>
    </div>
</div>
@endsection
