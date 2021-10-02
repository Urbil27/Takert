@extends('layouts.app')
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('imports')
<script language="Javascript">
	function imprSelec(nombre) {
	  var ficha = document.getElementById(nombre);
	  var ventimp = window.open(' ', 'popimpr');
	  ventimp.document.write( ficha.innerHTML );
	  ventimp.document.close();
	  ventimp.print( );
	  ventimp.close();
	}
	</script>
<style>
    .button{
       

    }
    
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
crossorigin=""/>
 	<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
   integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
   crossorigin=""></script>
<style>
#mapid { height: 180px; }
#createmap { height: 500px; }

</style> 
@if($establecimiento->latitud != null && $establecimiento->longitud != null)

<script>
  var latitud = {{$establecimiento->latitud}};
  var longitud = {{$establecimiento->longitud}};
  var map;
  var marker =  new L.Marker([latitud, longitud]);
  window.onload = function(){
  map = L.map('mapid').setView([latitud, longitud], 17);
  L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',{
    maxZoom: 20,
    subdomains:['mt0','mt1','mt2','mt3']
  }).addTo(map);	
  marker.addTo(map);
  }	
</script>
@endif
@endsection
@section('content')

<div class="container">
<div class="row">
    @if($establecimiento->latitud != null && $establecimiento->longitud != null)
              <div class="@if($establecimiento->telefono != null || $establecimiento->direccion != null) col-6 @else col-12 @endif" id="mapid">

              </div>
              @else
              <button class="col-xl-4 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" onclick="redireccionar()">
           
            <div class="text-brown" style="font-size:100px;">
            <i class="fas fa-map-marked-alt"></i>
            </div> 
            <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                Añadir mapa
            </div>
        </button>
              @endif
              <div class="col-6">
                @if($establecimiento->telefono != null)
                <p>Telefono: <a href="tel:{{$establecimiento->telefono}}">{{$establecimiento->telefono}}</a></p>
                @endif
                @if($establecimiento->direccion != null)
                <p>Dirección:</p>
                <p>{{$establecimiento->direccion}}</p>
                @endif
              </div>
    </div>
    <div class="row">
        <h3 class="col-10">{{$establecimiento->nombre}} - Cartas</h3>
    </div>
    <div class="row">
        @foreach($cartas as $carta)
        <a href="/establecimiento/{{$establecimiento->id}}/{{$carta->id}}"class="col-xl-4 bg-white rounded shadow-sm text-center clicable"style="text-decoration:none!important;">
       
           
          <div class="text-brown" style="font-size:100px;">
              <img src="/img/iconos_cartas/{{$carta->icono}}.png" alt=""style="height: 100px;">
          </div> 
          <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
              {{$carta->nombre}}
          </div>
      
  </a>
        @endforeach
    </div>
</div>
@endsection