@extends('layouts.app')

@section('mainClass', 'workspace-main')
@section('imports')
<script language="Javascript">
	function printSelection(elementName) {
	  var printElement = document.getElementById(elementName);
	  var printWindow = window.open(' ', 'popimpr');
	  printWindow.document.write(printElement.innerHTML);
	  printWindow.document.close();
	  printWindow.print();
	  printWindow.close();
	}
	</script>
<style>
    .button{


    }

</style>
<style>
#mapid { height: 180px; }
#createmap { height: 500px; }

</style>
@if($establishment->latitude != null && $establishment->longitude != null)

<script>
  var latitude = {{$establishment->latitude}};
  var longitude = {{$establishment->longitude}};
  var map;
  var marker;
  window.addEventListener('load', function(){
  map = L.map('mapid').setView([latitude, longitude], 17);
  L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',{
    maxZoom: 20,
    subdomains:['mt0','mt1','mt2','mt3']
  }).addTo(map);
  marker = new L.Marker([latitude, longitude]);
  marker.addTo(map);
  });
</script>
@endif
@endsection
@section('content')

<div class="container">
<div class="row">
    @if($establishment->latitude != null && $establishment->longitude != null)
              <div class="@if($establishment->phone != null || $establishment->address != null) col-6 @else col-12 @endif" id="mapid">

              </div>

              @endif
              <div class="col-6">
                @if($establishment->phone != null)
                <p>{{ __('Phone:') }} <a href="tel:{{$establishment->phone}}">{{$establishment->phone}}</a></p>
                @endif
                @if($establishment->address != null)
                <p>{{ __('Address:') }}</p>
                <p>{{$establishment->address}}</p>
                @endif
              </div>
    </div>
    <div class="row">
        <h3 class="col-10">{{$establishment->name}} - {{ __('Menus') }}</h3>
    </div>
    <div class="row">
        @foreach($menus as $menu)
            @if($menu->is_active)
        <a href="/establishments/{{$establishment->id}}/{{$menu->id}}"class="col-md-4 bg-white rounded shadow-sm text-center clicable"style="text-decoration:none!important;">


          <div class="text-brown" style="font-size:100px;">
              <img src="/img/iconos_cartas/{{$menu->icon}}.png" alt=""style="height: 100px;">
          </div>
          <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
              {{$menu->name}}
          </div>

  </a>
            @endif
        @endforeach
    </div>
</div>
@endsection
