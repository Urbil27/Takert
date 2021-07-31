@extends('layouts.app')
@section('imports')
<link rel="stylesheet" href="/dropzone/dist/dropzone.css">
<script src="dropzone/dist/dropzone.js"></script>


@endsection
@section('content')

<div class="container">
    <div class="row">
<h3 style="padding-top: 6px;">{{$carta->nombre}}</h3>
    </div>
</div>
@foreach($secciones as $seccion)
<div class="container border">
    <div class="row border">
        <h4 class="" style="padding-top:6px;">{{$seccion['nombre']}}</h4>
    </div>
    @foreach($seccion['productos'] as $producto)
    <div class="row">
        <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7">
           
            <div class="row">
                <img class="col-12" style="padding-top:6px;" src="{{asset('storage/'.$producto->imagen)}}"  alt="Foto bocata">
            </div>
            <div class="row">
                <h4 class="col-8"style="padding-top:6px; font-size:30px;">{{$producto->titulo}}</h4>
            </div>
            <div class="row">
                <p class="col-12">
                    {{$producto->descripcion}}

                </p>
            </div>
            <div class="row">
                <h4 class="col-12 text-right" style=" font-size:30px;">{{$producto->precio}}€</h4>
            </div>
        </div>
        
    </div>
    @endforeach
    
</div>
@endforeach

@endsection