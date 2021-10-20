@extends('layouts.app')
@section('imports')
<link rel="stylesheet" href="/dropzone/dist/dropzone.css">
<script src="dropzone/dist/dropzone.js"></script>


@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')

<div class="container">
    <div class="row">
<h3 style="padding-top: 6px;">{{$carta->nombre}}</h3>


    </div>
    <div class="row">
    @if($carta->topNotes != null)
  <div class="col-12 shadow-lg bg-white" style="min-height: 100px; border-radius: 30px; padding: 30px; margin-top: 20px;">
  {{$carta->topNotes}}
 
  </div>
  <button class="btn col-1" data-toggle="modal" data-target="#EditTopNotesModal"><i class="fas fa-cog"></i></button>

@endif
    </div>
</div>
@foreach($secciones as $seccion)
<div class="container shadow-lg bg-white" style="margin-top: 50px; border-radius: 30px; padding:30px;">
    <div class="row ">
        <h4 class="" style="padding-top:6px;">{{$seccion['nombre']}}</h4>
    </div>
    @foreach($seccion['productos'] as $producto)
    <div class="row">
        <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7">
     
            @if($producto->imagen != null)
            <div class="row">
                <img class="col-12" style="padding-top:6px;" src="{{asset('storage/'.$producto->imagen)}}"  alt="Foto bocata">
            </div>
            @endif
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
                  <img src="/img/alergenos/ALTRAMUZ.png"  style="height: 45px;" alt="Altramuz">
                @endif
                @if($producto->apio==true)
                  <img src="/img/alergenos/APIO.png" style="height: 45px;" alt="Apio">
                @endif
                @if($producto->cacahuetes==true)
                  <img src="/img/alergenos/CACAHUETES.png"  style="height: 45px;" altalt="Cacahuetes">
                @endif
                @if($producto->cereales==true)
                  <img src="/img/alergenos/CEREALES.png"  style="height: 45px;" altalt="Cereales">
                @endif
                @if($producto->crustaceo==true)
                  <img src="/img/alergenos/CRUSTACEOS.png"  style="height: 45px;" altalt="Crustaceo">
                @endif
                @if($producto->frutosSecos==true)
                  <img src="/img/alergenos/FRUTOS SECOS.png"  style="height: 45px;" altalt="Frutos secos">
                @endif
                @if($producto->huevos==true)
                  <img src="/img/alergenos/HUEVOS.png"  style="height: 45px;" altalt="Huevos">
                @endif
                @if($producto->lacteos==true)
                  <img src="/img/alergenos/LACTEOS.png"  style="height: 45px;" altalt="Lacteos">
                @endif
                @if($producto->moluscos==true)
                  <img src="/img/alergenos/MOLUSCOS.png"  style="height: 45px;" altalt="Moluscos">
                @endif
                @if($producto->mostaza==true)
                  <img src="/img/alergenos/MOSTAZA.png"  style="height: 45px;" altalt="Mostaza">
                @endif
                @if($producto->sesamo==true)
                  <img src="/img/alergenos/SESAMO.png"  style="height: 45px;" altalt="Sesamo">
                @endif
                @if($producto->soja==true)
                  <img src="/img/alergenos/SOJA.png"  style="height: 45px;" altalt="Soja">
                @endif
                @if($producto->sulfitos==true)
                  <img src="/img/alergenos/SULFITOS.png"  style="height: 45px;" altalt="Sulfitos">
                @endif
                @if($producto->pescado==true)
                <img src="/img/alergenos/PESCADO.png"  style="height: 45px;" altalt="Pescado">
                @endif
            </div>
              </div>
                
            @endif
            <div class="row">
                <h4 class="col-12 text-right" style=" font-size:30px;">{{$producto->precio}}€</h4>
            </div>
        </div>
        
    </div>
    @endforeach
    
    </div>
</div>
@endforeach

<div class="container" style="margin-top: 50px;">
  <div class="row">
  @if($carta->bottomNotes != null)
  <div class="col-12 shadow-lg bg-white" style="min-height: 100px; border-radius: 30px; padding: 30px;">
  {{$carta->bottomNotes}}
 
  </div>
  
  
@else

@endif
  </div>
</div>
@endsection