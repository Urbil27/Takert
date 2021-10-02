@extends('layouts.app')
@section('imports')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
crossorigin=""/>
 	<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
   integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
   crossorigin=""></script>
<script>
   var latitud = 40.4165000;
    var longitud = -3.7025600;
var map;
var marker =  new L.Marker([latitud, longitud]);
function deleteMarker(){
        map.removeLayer(marker);
    }
	window.onload = function(){

 
		map = L.map('mapid').setView([latitud, longitud], 10);
  

//L.tileLayer('http://b.tilecloudmade.com/e7b61e61295a44a5b319ca0bd3150890/997/256/18/149531/108306.png', {
	L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',{
    maxZoom: 20,
    subdomains:['mt0','mt1','mt2','mt3']
}).addTo(map);	
var lat, lng;


map.addEventListener('mousemove', function(ev) {
   lat = ev.latlng.lat;
   lng = ev.latlng.lng;
});

document.getElementById("mapid").addEventListener("dblclick", function (event) {
    // Prevent the browser's context menu from appearing
    event.preventDefault();

    // Add marker
    // L.marker([lat, lng], ....).addTo(map);
   // alert(lat + ' - ' + lng);
    deleteMarker();
    marker = new L.Marker([lat, lng]);
  

    marker.addTo(map);
    $('#latInput').attr('value', lat);
    $('#longInput').attr('value', lng);
    
    
    return false; // To disable default popup.
   
});

}	

</script>
<style>
    #mapid{
        height: 50vh;
    }
</style>
<script>
   
</script>
@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
<div class="container-fluid" id="mapid">

</div>
<form action="/add-map" method="post">
    @csrf
    <input type="hidden" name="id" value="{{$establecimiento->id}}">
    <input type="hidden" id="latInput" name="lat">
    <input type="hidden" id="longInput" name="long">
<div class="container-fluid pt-4">
    <a href="/misEstablecimientos/{{$establecimiento->id}}">
        <button class="btn btn-outline-goodYellow" type="button">Cancelar</button>
    </a>

    <button class="btn btn-goodYellow">Guardar localización</button>
</div>
</form>

@endsection