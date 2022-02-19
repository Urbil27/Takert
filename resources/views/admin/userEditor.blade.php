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

</div>
@endsection