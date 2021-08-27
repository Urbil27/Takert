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
    @if($producto->activado == true)
    <div class="row">
        <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7">
           
            <div class="row">
                <img class="col-12" style="padding-top:6px;" src="{{asset('storage/'.$producto->imagen)}}"  alt="Foto bocata">
            </div>
            <div class="row">
                <h4 class="col-8"style="padding-top:6px; font-size:30px;">{{$producto->titulo}} @if($producto->agotado == true) <span class="text-danger">(Agotado)</span> @endif</h4>
            </div>
            <div class="row">
                <p class="col-12">
                    {{$producto->descripcion}}

                </p>
            </div>
            @if($producto->altramuz==true || $producto->apio==true || $producto->cacahuetes==true || $producto->cereales==true || $producto->crustaceo==true || $producto->frutosSecos==true || $producto->huevos==true || $producto->lacteos==true || $producto->moluscos==true || $producto->mostaza==true || $producto->sesamo==true || $producto->soja==true || $producto->sulfitos==true || $producto->pescado==true)
            <div class="row">
              <p class="col-12">Información de alérgenos:</p>
            </div>
            <div class="row">
              <div class="col-12">
                @if($producto->altramuz==true)
                  <img src="/img/alergenos/simbolo-alergeno-altramuz.png"  style="height: 45px;" alt="Altramuz">
                @endif
                @if($producto->apio==true)
                  <img src="/img/alergenos/simbolo-alergeno-apio.png" style="height: 45px;" alt="Apio">
                @endif
                @if($producto->cacahuetes==true)
                  <img src="/img/alergenos/simbolo-alergeno-cacahuetes.png"  style="height: 45px;" altalt="Cacahuetes">
                @endif
                @if($producto->cereales==true)
                  <img src="/img/alergenos/simbolo-alergeno-cereales.png"  style="height: 45px;" altalt="Cereales">
                @endif
                @if($producto->crustaceo==true)
                  <img src="/img/alergenos/simbolo-alergeno-crustaceo.png"  style="height: 45px;" altalt="Crustaceo">
                @endif
                @if($producto->frutosSecos==true)
                  <img src="/img/alergenos/simbolo-alergeno-frutos-secos.png"  style="height: 45px;" altalt="Frutos secos">
                @endif
                @if($producto->huevos==true)
                  <img src="/img/alergenos/simbolo-alergeno-huevos.png"  style="height: 45px;" altalt="Huevos">
                @endif
                @if($producto->lacteos==true)
                  <img src="/img/alergenos/simbolo-alergeno-lacteos.png"  style="height: 45px;" altalt="Lacteos">
                @endif
                @if($producto->moluscos==true)
                  <img src="/img/alergenos/simbolo-alergeno-moluscos.png"  style="height: 45px;" altalt="Moluscos">
                @endif
                @if($producto->mostaza==true)
                  <img src="/img/alergenos/simbolo-alergeno-mostaza.png"  style="height: 45px;" altalt="Mostaza">
                @endif
                @if($producto->sesamo==true)
                  <img src="/img/alergenos/simbolo-alergeno-sesamopng.png"  style="height: 45px;" altalt="Sesamo">
                @endif
                @if($producto->soja==true)
                  <img src="/img/alergenos/simbolo-alergeno-soja.png"  style="height: 45px;" altalt="Soja">
                @endif
                @if($producto->sulfitos==true)
                  <img src="/img/alergenos/simbolo-alergeno-sulfitos.png"  style="height: 45px;" altalt="Sulfitos">
                @endif
                @if($producto->pescado==true)
                <img src="/img/alergenos/simbolo-pescado-alergenos.png"  style="height: 45px;" altalt="Pescado">
                @endif
            </div>
              </div>
                
            @endif
            <div class="row">
                <h4 class="col-12 text-right" style=" font-size:30px;">{{$producto->precio}}€</h4>
            </div>
        </div>  
    </div>
    @endif
    @endforeach  
</div>
@endforeach
@endsection