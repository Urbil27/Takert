@extends('layouts.app')
@section('imports')

@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
<div class="container">
    <div class="row">
        <h1>Editar usuario {{$user->name}}</h1>
    </div>
    <div class="row">
        <div class="container">
            <form action="/admin/edit-user" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$user->id}}">
                <div class="row">
                    <label for="">Nombre</label>
                </div>
                <div class="row">
                    <input type="text" name="name" class="form-control" value="{{$user->name}}">
                </div>
                <div class="row">
                    <label for="">Correo electrónico</label>
                </div>
                <div class="row">
                    <input type="email" name="email" class="form-control" value="{{$user->email}}">
                </div>
                <div class="row">
                    <label for="">Contraseña</label>
                </div>
                <div class="row">
                    <input type="text" name="password" class="form-control">
                </div>
                <div class="row">
                    <button type="submit" class="btn btn-goodYellow mt-3">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection